<!-- Shared Media Library Picker Modal -->
<div class="media-picker-modal" id="mediaPickerModal" hidden role="dialog" aria-modal="true" aria-label="Select media asset">
    <div class="media-picker-backdrop" data-close-media-picker></div>
    <div class="media-picker-dialog">
        <div class="media-picker-head">
            <h3>Media Library</h3>
            <button type="button" class="media-picker-close" data-close-media-picker aria-label="Close media picker">&times;</button>
        </div>
        <div class="media-picker-toolbar">
            <select id="mediaPickerCategory" class="form-control" style="max-width:200px;">
                <option value="">All Categories</option>
                <option value="profile">Profile Images</option>
                <option value="project">Project Screenshots</option>
                <option value="article">Article Images</option>
                <option value="general">General</option>
            </select>
            <input type="file" id="mediaPickerUploadFile" accept="image/*" hidden>
            <button type="button" class="btn-admin btn-admin-primary btn-admin-sm" id="mediaPickerUploadBtn">+ Upload Image</button>
        </div>
        <div class="media-picker-grid" id="mediaPickerGrid">
            <p class="muted-note">Loading media library...</p>
        </div>
    </div>
</div>

<script>
(function() {
    if (window.__mediaPickerInit) return;
    window.__mediaPickerInit = true;

    var modal = document.getElementById('mediaPickerModal');
    if (!modal) return;
    var grid = document.getElementById('mediaPickerGrid');
    var catSelect = document.getElementById('mediaPickerCategory');
    var uploadBtn = document.getElementById('mediaPickerUploadBtn');
    var uploadInput = document.getElementById('mediaPickerUploadFile');
    var listUrl = <?= json_encode(url('admin/media/json')) ?>;
    var uploadUrl = <?= json_encode(url('admin/media/upload-json')) ?>;
    var csrfToken = <?= json_encode(csrf_token()) ?>;

    var activeTargetPath = null;
    var activeTargetId = null;
    var activeTargetPreview = null;

    function loadMedia() {
        var cat = catSelect.value;
        var url = cat ? (listUrl + '?category=' + encodeURIComponent(cat)) : listUrl;
        grid.innerHTML = '<p class="muted-note">Loading media...</p>';
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                var items = (res && res.data) ? res.data : [];
                if (!items.length) {
                    grid.innerHTML = '<p class="muted-note">No images in this category yet. Upload one above.</p>';
                    return;
                }
                grid.innerHTML = '';
                items.forEach(function(item) {
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'media-picker-item';
                    btn.innerHTML = '<img src="' + item.url + '" alt="' + (item.alt_text || item.original_name || '') + '"><span>' + (item.original_name || item.filename) + '</span>';
                    btn.addEventListener('click', function() {
                        if (activeTargetPath) {
                            var p = document.getElementById(activeTargetPath);
                            if (p) p.value = item.file_path;
                        }
                        if (activeTargetId) {
                            var idEl = document.getElementById(activeTargetId);
                            if (idEl) idEl.value = item.id;
                        }
                        if (activeTargetPreview) {
                            var prev = document.getElementById(activeTargetPreview);
                            if (prev) prev.innerHTML = '<img src="' + item.url + '" alt="Preview">';
                        }
                        modal.hidden = true;
                    });
                    grid.appendChild(btn);
                });
            })
            .catch(function() {
                grid.innerHTML = '<p class="muted-note">Failed to load media library.</p>';
            });
    }

    document.addEventListener('click', function(e) {
        var opener = e.target.closest('[data-open-media-picker]');
        if (opener) {
            activeTargetPath = opener.getAttribute('data-target-path');
            activeTargetId = opener.getAttribute('data-target-id');
            activeTargetPreview = opener.getAttribute('data-target-preview');
            modal.hidden = false;
            loadMedia();
            return;
        }
        if (e.target.closest('[data-close-media-picker]')) {
            modal.hidden = true;
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.hidden) {
            modal.hidden = true;
        }
    });

    catSelect.addEventListener('change', loadMedia);

    uploadBtn.addEventListener('click', function() {
        uploadInput.click();
    });

    uploadInput.addEventListener('change', function() {
        if (!uploadInput.files || !uploadInput.files[0]) return;
        var fd = new FormData();
        fd.append('file', uploadInput.files[0]);
        fd.append('category', catSelect.value || 'general');
        fd.append('csrf_token', csrfToken);
        fetch(uploadUrl, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res && res.success) {
                    loadMedia();
                } else {
                    alert((res && res.error) ? res.error : 'Upload failed.');
                }
            })
            .catch(function() { alert('Upload failed.'); });
        uploadInput.value = '';
    });
})();
</script>
