<?php
/** @var int $id */
/** @var array $product */
/** @var string $stockClass */
/** @var string $stockText */
/** @var list<array<string, mixed>> $attributes */
?>
<section class="page-heading detail-heading">
    <div>
        <h1>Chi tiết sản phẩm</h1>
    </div>
    <?php if (\App\Core\Auth::isAdmin()): ?>
        <div class="heading-actions">
            <form
                action="index.php"
                method="post"
                data-confirm="Xóa sản phẩm này và toàn bộ thuộc tính liên quan?"
            ><?= \App\Core\Auth::csrfInput() ?>
                <input type="hidden" name="action" value="product_delete">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <button class="button secondary text-danger"><?= icon('trash') ?> Xóa</button>
            </form>
            <a class="button primary" href="<?= e(url('product_form', ['id' => $id])) ?>"><?= icon('edit') ?> Chỉnh sửa</a>
        </div>
    <?php endif; ?>
</section>
<div class="detail-grid">
    <div class="detail-image-panel">
        <img src="<?= e(image_path($product['image_path'])) ?>" alt="<?= e($product['product_name']) ?>">
    </div>
    <section class="panel detail-info">
        <span class="product-category"><?= e($product['category_name']) ?></span>
        <h2><?= e($product['product_name']) ?></h2>
        <div class="detail-meta">
            <?php if ($product['is_bestseller']): ?>
                <span class="badge visible">Bán chạy</span>
            <?php endif; ?>
            <span class="badge <?= $stockClass ?>"><?= $stockText ?></span>
            <?php if (\App\Core\Auth::isAdmin()): ?>
                <span class="badge <?= $product['status'] === 'active'?'visible':'hidden' ?>"><?= $product['status'] === 'active'?'Đang hiển thị':'Đang ẩn' ?></span>
            <?php endif; ?>
            <span class="muted"><?= e($product['product_code']) ?></span>
        </div>
        <div class="detail-price"><?= money($product['price']) ?>
            <small>/ <?= e($product['unit']) ?></small>
        </div>
        <p class="detail-description"><?= nl2br(e($product['description']?:'Sản phẩm chưa có mô tả.')) ?></p>
        <div class="detail-data">
            <div>
                <span>Thương hiệu</span>
                <strong><?= e($product['brand_name']?:'Chưa cập nhật') ?></strong>
            </div>
            <div>
                <span>Số lượng hiện có</span>
                <strong><?= number($product['quantity']) ?>
                <?= e($product['unit']) ?></strong>
            </div>
            <?php if (\App\Core\Auth::isAdmin()): ?>
                <div>
                    <span>Ngưỡng cảnh báo</span>
                    <strong><?= number($product['low_stock_threshold']) ?>
                    <?= e($product['unit']) ?></strong>
                </div>
            <?php endif; ?>
            <div>
                <span>Cập nhật gần nhất</span>
                <strong><?= date('d/m/Y', strtotime($product['updated_at'])) ?></strong>
            </div>
        </div>
        <?php if (\App\Core\Auth::isAdmin()): ?>
            <a class="detail-stock-link" href="<?= e(url('inventory', ['q' => $product['product_code']])) ?>"><?= icon('stock') ?> Điều chỉnh tồn kho <?= icon('arrow') ?></a>
        <?php endif; ?>
    </section>
</div>
<section class="panel attribute-panel">
    <div class="panel-heading">
        <div>
            <h2>Thuộc tính</h2>
        </div>
        <span class="count-bubble"><?= count($attributes) ?></span>
    </div>
    <?php if ($attributes): ?>
        <dl class="attribute-list">
            <?php foreach ($attributes as $a): ?>
                <div>
                    <dt><?= e($a['attribute_name']) ?>
                    </dt>
                    <dd><?= e($a['attribute_value']) ?>
                    </dd>
                </div>
            <?php endforeach; ?>
        </dl>
    <?php else: ?>
        <p class="panel-empty">Chưa có thuộc tính bổ sung.</p>
    <?php endif; ?>
</section>
