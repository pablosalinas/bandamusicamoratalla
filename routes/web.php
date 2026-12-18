<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/estatutos', function () {
    return view('statutes');
})->name('estatutos');

Route::get('/estatutos/pdf', function () {
    return view('statutes_pdf');
})->name('estatutos.pdf');

Route::get('/migrate-db-secret', function() {
    return redirect('/ejecutar-migraciones-secretas');
});

Route::get('/ejecutar-migraciones-secretas', function() {
    try {
        $output = '';

        // 1. Migración de nuevos campos en users (alta de músicos, RGPD, etc.)
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_09_18_000001_add_musician_registration_fields_to_users_table.php',
                '--force' => true
            ]);
            $output .= "<b>Migración Users:</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";
        } catch (\Exception $eUser) {
            $output .= "<b>Aviso Users:</b> " . e($eUser->getMessage()) . "<br>";
        }

        // 2. Migración de campos en inventories (año compra, factura, validación)
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_09_18_000002_add_purchase_and_verification_to_inventories_table.php',
                '--force' => true
            ]);
            $output .= "<b>Migración Inventarios:</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";
        } catch (\Exception $eInv) {
            $output .= "<b>Aviso Inventarios:</b> " . e($eInv->getMessage()) . "<br>";
        }

        // 3. Migración Hemeroteca (campo show_in_hemeroteca en noticias y multimedia)
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_09_21_000001_add_show_in_hemeroteca_to_news_and_media_archives.php',
                '--force' => true
            ]);
            $output .= "<b>Migración Hemeroteca:</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";
        } catch (\Exception $eHem) {
            $output .= "<b>Aviso Hemeroteca:</b> " . e($eHem->getMessage()) . "<br>";
        }

        // 4. Migración Cuerdas y Subcuerdas (instrument_sections y asignación a instrumentos y usuarios)
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_09_29_000001_create_instrument_sections_table.php',
                '--force' => true
            ]);
            $output .= "<b>Migración Cuerdas y Subcuerdas:</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";

            \Illuminate\Support\Facades\Artisan::call('db:seed', [
                '--class' => 'InstrumentSectionSeeder',
                '--force' => true
            ]);
            $output .= "<b>Seeder Cuerdas y Subcuerdas:</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";
        } catch (\Exception $eSec) {
            $output .= "<b>Aviso Cuerdas:</b> " . e($eSec->getMessage()) . "<br>";
        }

        // 5. Migración de campo is_verified en tabla users (para validación de músicos)
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_09_29_234000_add_is_verified_to_users_table.php',
                '--force' => true
            ]);
            $output .= "<b>Migración Validación Músicos (is_verified):</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";
        } catch (\Exception $eVerif) {
            $output .= "<b>Aviso Migración Validación Músicos:</b> " . e($eVerif->getMessage()) . "<br>";
        }

        // 6. Migración Autor en fotos de noticias/eventos y galería
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_09_30_000001_add_author_to_news_and_media_images.php',
                '--force' => true
            ]);
            $output .= "<b>Migración Autor Fotos:</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";
        } catch (\Exception $eAuth) {
            $output .= "<b>Aviso Migración Autor Fotos:</b> " . e($eAuth->getMessage()) . "<br>";
        }

        // 6b. Migración Acontecimientos / Celebraciones
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_12_16_000001_create_celebrations_table.php',
                '--force' => true
            ]);
            $output .= "<b>Migración Acontecimientos:</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";
        } catch (\Exception $eCel) {
            $output .= "<b>Aviso Migración Acontecimientos:</b> " . e($eCel->getMessage()) . "<br>";
        }

        // 7. Ejecutar enlace de storage si no existe
        $publicStorage = public_path('storage');
        if (file_exists($publicStorage) && !is_link($publicStorage)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($publicStorage, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($files as $fileinfo) {
                $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
                $todo($fileinfo->getRealPath());
            }
            rmdir($publicStorage);
        }
        
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        $output .= "<b>Storage Link:</b> " . nl2br(e(\Illuminate\Support\Facades\Artisan::output())) . "<br>";

        return '<div style="font-family: monospace; background:#111; color:#eee; padding:20px; border-radius:8px;">' .
               '<h2 style="color:#10b981;">✔ Migraciones ejecutadas con éxito</h2>' .
               $output .
               '</div>';
    } catch (\Exception $e) {
        return '<div style="font-family: monospace; background:#111; color:#ef4444; padding:20px; border-radius:8px;">' .
               '<h2>Error en ejecución:</h2>' . e($e->getMessage()) .
               '</div>';
    }
});

