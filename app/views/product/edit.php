<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-9 col-md-11">
        <div class="form-card">
            <div class="form-card-header">
                <h4>
                    <span class="header-icon yellow"><i class="fas fa-pen-to-square"></i></span>
                    Sửa sản phẩm
                </h4>
            </div>
            <div class="form-card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/Product/update" enctype="multipart/form-data" onsubmit="return validateForm();">
                    <input type="hidden" name="id" value="<?php echo $product->id; ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label"><i class="fas fa-tag"></i>Tên sản phẩm</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label"><i class="fas fa-align-left"></i>Mô tả</label>
                        <textarea id="description" name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label"><i class="fas fa-money-bill-wave"></i>Giá (VNĐ)</label>
                        <div class="input-group">
                            <input type="text" id="price" name="price" class="form-control" inputmode="numeric"
                                   value="<?php echo number_format((float)$product->price, 0, ',', '.'); ?>" required autocomplete="off">
                            <span class="input-group-text fw-bold" style="color:var(--color-price);">VNĐ</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label"><i class="fas fa-folder"></i>Danh mục</label>
                        <div class="d-flex gap-2">
                            <select id="category_id" name="category_id" class="form-select" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>" <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" class="btn-icon" data-bs-toggle="modal" data-bs-target="#addCategoryModal" title="Thêm danh mục mới">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button type="button" class="btn-icon btn-icon-danger" id="btnDeleteCategory" title="Xóa danh mục đang chọn">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                    <!-- ============ MEDIA MANAGER ============ -->
                    <div class="mb-4 media-manager">
                        <div class="media-manager__label">
                            <i class="fas fa-photo-film"></i>
                            Media sản phẩm
                            <?php
                                $totalMedia = count($productImages ?? []) + (!empty($product->video) ? 1 : 0);
                            ?>
                            <span class="media-count" id="mediaCount"><?php echo $totalMedia; ?></span>
                        </div>

                        <div class="media-manager__body">
                            <!-- ▸ LEFT: Media Grid (existing + new previews) -->
                            <div class="media-manager__left">
                                <div class="media-grid" id="mediaGrid">
                                    <?php if (!empty($productImages)): ?>
                                        <?php foreach ($productImages as $img): ?>
                                            <div class="media-item" id="media-img-<?php echo $img->id; ?>" data-media-type="image">
                                                <img src="/<?php echo htmlspecialchars($img->image_path, ENT_QUOTES, 'UTF-8'); ?>" alt="Ảnh sản phẩm">
                                                <button type="button" class="media-item__delete" onclick="removeExistingImage(<?php echo $img->id; ?>)" title="Xóa ảnh này">
                                                    <i class="fas fa-xmark"></i>
                                                </button>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php if (!empty($product->video)): ?>
                                        <div class="media-item" id="media-video-existing" data-media-type="video">
                                            <video src="/<?php echo htmlspecialchars($product->video, ENT_QUOTES, 'UTF-8'); ?>"
                                                   muted playsinline preload="metadata"></video>
                                            <div class="media-item__play" onclick="openVideoLightbox('/<?php echo htmlspecialchars($product->video, ENT_QUOTES, 'UTF-8'); ?>')">
                                                <div class="media-item__play-circle"><i class="fas fa-play" style="margin-left:2px;"></i></div>
                                            </div>
                                            <span class="media-item__video-tag"><i class="fas fa-play"></i> Video</span>
                                            <button type="button" class="media-item__delete" onclick="removeExistingVideo()" title="Xóa video">
                                                <i class="fas fa-xmark"></i>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <!-- New previews append here dynamically -->
                            </div>

                            <!-- ▸ RIGHT: Compact Drop Zones -->
                            <div class="media-manager__right">
                                <div class="media-dropzone-mini" id="imageDropzone">
                                    <div class="media-dropzone-mini__icon"><i class="fas fa-cloud-arrow-up"></i></div>
                                    <div class="media-dropzone-mini__title">Thêm ảnh</div>
                                    <div class="media-dropzone-mini__hint">Kéo thả hoặc <strong onclick="document.getElementById('imageFileInput').click();">chọn file</strong><br>JPG, PNG, GIF</div>
                                    <input type="file" id="imageFileInput" name="images[]" accept="image/*" multiple>
                                </div>
                                <div class="media-dropzone-mini" id="videoDropzone">
                                    <div class="media-dropzone-mini__icon"><i class="fas fa-film"></i></div>
                                    <div class="media-dropzone-mini__title">Thêm video</div>
                                    <div class="media-dropzone-mini__hint">Kéo thả hoặc <strong onclick="document.getElementById('videoFileInput').click();">chọn file</strong><br>MP4, WEBM ≤50MB</div>
                                    <input type="file" id="videoFileInput" name="video" accept="video/mp4,video/webm,video/ogg">
                                </div>
                            </div>
                        </div>

                        <!-- Hidden inputs for deferred deletion -->
                        <div id="deletedIdsContainer"></div>
                        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product->image ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="existing_video" id="existingVideoInput" value="<?php echo htmlspecialchars($product->video ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="delete_video" id="deleteVideoFlag" value="0">
                    </div>
                    <!-- ============ END MEDIA MANAGER ============ -->

                    <!-- Video Lightbox Player -->
                    <div class="video-lightbox" id="videoLightbox">
                        <div class="video-lightbox__backdrop" onclick="closeVideoLightbox()"></div>
                        <div class="video-lightbox__content">
                            <button type="button" class="video-lightbox__close" onclick="closeVideoLightbox()"><i class="fas fa-xmark"></i></button>
                            <video id="lightboxVideo" controls playsinline preload="none"></video>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-modern btn-warning-modern">
                            <i class="fas fa-save"></i>Lưu thay đổi
                        </button>
                        <a href="/Product/" class="btn-modern btn-ghost">
                            <i class="fas fa-arrow-left"></i>Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Thêm Danh Mục Mới -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-clean">
            <div class="modal-header">
                <h5 class="modal-title">
                    <span class="modal-icon"><i class="fas fa-folder-plus"></i></span>
                    Thêm danh mục mới
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="categoryAlert" class="d-none"></div>
                <div class="mb-3">
                    <label for="newCategoryName" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                    <input type="text" id="newCategoryName" class="form-control" placeholder="Nhập tên danh mục..." maxlength="255">
                </div>
                <div class="mb-3">
                    <label for="newCategoryDesc" class="form-label">Mô tả <small class="text-muted">(không bắt buộc)</small></label>
                    <textarea id="newCategoryDesc" class="form-control" rows="2" placeholder="Nhập mô tả danh mục..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modern btn-ghost btn-sm-modern" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>Hủy
                </button>
                <button type="button" class="btn-modern btn-success-modern btn-sm-modern" id="btnSaveCategory">
                    <i class="fas fa-save"></i>Lưu danh mục
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btnSaveCategory').addEventListener('click', function () {
    const btn = this;
    const nameInput = document.getElementById('newCategoryName');
    const descInput = document.getElementById('newCategoryDesc');
    const alertDiv = document.getElementById('categoryAlert');
    const name = nameInput.value.trim();
    const description = descInput.value.trim();

    alertDiv.className = 'd-none';
    alertDiv.textContent = '';

    if (!name) {
        alertDiv.className = 'alert alert-warning';
        alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Vui lòng nhập tên danh mục.';
        nameInput.focus();
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang lưu...';

    const formData = new FormData();
    formData.append('name', name);
    formData.append('description', description);

    fetch('/Category/store', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const select = document.getElementById('category_id');
            const option = new Option(data.category.name, data.category.id, true, true);
            select.add(option);
            alertDiv.className = 'alert alert-success';
            alertDiv.innerHTML = '<i class="fas fa-check-circle me-1"></i>' + data.message;
            nameInput.value = '';
            descInput.value = '';
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('addCategoryModal')).hide();
                alertDiv.className = 'd-none';
            }, 1000);
        } else {
            alertDiv.className = 'alert alert-danger';
            alertDiv.innerHTML = '<i class="fas fa-times-circle me-1"></i>' + data.message;
        }
    })
    .catch(() => {
        alertDiv.className = 'alert alert-danger';
        alertDiv.innerHTML = '<i class="fas fa-times-circle me-1"></i>Có lỗi xảy ra. Vui lòng thử lại.';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save me-1"></i>Lưu danh mục';
    });
});

