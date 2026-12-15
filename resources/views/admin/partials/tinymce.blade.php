<!-- TinyMCE Visual Editor + Herramientas (Simulación Web, HTML Tabulado y Colores Empleados) -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>

<div id="tinymce-tools-wrapper" class="mt-3 space-y-3 hidden">
    <!-- Barra de acciones rápidas y colores empleados -->
    <div class="rounded-xl bg-gray-800/80 border border-gray-700/80 p-3 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btn-toggle-web-preview"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-600/20 text-amber-300 border border-amber-500/40 hover:bg-amber-600/30 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Simular en la Web</span>
                </button>

                <button type="button" id="btn-toggle-html-code"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-600/30 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    <span>Código HTML Tabulado</span>
                </button>
            </div>

            <span id="tinymce-copy-toast" class="text-xs font-medium text-emerald-400 opacity-0 transition-opacity duration-200"></span>
        </div>

        <!-- Colores empleados en el contenido -->
        <div class="pt-2 border-t border-gray-700/70">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Colores empleados:</span>
                <div id="tinymce-used-colors" class="flex flex-wrap items-center gap-1.5"></div>
            </div>
            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                <span class="text-[11px] text-gray-500">Paleta de la web (clic para copiar):</span>
                @php
                    $webPalette = [
                        ['hex' => '#F59E0B', 'label' => 'Ámbar Banda'],
                        ['hex' => '#FBBF24', 'label' => 'Ámbar Claro'],
                        ['hex' => '#FFFFFF', 'label' => 'Blanco'],
                        ['hex' => '#E5E7EB', 'label' => 'Texto Web'],
                        ['hex' => '#9CA3AF', 'label' => 'Gris Suave'],
                        ['hex' => '#111827', 'label' => 'Fondo Tarjeta'],
                    ];
                @endphp
                @foreach($webPalette as $swatch)
                    <button type="button" data-copy-color="{{ $swatch['hex'] }}" title="{{ $swatch['label'] }} ({{ $swatch['hex'] }}) - Clic para copiar"
                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-gray-900/90 border border-gray-700 hover:border-amber-500/60 text-[11px] text-gray-300 transition-colors cursor-pointer">
                        <span class="w-2.5 h-2.5 rounded-full border border-white/20 shrink-0" style="background-color: {{ $swatch['hex'] }};"></span>
                        <span class="font-mono">{{ $swatch['hex'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Panel: Simulación de cómo se vería en la web -->
    <div id="tinymce-web-preview-panel" class="hidden rounded-2xl bg-gray-950 border border-amber-500/40 shadow-2xl overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 bg-gray-900 border-b border-gray-800">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Simulación en la Web Pública</span>
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" data-preview-width="full" class="preview-width-btn px-2.5 py-1 rounded text-[11px] font-semibold bg-amber-600 text-white">Escritorio</button>
                <button type="button" data-preview-width="mobile" class="preview-width-btn px-2.5 py-1 rounded text-[11px] font-semibold bg-gray-800 text-gray-300 hover:bg-gray-700">Móvil (375px)</button>
                <button type="button" id="btn-close-web-preview" class="ml-2 text-xs text-gray-400 hover:text-white px-2 py-1">Cerrar ✕</button>
            </div>
        </div>

        <div class="p-4 sm:p-6 bg-gray-950 flex justify-center">
            <div id="tinymce-web-preview-frame" class="w-full transition-all duration-200 rounded-2xl bg-gray-900 border border-gray-800 p-5 sm:p-7 shadow-xl">
                <h3 id="tinymce-preview-title" class="text-xl sm:text-2xl font-bold text-white mb-3"></h3>
                <div id="tinymce-preview-meta" class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-gray-400 mb-5 pb-3 border-b border-gray-800"></div>
                <div id="tinymce-preview-body" class="prose prose-invert prose-amber max-w-none text-sm sm:text-base leading-relaxed"></div>
            </div>
        </div>
    </div>

    <!-- Panel: Código HTML Tabulado -->
    <div id="tinymce-html-code-panel" class="hidden rounded-2xl bg-gray-950 border border-emerald-500/40 shadow-2xl overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 bg-gray-900 border-b border-gray-800">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Código HTML Tabulado</span>
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" id="btn-reformat-html" class="px-2.5 py-1 rounded text-[11px] font-semibold bg-gray-800 text-emerald-300 hover:bg-gray-700 border border-gray-700">Re-tabular</button>
                <button type="button" id="btn-copy-html" class="px-2.5 py-1 rounded text-[11px] font-semibold bg-gray-800 text-gray-200 hover:bg-gray-700 border border-gray-700">Copiar HTML</button>
                <button type="button" id="btn-apply-html" class="px-2.5 py-1 rounded text-[11px] font-semibold bg-emerald-600 text-white hover:bg-emerald-500">Aplicar al editor</button>
                <button type="button" id="btn-close-html-code" class="ml-1 text-xs text-gray-400 hover:text-white px-2 py-1">Cerrar ✕</button>
            </div>
        </div>

        <div class="p-3 bg-gray-950">
            <div class="flex rounded-xl border border-gray-800 bg-gray-950 overflow-hidden">
                <pre id="tinymce-html-lines" aria-hidden="true" class="select-none py-3 px-2.5 text-right font-mono text-xs leading-5 text-gray-600 bg-gray-900/60 border-r border-gray-800 min-w-[2.5rem] overflow-hidden"></pre>
                <textarea id="tinymce-html-textarea" spellcheck="false" rows="16"
                    class="w-full py-3 px-3 bg-gray-950 text-emerald-300 font-mono text-xs leading-5 border-0 focus:ring-0 focus:outline-none resize-y overflow-x-auto whitespace-pre"
                    style="tab-size: 2;"></textarea>
            </div>
            <p class="mt-2 text-[11px] text-gray-500">Puedes leer el HTML tabulado o editarlo aquí y pulsar <strong>Aplicar al editor</strong> para actualizar TinyMCE.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var selector = '{{ $selector ?? "#content" }}';
    var toolsWrapper = document.getElementById('tinymce-tools-wrapper');
    var previewPanel = document.getElementById('tinymce-web-preview-panel');
    var previewFrame = document.getElementById('tinymce-web-preview-frame');
    var previewTitle = document.getElementById('tinymce-preview-title');
    var previewMeta = document.getElementById('tinymce-preview-meta');
    var previewBody = document.getElementById('tinymce-preview-body');
    var htmlPanel = document.getElementById('tinymce-html-code-panel');
    var htmlTextarea = document.getElementById('tinymce-html-textarea');
    var htmlLines = document.getElementById('tinymce-html-lines');
    var usedColorsEl = document.getElementById('tinymce-used-colors');
    var copyToast = document.getElementById('tinymce-copy-toast');
    var toastTimer = null;

    function showToast(msg) {
        if (!copyToast) return;
        copyToast.textContent = msg;
        copyToast.classList.remove('opacity-0');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function() {
            copyToast.classList.add('opacity-0');
        }, 1800);
    }

    function copyText(text, label) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function() {
                showToast(label || ('Copiado: ' + text));
            });
        } else {
            var tmp = document.createElement('textarea');
            tmp.value = text;
            document.body.appendChild(tmp);
            tmp.select();
            document.execCommand('copy');
            document.body.removeChild(tmp);
            showToast(label || ('Copiado: ' + text));
        }
    }

    function rgbToHex(colorStr) {
        var m = colorStr.match(/^rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/i);
        if (!m) return null;
        var r = Math.min(255, parseInt(m[1], 10)).toString(16).padStart(2, '0');
        var g = Math.min(255, parseInt(m[2], 10)).toString(16).padStart(2, '0');
        var b = Math.min(255, parseInt(m[3], 10)).toString(16).padStart(2, '0');
        return ('#' + r + g + b).toUpperCase();
    }

    function normalizeColor(raw) {
        if (!raw) return null;
        raw = raw.trim();
        if (/^#[0-9a-f]{3}$/i.test(raw)) {
            return ('#' + raw[1] + raw[1] + raw[2] + raw[2] + raw[3] + raw[3]).toUpperCase();
        }
        if (/^#[0-9a-f]{6}$/i.test(raw)) {
            return raw.toUpperCase();
        }
        if (/^rgba?\(/i.test(raw)) {
            return rgbToHex(raw);
        }
        // Colores CSS con nombre usando el navegador
        if (/^[a-z]+$/i.test(raw) && raw.toLowerCase() !== 'inherit' && raw.toLowerCase() !== 'initial' && raw.toLowerCase() !== 'transparent' && raw.toLowerCase() !== 'currentcolor') {
            var probe = document.createElement('span');
            probe.style.color = raw;
            if (probe.style.color) {
                document.body.appendChild(probe);
                var computed = getComputedStyle(probe).color;
                document.body.removeChild(probe);
                return rgbToHex(computed);
            }
        }
        return null;
    }

    function extractUsedColors(html) {
        var wrapper = document.createElement('div');
        wrapper.innerHTML = html || '';
        var map = {};

        function addColor(hex, role) {
            if (!hex) return;
            if (!map[hex]) {
                map[hex] = { hex: hex, count: 0, roles: {} };
            }
            map[hex].count += 1;
            map[hex].roles[role] = true;
        }

        var nodes = wrapper.querySelectorAll('[style], [color], [bgcolor]');
        nodes.forEach(function(el) {
            if (el.style) {
                if (el.style.color) addColor(normalizeColor(el.style.color), 'Texto');
                if (el.style.backgroundColor) addColor(normalizeColor(el.style.backgroundColor), 'Fondo');
                if (el.style.borderColor) addColor(normalizeColor(el.style.borderColor), 'Borde');
            }
            var colorAttr = el.getAttribute('color');
            if (colorAttr) addColor(normalizeColor(colorAttr), 'Texto');
            var bgAttr = el.getAttribute('bgcolor');
            if (bgAttr) addColor(normalizeColor(bgAttr), 'Fondo');
        });

        return Object.values(map).sort(function(a, b) { return b.count - a.count; });
    }

    function renderUsedColors(html) {
        if (!usedColorsEl) return;
        var colors = extractUsedColors(html);
        usedColorsEl.innerHTML = '';

        if (colors.length === 0) {
            var empty = document.createElement('span');
            empty.className = 'text-xs text-gray-400 italic';
            empty.textContent = 'Sin colores personalizados (usa el texto claro #E5E7EB por defecto de la web)';
            usedColorsEl.appendChild(empty);
            return;
        }

        colors.forEach(function(item) {
            var roles = Object.keys(item.roles).join('/');
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-gray-900 border border-gray-700 hover:border-amber-500/60 text-xs text-gray-200 transition-colors cursor-pointer';
            btn.title = roles + ' · Usado ' + item.count + (item.count === 1 ? ' vez' : ' veces') + ' · Clic para copiar ' + item.hex;
            btn.innerHTML =
                '<span class="w-3 h-3 rounded-sm border border-white/25 shrink-0" style="background-color:' + item.hex + '"></span>' +
                '<span class="font-mono text-[11px]">' + item.hex + '</span>' +
                '<span class="text-[10px] text-gray-400">' + roles + ' ×' + item.count + '</span>';
            btn.addEventListener('click', function() {
                copyText(item.hex, 'Color copiado: ' + item.hex);
            });
            usedColorsEl.appendChild(btn);
        });
    }

    function formatHtml(html) {
        if (!html || !html.trim()) return '';
        var voidTags = { area:1, base:1, br:1, col:1, embed:1, hr:1, img:1, input:1, link:1, meta:1, param:1, source:1, track:1, wbr:1 };
        var tokens = html
            .replace(/>\s+</g, '><')
            .match(/<!--[\s\S]*?-->|<\/?[^>]+>|[^<]+/g) || [];
        var indent = 0;
        var lines = [];

        tokens.forEach(function(token) {
            var trimmed = token.trim();
            if (!trimmed) return;

            if (/^<\//.test(trimmed)) {
                indent = Math.max(0, indent - 1);
                lines.push('  '.repeat(indent) + trimmed);
            } else if (/^<!--/.test(trimmed)) {
                lines.push('  '.repeat(indent) + trimmed);
            } else if (/^</.test(trimmed)) {
                var tagMatch = trimmed.match(/^<([a-zA-Z0-9-]+)/);
                var tagName = tagMatch ? tagMatch[1].toLowerCase() : '';
                var isSelfClosing = /\/>$/.test(trimmed) || !!voidTags[tagName];
                lines.push('  '.repeat(indent) + trimmed);
                if (!isSelfClosing) {
                    indent += 1;
                }
            } else {
                lines.push('  '.repeat(indent) + trimmed);
            }
        });

        return lines.join('\n');
    }

    function updateHtmlLineNumbers() {
        if (!htmlTextarea || !htmlLines) return;
        var count = (htmlTextarea.value.match(/\n/g) || []).length + 1;
        var nums = [];
        for (var i = 1; i <= count; i++) nums.push(i);
        htmlLines.textContent = nums.join('\n');
    }

    function updateWebPreview(editor) {
        if (!previewPanel || previewPanel.classList.contains('hidden')) return;
        var titleInput = document.getElementById('title') || document.getElementById('name');
        var dateInput = document.getElementById('event_date');

        previewTitle.textContent = (titleInput && titleInput.value.trim()) ? titleInput.value.trim() : 'Título de ejemplo en la web';

        var metaParts = [];
        if (dateInput && dateInput.value) {
            metaParts.push('<span class="text-amber-500 font-medium">🎫 Fecha: ' + dateInput.value.replace('T', ' ') + '</span>');
        } else {
            metaParts.push('<span>📅 Vista previa de publicación</span>');
        }
        previewMeta.innerHTML = metaParts.join('');
        previewBody.innerHTML = editor.getContent() || '<p class="text-gray-500 italic">El contenido aparecerá aquí...</p>';
    }

    tinymce.init({
        selector: selector,
        language: 'es',
        plugins: 'code lists link image table media help wordcount fullscreen',
        toolbar: 'undo redo | fontfamily fontsize blocks | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist | link image media table | fullscreen code',
        height: {{ $height ?? 500 }},
        menubar: false,
        valid_elements: '*[*]',
        extended_valid_elements: '*[*]',
        valid_children: '+body[style],+div[style]',
        cleanup: false,
        verify_html: false,
        entity_encoding: 'raw',
        promotion: false,
        branding: false,
        images_upload_handler: function(blobInfo) {
            return new Promise(function(resolve, reject) {
                var formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());

                fetch('/admin/editor/image-upload?editor=tinymce', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                })
                .then(function(response) {
                    return response.json().then(function(data) {
                        if (!response.ok || !data.location) {
                            reject(data.error || 'Error al subir la imagen.');
                            return;
                        }
                        resolve(data.location);
                    });
                })
                .catch(function() {
                    reject('Error de conexión al subir la imagen.');
                });
            });
        },
        setup: function(editor) {
            var refreshTimer = null;
            function syncTools() {
                editor.save();
                clearTimeout(refreshTimer);
                refreshTimer = setTimeout(function() {
                    renderUsedColors(editor.getContent());
                    updateWebPreview(editor);
                }, 150);
            }

            editor.on('init', function() {
                var container = editor.getContainer();
                if (container && toolsWrapper) {
                    container.insertAdjacentElement('afterend', toolsWrapper);
                    toolsWrapper.classList.remove('hidden');
                }
                renderUsedColors(editor.getContent());
            });

            editor.on('change input undo redo NodeChange', syncTools);

            // Eventos de la barra de herramientas personalizada
            document.getElementById('btn-toggle-web-preview').addEventListener('click', function() {
                previewPanel.classList.toggle('hidden');
                if (!previewPanel.classList.contains('hidden')) {
                    updateWebPreview(editor);
                    previewPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });

            document.getElementById('btn-close-web-preview').addEventListener('click', function() {
                previewPanel.classList.add('hidden');
            });

            document.querySelectorAll('.preview-width-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var mode = btn.getAttribute('data-preview-width');
                    document.querySelectorAll('.preview-width-btn').forEach(function(b) {
                        b.className = 'preview-width-btn px-2.5 py-1 rounded text-[11px] font-semibold bg-gray-800 text-gray-300 hover:bg-gray-700';
                    });
                    btn.className = 'preview-width-btn px-2.5 py-1 rounded text-[11px] font-semibold bg-amber-600 text-white';
                    if (mode === 'mobile') {
                        previewFrame.style.maxWidth = '375px';
                    } else {
                        previewFrame.style.maxWidth = '100%';
                    }
                });
            });

            document.getElementById('btn-toggle-html-code').addEventListener('click', function() {
                htmlPanel.classList.toggle('hidden');
                if (!htmlPanel.classList.contains('hidden')) {
                    htmlTextarea.value = formatHtml(editor.getContent());
                    updateHtmlLineNumbers();
                    htmlPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });

            document.getElementById('btn-close-html-code').addEventListener('click', function() {
                htmlPanel.classList.add('hidden');
            });

            document.getElementById('btn-reformat-html').addEventListener('click', function() {
                htmlTextarea.value = formatHtml(htmlTextarea.value);
                updateHtmlLineNumbers();
                showToast('HTML tabulado');
            });

            document.getElementById('btn-copy-html').addEventListener('click', function() {
                copyText(htmlTextarea.value, 'HTML copiado al portapapeles');
            });

            document.getElementById('btn-apply-html').addEventListener('click', function() {
                editor.setContent(htmlTextarea.value);
                editor.save();
                renderUsedColors(editor.getContent());
                updateWebPreview(editor);
                showToast('Cambios aplicados al editor');
            });

            htmlTextarea.addEventListener('input', updateHtmlLineNumbers);
            htmlTextarea.addEventListener('scroll', function() {
                htmlLines.scrollTop = htmlTextarea.scrollTop;
            });
            htmlTextarea.addEventListener('keydown', function(e) {
                if (e.key === 'Tab') {
                    e.preventDefault();
                    var start = this.selectionStart;
                    var end = this.selectionEnd;
                    this.value = this.value.substring(0, start) + '  ' + this.value.substring(end);
                    this.selectionStart = this.selectionEnd = start + 2;
                    updateHtmlLineNumbers();
                }
            });

            var titleEl = document.getElementById('title') || document.getElementById('name');
            var dateEl = document.getElementById('event_date');
            if (titleEl) titleEl.addEventListener('input', function() { updateWebPreview(editor); });
            if (dateEl) dateEl.addEventListener('input', function() { updateWebPreview(editor); });

            document.querySelectorAll('[data-copy-color]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var hex = btn.getAttribute('data-copy-color');
                    copyText(hex, 'Color copiado: ' + hex);
                });
            });
        }
    });
});
</script>