Route::get('/', function () {
    $homepageNewsCount = (int) \App\Models\SiteSetting::getSetting('homepage_news_count', 6);
    if ($homepageNewsCount <= 0) $homepageNewsCount = 6;

    $news = \App\Models\NewsActivity::where('is_published', true)
        ->where(function ($query) {
            $query->whereNull('active_from')->orWhere('active_from', '<=', now()->toDateString());
        })
        ->where(function ($query) {
            $query->whereNull('active_to')->orWhere('active_to', '>=', now()->toDateString());
        })
        ->with(['mainImage', 'newsImages'])
        ->orderByRaw('COALESCE(event_date, created_at) DESC')
        ->take($homepageNewsCount)
        ->get();
        
    $band_history = \App\Models\SiteSetting::getSetting('band_history', '');
    $bandHistoryImages = \App\Models\BandHistoryImage::orderBy('sort_order')->get();
    
    // Visit counter logic
    $visit_count = (int) \App\Models\SiteSetting::getSetting('visit_count', 0);
    $visit_count++;
    \App\Models\SiteSetting::updateOrCreate(
        ['key' => 'visit_count'],
        ['value' => $visit_count, 'type' => 'integer']
    );

    $carouselMedia = \App\Models\CarouselMedia::orderBy('sort_order')->get();
    $carouselSpeed = (int) \App\Models\SiteSetting::getSetting('carousel_speed', 4);
    $newsSpeed = (int) \App\Models\SiteSetting::getSetting('news_speed', 4);
    $historySpeed = (int) \App\Models\SiteSetting::getSetting('history_speed', 4);
    $waitVideosFinish = \App\Models\SiteSetting::getSetting('wait_videos_finish', '1') == '1';
    
    $mediaArchives = \App\Models\MediaArchive::where('is_active', true)->with('images')->orderBy('sort_order')->get();

    $availableYears = \App\Models\NewsActivity::where('is_published', true)
        ->selectRaw('DISTINCT YEAR(COALESCE(event_date, created_at)) as yr')
        ->pluck('yr')
        ->merge(\App\Models\MediaArchive::where('is_active', true)->selectRaw('DISTINCT YEAR(COALESCE(performance_date, created_at)) as yr')->pluck('yr'))
        ->filter()
        ->unique()
        ->sortDesc()
        ->values();

    $celebrationPayload = ['items' => [], 'cycleTimeMs' => 5000, 'cycleLimit' => 0, 'itemDurations' => [], 'itemEffectDurations' => [], 'hasCustomDisplayFirst' => false];
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('celebrations')) {
            $celebrationPayload = \App\Models\Celebration::getActivePayload();
        }
    } catch (\Throwable $e) {
        // Ignorar silenciosamente si aún no existe la tabla
    }

    return view('welcome', compact('news', 'band_history', 'bandHistoryImages', 'visit_count', 'carouselMedia', 'carouselSpeed', 'newsSpeed', 'historySpeed', 'waitVideosFinish', 'mediaArchives', 'availableYears', 'celebrationPayload'));
});

Route::get('/hemeroteca/buscar', [\App\Http\Controllers\SearchController::class, 'index'])->name('search.index');
Route::get('/buscar', function (\Illuminate\Http\Request $request) {
    return redirect()->route('search.index', $request->query());
});

