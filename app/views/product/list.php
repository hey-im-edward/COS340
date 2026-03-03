<?php include 'app/views/shares/header.php'; ?>

<!-- Page Header -->
<div class="page-header">
    <h2><i class="fas fa-th-large"></i>Danh sách sản phẩm</h2>
    <a href="/Product/add" class="btn-modern btn-success-modern">
        <i class="fas fa-plus"></i>Thêm sản phẩm mới
    </a>
</div>

<?php if (empty($products)): ?>
    <!-- Empty State -->
    <div class="empty-state">
        <i class="fas fa-box-open d-block"></i>
        <p>Chưa có sản phẩm nào trong cửa hàng.</p>
        <a href="/Product/add" class="btn-modern btn-primary-modern">
            <i class="fas fa-plus"></i>Thêm sản phẩm ngay
        </a>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card-clean h-100 d-flex flex-column" data-product-card>
                    <!-- ▸ 4:3 Media Frame -->
                    <div class="product-card__media">
                        <?php
                            $images = $product->images ?? [];
                            $hasImages = !empty($images);
                        ?>
                        <?php if ($hasImages): ?>
                            <?php foreach ($images as $idx => $img): ?>
                                <img src="/<?php echo htmlspecialchars($img->image_path, ENT_QUOTES, 'UTF-8'); ?>"
                                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                                     loading="lazy"
                                     class="product-card__slide <?php echo $idx === 0 ? 'active' : ''; ?>"
                                     data-slide-index="<?php echo $idx; ?>">
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="product-card__placeholder">
                                <i class="fas fa-image"></i>
                                <span>Không có ảnh</span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($product->video)): ?>
                            <video src="/<?php echo htmlspecialchars($product->video, ENT_QUOTES, 'UTF-8'); ?>"
                                   muted loop playsinline preload="none"
                                   data-product-video></video>
                            <div class="product-card__video-badge">
                                <i class="fas fa-play"></i>
                            </div>
                        <?php endif; ?>

                        <?php if ($hasImages && count($images) > 1): ?>
                            <div class="product-card__dots">
                                <?php foreach ($images as $idx => $img): ?>
                                    <span <?php echo $idx === 0 ? 'class="active"' : ''; ?> data-dot="<?php echo $idx; ?>"></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Hover overlay -->
                        <div class="product-card__overlay">
                            <a href="/Product/show/<?php echo $product->id; ?>" class="btn-overlay btn-overlay-primary">
                                <i class="fas fa-eye"></i>Xem chi tiết
                            </a>
                            <a href="/Product/addToCart/<?php echo $product->id; ?>" class="btn-overlay btn-overlay-accent">
                                <i class="fas fa-cart-plus"></i>Thêm vào giỏ
                            </a>
                        </div>
                    </div>

                    <!-- ▸ Card Body -->
                    <div class="card-body d-flex flex-column flex-grow-1">
                        <h5 class="card-title">
                            <a href="/Product/show/<?php echo $product->id; ?>">
                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h5>
                        <p class="card-desc flex-grow-1">
                            <?php echo mb_strimwidth(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'), 0, 80, '...'); ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price-tag">
                                <?php echo number_format($product->price, 0, ',', '.'); ?><span class="price-currency">đ</span>
                            </span>
                            <span class="badge-pastel purple">
                                <?php echo htmlspecialchars($product->category_name ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- ▸ Card Actions -->
                    <div class="card-actions">
                        <a href="/Product/edit/<?php echo $product->id; ?>" class="btn-modern btn-warning-modern btn-sm-modern flex-fill text-center">
                            <i class="fas fa-pen-to-square"></i>Sửa
                        </a>
                        <a href="/Product/delete/<?php echo $product->id; ?>" class="btn-modern btn-danger-modern btn-sm-modern flex-fill text-center"
                           onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                            <i class="fas fa-trash-can"></i>Xóa
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- ▸ Product Card — Video Hover & Image Slideshow JS -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-product-card]').forEach(function (card) {
        const video = card.querySelector('[data-product-video]');
        const slides = card.querySelectorAll('.product-card__slide');
        const dots   = card.querySelectorAll('.product-card__dots span');
        let slideInterval = null;
        let currentSlide = 0;

        function showSlide(index) {
            slides.forEach(function (s, i) {
                s.classList.toggle('active', i === index);
            });
            dots.forEach(function (d, i) {
                d.classList.toggle('active', i === index);
            });
            currentSlide = index;
        }

        // Video hover
        if (video) {
            video.addEventListener('canplay', function () {
                video.classList.add('is-ready');
            }, { once: true });

            card.addEventListener('mouseenter', function () {
                video.play().catch(function () {});
            });
            card.addEventListener('mouseleave', function () {
                video.pause();
                video.currentTime = 0;
            });
        }

        // Image slideshow on hover (only if multiple images & no video)
        if (slides.length > 1) {
            card.addEventListener('mouseenter', function () {
                if (video) return; // Video takes priority
                slideInterval = setInterval(function () {
                    showSlide((currentSlide + 1) % slides.length);
                }, 1500);
            });
            card.addEventListener('mouseleave', function () {
                clearInterval(slideInterval);
                slideInterval = null;
                showSlide(0);
            });

            // Click dots to jump to slide
            dots.forEach(function (dot) {
                dot.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    clearInterval(slideInterval);
                    showSlide(parseInt(this.dataset.dot));
                });
            });
        }
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>
