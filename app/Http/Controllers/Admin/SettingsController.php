<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $bandIban = '';
        $rawIban = \App\Models\SiteSetting::getSetting('band_iban', '');
        if ($rawIban) {
            try {
                $bandIban = \Illuminate\Support\Facades\Crypt::decryptString($rawIban);
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                $bandIban = '';
            }
        }

        $backupPassword = '';
        if (auth()->user() && auth()->user()->isSuperAdmin()) {
            $rawBackupPass = \App\Models\SiteSetting::getSetting('backup_password', '');
            if ($rawBackupPass) {
                try {
                    $backupPassword = \Illuminate\Support\Facades\Crypt::decryptString($rawBackupPass);
                } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                    $backupPassword = '';
                }
            } elseif ($section === 'acontecimientos') {
            $rules = [
                'celebration_days_before' => 'required|integer|min:0',
                'celebration_days_after' => 'required|integer|min:0',
                'celebration_cycle_time' => 'required|integer|min:1',
                'celebration_cycle_limit' => 'required|integer|min:0',
            ];
        } else {
                $backupPassword = '@Acemila2026'; // Default request
            }
        }

        $rawLogos = json_decode(\App\Models\SiteSetting::getSetting('site_logos', '[]'), true) ?: [];
        $logos = [];
        foreach ($rawLogos as $logo) {
            if (is_string($logo)) {
                $logos[] = ['path' => $logo, 'order' => 999];
            } else if (is_array($logo)) {
                $logos[] = $logo;
            }
        }
        usort($logos, function($a, $b) {
            return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
        });

        $settings = [
            'band_name' => \App\Models\SiteSetting::getSetting('band_name', 'Banda de Música de Moratalla'),
            'site_slogan' => \App\Models\SiteSetting::getSetting('site_slogan', 'Tu banda'),
            'band_email' => \App\Models\SiteSetting::getSetting('band_email', 'bandamusicademoratalla@gmail.com'),
            'session_timeout' => \App\Models\SiteSetting::getSetting('session_timeout', 120),
            'statutes' => \App\Models\SiteSetting::getSetting('statutes', ''),
            'band_history' => \App\Models\SiteSetting::getSetting('band_history', ''),
            'carousel_speed' => \App\Models\SiteSetting::getSetting('carousel_speed', 4),
            'news_speed' => \App\Models\SiteSetting::getSetting('news_speed', 4),
            'history_speed' => \App\Models\SiteSetting::getSetting('history_speed', 4),
            'wait_videos_finish' => \App\Models\SiteSetting::getSetting('wait_videos_finish', '1'),
            'celebration_days_before' => \App\Models\SiteSetting::getSetting('celebration_days_before', 5),
            'celebration_days_after' => \App\Models\SiteSetting::getSetting('celebration_days_after', 2),
            'celebration_cycle_time' => \App\Models\SiteSetting::getSetting('celebration_cycle_time', 5),
            'celebration_cycle_limit' => \App\Models\SiteSetting::getSetting('celebration_cycle_limit', 0),
            'band_iban' => $bandIban,
            'site_logos' => $logos,
            'parental_consent_template' => \App\Models\SiteSetting::getSetting('parental_consent_template', ''),
            'parental_consent_pdf' => \App\Models\SiteSetting::getSetting('parental_consent_pdf', ''),
            'allow_musician_registration' => \App\Models\SiteSetting::getSetting('allow_musician_registration', '0'),
            'allow_musician_instruments' => \App\Models\SiteSetting::getSetting('allow_musician_instruments', '0'),
            'mail_mailer' => \App\Models\SiteSetting::getSetting('mail_mailer', 'smtp'),
            'mail_host' => \App\Models\SiteSetting::getSetting('mail_host', 'smtp.ionos.es'),
            'mail_port' => \App\Models\SiteSetting::getSetting('mail_port', 587),
            'mail_encryption' => \App\Models\SiteSetting::getSetting('mail_encryption', 'tls'),
            'mail_username' => \App\Models\SiteSetting::getSetting('mail_username', ''),
            'mail_from_address' => \App\Models\SiteSetting::getSetting('mail_from_address', ''),
            'mail_from_name' => \App\Models\SiteSetting::getSetting('mail_from_name', ''),
        ];

        $smtpPassword = '';
        if (auth()->user() && auth()->user()->isSuperAdmin()) {
            $rawMailPass = \App\Models\SiteSetting::getSetting('mail_password', '');
            if ($rawMailPass) {
                try {
                    $smtpPassword = \Illuminate\Support\Facades\Crypt::decryptString($rawMailPass);
                } catch (\Exception $e) {
                    $smtpPassword = '';
                }
            }
        }
        
        $carouselMedia = \App\Models\CarouselMedia::orderBy('sort_order')->get();
        $bandHistoryImages = \App\Models\BandHistoryImage::orderBy('sort_order')->get();

        $dashboardCards = \App\Models\SiteSetting::getDashboardCards();
        foreach ($dashboardCards as $key => &$card) {
            $card['enabled'] = \App\Models\SiteSetting::isDashboardCardEnabled($key);
        }

        return view('admin.settings.index', compact('settings', 'carouselMedia', 'bandHistoryImages', 'backupPassword', 'smtpPassword', 'dashboardCards'));
    }

    public function updateDashboardCards(Request $request)
    {
        $cards = \App\Models\SiteSetting::getDashboardCards();
        $submittedCards = $request->input('cards', []);

        foreach (array_keys($cards) as $cardKey) {
            $isEnabled = isset($submittedCards[$cardKey]) && $submittedCards[$cardKey] == '1' ? '1' : '0';
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $cardKey],
                ['value' => $isEnabled, 'type' => 'boolean']
            );
        }

        return redirect()->route('admin.settings.index', ['tab' => 'tarjetas'])->with('success', 'Tarjetas del panel de control actualizadas correctamente.');
    }

    public function update(Request $request)
    {
        $section = $request->input('settings_section', 'all');

        if ($section === 'email') {
            $rules = [
                'mail_mailer' => 'nullable|string|max:50',
                'mail_host' => 'required|string|max:255',
                'mail_port' => 'required|integer|min:1|max:65535',
                'mail_encryption' => 'nullable|string|max:20',
                'mail_username' => 'required|string|max:255',
                'mail_password' => 'nullable|string|max:255',
                'mail_from_address' => 'nullable|string|max:255',
                'mail_from_name' => 'nullable|string|max:255',
            ];
            if (!auth()->user()->isSuperAdmin()) {
                abort(403, 'Solo el superusuario puede editar los parámetros SMTP.');
            }
        } elseif ($section === 'textos') {
            $rules = [

                'statutes' => 'nullable|string',
                'band_history' => 'nullable|string',
                'parental_consent_template' => 'nullable|string',
                'parental_consent_pdf' => 'nullable|file|mimes:pdf|max:10240',
                'remove_parental_consent_pdf' => 'nullable|boolean',
            ];
        } elseif ($section === 'apariencia') {
            $rules = [
                'carousel_speed' => 'required|integer|min:1',
                'news_speed' => 'nullable|integer|min:1',
                'history_speed' => 'nullable|integer|min:1',
                'wait_videos_finish' => 'nullable|in:0,1',
            ];
        } elseif ($section === 'acontecimientos') {
            $rules = [
                'celebration_days_before' => 'required|integer|min:0',
                'celebration_days_after' => 'required|integer|min:0',
                'celebration_cycle_time' => 'required|integer|min:1',
                'celebration_cycle_limit' => 'required|integer|min:0',
            ];
        } else {
            // General o por defecto
            $rules = [
                'band_name' => 'required|string|max:255',
                'site_slogan' => 'nullable|string|max:255',
                'band_email' => 'nullable|email|max:255',
                'session_timeout' => 'required|integer|min:1',
                'homepage_news_count' => 'nullable|integer|min:1',
                'allow_musician_registration' => 'nullable|boolean',
                'allow_musician_instruments' => 'nullable|boolean',
            ];

            if (auth()->user()->canViewIban()) {
                $rules['band_iban'] = ['nullable', 'string', 'max:50', new \App\Rules\ValidIban];
            }

            if (auth()->user()->isSuperAdmin()) {
                $rules['backup_password'] = ['nullable', 'string', 'max:255'];
            }
        }

        $validated = $request->validate($rules);

        // Checkbox allow_musician_registration & allow_musician_instruments handling (default to 0 if not present in request)
        if ($request->has('settings_section') && $request->input('settings_section') === 'general') {
            $allowReg = $request->has('allow_musician_registration') ? '1' : '0';
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'allow_musician_registration'],
                ['value' => $allowReg, 'type' => 'boolean']
            );

            $allowInst = $request->has('allow_musician_instruments') ? '1' : '0';
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'allow_musician_instruments'],
                ['value' => $allowInst, 'type' => 'boolean']
            );
        }

        foreach ($validated as $key => $value) {
            if ($key === 'allow_musician_registration' || $key === 'allow_musician_instruments' || $key === 'remove_parental_consent_pdf') {
                continue;
            }
            if ($key === 'band_iban') {
                
                $value = $value ? \Illuminate\Support\Facades\Crypt::encryptString($value) : '';
            
            }
            if ($key === 'backup_password' && auth()->user()->isSuperAdmin()) {
                $value = $value ? \Illuminate\Support\Facades\Crypt::encryptString($value) : '';
            }
            if ($key === 'mail_password') {
                if (!auth()->user()->isSuperAdmin()) {
                    continue;
                }
                // Si viene vacío en el request, no sobreescribir la existente a menos que explícitamente se limpie
                if ($value === null || $value === '') {
                    continue;
                }
                $value = \Illuminate\Support\Facades\Crypt::encryptString($value);
            }
            if ($key === 'parental_consent_pdf') {
                continue; // Handled below
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => is_numeric($value) ? 'integer' : 'text']
            );
        }

        if ($request->boolean('remove_parental_consent_pdf')) {
            $oldPath = \App\Models\SiteSetting::getSetting('parental_consent_pdf');
            if ($oldPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($oldPath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPath);
            }
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'parental_consent_pdf'],
                ['value' => null, 'type' => 'text']
            );
        }

        if ($request->hasFile('parental_consent_pdf')) {
            $oldPath = \App\Models\SiteSetting::getSetting('parental_consent_pdf');
            if ($oldPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($oldPath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('parental_consent_pdf')->store('settings', 'public');
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => 'parental_consent_pdf'],
                ['value' => $path, 'type' => 'text']
            );
        }

        $tab = $request->input('tab', $request->input('settings_section', 'general'));
        if ($tab === 'acontecimientos') {
            $tab = 'apariencia';
        }

        $message = 'Configuración actualizada correctamente.';
        if ($section === 'textos') {
            $textType = $request->input('text_type');
            if ($textType === 'statutes' || $request->has('statutes')) {
                $message = 'Estatutos guardados correctamente.';
            } elseif ($textType === 'band_history' || $request->has('band_history')) {
                $message = 'Historia de la Banda guardada correctamente.';
            } elseif ($textType === 'parental_consent' || $request->has('parental_consent_template') || $request->hasFile('parental_consent_pdf') || $request->has('remove_parental_consent_pdf')) {
                $message = 'Modelo de Justificante Parental guardado correctamente.';
            } elseif ($section === 'acontecimientos') {
            $rules = [
                'celebration_days_before' => 'required|integer|min:0',
                'celebration_days_after' => 'required|integer|min:0',
                'celebration_cycle_time' => 'required|integer|min:1',
                'celebration_cycle_limit' => 'required|integer|min:0',
            ];
        } else {
                $message = 'Textos guardados correctamente.';
            }
        }
        return redirect()->route('admin.settings.index', ['tab' => $tab])->with('success', $message);
    }

    public function storeCarouselMedia(Request $request)
    {
        $request->validate([
            'media' => 'required|array',
            'media.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:30720' // Max 30MB per file
        ]);

        if ($request->hasFile('media')) {
            $maxOrder = \App\Models\CarouselMedia::max('sort_order') ?? 0;
            
            foreach ($request->file('media') as $file) {
                $path = $file->store('carousel', 'public');
                $mime = $file->getMimeType();
                $type = str_starts_with($mime, 'video/') ? 'video' : 'image';
                $maxOrder++;
                \App\Models\CarouselMedia::create([
                    'file_path' => $path,
                    'type' => $type,
                    'sort_order' => $maxOrder
                ]);
            }
        }

        return redirect()->route('admin.settings.index', ['tab' => 'apariencia'])->with('success', 'Archivos añadidos al carrusel correctamente.');
    }

    public function updateCarouselMedia(Request $request, \App\Models\CarouselMedia $media)
    {
        $media->update($request->only('description'));
        return redirect()->route('admin.settings.index', ['tab' => 'apariencia'])->with('success', 'Descripción del carrusel actualizada.');
    }

    public function destroyCarouselMedia(\App\Models\CarouselMedia $media)
    {
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($media->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($media->file_path);
        }
        $media->delete();

        return redirect()->route('admin.settings.index', ['tab' => 'apariencia'])->with('success', 'Elemento del carrusel eliminado.');
    }

    public function storeLogo(Request $request)
    {
        $request->validate([
            'logos' => 'required|array',
            'logos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240'
        ]);

        $rawLogos = json_decode(\App\Models\SiteSetting::getSetting('site_logos', '[]'), true) ?: [];
        $currentLogos = [];
        $maxOrder = 0;
        foreach ($rawLogos as $logo) {
            if (is_string($logo)) {
                $currentLogos[] = ['path' => $logo, 'order' => 999];
            } else if (is_array($logo)) {
                $currentLogos[] = $logo;
                if (isset($logo['order']) && $logo['order'] > $maxOrder && $logo['order'] != 999) {
                    $maxOrder = $logo['order'];
                }
            }
        }

        if ($request->hasFile('logos')) {
            foreach ($request->file('logos') as $file) {
                $path = $file->store('logos', 'public');
                $maxOrder++;
                $currentLogos[] = ['path' => $path, 'order' => $maxOrder];
            }
        }

        \App\Models\SiteSetting::updateOrCreate(
            ['key' => 'site_logos'],
            ['value' => json_encode(array_values($currentLogos)), 'type' => 'text']
        );

        return redirect()->route('admin.settings.index', ['tab' => 'apariencia'])->with('success', 'Logos añadidos correctamente.');
    }

    public function destroyLogo(Request $request)
    {
        $path = $request->input('path');
        $rawLogos = json_decode(\App\Models\SiteSetting::getSetting('site_logos', '[]'), true) ?: [];
        $currentLogos = [];
        foreach ($rawLogos as $logo) {
            $logoPath = is_string($logo) ? $logo : ($logo['path'] ?? '');
            if ($logoPath !== $path) {
                $currentLogos[] = is_string($logo) ? ['path' => $logo, 'order' => 999] : $logo;
            }
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
        }

        \App\Models\SiteSetting::updateOrCreate(
            ['key' => 'site_logos'],
            ['value' => json_encode(array_values($currentLogos)), 'type' => 'text']
        );

        return redirect()->route('admin.settings.index', ['tab' => 'apariencia'])->with('success', 'Logo eliminado correctamente.');
    }

    public function updateLogoOrder(Request $request)
    {
        $path = $request->input('path');
        $order = $request->input('order');
        $rawLogos = json_decode(\App\Models\SiteSetting::getSetting('site_logos', '[]'), true) ?: [];
        $currentLogos = [];

        foreach ($rawLogos as $logo) {
            if (is_string($logo)) {
                $currentLogos[] = ['path' => $logo, 'order' => $logo === $path ? ($order ?: 999) : 999];
            } else if (is_array($logo)) {
                if (($logo['path'] ?? '') === $path) {
                    $logo['order'] = $order ?: 999;
                }
                $currentLogos[] = $logo;
            }
        }

        \App\Models\SiteSetting::updateOrCreate(
            ['key' => 'site_logos'],
            ['value' => json_encode(array_values($currentLogos)), 'type' => 'text']
        );

        return redirect()->route('admin.settings.index', ['tab' => 'apariencia'])->with('success', 'Orden del logo actualizado.');
    }

    public function downloadParentalConsent()
    {
        $template = \App\Models\SiteSetting::getSetting('parental_consent_template', '');
        $pdfPath = \App\Models\SiteSetting::getSetting('parental_consent_pdf', '');

        if (!empty($template)) {
            $userName = 'Modelo';
            
            $template = str_replace(
                [
                    '<nombre>', '&lt;nombre&gt;', '[nombre]', '[NOMBRE]',
                    '<evento>', '&lt;evento&gt;', '[evento]', '[EVENTO]',
                    '<fecha>', '&lt;fecha&gt;', '[fecha]', '[FECHA]'
                ],
                [
                    '________________________________________', '________________________________________', '________________________________________', '________________________________________',
                    '________________________________________________________________', '________________________________________________________________', '________________________________________________________________', '________________________________________________________________',
                    'Fecha: ____________________', 'Fecha: ____________________', 'Fecha: ____________________', 'Fecha: ____________________'
                ],
                $template
            );

            return view('shared.parental_consent_pdf', compact('template', 'userName'));
        } elseif (!empty($pdfPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($pdfPath)) {
            return response()->download(\Illuminate\Support\Facades\Storage::disk('public')->path($pdfPath), 'modelo_justificante_parental.pdf');
        }

        return redirect()->back()->with('error', 'No hay modelo de justificante configurado.');
    }

    public function generateBackup()
    {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $dbName = env('DB_DATABASE');
        $dbUser = env('DB_USERNAME');
        $dbPass = env('DB_PASSWORD');
        $dbHost = env('DB_HOST', '127.0.0.1');

        $backupFileName = 'backup_banda_' . date('Y_m_d_His') . '.zip';
        $backupPath = storage_path('app/' . $backupFileName);

        $zip = new \ZipArchive();
        if ($zip->open($backupPath, \ZipArchive::CREATE) !== true) {
            return back()->with('error', 'No se pudo crear el archivo ZIP.');
        }

        $rawBackupPass = \App\Models\SiteSetting::getSetting('backup_password', '');
        $backupPassword = '@Acemila2026';
        if ($rawBackupPass) {
            try {
                $backupPassword = \Illuminate\Support\Facades\Crypt::decryptString($rawBackupPass);
            } catch (\Exception $e) {}
        }
        
        if ($backupPassword) {
            $zip->setPassword($backupPassword);
        }

        // 1. Backup de base de datos
        $sqlFile = storage_path('app/temp_db_backup.sql');
        $mysqldumpPath = 'C:\\xampp_2023\\mysql\\bin\\mysqldump.exe';
        if (!file_exists($mysqldumpPath)) {
            $mysqldumpPath = 'mysqldump'; // Fallback a global
        }

        $passwordArg = $dbPass ? "-p\"{$dbPass}\"" : "";
        $command = "\"{$mysqldumpPath}\" -u \"{$dbUser}\" {$passwordArg} -h {$dbHost} {$dbName} > \"{$sqlFile}\"";
        
        exec($command, $output, $returnVar);

        if ($returnVar === 0 && file_exists($sqlFile)) {
            $zip->addFile($sqlFile, 'database_backup.sql');
            if ($backupPassword) $zip->setEncryptionName('database_backup.sql', \ZipArchive::EM_TRAD_PKWARE);
        } elseif ($section === 'acontecimientos') {
            $rules = [
                'celebration_days_before' => 'required|integer|min:0',
                'celebration_days_after' => 'required|integer|min:0',
                'celebration_cycle_time' => 'required|integer|min:1',
                'celebration_cycle_limit' => 'required|integer|min:0',
            ];
        } else {
            $zip->addFromString('db_backup_error.txt', "No se pudo generar la copia de la base de datos. Asegǧrate de que mysqldump estǸ disponible.\nComando intentado: " . $command);
            if ($backupPassword) $zip->setEncryptionName('db_backup_error.txt', \ZipArchive::EM_TRAD_PKWARE);
        }

        // 2. Backup de archivos relevantes (partituras, logos, etc en public storage)
        $publicStorage = storage_path('app/public');
        if (is_dir($publicStorage)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($publicStorage),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = 'archivos_publicos/' . substr($filePath, strlen($publicStorage) + 1);
                    $zip->addFile($filePath, $relativePath);
                    if ($backupPassword) $zip->setEncryptionName($relativePath, \ZipArchive::EM_TRAD_PKWARE);
                }
            }
        }
        
        // 3. Incluir archivo .env
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $zip->addFile($envPath, 'config_env.txt');
            if ($backupPassword) $zip->setEncryptionName('config_env.txt', \ZipArchive::EM_TRAD_PKWARE);
        }

        $zip->close();

        if (file_exists($sqlFile)) {
            @unlink($sqlFile);
        }

        $response = response()->download($backupPath)->deleteFileAfterSend(true);
        $response->headers->setCookie(cookie('backup_downloaded', '1', 1, null, null, false, false));
        return $response;
    }

    public function testEmail(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Acceso restringido al superusuario.');
        }

        $request->validate([
            'test_email' => 'required|email',
        ]);

        $testEmail = $request->input('test_email');
        $bandName = \App\Models\SiteSetting::getSetting('band_name', 'Banda de Música de Moratalla');

        $mailHost = \App\Models\SiteSetting::getSetting('mail_host', 'smtp.ionos.es');
        $mailPort = (int) \App\Models\SiteSetting::getSetting('mail_port', 587);
        $mailEnc = \App\Models\SiteSetting::getSetting('mail_encryption', 'tls');
        $mailUser = \App\Models\SiteSetting::getSetting('mail_username', '');
        $mailFromAddress = \App\Models\SiteSetting::getSetting('mail_from_address', $mailUser);
        $mailFromName = \App\Models\SiteSetting::getSetting('mail_from_name', $bandName);

        $rawMailPass = \App\Models\SiteSetting::getSetting('mail_password', '');
        $mailPass = '';
        if ($rawMailPass) {
            try {
                $mailPass = \Illuminate\Support\Facades\Crypt::decryptString($rawMailPass);
            } catch (\Exception $e) {
                $mailPass = '';
            }
        }

        if (empty($mailHost) || empty($mailUser)) {
            return redirect()->route('admin.settings.index', ['tab' => 'email'])
                ->with('error', 'Debes configurar y guardar los campos de Servidor SMTP y Usuario (correo electrónico) antes de enviar un correo de prueba.');
        }

        // Reconfigurar dinámicamente y purgar la instancia del transportador SMTP en tiempo de ejecución
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            'mail.mailers.smtp.host' => $mailHost,
            'mail.mailers.smtp.port' => $mailPort,
            'mail.mailers.smtp.encryption' => ($mailEnc === 'none' || empty($mailEnc)) ? null : $mailEnc,
            'mail.mailers.smtp.username' => $mailUser,
            'mail.mailers.smtp.password' => $mailPass,
            'mail.from.address' => $mailFromAddress ?: $mailUser,
            'mail.from.name' => $mailFromName ?: $bandName,
        ]);

        \Illuminate\Support\Facades\Mail::purge('smtp');

        try {
            \Illuminate\Support\Facades\Mail::mailer('smtp')->raw("¡Hola!\n\nEste es un correo de prueba enviado desde la aplicación de la {$bandName}.\n\nSi estás recibiendo este mensaje, significa que los parámetros SMTP (servidor, puerto, credenciales cifradas y seguridad TLS/SSL) están correctamente configurados y funcionando a la perfección.\n\nFecha y hora: " . now()->format('d/m/Y H:i:s'), function ($message) use ($testEmail, $bandName, $mailFromAddress, $mailUser, $mailFromName) {
                $fromEmail = $mailFromAddress ?: $mailUser;
                $fromName = $mailFromName ?: $bandName;
                if ($fromEmail) {
                    $message->from($fromEmail, $fromName);
                }
                $message->to($testEmail)
                        ->subject("Prueba de correo SMTP - {$bandName}");
            });

            return redirect()->route('admin.settings.index', ['tab' => 'email'])->with('success', "Correo de prueba enviado con éxito a {$testEmail}. Revisa tu bandeja de entrada o spam.");
        } catch (\Exception $e) {
            return redirect()->route('admin.settings.index', ['tab' => 'email'])->with('error', "Error al enviar el correo de prueba: " . $e->getMessage());
        }
    }
}