Route::get('/hemeroteca/noticias', [\App\Http\Controllers\HemerotecaController::class, 'news'])->name('hemeroteca.news');
Route::get('/hemeroteca/multimedia', [\App\Http\Controllers\HemerotecaController::class, 'media'])->name('hemeroteca.media');
Route::redirect('/hemeroteca', '/hemeroteca/noticias')->name('hemeroteca.index');

Route::view('/aviso-legal', 'legal')->name('legal');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\MusicianController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/instruments', [\App\Http\Controllers\MusicianController::class, 'storeInstrument'])->name('musician.instruments.store');
    Route::get('/dashboard/sheet-music/{sheetMusicInstrument}/download', [\App\Http\Controllers\MusicianController::class, 'download'])->name('musician.sheet-music.download');
    Route::get('/dashboard/sheet-music/{sheetMusicInstrument}/view', [\App\Http\Controllers\MusicianController::class, 'view'])->name('musician.sheet-music.view');
    Route::get('/planning', [\App\Http\Controllers\MusicianController::class, 'planning'])->name('musician.planning');
    Route::get('/planning/pdf', [\App\Http\Controllers\MusicianController::class, 'planningPdf'])->name('musician.planning.pdf');
    Route::view('/manual', 'musician.manual')->name('musician.manual');
    Route::get('/parental-consent/download', [\App\Http\Controllers\MusicianController::class, 'downloadParentalConsent'])->name('musician.parental-consent.download');
});

