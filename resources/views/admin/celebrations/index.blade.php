<x-admin-layout>
    <x-slot name="header">
        <div class="sm:flex sm:items-center sm:justify-between">
            <div class="sm:flex-auto">
                <h2 class="text-3xl font-bold leading-tight tracking-tight text-white">Acontecimientos y Celebraciones</h2>
                <p class="mt-2 text-sm text-gray-400">Gestiona banners y efectos visuales para fechas o eventos especiales (Conciertos, Fiestas Locales, Navidad, Semana Santa, etc.).</p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none flex items-center gap-3">
                <a href="{{ route('admin.settings.index', ['tab' => 'apariencia']) }}#acontecimientos-temporizadores" class="inline-flex items-center gap-2 rounded-md bg-gray-800 px-3.5 py-2 text-sm font-semibold text-amber-400 ring-1 ring-inset ring-amber-500/30 hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Ajustar Temporizadores Globales
                </a>
                @if($editCelebration)
                    <a href="{{ route('admin.celebrations.index') }}" class="rounded-md bg-gray-700 px-3.5 py-2 text-sm font-semibold text-white hover:bg-gray-600 transition-colors">
                        + Nuevo Acontecimiento
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mt-6 rounded-lg bg-emerald-900/40 border border-emerald-500/40 px-4 py-3 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mt-6 rounded-lg bg-red-900/40 border border-red-500/40 px-4 py-3 text-sm text-red-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Info Box -->
    <div class="mt-6 rounded-xl bg-sky-950/50 border border-sky-500/30 p-4 text-sky-200">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-sky-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
            </svg>
            <div class="text-sm leading-relaxed">
                <p class="font-semibold text-sky-100">Sobre la programación automática</p>
                <p class="mt-1 text-sky-200/90">
                    Los eventos marcados con repetición (Anual, Mensual o Semana Santa) se calculan <strong>"al vuelo"</strong> por el sistema.
                    Por defecto aparecen desde <strong>{{ $daysBefore }} días antes hasta {{ $daysAfter }} días después</strong> de la fecha central,
                    con <strong>{{ $cycleTime }} s</strong> en pantalla y <strong>5 s</strong> de efectos visuales
                    (límite por visita: <strong>{{ $cycleLimit > 0 ? $cycleLimit . ' ciclos' : 'ilimitado' }}</strong>),
                    aunque puedes personalizar todos estos tiempos en cada acontecimiento.
                </p>
            </div>
        </div>
    </div>

    @php
        $isEdit = (bool) $editCelebration;
        $formRecurrence = old('recurrence', $isEdit ? ($editCelebration->recurrence ?: 'none') : 'none');
    @endphp

    <!-- Formulario Crear / Editar -->
    <div class="mt-6 bg-gray-900 shadow-sm ring-1 ring-gray-800 rounded-xl p-6">
        <h3 class="text-xl font-bold text-white mb-4">
            {{ $isEdit ? 'Editar Acontecimiento: ' . $editCelebration->name : 'Añadir Nuevo Acontecimiento / Celebración' }}
        </h3>

        <form action="{{ $isEdit ? route('admin.celebrations.update', $editCelebration) : route('admin.celebrations.store') }}" method="POST" class="space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nombre del evento *</label>
                <input type="text" name="name" required
                    value="{{ old('name', $isEdit ? $editCelebration->name : '') }}"
                    placeholder="Ej: Concierto de Santa Cecilia, Navidad, Semana Santa..."
                    class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">¿Se repite periódicamente?</label>
                    <select name="recurrence" class="recurrence-select block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                        <option value="none" {{ $formRecurrence === 'none' ? 'selected' : '' }}>No se repite (Fechas manuales)</option>
                        <option value="annual" {{ $formRecurrence === 'annual' ? 'selected' : '' }}>Anualmente (Mismo día y mes)</option>
                        <option value="monthly" {{ $formRecurrence === 'monthly' ? 'selected' : '' }}>Mensualmente (Mismo día)</option>
                        <option value="easter" {{ $formRecurrence === 'easter' ? 'selected' : '' }}>Variable (Respecto a Semana Santa)</option>
                    </select>
                </div>

                <div class="event-date-field" style="{{ in_array($formRecurrence, ['annual', 'monthly']) ? '' : 'display: none;' }}">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Día del Evento</label>
                    <input type="date" name="event_date"
                        value="{{ old('event_date', $isEdit && $editCelebration->event_date ? $editCelebration->event_date->format('Y-m-d') : '') }}"
                        class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                </div>

                <div class="easter-offset-field" style="{{ $formRecurrence === 'easter' ? '' : 'display: none;' }}">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Desfase en días respecto al Domingo de Resurrección</label>
                    <input type="number" name="easter_offset"
                        value="{{ old('easter_offset', $isEdit ? ($editCelebration->easter_offset ?? 0) : 0) }}"
                        placeholder="Ej: -2 para Viernes Santo, -7 para Ramos, 0 para Resurrección"
                        class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-400">Ej: -7 = Domingo de Ramos, -2 = Viernes Santo, 0 = Domingo de Resurrección.</p>
                </div>
            </div>

            <div class="manual-dates-container grid grid-cols-1 md:grid-cols-2 gap-4" style="{{ $formRecurrence === 'none' ? '' : 'display: none;' }}">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Fecha y hora de inicio (Opcional)</label>
                    <input type="datetime-local" name="start_date"
                        value="{{ old('start_date', $isEdit && $editCelebration->start_date ? $editCelebration->start_date->format('Y-m-d\TH:i') : '') }}"
                        class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Fecha y hora de fin (Opcional)</label>
                    <input type="datetime-local" name="end_date"
                        value="{{ old('end_date', $isEdit && $editCelebration->end_date ? $editCelebration->end_date->format('Y-m-d\TH:i') : '') }}"
                        class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                </div>
            </div>

            <div class="visibility-range-container grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Días antes (Opcional)</label>
                    <input type="number" name="days_before" min="0"
                        value="{{ old('days_before', $isEdit && $editCelebration->days_before !== null ? $editCelebration->days_before : '') }}"
                        placeholder="Por defecto: {{ $daysBefore }} días (en recurrentes)"
                        class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-400">En fechas manuales toma la fecha de inicio como referencia. Vacío = global ({{ $daysBefore }}d) en recurrentes o fecha exacta en manuales.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Días después (Opcional)</label>
                    <input type="number" name="days_after" min="0"
                        value="{{ old('days_after', $isEdit && $editCelebration->days_after !== null ? $editCelebration->days_after : '') }}"
                        placeholder="Por defecto: {{ $daysAfter }} días (en recurrentes)"
                        class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-400">En fechas manuales toma la fecha de inicio como referencia (independiente de la fecha de fin). Vacío = global ({{ $daysAfter }}d) en recurrentes.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Tiempo activo en pantalla (Segundos, Opcional)</label>
                    <input type="number" name="display_duration" min="1"
                        value="{{ old('display_duration', $isEdit && $editCelebration->display_duration !== null ? $editCelebration->display_duration : '') }}"
                        placeholder="Por defecto: {{ $cycleTime }} s"
                        class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-400">Cuánto tiempo permanece visible este acontecimiento en pantalla.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Duración de efectos visuales (Segundos, Opcional)</label>
                    <input type="number" name="effect_duration" min="1"
                        value="{{ old('effect_duration', $isEdit && $editCelebration->effect_duration !== null ? $editCelebration->effect_duration : '') }}"
                        placeholder="Por defecto: 5 s"
                        class="block w-full rounded-md border-0 bg-gray-800 py-2 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500 sm:text-sm">
                    <p class="mt-1 text-xs text-gray-400">Tiempo que duran los efectos visuales (confeti, nieve, rayos, etc.).</p>
                </div>
            </div>

            <!-- HTML -->
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <label class="text-sm font-medium text-gray-300">Código HTML (Opcional)</label>
                    <select class="html-effect-selector rounded-md border-0 bg-gray-800 py-1 px-2.5 text-xs text-amber-300 ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500" data-target="htmlField">
                        <option value="">Añadir plantilla HTML...</option>
                        <option value="historico">📜 Acontecimiento Histórico</option>
                        <option value="aniversario">🎉 Aniversario</option>
                        <option value="conmemoracion">🏛️ Conmemoración</option>
                        <option value="general_discreto">📢 Aviso General</option>
                        <option value="luto">🖤 Luto Oficial</option>
                        <option value="musica">🎸 Música / Concierto</option>
                        <option value="sorteo">🎁 Sorteo</option>
                        <option value="procesion">🕯️ Procesión</option>
                        <option value="misa">⛪ Misa</option>
                    </select>
                </div>
                <textarea id="htmlField" name="html_content" rows="5" placeholder="<div id='navidad'>Feliz Navidad</div>"
                    class="block w-full rounded-md border-0 bg-gray-950 py-2 px-3 text-gray-100 font-mono text-xs shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500">{{ old('html_content', $isEdit ? $editCelebration->html_content : '') }}</textarea>
            </div>

            <!-- CSS -->
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <label class="text-sm font-medium text-gray-300">Código CSS (Opcional - Sin etiquetas &lt;style&gt;)</label>
                    <select class="css-effect-selector rounded-md border-0 bg-gray-800 py-1 px-2.5 text-xs text-amber-300 ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500" data-target="cssField">
                        <option value="">Añadir plantilla CSS...</option>
                        <option value="historico">📜 Acontecimiento Histórico</option>
                        <option value="aniversario">🎉 Aniversario</option>
                        <option value="conmemoracion">🏛️ Conmemoración</option>
                        <option value="general_discreto">📢 Aviso General</option>
                        <option value="luto">🖤 Luto Oficial</option>
                        <option value="musica">🎸 Música / Concierto</option>
                        <option value="sorteo">🎁 Sorteo</option>
                        <option value="procesion">🕯️ Procesión</option>
                        <option value="misa">⛪ Misa</option>
                    </select>
                </div>
                <textarea id="cssField" name="css_content" rows="5" placeholder="#navidad { color: red; }"
                    class="block w-full rounded-md border-0 bg-gray-950 py-2 px-3 text-gray-100 font-mono text-xs shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500">{{ old('css_content', $isEdit ? $editCelebration->css_content : '') }}</textarea>
            </div>

            <!-- JS -->
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <label class="text-sm font-medium text-gray-300">Código JS (Opcional - Sin etiquetas &lt;script&gt;)</label>
                    <select class="js-effect-selector rounded-md border-0 bg-gray-800 py-1 px-2.5 text-xs text-amber-300 ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500" data-target="jsField">
                        <option value="">Añadir efecto visual...</option>
                        <option value="confetti">Confeti</option>
                        <option value="fireworks">Cohetes / Fuegos Artificiales</option>
                        <option value="lightning">Rayos / Tormenta</option>
                        <option value="rainbow">Arcoíris Flotante</option>
                        <option value="snow">Nieve</option>
                        <option value="balloons">Globos</option>
                        <option value="music_notes">Notas Musicales</option>
                        <option value="sorteo">Confeti Sorteo</option>
                        <option value="candle">Vela Procesión</option>
                    </select>
                </div>
                <textarea id="jsField" name="js_content" rows="5" placeholder="console.log('Acontecimiento activo');"
                    class="block w-full rounded-md border-0 bg-gray-950 py-2 px-3 text-gray-100 font-mono text-xs shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-amber-500">{{ old('js_content', $isEdit ? $editCelebration->js_content : '') }}</textarea>
            </div>

            @if(!$isEdit)
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_active_create" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-700 bg-gray-800 text-amber-600 focus:ring-amber-500">
                    <label for="is_active_create" class="text-sm text-gray-300">Activar inmediatamente</label>
                </div>
            @endif

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 transition-colors">
                    {{ $isEdit ? 'Guardar Cambios' : 'Crear Acontecimiento' }}
                </button>
                @if($isEdit)
                    <a href="{{ route('admin.celebrations.index') }}" class="rounded-md bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-200 hover:bg-gray-600 transition-colors">
                        Cancelar
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabla de Acontecimientos -->
    <div class="mt-8 bg-gray-900 shadow-sm ring-1 ring-gray-800 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
            <h3 class="text-lg font-bold text-white">Eventos y Celebraciones Registrados</h3>
            <span class="text-xs text-gray-400">{{ $celebrations->count() }} registrados</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-800">
                <thead class="bg-gray-950/60">
                    <tr>
                        <th class="py-3 pl-6 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-400">ID</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-400">Nombre</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-400">Recurrencia / Fechas</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-400">Temporizadores</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-400">Estado</th>
                        <th class="py-3 pl-3 pr-6 text-right text-xs font-semibold uppercase tracking-wider text-gray-400">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 bg-gray-900">
                    @forelse($celebrations as $celeb)
                        <tr class="hover:bg-gray-800/40 transition-colors">
                            <td class="py-4 pl-6 pr-3 text-sm text-gray-400">#{{ $celeb->id }}</td>
                            <td class="px-3 py-4 text-sm font-semibold text-white">{{ $celeb->name }}</td>
                            <td class="px-3 py-4 text-xs text-gray-300 space-y-0.5">
                                @if($celeb->recurrence === 'annual')
                                    <span class="inline-flex items-center rounded-full bg-amber-500/10 px-2 py-0.5 text-xs font-medium text-amber-400 ring-1 ring-inset ring-amber-500/20">
                                        Anual ({{ $celeb->event_date ? $celeb->event_date->format('d/m') : '-' }})
                                    </span>
                                @elseif($celeb->recurrence === 'monthly')
                                    <span class="inline-flex items-center rounded-full bg-sky-500/10 px-2 py-0.5 text-xs font-medium text-sky-400 ring-1 ring-inset ring-sky-500/20">
                                        Mensual (día {{ $celeb->event_date ? $celeb->event_date->format('d') : '-' }})
                                    </span>
                                @elseif($celeb->recurrence === 'easter')
                                    <span class="inline-flex items-center rounded-full bg-purple-500/10 px-2 py-0.5 text-xs font-medium text-purple-400 ring-1 ring-inset ring-purple-500/20">
                                        Semana Santa ({{ $celeb->easter_offset >= 0 ? '+' . $celeb->easter_offset : $celeb->easter_offset }} días)
                                    </span>
                                @else
                                    <div>Inicio: {{ $celeb->start_date ? $celeb->start_date->format('d/m/Y H:i') : 'Inmediato' }}</div>
                                    <div>Fin: {{ $celeb->end_date ? $celeb->end_date->format('d/m/Y H:i') : 'Sin fin' }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-4 text-xs text-gray-400 space-y-0.5">
                                <div>Pantalla: <strong class="text-gray-200">{{ $celeb->display_duration ? $celeb->display_duration . 's' : $cycleTime . 's (global)' }}</strong></div>
                                <div>Efectos: <strong class="text-gray-200">{{ $celeb->effect_duration ? $celeb->effect_duration . 's' : '5s (defecto)' }}</strong></div>
                                @if($celeb->recurrence !== 'none')
                                    <div>Ventana: -{{ $celeb->days_before ?? $daysBefore }}d / +{{ $celeb->days_after ?? $daysAfter }}d</div>
                                @elseif($celeb->days_before !== null || $celeb->days_after !== null)
                                    <div>Ventana (inicio): -{{ $celeb->days_before ?? 0 }}d / +{{ $celeb->days_after ?? 0 }}d</div>
                                @endif
                            </td>
                            <td class="px-3 py-4 text-sm">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer toggle-celebration"
                                        data-url="{{ route('admin.celebrations.toggle', $celeb) }}"
                                        {{ $celeb->is_active ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600"></div>
                                </label>
                            </td>
                            <td class="py-4 pl-3 pr-6 text-right text-sm font-medium space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.celebrations.index', ['edit' => $celeb->id]) }}"
                                    class="inline-flex items-center rounded-md bg-gray-800 px-2.5 py-1.5 text-xs font-semibold text-amber-400 hover:bg-gray-700 ring-1 ring-inset ring-white/10">
                                    Editar
                                </a>
                                <form action="{{ route('admin.celebrations.destroy', $celeb) }}" method="POST" class="inline"
                                    onsubmit="return confirm('¿Desactivar y archivar este acontecimiento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center rounded-md bg-red-900/40 px-2.5 py-1.5 text-xs font-semibold text-red-300 hover:bg-red-900/70 ring-1 ring-inset ring-red-500/30">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500 italic">
                                No hay acontecimientos creados todavía. Crea el primero arriba.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const htmlTemplates = {
            'historico': '<div id="historic-banner">\n    <span>📜 Tal día como hoy en nuestra historia...</span>\n</div>',
            'aniversario': '<div id="anniversary-banner">\n    <span>🎉 ¡Feliz Aniversario! Celebramos nuestra historia 🎉</span>\n</div>',
            'conmemoracion': '<div id="commemoration-banner">\n    <span>🏛️ Conmemoración Oficial</span>\n</div>',
            'general_discreto': '<div id="general-banner-container">\n    <div class="general-flag-banner">\n        📢 Aviso Importante: ¡Te esperamos!\n    </div>\n</div>',
            'luto': '<div id="mourning-banner">\n    <span>🖤 En señal de luto oficial y respeto 🖤</span>\n</div>',
            'musica': '<div id="music-banner">\n    <span>🎸 ¡Gran Concierto y Noche de Música! 🎵</span>\n</div>',
            'sorteo': '<div id="raffle-banner">\n    <span>🎁 ¡Gran Sorteo Especial! Participa hoy 🎫</span>\n</div>',
            'procesion': '<div id="procession-banner">\n    <span>🕯️ Solemne Procesión por nuestras calles 🕯️</span>\n</div>',
            'misa': '<div id="mass-banner">\n    <span>⛪ Solemne Misa en honor a nuestros patrones ⛪</span>\n</div>'
        };

        const cssTemplates = {
            'historico': '#historic-banner {\n    background: #f4ebd9; color: #5c3a21; font-family: Georgia, serif;\n    font-style: italic; font-size: 1.2rem; text-align: center;\n    padding: 12px; border-top: 2px solid #8b5a2b; border-bottom: 2px solid #8b5a2b;\n    box-shadow: 0 2px 5px rgba(0,0,0,0.1);\n}',
            'aniversario': '#anniversary-banner {\n    background: linear-gradient(135deg, #ffd700, #ffb300);\n    color: #fff; font-weight: bold; font-size: 1.4rem; text-align: center;\n    padding: 15px; text-shadow: 1px 1px 3px rgba(0,0,0,0.3);\n    box-shadow: 0 4px 10px rgba(0,0,0,0.2);\n}',
            'conmemoracion': '#commemoration-banner {\n    background: #2c3e50; color: #ecf0f1; text-align: center;\n    padding: 15px; font-size: 1.2rem; letter-spacing: 1px;\n    border-bottom: 2px solid #3f5765;\n}',
            'general_discreto': '#general-banner-container {\n    position: fixed; top: 6.5rem; left: 0; width: 100%; z-index: 40; pointer-events: none; display: flex; justify-content: center; animation: slideDown 1s ease-out forwards; transform: translateY(-100%);\n}\n.general-flag-banner {\n    background: linear-gradient(to right, #1b4332 0%, #081c15 100%); color: white; font-size: clamp(1rem, 3vw, 1.3rem); font-weight: 600; padding: 10px 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); border-radius: 0 0 15px 15px; border-bottom: 3px solid #d4af37;\n}\n@keyframes slideDown { 0% { transform: translateY(-100%); } 100% { transform: translateY(0); } }',
            'luto': '/* html { filter: grayscale(100%); } */\n#mourning-banner {\n    background: #000; color: #fff; text-align: center; padding: 10px; font-weight: bold; font-size: 1.1rem; border-bottom: 1px solid #333;\n}',
            'musica': '#music-banner {\n    background: linear-gradient(45deg, #000428, #004e92);\n    color: #fff; font-weight: bold; font-size: 1.5rem; text-align: center;\n    padding: 15px; border-bottom: 3px solid #ff0055;\n    text-shadow: 0 0 10px rgba(255,0,85,0.7);\n}',
            'sorteo': '#raffle-banner {\n    background: #ffd700; color: #d32f2f; font-weight: 900; font-size: 1.4rem; text-align: center; padding: 15px;\n    border: 4px dashed #d32f2f; box-shadow: inset 0 0 15px rgba(255,255,255,0.5);\n    animation: pulseRaffle 2s infinite;\n}\n@keyframes pulseRaffle { 0% { transform: scale(1); } 50% { transform: scale(1.02); } 100% { transform: scale(1); } }',
            'procesion': '#procession-banner {\n    background: #1a0033; color: #d4af37; font-family: "Times New Roman", serif; font-size: 1.3rem; text-align: center; padding: 15px; border-bottom: 2px solid #5c3a21; letter-spacing: 2px;\n}',
            'misa': '#mass-banner {\n    background: #fdfdfd; color: #333; font-family: Georgia, serif; font-size: 1.2rem; text-align: center; padding: 15px; border-bottom: 1px solid #e0e0e0; box-shadow: 0 2px 4px rgba(0,0,0,0.05);\n}'
        };

        const jsEffects = {
            'confetti': `if (typeof confetti === "undefined") {
    var script = document.createElement("script");
    script.src = "https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js";
    script.onload = launchConfetti;
    document.head.appendChild(script);
} else {
    launchConfetti();
}
function launchConfetti() {
    var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 5000;
    var animationEnd = Date.now() + duration;
    confetti({ particleCount: 150, spread: 180, origin: { y: 0.1 } });
    var interval = setInterval(function() {
        if (Date.now() >= animationEnd) { return clearInterval(interval); }
        confetti({ particleCount: 80, spread: 160, origin: { y: 0.1 } });
    }, 1500);
    function stopConfetti() { clearInterval(interval); }
    document.addEventListener('celebrationChange', stopConfetti, { once: true });
    document.addEventListener('celebrationEffectsEnd', stopConfetti, { once: true });
}`,
            'fireworks': `if (typeof confetti === "undefined") {
    var script = document.createElement("script");
    script.src = "https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js";
    script.onload = function() { launchFireworks(); };
    document.head.appendChild(script);
} else {
    launchFireworks();
}
function launchFireworks() {
    var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 5000;
    var animationEnd = Date.now() + duration;
    var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 99999 };
    var interval = setInterval(function() {
        var timeLeft = animationEnd - Date.now();
        if (timeLeft <= 0) { return clearInterval(interval); }
        var particleCount = 50 * (timeLeft / duration);
        confetti(Object.assign({}, defaults, { particleCount, origin: { x: Math.random(), y: Math.random() - 0.2 } }));
    }, 250);
    function stopFireworks() { clearInterval(interval); }
    document.addEventListener('celebrationChange', stopFireworks, { once: true });
    document.addEventListener('celebrationEffectsEnd', stopFireworks, { once: true });
}`,
            'lightning': `var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 5000;
var flash = document.createElement('div');
flash.style.position = 'fixed';
flash.style.top = '0'; flash.style.left = '0'; flash.style.width = '100vw'; flash.style.height = '100vh';
flash.style.backgroundColor = 'white'; flash.style.opacity = '0'; flash.style.pointerEvents = 'none';
flash.style.zIndex = '99999';
document.body.appendChild(flash);
function strike() {
    flash.style.opacity = '0.8';
    setTimeout(() => flash.style.opacity = '0', 50);
    setTimeout(() => { flash.style.opacity = '0.5'; setTimeout(() => flash.style.opacity = '0', 50); }, 150);
}
strike(); var lightningInt = setInterval(strike, 4000);
function stopLightning() { clearInterval(lightningInt); flash.remove(); }
setTimeout(stopLightning, duration);
document.addEventListener('celebrationChange', stopLightning, { once: true });
document.addEventListener('celebrationEffectsEnd', stopLightning, { once: true });`,
            'rainbow': `var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 5000;
var r = document.createElement('div');
r.style.position = 'fixed'; r.style.top = '0'; r.style.left = '0'; r.style.width = '100vw'; r.style.height = '10px';
r.style.background = 'linear-gradient(to right, red, orange, yellow, green, blue, indigo, violet)';
r.style.zIndex = '99999'; r.style.animation = 'rainbowShift 2s linear infinite';
document.body.appendChild(r);
if(!document.getElementById('rainbowStyle')) {
    var s = document.createElement('style'); s.id = 'rainbowStyle';
    s.innerHTML = '@keyframes rainbowShift { 0% { filter: hue-rotate(0deg); } 100% { filter: hue-rotate(360deg); } }';
    document.head.appendChild(s);
}
function stopRainbow() { r.remove(); }
setTimeout(stopRainbow, duration);
document.addEventListener('celebrationChange', stopRainbow, { once: true });
document.addEventListener('celebrationEffectsEnd', stopRainbow, { once: true });`,
            'snow': `if (typeof confetti === "undefined") {
    var script = document.createElement("script");
    script.src = "https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js";
    script.onload = function() { launchSnow(); };
    document.head.appendChild(script);
} else {
    launchSnow();
}
function launchSnow() {
    var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 5000;
    var animationEnd = Date.now() + duration;
    var skew = 1;
    var stopped = false;
    function stopSnow() { stopped = true; }
    document.addEventListener('celebrationChange', stopSnow, { once: true });
    document.addEventListener('celebrationEffectsEnd', stopSnow, { once: true });
    function frame() {
        if (stopped) return;
        var timeLeft = animationEnd - Date.now();
        var ticks = Math.max(200, 500 * (timeLeft / duration));
        skew = Math.max(0.8, skew - 0.001);
        confetti({ particleCount: 1, startVelocity: 0, ticks: ticks, origin: { x: Math.random(), y: Math.random() * skew - 0.2 }, colors: ['#ffffff'], shapes: ['circle'], gravity: Math.random() * 0.4 + 0.6, scalar: Math.random() * 0.4 + 0.4, drift: Math.random() - 0.5, zIndex: 99999 });
        if (timeLeft > 0) { requestAnimationFrame(frame); }
    }
    frame();
}`,
            'balloons': `var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 4100;
var emojis = ['🎈','🎈','🎊','🎉'];
var animSec = Math.max(2, duration / 1000);
for(var i=0; i<15; i++) {
    let b = document.createElement('div');
    b.innerText = emojis[Math.floor(Math.random()*emojis.length)];
    b.style.position = 'fixed'; b.style.bottom = '-50px'; b.style.left = Math.random()*100 + 'vw';
    b.style.fontSize = (Math.random()*2+2)+'rem'; b.style.zIndex = '99999'; b.style.pointerEvents = 'none';
    b.style.transition = 'bottom ' + animSec + 's linear, transform ' + animSec + 's ease-in-out';
    document.body.appendChild(b);
    setTimeout(() => { b.style.bottom = '120vh'; b.style.transform = 'rotate('+(Math.random()*360-180)+'deg)'; }, 100);
    setTimeout(() => b.remove(), duration + 100);
}`,
            'music_notes': `var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 5100;
var emojis = ['🎵','🎶','🎸','🥁'];
var animSec = Math.max(2, duration / 1000);
for(var i=0; i<15; i++) {
    let b = document.createElement('div');
    b.innerText = emojis[Math.floor(Math.random()*emojis.length)];
    b.style.position = 'fixed'; b.style.top = '-50px'; b.style.left = Math.random()*100 + 'vw';
    b.style.fontSize = (Math.random()*2+1.5)+'rem'; b.style.zIndex = '99999'; b.style.pointerEvents = 'none';
    b.style.transition = 'top ' + animSec + 's linear, transform ' + animSec + 's ease-in-out';
    document.body.appendChild(b);
    setTimeout(() => { b.style.top = '120vh'; b.style.transform = 'rotate('+(Math.random()*360-180)+'deg)'; }, 100);
    setTimeout(() => b.remove(), duration + 100);
}`,
            'sorteo': `if (typeof confetti === "undefined") {
    var script = document.createElement("script");
    script.src = "https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js";
    script.onload = launchSorteo;
    document.head.appendChild(script);
} else {
    launchSorteo();
}
function launchSorteo() {
    var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 5000;
    var animationEnd = Date.now() + duration;
    confetti({ particleCount: 100, spread: 160, colors: ['#ffd700', '#d32f2f', '#ffffff'], origin: { y: 0.2 } });
    var interval = setInterval(function() {
        if (Date.now() >= animationEnd) { return clearInterval(interval); }
        confetti({ particleCount: 60, spread: 140, colors: ['#ffd700', '#d32f2f', '#ffffff'], origin: { y: 0.2 } });
    }, 1500);
    function stopSorteo() { clearInterval(interval); }
    document.addEventListener('celebrationChange', stopSorteo, { once: true });
    document.addEventListener('celebrationEffectsEnd', stopSorteo, { once: true });
}`,
            'candle': `var duration = (typeof effectDurationMs !== "undefined" && effectDurationMs > 0) ? effectDurationMs : 5000;
var c = document.createElement('div');
c.innerText = '🕯️';
c.style.position = 'fixed'; c.style.bottom = '20px'; c.style.right = '20px';
c.style.fontSize = '3rem'; c.style.zIndex = '99999'; c.style.pointerEvents = 'none';
c.style.animation = 'flicker 1s infinite alternate';
document.body.appendChild(c);
if(!document.getElementById('candleStyle')) {
    var s = document.createElement('style'); s.id = 'candleStyle';
    s.innerHTML = '@keyframes flicker { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.8; transform: scale(1.05); } 100% { opacity: 1; transform: scale(0.95); } }';
    document.head.appendChild(s);
}
function stopCandle() { c.remove(); }
setTimeout(stopCandle, duration);
document.addEventListener('celebrationChange', stopCandle, { once: true });
document.addEventListener('celebrationEffectsEnd', stopCandle, { once: true });`
        };

        function bindTemplateSelector(selectorClass, templatesMap) {
            document.querySelectorAll(selectorClass).forEach(select => {
                select.addEventListener('change', function() {
                    if (this.value && templatesMap[this.value]) {
                        const target = document.getElementById(this.getAttribute('data-target'));
                        target.value = target.value ? (target.value + '\n\n' + templatesMap[this.value]) : templatesMap[this.value];
                        this.value = '';
                    }
                });
            });
        }

        bindTemplateSelector('.html-effect-selector', htmlTemplates);
        bindTemplateSelector('.css-effect-selector', cssTemplates);
        bindTemplateSelector('.js-effect-selector', jsEffects);

        document.querySelectorAll('.toggle-celebration').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const url = this.getAttribute('data-url');
                const isActive = this.checked ? 1 : 0;

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ is_active: isActive })
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.success) {
                        alert('Error al actualizar el estado.');
                        this.checked = !this.checked;
                    }
                })
                .catch(() => {
                    alert('Error de conexión al actualizar el estado.');
                    this.checked = !this.checked;
                });
            });
        });

        document.querySelectorAll('.recurrence-select').forEach(select => {
            select.addEventListener('change', function() {
                const form = this.closest('form');
                const manualDates = form.querySelector('.manual-dates-container');
                const eventDate = form.querySelector('.event-date-field');
                const easterOffset = form.querySelector('.easter-offset-field');

                if (this.value === 'none') {
                    if (manualDates) manualDates.style.display = 'grid';
                    if (eventDate) eventDate.style.display = 'none';
                    if (easterOffset) easterOffset.style.display = 'none';
                } else if (this.value === 'easter') {
                    if (manualDates) manualDates.style.display = 'none';
                    if (eventDate) eventDate.style.display = 'none';
                    if (easterOffset) easterOffset.style.display = 'block';
                } else {
                    if (manualDates) manualDates.style.display = 'none';
                    if (eventDate) eventDate.style.display = 'block';
                    if (easterOffset) easterOffset.style.display = 'none';
                }
            });
        });
    </script>
</x-admin-layout>
