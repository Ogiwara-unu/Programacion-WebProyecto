document.addEventListener('DOMContentLoaded', function () {
    var urlInput = document.getElementById('url_imagen');
    var previewImg = document.getElementById('preview_img');
    var previewContainer = document.getElementById('preview_container');

    if (urlInput) {
        urlInput.addEventListener('input', function () {
            var url = this.value.trim();
            if (url.length > 0) {
                if (previewContainer) previewContainer.style.display = 'block';
                if (previewImg) previewImg.src = url;
            } else {
                if (previewContainer) previewContainer.style.display = 'none';
            }
        });
    }
});