Route::get('/test-redirect', function () {
    return [
        'login' => route('login'),
        'dashboard' => route('dashboard'),
        'admin' => route('admin.dashboard'),
        'base' => url('/'),
    ];
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::view('/manual', 'admin.manual')->name('manual');
    Route::post('editor/image-upload', [\App\Http\Controllers\Admin\ImageUploadController::class, 'upload'])->name('editor.image.upload');

    // Rutas permitidas para Director
    Route::get('sheet-music/pdf', [\App\Http\Controllers\Admin\SheetMusicController::class, 'pdf'])->name('sheet-music.pdf');
    Route::resource('sheet-music', \App\Http\Controllers\Admin\SheetMusicController::class)->parameters([
        'sheet-music' => 'sheetMusic'
    ]);
    Route::post('sheet-music/{sheetMusic}/quick-update', [\App\Http\Controllers\Admin\SheetMusicController::class, 'quickUpdate'])->name('sheet-music.quick-update');
    Route::post('sheet-music/{sheetMusic}', [\App\Http\Controllers\Admin\SheetMusicController::class, 'update'])->name('sheet-music.update-post');
    Route::get('sheet-music/{sheetMusic}/download', [\App\Http\Controllers\Admin\SheetMusicController::class, 'download'])->name('sheet-music.download');
    Route::get('sheet-music/{sheetMusic}/view', [\App\Http\Controllers\Admin\SheetMusicController::class, 'view'])->name('sheet-music.view');
    Route::post('sheet-music/{sheetMusic}/upload-part-ajax', [\App\Http\Controllers\Admin\SheetMusicController::class, 'uploadPartAjax'])->name('sheet-music.upload-part-ajax');
    Route::post('sheet-music/{sheetMusic}/upload-grid-row-ajax', [\App\Http\Controllers\Admin\SheetMusicController::class, 'uploadGridRowAjax'])->name('sheet-music.upload-grid-row-ajax');
    Route::get('sheet-music/{sheetMusic}/download-all', [\App\Http\Controllers\Admin\SheetMusicController::class, 'downloadAll'])->name('sheet-music.download-all');
    Route::post('sheet-music/{sheetMusic}/delete-all-parts', [\App\Http\Controllers\Admin\SheetMusicController::class, 'deleteAllParts'])->name('sheet-music.delete-all-parts');
    Route::get('sheet-music-parts/{sheetMusicInstrument}/download', [\App\Http\Controllers\Admin\SheetMusicController::class, 'downloadPart'])->name('sheet-music.download-part');
    Route::get('sheet-music-parts/{sheetMusicInstrument}/view', [\App\Http\Controllers\Admin\SheetMusicController::class, 'viewPart'])->name('sheet-music.view-part');
    
    Route::post('instruments/ajax-create', [\App\Http\Controllers\Admin\InstrumentController::class, 'ajaxCreate'])->name('instruments.ajax-create');
    Route::resource('instruments', \App\Http\Controllers\Admin\InstrumentController::class)->except(['show']);
    Route::post('instrument-sections/update-order', [\App\Http\Controllers\Admin\InstrumentSectionController::class, 'updateOrder'])->name('instrument-sections.update-order');
    Route::resource('instrument-sections', \App\Http\Controllers\Admin\InstrumentSectionController::class)->except(['show']);
    Route::resource('instrument-brands', \App\Http\Controllers\Admin\InstrumentBrandController::class)->only(['index', 'store', 'destroy']);
    Route::post('instrument-photos', [\App\Http\Controllers\Admin\InstrumentPhotoController::class, 'store'])->name('instrument-photos.store');
    Route::put('instrument-photos/{photo}', [\App\Http\Controllers\Admin\InstrumentPhotoController::class, 'update'])->name('instrument-photos.update');
    Route::delete('instrument-photos/{photo}', [\App\Http\Controllers\Admin\InstrumentPhotoController::class, 'destroy'])->name('instrument-photos.destroy');
    
    // Inventory
    Route::get('inventory/pdf', [\App\Http\Controllers\Admin\InventoryController::class, 'pdf'])->name('inventory.pdf');
    Route::get('inventory/{inventory}/traceability-pdf', [\App\Http\Controllers\Admin\InventoryController::class, 'traceabilityPdf'])->name('inventory.traceability-pdf');
    Route::post('inventory/{inventory}/verify', [\App\Http\Controllers\Admin\InventoryController::class, 'verify'])->name('inventory.verify');
    Route::resource('inventory', \App\Http\Controllers\Admin\InventoryController::class);
    Route::post('inventory/{inventory}/assign', [\App\Http\Controllers\Admin\InventoryController::class, 'assign'])->name('inventory.assign');
    Route::post('inventory/{inventory}/return', [\App\Http\Controllers\Admin\InventoryController::class, 'returnInstrument'])->name('inventory.return');
    Route::post('inventory/{inventory}/transfer', [\App\Http\Controllers\Admin\InventoryController::class, 'transfer'])->name('inventory.transfer');
    
    Route::post('news/{news}/create-event', [\App\Http\Controllers\Admin\NewsController::class, 'createEvent'])->name('news.create-event');
    Route::post('news/{news}/sync-event', [\App\Http\Controllers\Admin\NewsController::class, 'syncEvent'])->name('news.sync-event');
    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);
    Route::post('news/{news}/images', [\App\Http\Controllers\Admin\NewsImageController::class, 'store'])->name('news.images.store');
    Route::put('news-images/{image}', [\App\Http\Controllers\Admin\NewsImageController::class, 'update'])->name('news.images.update');
    Route::delete('news-images/{image}', [\App\Http\Controllers\Admin\NewsImageController::class, 'destroy'])->name('news.images.destroy');
    
    Route::post('events/bulk-create', [\App\Http\Controllers\Admin\EventController::class, 'bulkCreate'])->name('events.bulk-create');
    Route::post('events/bulk-delete', [\App\Http\Controllers\Admin\EventController::class, 'bulkDelete'])->name('events.bulk-delete');
    Route::resource('events', \App\Http\Controllers\Admin\EventController::class);
    Route::get('events/{event}/attendance', [\App\Http\Controllers\Admin\EventController::class, 'attendance'])->name('events.attendance');
    Route::post('events/{event}/attendance', [\App\Http\Controllers\Admin\EventController::class, 'storeAttendance'])->name('events.attendance.store');

    // Rutas RESTRINGIDAS (solo admin y treasurer)
    Route::middleware(['admin_or_treasurer'])->group(function () {
        Route::get('users/export/pdf', [\App\Http\Controllers\Admin\UserController::class, 'exportPdf'])->name('users.export.pdf');
        Route::get('users/export/csv', [\App\Http\Controllers\Admin\UserController::class, 'exportCsv'])->name('users.export.csv');
        Route::post('users/{user}/validate', [\App\Http\Controllers\Admin\UserController::class, 'validateMusician'])->name('users.validate');
        Route::post('users/{user}/toggle-active', [\App\Http\Controllers\Admin\UserController::class, 'toggleActive'])->name('users.toggle-active');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::get('users/{user}/parental-consent', [\App\Http\Controllers\Admin\UserController::class, 'generateParentalConsent'])->name('users.parental-consent');
        
        Route::resource('boards', \App\Http\Controllers\Admin\BoardController::class);
        Route::post('boards/{board}/members', [\App\Http\Controllers\Admin\BoardController::class, 'addMember'])->name('boards.members.add');
        Route::delete('boards/{board}/members/{member}', [\App\Http\Controllers\Admin\BoardController::class, 'removeMember'])->name('boards.members.remove');
        
        Route::resource('boards.minutes', \App\Http\Controllers\Admin\BoardMinuteController::class);
        Route::get('boards/{board}/minutes/{minute}/pdf', [\App\Http\Controllers\Admin\BoardMinuteController::class, 'downloadPdf'])->name('boards.minutes.pdf');
        
        // Settings
        Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
        Route::post('settings/dashboard-cards', [\App\Http\Controllers\Admin\SettingsController::class, 'updateDashboardCards'])->name('settings.dashboard-cards.update');
        Route::post('settings/carousel', [\App\Http\Controllers\Admin\SettingsController::class, 'storeCarouselMedia'])->name('settings.carousel.store');
        Route::put('settings/carousel/{media}', [\App\Http\Controllers\Admin\SettingsController::class, 'updateCarouselMedia'])->name('settings.carousel.update');
        Route::delete('settings/carousel/{media}', [\App\Http\Controllers\Admin\SettingsController::class, 'destroyCarouselMedia'])->name('settings.carousel.destroy');
        Route::get('settings/parental-consent/download', [\App\Http\Controllers\Admin\SettingsController::class, 'downloadParentalConsent'])->name('settings.parental-consent.download');
        Route::post('settings/backup', [\App\Http\Controllers\Admin\SettingsController::class, 'generateBackup'])->name('settings.backup');
        Route::post('settings/test-email', [\App\Http\Controllers\Admin\SettingsController::class, 'testEmail'])->name('settings.test-email');
        
        // Band History Images
        Route::post('settings/band-history-images', [\App\Http\Controllers\Admin\BandHistoryImageController::class, 'store'])->name('settings.band-history-images.store');
        Route::put('settings/band-history-images/{image}', [\App\Http\Controllers\Admin\BandHistoryImageController::class, 'update'])->name('settings.band-history-images.update');
        Route::delete('settings/band-history-images/{image}', [\App\Http\Controllers\Admin\BandHistoryImageController::class, 'destroy'])->name('settings.band-history-images.destroy');
        
        // Logos
        Route::post('settings/logos', [\App\Http\Controllers\Admin\SettingsController::class, 'storeLogo'])->name('settings.logos.store');
        Route::put('settings/logos', [\App\Http\Controllers\Admin\SettingsController::class, 'updateLogoOrder'])->name('settings.logos.update');
        Route::delete('settings/logos', [\App\Http\Controllers\Admin\SettingsController::class, 'destroyLogo'])->name('settings.logos.destroy');

        // Media Archive (Archivo Sonoro)
        Route::resource('media-archive', \App\Http\Controllers\Admin\MediaArchiveController::class)->except(['create', 'show', 'edit']);
        Route::post('media-archive/{mediaArchive}/update-order', [\App\Http\Controllers\Admin\MediaArchiveController::class, 'updateOrder'])->name('media-archive.update-order');
        Route::put('media-archive/images/{image}', [\App\Http\Controllers\Admin\MediaArchiveController::class, 'updateImage'])->name('media-archive.images.update');
        Route::delete('media-archive/images/{image}', [\App\Http\Controllers\Admin\MediaArchiveController::class, 'destroyImage'])->name('media-archive.images.destroy');

        // Analytics & Logs
        Route::get('analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('logs', [\App\Http\Controllers\Admin\LogsController::class, 'index'])->name('logs.index');

        // Acontecimientos y Celebraciones
        Route::resource('celebrations', \App\Http\Controllers\Admin\CelebrationController::class)->except(['show', 'create']);
        Route::post('celebrations/{celebration}/toggle', [\App\Http\Controllers\Admin\CelebrationController::class, 'toggle'])->name('celebrations.toggle');
    });

});

