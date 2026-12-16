<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold leading-tight tracking-tight text-white">Administración y Configuración</h2>
    </x-slot>

    <div x-data="{ tab: '{{ request('tab', 'general') }}' }" class="mt-8 flex flex-col md:flex-row gap-6">
        <!-- Sidebar Tabs -->
        <div class="w-full md:w-64 flex-shrink-0">
            <nav class="flex flex-col space-y-1">
                <button @click="tab = 'general'" :class="{ 'bg-gray-800 text-white': tab === 'general', 'text-gray-400 hover:bg-gray-800 hover:text-white': tab !== 'general' }" class="px-4 py-3 rounded-md font-medium text-left transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Ajustes Generales
                </button>
                <button @click="tab = 'tarjetas'" :class="{ 'bg-gray-800 text-white': tab === 'tarjetas', 'text-gray-400 hover:bg-gray-800 hover:text-white': tab !== 'tarjetas' }" class="px-4 py-3 rounded-md font-medium text-left transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Tarjetas del Panel
                </button>
                <button @click="tab = 'textos'" :class="{ 'bg-gray-800 text-white': tab === 'textos', 'text-gray-400 hover:bg-gray-800 hover:text-white': tab !== 'textos' }" class="px-4 py-3 rounded-md font-medium text-left transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Textos y Documentos
                </button>
                <button @click="tab = 'apariencia'" :class="{ 'bg-gray-800 text-white': tab === 'apariencia', 'text-gray-400 hover:bg-gray-800 hover:text-white': tab !== 'apariencia' }" class="px-4 py-3 rounded-md font-medium text-left transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Apariencia y Multimedia
                </button>
                <button @click="tab = 'backup'" :class="{ 'bg-gray-800 text-white': tab === 'backup', 'text-gray-400 hover:bg-gray-800 hover:text-white': tab !== 'backup' }" class="px-4 py-3 rounded-md font-medium text-left transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Copia de Seguridad
                </button>
                @if(auth()->user()->isSuperAdmin())
                <button @click="tab = 'email'" :class="{ 'bg-gray-800 text-white': tab === 'email', 'text-gray-400 hover:bg-gray-800 hover:text-white': tab !== 'email' }" class="px-4 py-3 rounded-md font-medium text-left transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Correo y SMTP
                </button>
                @endif
            </nav>
        </div>

        <!-- Content Area -->
        <div class="flex-1 max-w-4xl pb-12">
            
            <!-- GENERAL SETTINGS -->
            <div x-show="tab === 'general'" x-cloak>
                <h3 class="text-2xl font-semibold text-white mb-6">Ajustes Generales</h3>
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl">
                    @csrf
                    <div class="px-4 py-6 sm:p-8">
                        <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                            <div class="sm:col-span-6">
                                <label for="band_name" class="block text-sm font-medium leading-6 text-white">Nombre de la Banda</label>
                                <p class="text-sm text-gray-400 mb-2">Este nombre se mostrará en la página principal y en el panel.</p>
                                <input type="text" name="band_name" id="band_name" value="{{ old('band_name', $settings['band_name']) }}" required class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">
                            </div>
                            <div class="sm:col-span-6">
                                <label for="site_slogan" class="block text-sm font-medium leading-6 text-white">Eslogan</label>
                                <p class="text-sm text-gray-400 mb-2">Frase corta que aparecerá en la web principal debajo del nombre.</p>
                                <input type="text" name="site_slogan" id="site_slogan" value="{{ old('site_slogan', $settings['site_slogan'] ?? '') }}" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">
                            </div>
                            <div class="sm:col-span-6">
                                <label for="band_email" class="block text-sm font-medium leading-6 text-amber-500">Email Oficial de la Banda</label>
                                <p class="text-sm text-gray-400 mb-2">Correo de contacto oficial de la banda, utilizado para avisos y reclamaciones del ejercicio de derechos RGPD / Protección de Datos.</p>
                                <input type="email" name="band_email" id="band_email" value="{{ old('band_email', $settings['band_email'] ?? '') }}" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6" placeholder="bandamusicademoratalla@gmail.com">
                            </div>
                            <div class="sm:col-span-3">
                                <label for="session_timeout" class="block text-sm font-medium leading-6 text-white">Tiempo de sesión (Minutos)</label>
                                <p class="text-sm text-gray-400 mb-2">Tiempo de inactividad antes de cerrar sesión automáticamente.</p>
                                <input type="number" name="session_timeout" id="session_timeout" value="{{ old('session_timeout', $settings['session_timeout']) }}" required min="1" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">
                            </div>
                            <div class="sm:col-span-3">
                                <label for="homepage_news_count" class="block text-sm font-medium leading-6 text-white">Noticias en Portada</label>
                                <p class="text-sm text-gray-400 mb-2">Cantidad de noticias visibles en la portada (recomendado múltiplos de 3: 3, 6, 9...).</p>
                                <input type="number" name="homepage_news_count" id="homepage_news_count" value="{{ old('homepage_news_count', $settings['homepage_news_count'] ?? 6) }}" required min="3" step="3" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">
                            </div>
                            @if(auth()->user()->canViewIban())
                            <div class="sm:col-span-6">
                                <label for="band_iban" class="block text-sm font-medium leading-6 text-amber-500">Cuenta Bancaria de la Banda (IBAN)</label>
                                <p class="text-sm text-gray-400 mb-2">Se guardará de forma encriptada en la base de datos y solo será visible para el tesorero.</p>
                                <input type="text" name="band_iban" id="band_iban" value="{{ old('band_iban', $settings['band_iban']) }}" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-amber-500/50 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6" placeholder="ES00 0000 0000 0000 0000 0000">
                            </div>
                            @endif
                            @if(auth()->user()->isSuperAdmin())
                            <div class="sm:col-span-6 mt-4">
                                <label for="backup_password" class="block text-sm font-medium leading-6 text-amber-500">Contrase&ntilde;a del Archivo Backup (ZIP)</label>
                                <p class="text-sm text-gray-400 mb-2">Se guardar&aacute; encriptada y s&oacute;lo el superusuario puede gestionarla. El ZIP generado requerir&aacute; esta clave para abrirse.</p>
                                <input type="text" name="backup_password" id="backup_password" value="{{ old('backup_password', $backupPassword) }}" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-amber-500/50 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6" placeholder="@Acemila2026">
                            </div>
                            @endif

                            <!-- Alta Online de Músicos -->
                            <div class="sm:col-span-6 mt-2 pt-6 border-t border-gray-800">
                                <div class="flex items-center justify-between p-4 rounded-xl bg-gray-950/60 border border-gray-800 hover:border-amber-500/40 transition-colors">
                                    <div class="pr-4">
                                        <div class="flex items-center gap-2">
                                            <span class="text-base font-semibold text-white">Permitir Alta Online de Músicos</span>
                                            <span class="inline-flex items-center rounded-md bg-amber-400/10 px-2 py-0.5 text-xs font-medium text-amber-400 ring-1 ring-inset ring-amber-400/30">Acceso Músicos</span>
                                        </div>
                                        <p class="text-sm text-gray-400 mt-1">
                                            Cuando está activado, si un músico intenta acceder con un correo no registrado tras resolver el captcha, se le abrirá el formulario de solicitud de alta. Las solicitudes quedarán en estado <strong>inactivo (pendiente de validación)</strong> hasta que un administrador las apruebe.
                                        </p>
                                    </div>
                                    <div class="relative inline-flex items-center shrink-0">
                                        <input type="checkbox" name="allow_musician_registration" id="allow_musician_registration" value="1" {{ old('allow_musician_registration', $settings['allow_musician_registration'] ?? '0') == '1' ? 'checked' : '' }} class="sr-only peer">
                                        <label for="allow_musician_registration" class="w-11 h-6 bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600 border border-gray-700 cursor-pointer"></label>
                                    </div>
                                </div>
                            </div>

                            <!-- Alta de Instrumentos por Músicos -->
                            <div class="sm:col-span-6 mt-2">
                                <div class="flex items-center justify-between p-4 rounded-xl bg-gray-950/60 border border-gray-800 hover:border-amber-500/40 transition-colors">
                                    <div class="pr-4">
                                        <div class="flex items-center gap-2">
                                            <span class="text-base font-semibold text-white">Permitir Registro de Instrumentos por Músicos</span>
                                            <span class="inline-flex items-center rounded-md bg-cyan-400/10 px-2 py-0.5 text-xs font-medium text-cyan-400 ring-1 ring-inset ring-cyan-400/30">Inventario</span>
                                        </div>
                                        <p class="text-sm text-gray-400 mt-1">
                                            Permite a los músicos registrar directamente sus instrumentos (marca, modelo, nº serie, año de compra y factura opcional) desde su panel. Los instrumentos quedarán <strong>pendientes de validación</strong> por la administración para el control de inventario.
                                        </p>
                                    </div>
                                    <div class="relative inline-flex items-center shrink-0">
                                        <input type="checkbox" name="allow_musician_instruments" id="allow_musician_instruments" value="1" {{ old('allow_musician_instruments', $settings['allow_musician_instruments'] ?? '0') == '1' ? 'checked' : '' }} class="sr-only peer">
                                        <label for="allow_musician_instruments" class="w-11 h-6 bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600 border border-gray-700 cursor-pointer"></label>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="settings_section" value="general">
                            <input type="hidden" name="carousel_speed" value="{{ old('carousel_speed', $settings['carousel_speed'] ?? 4) }}">
                        </div>
                    </div>
                    <div class="flex items-center justify-end px-4 py-4 sm:px-8 border-t border-gray-800">
                        <button type="submit" class="rounded-md bg-amber-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600">
                            Guardar Ajustes Generales
                        </button>
                    </div>
                </form>
            </div>

            <!-- TARJETAS DEL PANEL DE CONTROL -->
            <div x-show="tab === 'tarjetas'" x-cloak>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-2xl font-semibold text-white">Tarjetas del Panel de Control</h3>
                        <p class="text-sm text-gray-400 mt-1">Activa o desactiva las tarjetas de acceso rápido y estadísticas que se muestran en el Panel de Control principal.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="document.querySelectorAll('#dashboard-cards-form input[type=checkbox]').forEach(el => el.checked = true)" class="rounded-md bg-gray-800 hover:bg-gray-700 px-3.5 py-2 text-xs font-semibold text-gray-200 transition-colors border border-gray-700 cursor-pointer shadow-sm active:scale-95">
                            Activar todas
                        </button>
                        <button type="button" onclick="document.querySelectorAll('#dashboard-cards-form input[type=checkbox]').forEach(el => el.checked = false)" class="rounded-md bg-gray-800 hover:bg-gray-700 px-3.5 py-2 text-xs font-semibold text-gray-200 transition-colors border border-gray-700 cursor-pointer shadow-sm active:scale-95">
                            Desactivar todas
                        </button>
                    </div>
                </div>

                <form id="dashboard-cards-form" action="{{ route('admin.settings.dashboard-cards.update') }}" method="POST" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl">
                    @csrf
                    <div class="p-6 divide-y divide-gray-800/80">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pb-6">
                            @foreach($dashboardCards as $cardKey => $card)
                                <label for="card_{{ $cardKey }}" class="flex items-start justify-between p-4 rounded-xl bg-gray-950/60 border border-gray-800/80 hover:border-gray-700 transition-colors cursor-pointer group">
                                    <div class="flex items-start gap-3.5 pr-4">
                                        <div class="p-2.5 rounded-lg bg-gray-800/80 group-hover:scale-105 transition-transform text-amber-500 shrink-0 mt-0.5">
                                            @if($card['icon'] === 'users')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                                            @elseif($card['icon'] === 'sheet_music')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19.5V15m0 0l-3 3m3-3l3 3M15 19.5V15m0 0l-3 3m3-3l3 3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                            @elseif($card['icon'] === 'instruments')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19.5v-15m0 0l-3 3m3-3l3 3m6 10.5v-15m0 0l-3 3m3-3l3 3" /></svg>
                                            @elseif($card['icon'] === 'inventory')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                                            @elseif($card['icon'] === 'boards')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" /></svg>
                                            @elseif($card['icon'] === 'events')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                            @elseif($card['icon'] === 'news')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" /></svg>
                                            @elseif($card['icon'] === 'media')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                            @elseif($card['icon'] === 'brands')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.412 15.655L9.75 21.75l3.745-4.012M9.257 13.5H3.75l2.659-2.849m2.048-2.194L14.25 2.25 12 8.25h6.75l-2.51 2.69m-5.328 1.48l3.187 3.414" /></svg>
                                            @elseif($card['icon'] === 'accounting')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>
                                            @elseif($card['icon'] === 'settings')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /></svg>
                                            @elseif($card['icon'] === 'analytics')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" /></svg>
                                            @elseif($card['icon'] === 'logs')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9zm3.75 11.625a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                                            @else
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-white group-hover:text-amber-400 transition-colors">{{ $card['title'] }}</div>
                                            <div class="text-xs text-gray-400 mt-0.5 leading-relaxed">{{ $card['description'] }}</div>
                                        </div>
                                    </div>
                                    
                                    <!-- Toggle Switch -->
                                    <div class="relative inline-flex items-center shrink-0 pt-1">
                                        <input type="checkbox" name="cards[{{ $cardKey }}]" id="card_{{ $cardKey }}" value="1" {{ $card['enabled'] ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[6px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600 border border-gray-700"></div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex items-center justify-between px-4 py-4 sm:px-8 border-t border-gray-800 bg-gray-900/50 rounded-b-xl">
                        <span class="text-xs text-gray-400">Los cambios se aplicarán inmediatamente en la pantalla principal del panel.</span>
                        <button type="submit" class="rounded-md bg-amber-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600 transition-colors">
                            Guardar Tarjetas
                        </button>
                    </div>
                </form>
            </div>

            <!-- TEXTOS Y DOCUMENTOS -->
            <div x-show="tab === 'textos'" x-cloak>
                <div class="mb-6">
                    <h3 class="text-2xl font-semibold text-white">Textos y Documentos</h3>
                    <p class="text-sm text-gray-400 mt-1">Gestiona los textos institucionales y modelos de documentos descargables. Cada sección cuenta con su propio botón de guardado independiente.</p>
                </div>

                <!-- 1. ESTATUTOS -->
                <form action="{{ route('admin.settings.update') }}" method="POST" onsubmit="if(window.CKEDITOR && CKEDITOR.instances.statutes) CKEDITOR.instances.statutes.updateElement();" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl mb-8">
                    @csrf
                    <input type="hidden" name="settings_section" value="textos">
                    <input type="hidden" name="text_type" value="statutes">
                    
                    <div class="px-4 py-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-xl font-bold text-white">Estatutos de la Banda</h4>
                                    <span class="inline-flex items-center rounded-md bg-amber-400/10 px-2 py-0.5 text-xs font-medium text-amber-400 ring-1 ring-inset ring-amber-400/30">Público y Descargable</span>
                                </div>
                                <p class="text-sm text-gray-400 mt-1">Texto oficial de los estatutos. Los usuarios podrán leerlos en la web y descargarlos en PDF maquetado.</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('estatutos') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-200 border border-gray-700 transition-colors">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    Ver en Web
                                </a>
                                <a href="{{ route('estatutos.pdf') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-200 border border-gray-700 transition-colors">
                                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Ver PDF
                                </a>
                            </div>
                        </div>

                        <div class="mt-4 text-black">
                            <textarea id="statutes" name="statutes" rows="12">{{ old('statutes', $settings['statutes'] ?? '') }}</textarea>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between px-4 py-4 sm:px-8 border-t border-gray-800 bg-gray-900/60 rounded-b-xl">
                        <span class="text-xs text-gray-400">Guarda únicamente los cambios realizados en los Estatutos.</span>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-amber-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Guardar Estatutos
                        </button>
                    </div>
                </form>

                <!-- 2. HISTORIA DE LA BANDA -->
                <form action="{{ route('admin.settings.update') }}" method="POST" onsubmit="if(window.CKEDITOR && CKEDITOR.instances.band_history) CKEDITOR.instances.band_history.updateElement();" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl mb-8">
                    @csrf
                    <input type="hidden" name="settings_section" value="textos">
                    <input type="hidden" name="text_type" value="band_history">
                    
                    <div class="px-4 py-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-xl font-bold text-white">Historia de la Banda</h4>
                                    <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-0.5 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/30">Portada y Sección Historia</span>
                                </div>
                                <p class="text-sm text-gray-400 mt-1">Descripción y trayectoria histórica de la banda de música que se mostrará en la página principal.</p>
                            </div>
                        </div>

                        <div class="mt-4 text-black">
                            <textarea id="band_history" name="band_history" rows="12">{{ old('band_history', $settings['band_history'] ?? '') }}</textarea>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between px-4 py-4 sm:px-8 border-t border-gray-800 bg-gray-900/60 rounded-b-xl">
                        <span class="text-xs text-gray-400">Guarda únicamente los cambios realizados en la Historia de la Banda.</span>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-amber-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Guardar Historia
                        </button>
                    </div>
                </form>

                <!-- 3. MODELO DE JUSTIFICANTE PARENTAL -->
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" onsubmit="if(window.CKEDITOR && CKEDITOR.instances.parental_consent_template) CKEDITOR.instances.parental_consent_template.updateElement();" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl">
                    @csrf
                    <input type="hidden" name="settings_section" value="textos">
                    <input type="hidden" name="text_type" value="parental_consent">
                    
                    <div class="px-4 py-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-xl font-bold text-white">Modelo de Justificante Parental</h4>
                                    <span class="inline-flex items-center rounded-md bg-purple-400/10 px-2 py-0.5 text-xs font-medium text-purple-400 ring-1 ring-inset ring-purple-400/30">Músicos Menores</span>
                                </div>
                                <p class="text-sm text-gray-400 mt-1">Los músicos menores de edad podrán descargar este documento para autorizaciones de eventos. Puedes redactarlo con texto enriquecido o adjuntar un PDF.</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('admin.settings.parental-consent.download') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-200 border border-gray-700 transition-colors">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Descargar / Imprimir Prueba
                                </a>
                            </div>
                        </div>

                        <!-- Subida de PDF -->
                        <div class="p-4 rounded-xl bg-gray-950/60 border border-gray-800 mb-6">
                            <label for="parental_consent_pdf" class="block text-sm font-semibold text-white">Archivo PDF del Justificante (Opcional)</label>
                            <p class="text-xs text-gray-400 mt-0.5 mb-3">Si subes un PDF y el editor de texto inferior está vacío, los músicos descargarán este archivo directamente.</p>
                            
                            <input type="file" name="parental_consent_pdf" id="parental_consent_pdf" accept="application/pdf" class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-800 file:text-amber-500 hover:file:bg-gray-700 cursor-pointer">
                            
                            @if(isset($settings['parental_consent_pdf']) && $settings['parental_consent_pdf'])
                                <div class="mt-3 flex items-center justify-between p-3 rounded-lg bg-gray-900 border border-gray-800">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <span class="text-xs text-green-400 font-medium">Hay un archivo PDF guardado actualmente</span>
                                        <a href="{{ asset('storage/' . $settings['parental_consent_pdf']) }}" target="_blank" class="text-xs text-amber-500 hover:underline ml-2">Ver PDF actual</a>
                                    </div>
                                    <label class="inline-flex items-center gap-2 text-xs text-red-400 hover:text-red-300 cursor-pointer">
                                        <input type="checkbox" name="remove_parental_consent_pdf" value="1" class="rounded border-gray-700 bg-gray-800 text-red-600 focus:ring-red-500">
                                        Eliminar PDF actual
                                    </label>
                                </div>
                            @endif
                        </div>

                        <!-- Editor de texto enriquecido -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="parental_consent_template" class="block text-sm font-semibold text-white">Editor de Texto Enriquecido (Prioridad sobre PDF)</label>
                                <span class="text-xs text-amber-400/90 font-mono">Variables: &lt;nombre&gt;, &lt;evento&gt;, &lt;fecha&gt;</span>
                            </div>
                            <p class="text-xs text-gray-400 mb-3">Si redactas contenido en este editor, se generará dinámicamente un PDF con los datos del menor y del evento.</p>
                            <div class="text-black">
                                <textarea id="parental_consent_template" name="parental_consent_template" rows="12">{{ old('parental_consent_template', $settings['parental_consent_template'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between px-4 py-4 sm:px-8 border-t border-gray-800 bg-gray-900/60 rounded-b-xl">
                        <span class="text-xs text-gray-400">Guarda únicamente los cambios del Modelo de Justificante Parental.</span>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-amber-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Guardar Justificante Parental
                        </button>
                    </div>
                </form>
            </div>

            <!-- APARIENCIA -->
            <div x-show="tab === 'apariencia'" x-cloak>
                <h3 class="text-2xl font-semibold text-white mb-6">Apariencia y Multimedia</h3>
                
                <!-- Configuración de Tiempos de Rotación Multimedia -->
                <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl mb-8">
                    @csrf
                    <input type="hidden" name="settings_section" value="apariencia">
                    <input type="hidden" name="band_name" value="{{ $settings['band_name'] }}">
                    <input type="hidden" name="session_timeout" value="{{ $settings['session_timeout'] }}">
                    
                    <div class="px-4 py-6 sm:p-8 space-y-6">
                        <div>
                            <h4 class="text-xl font-bold text-white mb-1">Tiempos de Transición y Rotación Multimedia</h4>
                            <p class="text-sm text-gray-400">Configura los segundos de transición entre imágenes para cada sección y el comportamiento de los vídeos.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                            <!-- Carrusel Principal -->
                            <div class="bg-gray-800/60 p-4 rounded-xl border border-gray-700/60">
                                <label for="carousel_speed" class="block text-sm font-semibold text-white mb-1">Carrusel Superior</label>
                                <p class="text-xs text-gray-400 mb-3">Segundos por diapositiva en la cabecera principal.</p>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="carousel_speed" id="carousel_speed" value="{{ old('carousel_speed', $settings['carousel_speed'] ?? 4) }}" required min="1" class="block w-full rounded-md border-0 bg-gray-900 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm text-center font-bold">
                                    <span class="text-xs text-gray-400 font-medium">seg.</span>
                                </div>
                            </div>

                            <!-- Noticias -->
                            <div class="bg-gray-800/60 p-4 rounded-xl border border-gray-700/60">
                                <label for="news_speed" class="block text-sm font-semibold text-white mb-1">Noticias y Eventos</label>
                                <p class="text-xs text-gray-400 mb-3">Segundos de rotación de fotos en tarjetas y modal.</p>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="news_speed" id="news_speed" value="{{ old('news_speed', $settings['news_speed'] ?? 4) }}" required min="1" class="block w-full rounded-md border-0 bg-gray-900 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm text-center font-bold">
                                    <span class="text-xs text-gray-400 font-medium">seg.</span>
                                </div>
                            </div>

                            <!-- Historia -->
                            <div class="bg-gray-800/60 p-4 rounded-xl border border-gray-700/60">
                                <label for="history_speed" class="block text-sm font-semibold text-white mb-1">Historia de la Banda</label>
                                <p class="text-xs text-gray-400 mb-3">Segundos por fotografía en la sección de Historia.</p>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="history_speed" id="history_speed" value="{{ old('history_speed', $settings['history_speed'] ?? 4) }}" required min="1" class="block w-full rounded-md border-0 bg-gray-900 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm text-center font-bold">
                                    <span class="text-xs text-gray-400 font-medium">seg.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Comportamiento de Vídeos -->
                        <div class="pt-4 border-t border-gray-800">
                            <label class="block text-sm font-semibold text-white mb-2">Comportamiento de los Vídeos en la Rotación</label>
                            <p class="text-xs text-gray-400 mb-4">Indica si los vídeos deben respetar el tiempo de rotación estándar o deben finalizar completamente antes de avanzar.</p>
                            
                            <div class="space-y-3">
                                <label class="flex items-start gap-3 p-3.5 rounded-xl border border-gray-700/60 bg-gray-800/40 hover:bg-gray-800 cursor-pointer transition-colors">
                                    <input type="radio" name="wait_videos_finish" value="1" {{ old('wait_videos_finish', $settings['wait_videos_finish'] ?? '1') == '1' ? 'checked' : '' }} class="mt-1 h-4 w-4 border-gray-700 text-amber-600 focus:ring-amber-500 bg-gray-900">
                                    <div class="text-sm">
                                        <span class="font-medium text-white block">Esperar a que acabe el vídeo antes de rotar (Recomendado)</span>
                                        <span class="text-gray-400 text-xs">Las fotos rotarán al tiempo indicado, pero si aparece un vídeo se reproducirá entero hasta su fin para pasar a la siguiente diapositiva.</span>
                                    </div>
                                </label>

                                <label class="flex items-start gap-3 p-3.5 rounded-xl border border-gray-700/60 bg-gray-800/40 hover:bg-gray-800 cursor-pointer transition-colors">
                                    <input type="radio" name="wait_videos_finish" value="0" {{ old('wait_videos_finish', $settings['wait_videos_finish'] ?? '1') == '0' ? 'checked' : '' }} class="mt-1 h-4 w-4 border-gray-700 text-amber-600 focus:ring-amber-500 bg-gray-900">
                                    <div class="text-sm">
                                        <span class="font-medium text-white block">Sujetos siempre al tiempo fijo de rotación</span>
                                        <span class="text-gray-400 text-xs">Tanto fotos como vídeos avanzarán estrictamente según los segundos programados, sin esperar a que el vídeo termine.</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end px-4 py-4 sm:px-8 border-t border-gray-800">
                        <button type="submit" class="rounded-md bg-amber-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600">
                            Guardar Tiempos y Ajustes Multimedia
                        </button>
                    </div>
                </form>

                <!-- Temporizadores de Acontecimientos y Celebraciones -->
                <form id="acontecimientos-temporizadores" action="{{ route('admin.settings.update') }}" method="POST" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl mb-8">
                    @csrf
                    <input type="hidden" name="settings_section" value="acontecimientos">
                    <input type="hidden" name="tab" value="apariencia">

                    <div class="px-4 py-6 sm:p-8 space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-xl font-bold text-white mb-1">Temporizadores de Acontecimientos y Celebraciones</h4>
                                <p class="text-sm text-gray-400">Ajusta los días de margen por defecto y los tiempos de rotación en portada para los acontecimientos.</p>
                            </div>
                            <a href="{{ route('admin.celebrations.index') }}" class="text-xs font-semibold text-amber-400 hover:text-amber-300 underline">
                                Ir a Acontecimientos &rarr;
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                            <div class="bg-gray-800/60 p-4 rounded-xl border border-gray-700/60">
                                <label for="celebration_days_before" class="block text-sm font-semibold text-white mb-1">Días antes para Acontecimientos Recurrentes</label>
                                <p class="text-xs text-gray-400 mb-3">Antelación por defecto antes de la fecha del evento.</p>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="celebration_days_before" id="celebration_days_before" value="{{ old('celebration_days_before', $settings['celebration_days_before'] ?? 5) }}" required min="0" class="block w-full rounded-md border-0 bg-gray-900 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm text-center font-bold">
                                    <span class="text-xs text-gray-400 font-medium">días</span>
                                </div>
                            </div>

                            <div class="bg-gray-800/60 p-4 rounded-xl border border-gray-700/60">
                                <label for="celebration_days_after" class="block text-sm font-semibold text-white mb-1">Días después para Acontecimientos Recurrentes</label>
                                <p class="text-xs text-gray-400 mb-3">Margen posterior por defecto tras la fecha del evento.</p>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="celebration_days_after" id="celebration_days_after" value="{{ old('celebration_days_after', $settings['celebration_days_after'] ?? 2) }}" required min="0" class="block w-full rounded-md border-0 bg-gray-900 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm text-center font-bold">
                                    <span class="text-xs text-gray-400 font-medium">días</span>
                                </div>
                            </div>

                            <div class="bg-gray-800/60 p-4 rounded-xl border border-gray-700/60">
                                <label for="celebration_cycle_time" class="block text-sm font-semibold text-white mb-1">Tiempo entre Acontecimientos (Segundos)</label>
                                <p class="text-xs text-gray-400 mb-3">Duración estándar en pantalla si el evento no define un tiempo propio.</p>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="celebration_cycle_time" id="celebration_cycle_time" value="{{ old('celebration_cycle_time', $settings['celebration_cycle_time'] ?? 5) }}" required min="1" class="block w-full rounded-md border-0 bg-gray-900 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm text-center font-bold">
                                    <span class="text-xs text-gray-400 font-medium">seg.</span>
                                </div>
                            </div>

                            <div class="bg-gray-800/60 p-4 rounded-xl border border-gray-700/60">
                                <label for="celebration_cycle_limit" class="block text-sm font-semibold text-white mb-1">Límite de repeticiones por visita</label>
                                <p class="text-xs text-gray-400 mb-3">Número máximo de ciclos completos por sesión (0 = ilimitado).</p>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="celebration_cycle_limit" id="celebration_cycle_limit" value="{{ old('celebration_cycle_limit', $settings['celebration_cycle_limit'] ?? 0) }}" required min="0" class="block w-full rounded-md border-0 bg-gray-900 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm text-center font-bold">
                                    <span class="text-xs text-gray-400 font-medium">ciclos</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end px-4 py-4 sm:px-8 border-t border-gray-800">
                        <button type="submit" class="rounded-md bg-amber-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600">
                            Guardar Temporizadores de Acontecimientos
                        </button>
                    </div>
                </form>

                <!-- Logos -->
                <div class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl mb-8">
                    <div class="px-4 py-6 sm:p-8">
                        <h4 class="text-xl font-bold text-white mb-2">Logos de la Banda</h4>
                        <p class="text-sm text-gray-400 mb-6">Logos para la web pública, panel y login. Si subes más de uno, rotarán automáticamente.</p>
                        
                        <form action="{{ route('admin.settings.logos.store') }}" method="POST" enctype="multipart/form-data" class="mb-6 border-b border-gray-800 pb-6">
                            @csrf
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                <input type="file" name="logos[]" id="logos" multiple accept="image/*" required class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-800 file:text-amber-500 hover:file:bg-gray-700">
                                <button type="submit" class="rounded-md bg-gray-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-600 flex-shrink-0">Subir Logos</button>
                            </div>
                        </form>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            @forelse($settings['site_logos'] ?? [] as $logoObj)
                                @php 
                                    $logoPath = is_array($logoObj) ? $logoObj['path'] : $logoObj;
                                    $logoOrder = is_array($logoObj) ? ($logoObj['order'] ?? 999) : 999;
                                    $src = str_starts_with($logoPath, 'images/') ? asset($logoPath) : asset('storage/' . $logoPath); 
                                @endphp
                                <div class="flex flex-col bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
                                    <div class="relative group aspect-square flex items-center justify-center p-2 bg-gray-900">
                                        <img src="{{ $src }}" class="max-w-full max-h-full object-contain">
                                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <form action="{{ route('admin.settings.logos.destroy') }}" method="POST" onsubmit="return confirm('¿Eliminar logo?');">
                                                @csrf @method('DELETE') <input type="hidden" name="path" value="{{ $logoPath }}">
                                                <button type="submit" class="p-2 bg-red-600 text-white rounded-full hover:bg-red-500"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="p-2 border-t border-gray-700 bg-gray-800">
                                        <form action="{{ route('admin.settings.logos.update') }}" method="POST" class="flex items-center gap-2">
                                            @csrf @method('PUT') <input type="hidden" name="path" value="{{ $logoPath }}">
                                            <input type="number" name="order" value="{{ $logoOrder !== 999 ? $logoOrder : '' }}" placeholder="Nº" class="block w-full rounded-md border-0 bg-gray-900 py-1 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-xs text-center p-1">
                                            <button type="submit" class="rounded-md bg-gray-700 px-2 py-1 text-xs font-semibold text-white shadow-sm hover:bg-gray-600">Guardar</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="col-span-full text-sm text-gray-500 italic">No hay logos subidos.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <!-- Carrusel -->
                <div class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl mb-8">
                    <div class="px-4 py-6 sm:p-8">
                        <h4 class="text-xl font-bold text-white mb-2">Medios del Carrusel (Portada)</h4>
                        
                        <form action="{{ route('admin.settings.carousel.store') }}" method="POST" enctype="multipart/form-data" class="mb-6 border-b border-gray-800 pb-6">
                            @csrf
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                <input type="file" name="media[]" id="media" multiple accept="image/*,video/mp4" required class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-800 file:text-amber-500 hover:file:bg-gray-700">
                                <button type="submit" class="rounded-md bg-gray-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-600 flex-shrink-0">Subir</button>
                            </div>
                        </form>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @forelse($carouselMedia as $media)
                                <div class="flex flex-col bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
                                    <div class="relative group aspect-video flex items-center justify-center bg-gray-900">
                                        @if($media->type === 'image')
                                            <img src="{{ asset('storage/' . $media->file_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <video src="{{ asset('storage/' . $media->file_path) }}" class="w-full h-full object-cover" muted></video>
                                        @endif
                                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <form action="{{ route('admin.settings.carousel.destroy', $media) }}" method="POST" onsubmit="return confirm('¿Eliminar?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 bg-red-600 text-white rounded-full hover:bg-red-500"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="p-2 border-t border-gray-700 bg-gray-800">
                                        <form action="{{ route('admin.settings.carousel.update', $media) }}" method="POST" class="flex gap-2">
                                            @csrf @method('PUT')
                                            <input type="text" name="description" value="{{ $media->description }}" placeholder="Descripción" class="block w-full rounded-md border-0 bg-gray-900 py-1 text-white shadow-sm ring-1 ring-inset ring-white/10 sm:text-xs">
                                            <button type="submit" class="rounded-md bg-gray-700 px-2 py-1 text-xs font-semibold text-white shadow-sm hover:bg-gray-600">Guardar</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="col-span-full text-sm text-gray-500 italic">No hay archivos en el carrusel.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Band History Images -->
                <div class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl">
                    <div class="px-4 py-6 sm:p-8">
                        <h4 class="text-xl font-bold text-white mb-2">Imágenes de Historia de la Banda</h4>
                        
                        <form action="{{ route('admin.settings.band-history-images.store') }}" method="POST" enctype="multipart/form-data" class="mb-6 border-b border-gray-800 pb-6">
                            @csrf
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                <input type="file" name="image" id="bh_image" accept="image/*" required class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-800 file:text-amber-500 hover:file:bg-gray-700">
                                <button type="submit" class="rounded-md bg-gray-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-600 flex-shrink-0">Añadir Imagen</button>
                            </div>
                        </form>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @forelse($bandHistoryImages as $image)
                                <div class="flex flex-col bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
                                    <div class="relative group aspect-video">
                                        <img src="{{ $image->url }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <form action="{{ route('admin.settings.band-history-images.destroy', $image) }}" method="POST" onsubmit="return confirm('¿Eliminar?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 bg-red-600 text-white rounded-full hover:bg-red-500"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                            </form>
                                        </div>
                                        @if($loop->first)
                                            <div class="absolute top-2 left-2 bg-amber-500 text-white text-xs font-bold px-2 py-1 rounded shadow">IMAGEN PRINCIPAL</div>
                                        @endif
                                    </div>
                                    <div class="p-3 border-t border-gray-700 bg-gray-800">
                                        <form action="{{ route('admin.settings.band-history-images.update', $image) }}" method="POST" class="flex flex-col gap-2">
                                            @csrf @method('PUT')
                                            <div class="flex items-center gap-2">
                                                <label class="text-xs text-gray-400 w-12">Orden:</label>
                                                <input type="number" name="sort_order" value="{{ $image->sort_order }}" class="block w-16 rounded-md border-0 bg-gray-900 py-1 text-white shadow-sm sm:text-xs text-center">
                                            </div>
                                            <input type="text" name="description" value="{{ $image->description }}" placeholder="Descripción..." class="block w-full rounded-md border-0 bg-gray-900 py-1 text-white shadow-sm sm:text-xs">
                                            <button type="submit" class="rounded-md bg-gray-700 px-2 py-1 text-xs font-semibold text-white shadow-sm hover:bg-gray-600 mt-1">Guardar cambios</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="col-span-full text-sm text-gray-500 italic">No hay imágenes en Historia.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- BACKUP -->
            <div x-show="tab === 'backup'" x-cloak>
                <h3 class="text-2xl font-semibold text-white mb-6">Copia de Seguridad</h3>
                <div class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl p-6 sm:p-8">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-blue-500/20 rounded-lg shrink-0">
                            <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white mb-2">Generar Backup Completo</h4>
                            <p class="text-gray-400 mb-4 text-sm leading-relaxed">
                                Esta opción generará un archivo comprimido (<code>.zip</code>) que contendrá:<br>
                                <ul class="list-disc pl-5 mt-2 space-y-1 text-gray-300">
                                    <li>Un volcado completo de la <b>base de datos</b> (registro de usuarios, instrumentos, archivo musical, asistencias, contabilidad...).</li>
                                    <li>Todos los <b>archivos físicos relevantes</b> del sistema (partituras PDF, particellas, imágenes de la banda, carrusel, archivos sonoros...).</li>
                                    <li>Archivo de variables de entorno (configuraciones críticas de conexión).</li>
                                </ul>
                            </p>
                            <p class="text-amber-400 text-sm mb-6 bg-amber-500/10 p-3 rounded-md border border-amber-500/20">
                                ⚠️ <b>Aviso:</b> El proceso puede tardar varios minutos dependiendo de la cantidad de partituras que haya subidas. Por favor, <b>no cierres ni recargues la página</b> hasta que comience la descarga.
                            </p>
                            
                            <form id="backup_form" action="{{ route('admin.settings.backup') }}" method="POST" onsubmit="
                                  const btn = this.querySelector('button'); 
                                  btn.innerHTML = 'Generando copia de seguridad... (Espera por favor)'; 
                                  btn.classList.add('opacity-50', 'cursor-not-allowed'); 
                                  btn.disabled = true;
                                  
                                  document.cookie = 'backup_downloaded=; Max-Age=0; path=/';
                                  let checkCookie = setInterval(() => {
                                      if (document.cookie.includes('backup_downloaded=')) {
                                          clearInterval(checkCookie);
                                          btn.innerHTML = '¡Copia finalizada y descargada!';
                                          btn.classList.remove('bg-blue-600', 'hover:bg-blue-500');
                                          btn.classList.add('bg-green-600', 'hover:bg-green-500');
                                          setTimeout(() => {
                                              btn.innerHTML = 'Generar y Descargar Backup';
                                              btn.classList.remove('opacity-50', 'cursor-not-allowed', 'bg-green-600', 'hover:bg-green-500');
                                              btn.classList.add('bg-blue-600', 'hover:bg-blue-500');
                                              btn.disabled = false;
                                              document.cookie = 'backup_downloaded=; Max-Age=0; path=/';
                                          }, 5000);
                                      }
                                  }, 1000);
                                  return true;
                              ">
                                @csrf
                                <button type="submit" class="rounded-md bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600 inline-flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    Generar y Descargar Backup
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- EMAIL / SMTP SETTINGS (SOLO SUPERADMIN PABLOELTORTAS) -->
            @if(auth()->user()->isSuperAdmin())
            <div x-show="tab === 'email'" x-cloak>
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-2xl font-semibold text-white">Servidor de Correo Electrónico (SMTP)</h3>
                        <p class="text-sm text-gray-400 mt-1">Configura la autenticación segura para enviar correos desde la aplicación (notificaciones, avisos, etc.).</p>
                    </div>
                    <span class="inline-flex items-center rounded-md bg-amber-500/10 px-2.5 py-1 text-xs font-semibold text-amber-400 ring-1 ring-inset ring-amber-500/30">
                        🔒 Solo Superusuario (pabloeltortas)
                    </span>
                </div>

                @if(session('error'))
                    <div class="mb-6 rounded-md bg-red-900/50 p-4 border border-red-500/50">
                        <div class="flex">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-300">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="space-y-8">
                    <!-- Formulario de Configuración SMTP -->
                    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl">
                        @csrf
                        <input type="hidden" name="settings_section" value="email">
                        <input type="hidden" name="band_name" value="{{ $settings['band_name'] ?? 'Banda de Música de Moratalla' }}">
                        <input type="hidden" name="session_timeout" value="{{ $settings['session_timeout'] ?? 120 }}">
                        <input type="hidden" name="carousel_speed" value="{{ $settings['carousel_speed'] ?? 4 }}">
                        
                        <div class="px-4 py-6 sm:p-8 space-y-6">
                            
                            <div class="rounded-lg bg-blue-950/40 p-4 border border-blue-800/60">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-blue-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <div class="text-xs text-blue-200 leading-relaxed">
                                        <p class="font-semibold text-white mb-1">Valores recomendados para hosting IONOS:</p>
                                        <p>• <strong>Servidor SMTP:</strong> <code class="bg-gray-900 px-1 py-0.5 rounded text-amber-300">smtp.ionos.es</code></p>
                                        <p>• <strong>Puerto y Cifrado:</strong> Puerto <code class="bg-gray-900 px-1 py-0.5 rounded text-amber-300">587</code> con cifrado <code class="bg-gray-900 px-1 py-0.5 rounded text-amber-300">TLS</code> (o puerto 465 con SSL).</p>
                                        <p>• <strong>Usuario:</strong> Tu dirección de correo completa creada en Ionos (ej. <em>contacto@tudominio.es</em>).</p>
                                        <p>• <strong>Contraseña:</strong> Se almacena de forma <strong>estrictamente cifrada</strong> en la base de datos.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                                <div class="sm:col-span-3">
                                    <label for="mail_mailer" class="block text-sm font-medium leading-6 text-white">Protocolo / Conductor</label>
                                    <select name="mail_mailer" id="mail_mailer" class="mt-2 block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                        <option value="smtp" {{ old('mail_mailer', $settings['mail_mailer'] ?? 'smtp') === 'smtp' ? 'selected' : '' }}>SMTP (Recomendado)</option>
                                        <option value="sendmail" {{ old('mail_mailer', $settings['mail_mailer'] ?? '') === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="mail_host" class="block text-sm font-medium leading-6 text-white">Servidor SMTP *</label>
                                    <input type="text" name="mail_host" id="mail_host" value="{{ old('mail_host', $settings['mail_host'] ?? 'smtp.ionos.es') }}" placeholder="smtp.ionos.es" required class="mt-2 block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="mail_port" class="block text-sm font-medium leading-6 text-white">Puerto SMTP *</label>
                                    <input type="number" name="mail_port" id="mail_port" value="{{ old('mail_port', $settings['mail_port'] ?? 587) }}" placeholder="587" required class="mt-2 block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="mail_encryption" class="block text-sm font-medium leading-6 text-white">Seguridad / Cifrado</label>
                                    <select name="mail_encryption" id="mail_encryption" class="mt-2 block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                        <option value="tls" {{ old('mail_encryption', $settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (Puerto 587 - Estándar Ionos)</option>
                                        <option value="ssl" {{ old('mail_encryption', $settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL (Puerto 465)</option>
                                        <option value="none" {{ old('mail_encryption', $settings['mail_encryption'] ?? '') === 'none' ? 'selected' : '' }}>Sin cifrado</option>
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="mail_username" class="block text-sm font-medium leading-6 text-white">Usuario SMTP (Email) *</label>
                                    <input type="text" name="mail_username" id="mail_username" value="{{ old('mail_username', $settings['mail_username'] ?? '') }}" placeholder="usuario@moratalla.es" class="mt-2 block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="mail_password" class="block text-sm font-medium leading-6 text-white">
                                        Contraseña SMTP
                                        @if(!empty($smtpPassword))
                                            <span class="text-xs font-normal text-green-400 ml-1">(Configurada y cifrada)</span>
                                        @endif
                                    </label>
                                    <input type="password" name="mail_password" id="mail_password" value="{{ old('mail_password', $smtpPassword) }}" placeholder="Introduce tu clave SMTP" class="mt-2 block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                    <p class="text-[11px] text-gray-500 mt-1">Se encriptará con clave militar en la base de datos.</p>
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="mail_from_address" class="block text-sm font-medium leading-6 text-white">Email Remitente (From)</label>
                                    <input type="email" name="mail_from_address" id="mail_from_address" value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}" placeholder="no-reply@moratalla.es (o dejar vacío para usar el usuario)" class="mt-2 block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="mail_from_name" class="block text-sm font-medium leading-6 text-white">Nombre Remitente (From Name)</label>
                                    <input type="text" name="mail_from_name" id="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}" placeholder="Banda de Música de Moratalla" class="mt-2 block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-x-6 border-t border-gray-800 px-4 py-4 sm:px-8">
                            <button type="submit" class="rounded-md bg-amber-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-600">
                                Guardar Parámetros SMTP
                            </button>
                        </div>
                    </form>

                    <!-- Comprobación / Envío de Prueba -->
                    <div class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl p-6 sm:p-8">
                        <div class="max-w-xl">
                            <h4 class="text-base font-semibold leading-7 text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                Probar Conexión y Envío de Correo
                            </h4>
                            <p class="mt-1 text-sm leading-6 text-gray-400">
                                Guarda los parámetros primero y a continuación introduce un correo electrónico de destino para comprobar que el servidor SMTP de Ionos autentica y envía correctamente.
                            </p>

                            <form action="{{ route('admin.settings.test-email') }}" method="POST" class="mt-6 flex flex-col sm:flex-row gap-3">
                                @csrf
                                <div class="flex-1">
                                    <input type="email" name="test_email" id="test_email" required placeholder="correo-donde-recibir-prueba@gmail.com" class="block w-full rounded-md border-0 bg-gray-800 py-2 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm">
                                </div>
                                <button type="submit" class="rounded-md bg-green-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-green-600 inline-flex items-center justify-center gap-2 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    Enviar Correo de Prueba
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>

    <!-- CKEditor 4 Full -->
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
    <script>
        CKEDITOR.on('dialogDefinition', function(ev) {
            if (ev.data.name === 'link') {
                var targetTab = ev.data.definition.getContents('target');
                if (targetTab) targetTab.get('linkTargetType')['default'] = '_blank';
            }
        });
        CKEDITOR.replace('statutes', {
            language: 'es',
            height: 350,
            allowedContent: true,
            versionCheck: false,
            filebrowserImageUploadUrl: '/admin/editor/image-upload?_token={{ csrf_token() }}'
        });
        CKEDITOR.replace('band_history', {
            language: 'es',
            height: 350,
            allowedContent: true,
            versionCheck: false,
            filebrowserImageUploadUrl: '/admin/editor/image-upload?_token={{ csrf_token() }}'
        });
        CKEDITOR.replace('parental_consent_template', {
            language: 'es',
            height: 350,
            allowedContent: true,
            versionCheck: false,
            filebrowserImageUploadUrl: '/admin/editor/image-upload?_token={{ csrf_token() }}'
        });

        // Asegurar sincronización de todos los editores con sus textareas en cualquier envío de formulario
        document.querySelectorAll('form').forEach(function(form) {
            form.addEventListener('submit', function() {
                if (window.CKEDITOR && CKEDITOR.instances) {
                    for (var instance in CKEDITOR.instances) {
                        if (CKEDITOR.instances[instance]) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                    }
                }
            });
        });
    </script>
</x-admin-layout>