document.getElementById('addCategoryModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('newCategoryName').value = '';
    document.getElementById('newCategoryDesc').value = '';
    const a = document.getElementById('categoryAlert');
    a.className = 'd-none';
    a.textContent = '';
});

// ============================================================
//  AJAX — Delete Category
// ============================================================
document.getElementById('btnDeleteCategory').addEventListener('click', function () {
    const select = document.getElementById('category_id');
    const selectedOption = select.options[select.selectedIndex];

    if (!selectedOption || !selectedOption.value || selectedOption.disabled) {
        alert('Vui lòng chọn một danh mục để xóa.');
        return;
    }

    const catId = selectedOption.value;
    const catName = selectedOption.textContent.trim();

    if (!confirm('Bạn có chắc muốn xóa danh mục "' + catName + '"?\n\nLưu ý: Không thể xóa danh mục đang chứa sản phẩm.')) {
        return;
    }

    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const formData = new FormData();
    formData.append('id', catId);

    fetch('/Category/destroy', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            selectedOption.remove();
            if (select.options.length > 0) {
                select.selectedIndex = 0;
            }
            alert(data.message);
        } else {
            alert(data.message);
        }
    })
    .catch(() => {
        alert('Có lỗi xảy ra. Vui lòng thử lại.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-trash-alt"></i>';
    });
});