// Contabilidad (acceso para admin, treasurer, y junta directiva activa)
Route::middleware(['auth', 'accounting_access'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('fiscal-years/{fiscalYear}/report', [\App\Http\Controllers\Admin\FiscalYearController::class, 'report'])->name('fiscal-years.report');
    Route::resource('fiscal-years', \App\Http\Controllers\Admin\FiscalYearController::class);
    Route::resource('fiscal-years.budget-movements', \App\Http\Controllers\Admin\BudgetMovementController::class)->except(['index', 'show'])->parameters([
        'fiscal-years' => 'fiscalYear',
        'budget-movements' => 'movement'
    ]);
});
require __DIR__.'/auth.php';

Route::get('/ejecutar-migraciones-secretas', function() {
    try {
        // Por precaución, borramos el archivo viejo si todavía existe en el servidor para que no intente ejecutarlo
        $oldMigration = database_path('migrations/2026_08_27_220741_create_attendances_table.php');
        if (file_exists($oldMigration)) {
            @unlink($oldMigration);
        }

        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $output = \Illuminate\Support\Facades\Artisan::output();
        return 'Migraciones ejecutadas con éxito:<br><br>' . nl2br(htmlspecialchars($output));
    } catch (\Exception $e) {
        return '<b>ERROR durante las migraciones:</b><br><br>' . nl2br(htmlspecialchars($e->getMessage()));
    }
});

