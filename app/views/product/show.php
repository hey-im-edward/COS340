<?php include 'app/views/shares/header.php'; ?>

<?php if ($product): ?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/Product/">Sản phẩm</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></li>
            </ol>
        </nav>

        <!-- Detail Card -->
        <div class="detail-card">
            <div class="p-4 p-md-5">
                <div class="row g-4 g-md-5">
                    <!-- Image / Video -->
                    <div class="col-md-5 text-center">
                        <?php $images = $productImages ?? []; ?>
                        <?php if (!empty($images)): ?>
                            <!-- Main Image -->
                            <div id="mainImageWrap" style="border-radius:var(--border-radius-sm); overflow:hidden; background:#f8f9fc;">
                                <img id="mainImage"
                                     src="/<?php echo htmlspecialchars($images[0]->image_path, ENT_QUOTES, 'UTF-8'); ?>"
                                     class="img-fluid"
                                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                                     style="max-height:340px; object-fit:cover; width:100%; cursor:pointer; transition:opacity .3s ease;">
                            </div>
                            <!-- Thumbnail strip -->
                            <?php if (count($images) > 1): ?>
                                <div class="d-flex gap-2 mt-2 justify-content-center flex-wrap">
                                    <?php foreach ($images as $idx => $img): ?>
                                        <img src="/<?php echo htmlspecialchars($img->image_path, ENT_QUOTES, 'UTF-8'); ?>"
                                             class="detail-thumb <?php echo $idx === 0 ? 'active' : ''; ?>"
                                             onclick="switchMainImage(this)"
                                             style="width:60px; height:60px; object-fit:cover; border-radius:10px; cursor:pointer; border:2px solid <?php echo $idx === 0 ? 'var(--color-primary)' : 'var(--border-color)'; ?>; transition:all .2s;">
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="detail-img-placeholder">
                                <i class="fas fa-image fa-4x"></i>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($product->video)): ?>
                            <div class="mt-3">
                                <video src="/<?php echo htmlspecialchars($product->video, ENT_QUOTES, 'UTF-8'); ?>"
                                       controls muted playsinline
                                       style="width:100%; max-height:220px; border-radius:var(--border-radius-sm); background:#000;">
                                </video>
                                <small class="text-muted d-block mt-1"><i class="fas fa-video me-1"></i>Video sản phẩm</small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Info -->
                    <div class="col-md-7 d-flex flex-column justify-content-between">
                        <div>
                            <h2 class="fw-bold mb-2" style="font-size:1.6rem;">
                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                            </h2>
                            <span class="badge-pastel purple mb-3 d-inline-block">
                                <i class="fas fa-folder me-1"></i>
                                <?php echo !empty($product->category_name)
                                    ? htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8')
                                    : 'Chưa có danh mục'; ?>
                            </span>
                            <p style="color:var(--text-secondary); line-height:1.7; margin-top:12px;">
                                <?php echo nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?>
                            </p>
                        </div>

                        <div>
                            <div class="detail-price mb-4">
                                <?php echo number_format($product->price, 0, ',', '.'); ?><span class="price-currency">đ</span>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="/Product/addToCart/<?php echo $product->id; ?>" class="btn-modern btn-success-modern">
                                    <i class="fas fa-cart-plus"></i>Thêm vào giỏ hàng
                                </a>
                                <a href="/Product/edit/<?php echo $product->id; ?>" class="btn-modern btn-warning-modern">
                                    <i class="fas fa-pen-to-square"></i>Sửa
                                </a>
                                <a href="/Product/" class="btn-modern btn-ghost">
                                    <i class="fas fa-arrow-left"></i>Quay lại
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
    <div class="empty-state">
        <i class="fas fa-exclamation-triangle d-block"></i>
        <p>Không tìm thấy sản phẩm!</p>
        <a href="/Product/" class="btn-modern btn-primary-modern">
            <i class="fas fa-arrow-left"></i>Quay lại danh sách
        </a>
    </div>
<?php endif; ?>

<script>
function switchMainImage(thumb) {
    const main = document.getElementById('mainImage');
    if (main) {
        main.style.opacity = '0.3';
        setTimeout(function () {
            main.src = thumb.src;
            main.style.opacity = '1';
        }, 150);
    }
    document.querySelectorAll('.detail-thumb').forEach(function (t) {
        t.style.borderColor = 'var(--border-color)';
        t.classList.remove('active');
    });
    thumb.style.borderColor = 'var(--color-primary)';
    thumb.classList.add('active');
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
