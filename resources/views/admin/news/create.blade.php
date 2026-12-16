<x-admin-layout>
    <x-slot name="header">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h2 class="text-3xl font-bold leading-tight tracking-tight text-white">Crear Nueva Publicación</h2>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <a href="{{ route('admin.news.index') }}" class="block rounded-md bg-gray-800 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-gray-700">
                    Volver al listado
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mt-8 max-w-2xl">
        <form action="{{ route('admin.news.store') }}" method="POST" class="bg-gray-900 shadow-sm ring-1 ring-gray-800 sm:rounded-xl">
            @csrf
            
            <div class="px-4 py-6 sm:p-8">
                <div class="grid grid-cols-1 gap-x-6 gap-y-8">
                    
                    <div>
                        <label for="title" class="block text-sm font-medium leading-6 text-white">Título *</label>
                        <div class="mt-2">
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">
                        </div>
                        @error('title') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="event_date" class="block text-sm font-medium leading-6 text-white">Fecha del Evento (Opcional)</label>
                        <div class="mt-2">
                            <input type="date" name="event_date" id="event_date" value="{{ old('event_date') }}" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">
                        </div>
                        @error('event_date') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="active_from" class="block text-sm font-medium leading-6 text-white">Visible desde (Opcional)</label>
                            <div class="mt-2">
                                <input type="date" name="active_from" id="active_from" value="{{ old('active_from') }}" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">
                            </div>
                            @error('active_from') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="active_to" class="block text-sm font-medium leading-6 text-white">Visible hasta (Opcional)</label>
                            <div class="mt-2">
                                <input type="date" name="active_to" id="active_to" value="{{ old('active_to') }}" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">
                            </div>
                            @error('active_to') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-medium leading-6 text-white">Contenido *</label>
                        <div class="mt-2">
                            <textarea id="content" name="content" rows="6" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm sm:leading-6">{{ old('content') }}</textarea>
                        </div>
                        @error('content') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="relative flex items-start">
                        <div class="flex h-6 items-center">
                            <input id="is_published" name="is_published" type="checkbox" value="1" {{ old('is_published', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-white/10 bg-gray-800 text-amber-600 focus:ring-amber-600 focus:ring-offset-gray-900">
                        </div>
                        <div class="ml-3 text-sm leading-6">
                            <label for="is_published" class="font-medium text-white">Publicar inmediatamente</label>
                            <p class="text-gray-400">Desmarca esta opción si quieres guardarla como borrador para revisarla después.</p>
                        </div>
                    </div>

                    <div class="relative flex items-start">
                        <div class="flex h-6 items-center">
                            <input id="show_in_hemeroteca" name="show_in_hemeroteca" type="checkbox" value="1" {{ old('show_in_hemeroteca', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-white/10 bg-gray-800 text-amber-600 focus:ring-amber-600 focus:ring-offset-gray-900">
                        </div>
                        <div class="ml-3 text-sm leading-6">
                            <label for="show_in_hemeroteca" class="font-medium text-white">Mostrar en la Hemeroteca</label>
                            <p class="text-gray-400">Permite que esta noticia aparezca indexada y accesible en la Hemeroteca de Noticias.</p>
                        </div>
                    </div>

                    <!-- Vincular con Evento -->
                    <div x-data="{ createEvent: {{ old('create_event') ? 'true' : 'false' }} }" class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30">
                        <div class="flex items-start">
                            <div class="flex h-6 items-center">
                                <input id="create_event" name="create_event" type="checkbox" value="1" x-model="createEvent" class="h-4 w-4 rounded border-amber-500/40 bg-gray-800 text-amber-500 focus:ring-amber-500 focus:ring-offset-gray-900">
                            </div>
                            <div class="ml-3 text-sm leading-6">
                                <label for="create_event" class="font-bold text-amber-400 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Añadir también a los Eventos (Tipo: Propio)
                                </label>
                                <p class="text-gray-300 text-xs mt-1">Crea automáticamente este evento en el calendario de la banda con el <strong>título</strong> y <strong>contenido</strong> de esta noticia, evitando tener que introducirlo dos veces.</p>
                            </div>
                        </div>

                        <div x-show="createEvent" x-transition class="mt-4 pt-3 border-t border-amber-500/20 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-300 mb-1">Tipo de Evento</label>
                                <div class="px-3 py-1.5 rounded-md bg-gray-800 border border-gray-700 text-amber-400 text-sm font-medium flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>
                                    <span>Propio (Propias)</span>
                                </div>
                            </div>
                            <div>
                                <label for="event_time" class="block text-xs font-semibold text-gray-300 mb-1">Hora del Evento</label>
                                <input type="time" name="event_time" id="event_time" value="{{ old('event_time', '20:00') }}" class="block w-full rounded-md border-0 bg-gray-800 py-1.5 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-amber-500 sm:text-sm" style="color-scheme: dark;">
                            </div>
                        </div>
                    </div>

                    <!-- Compartir con moratalla-murcia.com -->
                    <div class="p-4 rounded-xl bg-sky-500/10 border border-sky-500/30">
                        <div class="flex items-start">
                            <div class="flex h-6 items-center">
                                <input id="share_with_moratalla" name="share_with_moratalla" type="checkbox" value="1" {{ old('share_with_moratalla') ? 'checked' : '' }} class="h-4 w-4 rounded border-sky-500/40 bg-gray-800 text-sky-500 focus:ring-sky-500 focus:ring-offset-gray-900">
                            </div>
                            <div class="ml-3 text-sm leading-6">
                                <label for="share_with_moratalla" class="font-bold text-sky-400 flex items-center gap-2 cursor-pointer">
                                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                    Compartir también en moratalla-murcia.com
                                </label>
                                <p class="text-gray-300 text-xs mt-1">Publica automáticamente esta noticia en <strong>moratalla-murcia.com</strong> (categoría: <em>Asociación Banda de Música Moratalla</em>) y las vincula bidireccionalmente.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <div class="flex items-center justify-end gap-x-6 border-t border-gray-800 px-4 py-4 sm:px-8">
                <a href="{{ route('admin.news.index') }}" class="text-sm font-semibold leading-6 text-white">Cancelar</a>
                <button type="submit" class="rounded-md bg-amber-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-600">
                    Guardar Publicación
                </button>
            </div>
        </form>
    </div>

    <!-- Note about images -->
    <div class="mt-4 max-w-2xl bg-amber-900/30 border border-amber-600/30 rounded-xl p-4 text-amber-200/80 text-sm">
        <div class="flex">
            <svg class="h-5 w-5 flex-shrink-0 mr-2 text-amber-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" /></svg>
            <p><strong>Nota:</strong> Para subir la imagen principal y el carrusel de imágenes para esta noticia, primero debes guardarla. Podrás añadir las imágenes en la pantalla siguiente.</p>
        </div>
    </div>
    
    @include('admin.partials.tinymce', ['selector' => '#content', 'height' => 500])
</x-admin-layout>