Route::get('/limpiar-cache', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        return 'Caché de vistas y de aplicación limpiada con éxito.';
    } catch (\Exception $e) {
        return 'Error al limpiar caché: ' . $e->getMessage();
    }
});

Route::get('/test-upload-config', function() {
    $uploadDir = public_path('uploads/editor-images');
    $writable = false;
    $exists = is_dir($uploadDir);
    if (!$exists) {
        try { mkdir($uploadDir, 0755, true); $exists = true; } catch (\Throwable $e) {}
    }
    if ($exists) {
        $testFile = $uploadDir . '/.test_' . time();
        try { file_put_contents($testFile, 'test'); unlink($testFile); $writable = true; } catch (\Throwable $e) {}
    }
    return response()->json([
        'php_upload_max'   => ini_get('upload_max_filesize'),
        'php_post_max'     => ini_get('post_max_size'),
        'uploads_dir'      => $uploadDir,
        'uploads_exists'   => $exists,
        'uploads_writable' => $writable,
        'app_url'          => config('app.url'),
        'public_path'      => public_path(),
    ]);
});

Route::get('/crear-admin-secreto', function() {
    try {
        if (\App\Models\User::where('email', 'admin@bandamusicamoratalla.com')->exists()) {
            return 'El administrador ya existe.';
        }
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
        return 'Usuarios por defecto creados con exito.';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/db-migrar-secreto', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return 'Migraciones ejecutadas con éxito. Resultado: ' . \Illuminate\Support\Facades\Artisan::output();
    } catch (\Exception $e) {
        return 'Error al migrar: ' . $e->getMessage();
    }
});