// ============================================================
//  MEDIA MANAGER — Horizontal Layout, Lightbox, Deferred Delete
// ============================================================
(function () {
    'use strict';

    const mediaGrid        = document.getElementById('mediaGrid');
    const deletedContainer = document.getElementById('deletedIdsContainer');
    const mediaCountEl     = document.getElementById('mediaCount');

    let deletedIds = [];

    function updateMediaCount() {
        const visible = mediaGrid.querySelectorAll('.media-item:not(.is-removing)').length;
        mediaCountEl.textContent = visible;
    }

    // ──────────────────────────────
    //  VIDEO LIGHTBOX
    // ──────────────────────────────
    const lightbox      = document.getElementById('videoLightbox');
    const lightboxVideo = document.getElementById('lightboxVideo');

    window.openVideoLightbox = function (src) {
        lightboxVideo.src = src;
        lightbox.classList.add('is-open');
        lightboxVideo.play().catch(function(){});
        document.body.style.overflow = 'hidden';
    };
    window.closeVideoLightbox = function () {
        lightboxVideo.pause();
        lightboxVideo.removeAttribute('src');
        lightbox.classList.remove('is-open');
        document.body.style.overflow = '';
    };
    // Close on ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
            closeVideoLightbox();
        }
    });

    // ──────────────────────────────
    //  REMOVE EXISTING IMAGE (deferred)
    // ──────────────────────────────
    window.removeExistingImage = function (imageId) {
        const el = document.getElementById('media-img-' + imageId);
        if (!el) return;
        el.classList.add('is-removing');
        setTimeout(function () { el.style.display = 'none'; }, 350);
        deletedIds.push(imageId);
        const inp = document.createElement('input');
        inp.type = 'hidden';
        inp.name = 'deleted_ids[]';
        inp.value = imageId;
        deletedContainer.appendChild(inp);
        updateMediaCount();
    };

    // ──────────────────────────────
    //  REMOVE EXISTING VIDEO (deferred)
    // ──────────────────────────────
    window.removeExistingVideo = function () {
        const el = document.getElementById('media-video-existing');
        if (!el) return;
        el.classList.add('is-removing');
        setTimeout(function () { el.style.display = 'none'; }, 350);
        document.getElementById('existingVideoInput').value = '';
        document.getElementById('deleteVideoFlag').value = '1';
        updateMediaCount();
    };

    // ──────────────────────────────
    //  IMAGE DROPZONE
    // ──────────────────────────────
    const imgDropzone = document.getElementById('imageDropzone');
    const imgInput    = document.getElementById('imageFileInput');
    let imgDataTransfer = new DataTransfer();

    function addImagesToGrid(files) {
        Array.from(files).forEach(function (file) {
            if (!file.type.startsWith('image/')) return;
            imgDataTransfer.items.add(file);

            const reader = new FileReader();
            reader.onload = function (e) {
                const item = document.createElement('div');
                item.className = 'media-item';
                item.dataset.mediaType = 'new-image';
                item.innerHTML =
                    '<img src="' + e.target.result + '" alt="Preview">' +
                    '<span class="media-item__new-badge">Mới</span>' +
                    '<button type="button" class="media-item__delete" title="Bỏ chọn"><i class="fas fa-xmark"></i></button>';
                item.querySelector('.media-item__delete').addEventListener('click', function () {
                    item.classList.add('is-removing');
                    setTimeout(function () { item.remove(); rebuildImageDT(); updateMediaCount(); }, 350);
                });
                mediaGrid.appendChild(item);
                updateMediaCount();
            };
            reader.readAsDataURL(file);
        });
        syncImageInput();
    }

    function rebuildImageDT() {
        imgDataTransfer = new DataTransfer();
        syncImageInput();
    }

    function syncImageInput() {
        imgInput.files = imgDataTransfer.files;
    }

    ['dragenter', 'dragover'].forEach(function (ev) {
        imgDropzone.addEventListener(ev, function (e) { e.preventDefault(); imgDropzone.classList.add('is-dragover'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        imgDropzone.addEventListener(ev, function () { imgDropzone.classList.remove('is-dragover'); });
    });
    imgDropzone.addEventListener('drop', function (e) { e.preventDefault(); addImagesToGrid(e.dataTransfer.files); });
    imgDropzone.addEventListener('click', function (e) { if (e.target.tagName !== 'STRONG') imgInput.click(); });
    imgInput.addEventListener('change', function () { addImagesToGrid(this.files); });

    // ──────────────────────────────
    //  VIDEO DROPZONE
    // ──────────────────────────────
    const vidDropzone = document.getElementById('videoDropzone');
    const vidInput    = document.getElementById('videoFileInput');

    function addVideoToGrid(file) {
        if (!file.type.startsWith('video/')) return;
        // Remove any previous new-video preview
        mediaGrid.querySelectorAll('[data-media-type="new-video"]').forEach(function (el) { el.remove(); });

        const url = URL.createObjectURL(file);
        const item = document.createElement('div');
        item.className = 'media-item';
        item.dataset.mediaType = 'new-video';
        item.innerHTML =
            '<video src="' + url + '" muted playsinline preload="metadata"></video>' +
            '<div class="media-item__play" onclick="openVideoLightbox(\'' + url + '\')">' +
            '  <div class="media-item__play-circle"><i class="fas fa-play" style="margin-left:2px;"></i></div>' +
            '</div>' +
            '<span class="media-item__video-tag"><i class="fas fa-play"></i> Mới</span>' +
            '<button type="button" class="media-item__delete" title="Bỏ chọn"><i class="fas fa-xmark"></i></button>';
        item.querySelector('.media-item__delete').addEventListener('click', function () {
            item.classList.add('is-removing');
            setTimeout(function () { item.remove(); vidInput.value = ''; updateMediaCount(); }, 350);
        });
        mediaGrid.appendChild(item);
        updateMediaCount();
    }

    ['dragenter', 'dragover'].forEach(function (ev) {
        vidDropzone.addEventListener(ev, function (e) { e.preventDefault(); vidDropzone.classList.add('is-dragover'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        vidDropzone.addEventListener(ev, function () { vidDropzone.classList.remove('is-dragover'); });
    });
    vidDropzone.addEventListener('drop', function (e) {
        e.preventDefault();
        if (e.dataTransfer.files.length > 0) {
            const dt = new DataTransfer();
            dt.items.add(e.dataTransfer.files[0]);
            vidInput.files = dt.files;
            addVideoToGrid(e.dataTransfer.files[0]);
        }
    });
    vidDropzone.addEventListener('click', function (e) { if (e.target.tagName !== 'STRONG') vidInput.click(); });
    vidInput.addEventListener('change', function () { if (this.files.length > 0) addVideoToGrid(this.files[0]); });

    // Initial count
    updateMediaCount();
})();

// --- Price Currency Formatting ---
(function () {
    const priceInput = document.getElementById('price');
    function formatVND(value) {
        let digits = value.replace(/\D/g, '');
        if (digits === '') return '';
        return parseInt(digits, 10).toLocaleString('vi-VN');
    }
    // Format on load (already formatted from PHP, but ensure consistency)
    priceInput.value = formatVND(priceInput.value);
    priceInput.addEventListener('input', function () {
        const pos = this.selectionStart;
        const oldLen = this.value.length;
        this.value = formatVND(this.value);
        const newLen = this.value.length;
        this.setSelectionRange(pos + (newLen - oldLen), pos + (newLen - oldLen));
    });
    // On form submit, strip dots so backend receives raw number
    priceInput.closest('form').addEventListener('submit', function () {
        priceInput.value = priceInput.value.replace(/\./g, '');
    });
})();
</script>

<?php include 'app/views/shares/footer.php'; ?>
