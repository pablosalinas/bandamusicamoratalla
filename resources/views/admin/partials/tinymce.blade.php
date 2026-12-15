<!-- TinyMCE Visual Editor -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    tinymce.init({
        selector: '{{ $selector ?? "#content" }}',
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
            editor.on('change input undo redo', function() {
                editor.save();
            });
        }
    });
});
</script>