Route::get('/cargar-instrumentos', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--class' => 'InstrumentSeeder',
            '--force' => true
        ]);
        return 'Instrumentos cargados masivamente con éxito.';
    } catch (\Exception $e) {
        return 'Error al cargar instrumentos: ' . $e->getMessage();
    }
});

Route::get('/cargar-cuerdas', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', [
            '--path' => 'database/migrations/2026_09_29_000001_create_instrument_sections_table.php',
            '--force' => true
        ]);
        \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--class' => 'InstrumentSectionSeeder',
            '--force' => true
        ]);
        return 'Cuerdas y subcuerdas creadas y vinculadas con éxito.';
    } catch (\Exception $e) {
        return 'Error al cargar cuerdas: ' . $e->getMessage();
    }
});

Route::get('/debug-server', function() {
    $storage = storage_path();
    $isWritable = is_writable($storage) ? 'Si' : 'NO';
    $sessions = storage_path('framework/sessions');
    $sessionsWritable = is_writable($sessions) ? 'Si' : 'NO';
    $logs = storage_path('logs');
    $logsWritable = is_writable($logs) ? 'Si' : 'NO';
    return 'Storage Writable: ' . $isWritable . '<br>Sessions Writable: ' . $sessionsWritable . '<br>Logs Writable: ' . $logsWritable;
});

Route::get('/debug-media', function() {
    $lastMedia = \App\Models\MediaArchive::orderBy('id', 'desc')->first();
    if (!$lastMedia) return 'No hay media';
    
    $path = $lastMedia->file_path;
    $absPath = storage_path('app/public/' . $path);
    $url = asset('storage/' . $path);
    
    $exists = file_exists($absPath) ? 'SI' : 'NO';
    $size = file_exists($absPath) ? filesize($absPath) : 0;
    
    $symlinkExists = file_exists(public_path('storage')) ? 'SI' : 'NO';
    $isLink = is_link(public_path('storage')) ? 'SI' : 'NO';
    
    return response()->json([
        'file_path_db' => $path,
        'absolute_path' => $absPath,
        'url_generated' => $url,
        'file_exists_on_disk' => $exists,
        'file_size_bytes' => $size,
        'public_storage_exists' => $symlinkExists,
        'public_storage_is_link' => $isLink,
        'app_url' => config('app.url')
    ]);
});

Route::get('/debug-validations', function() {
    $hasUsers = \Illuminate\Support\Facades\Schema::hasTable('users');
    $hasInventories = \Illuminate\Support\Facades\Schema::hasTable('inventories');
    $userHasIsVerified = $hasUsers && \Illuminate\Support\Facades\Schema::hasColumn('users', 'is_verified');
    $invHasIsVerified = $hasInventories && \Illuminate\Support\Facades\Schema::hasColumn('inventories', 'is_verified');

    $pendingMusicians = 0;
    $pendingInstruments = 0;

    if ($hasUsers) {
        $pendingMusicians = \App\Models\User::where(function ($q) use ($userHasIsVerified) {
                if ($userHasIsVerified) {
                    $q->where('users.is_verified', false)
                      ->orWhere(function ($q2) {
                          $q2->where('users.is_active', false)
                             ->where('users.role', '!=', 'admin');
                      });
                } else {
                    $q->where('users.is_active', false)
                      ->where('users.role', '!=', 'admin');
                }
            })->count();
    }

    if ($hasInventories && $invHasIsVerified) {
        $pendingInstruments = \App\Models\Inventory::where('is_verified', false)->count();
    }

    return response()->json([
        'has_users_table' => $hasUsers,
        'user_has_is_verified_col' => $userHasIsVerified,
        'has_inventories_table' => $hasInventories,
        'inv_has_is_verified_col' => $invHasIsVerified,
        'pending_musicians_count' => $pendingMusicians,
        'pending_instruments_count' => $pendingInstruments,
        'total_pending' => $pendingMusicians + $pendingInstruments,
        'sample_unverified_musicians' => $hasUsers ? \App\Models\User::where(function($q) use ($userHasIsVerified) {
            if ($userHasIsVerified) {
                $q->where('is_verified', false)
                  ->orWhere(function ($q2) {
                      $q2->where('is_active', false)->where('role', '!=', 'admin');
                  });
            } else {
                $q->where('is_active', false)->where('role', '!=', 'admin');
            }
        })->select('id', 'name', 'last_name', 'role', 'is_active', 'is_verified')->get() : [],
        'sample_unverified_inventories' => ($hasInventories && $invHasIsVerified) ? \App\Models\Inventory::where('is_verified', false)->select('id', 'serial_number', 'model', 'is_active', 'is_verified')->get() : [],
    ]);
});

Route::get('/api/weather-moratalla', function (\Illuminate\Http\Request $request) {
    $cacheKey = 'moratalla_meteo_v1';
    if ($request->boolean('refresh')) {
        \Illuminate\Support\Facades\Cache::forget($cacheKey);
    }

    $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
    if (is_array($cached) && !empty($cached['ok'])) {
        $cached['cached'] = true;
        return response()->json($cached);
    }

    $lat = 38.1872;
    $lon = -1.8906;
    $weatherUrl = "https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}"
        . "&current=temperature_2m,relative_humidity_2m,apparent_temperature,is_day,precipitation,rain,weather_code,cloud_cover,pressure_msl,wind_speed_10m,wind_direction_10m"
        . "&hourly=temperature_2m,precipitation_probability,precipitation,weather_code,is_day"
        . "&daily=weather_code,temperature_2m_max,temperature_2m_min,sunrise,sunset,uv_index_max,precipitation_sum,precipitation_probability_max,wind_speed_10m_max"
        . "&timezone=Europe%2FMadrid&forecast_days=7";

    $airUrl = "https://air-quality-api.open-meteo.com/v1/air-quality?latitude={$lat}&longitude={$lon}"
        . "&current=european_aqi,pm10,pm2_5,carbon_monoxide,nitrogen_dioxide,sulphur_dioxide,ozone,dust,alder_pollen,birch_pollen,grass_pollen,mugwort_pollen,olive_pollen,ragweed_pollen"
        . "&timezone=Europe%2FMadrid";

    try {
        $wRes = \Illuminate\Support\Facades\Http::timeout(6)->get($weatherUrl);
        $weatherData = $wRes->successful() ? $wRes->json() : null;
    } catch (\Throwable $e) {
        $weatherData = null;
    }

    try {
        $aRes = \Illuminate\Support\Facades\Http::timeout(5)->get($airUrl);
        $airData = $aRes->successful() ? $aRes->json() : null;
    } catch (\Throwable $e) {
        $airData = null;
    }

    if (!$weatherData || !isset($weatherData['current'])) {
        return response()->json([
            'ok' => false,
            'error' => 'No se pudo obtener la información meteorológica desde el servidor.'
        ]);
    }

    $payload = [
        'ok' => true,
        'cached' => false,
        'updated_at' => now()->toIso8601String(),
        'location' => ['name' => 'Moratalla, Murcia', 'lat' => $lat, 'lon' => $lon],
        'weather' => $weatherData,
        'air_quality' => $airData,
    ];

    \Illuminate\Support\Facades\Cache::put($cacheKey, $payload, now()->addMinutes(15));
    return response()->json($payload);
})->name('api.weather.moratalla');

