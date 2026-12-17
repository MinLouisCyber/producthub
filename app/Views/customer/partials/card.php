<?php
/** @var array $product */
?>
<article class="store-product">
    <div class="lb-tile">
    <a class="store-product-image" href="<?= e(catalog_url('detail', ['id' => $product['product_id']])) ?>">
        <img
            src="<?= e(image_path($product['image_path'])) ?>"
            alt="<?= e($product['product_name']) ?>"
            width="800"
            height="1067"
            loading="lazy"
        >
        <?php if (!(int)$product['available']): ?>
            <span class="store-unavailable">Tạm hết hàng</span>
        <?php elseif (!empty($product['is_bestseller'])): ?>
            <span class="collection-tag">Bán chạy</span>
        <?php endif; ?></a>
    <?php if ($product['available'] && !empty($product['shop_sizes'])): ?>
        <div class="lb-quick" data-id="<?= (int)$product['product_id'] ?>" data-price="<?= (float)$product['price'] ?>" data-color="<?= e($product['shop_color'] ?? '') ?>">
          <?php foreach (preg_split('~\s*[/,;|]\s*~u', $product['shop_sizes'], -1, PREG_SPLIT_NO_EMPTY) as $size): ?>
            <button aria-label="<?= e('Thêm cỡ '.$size.' vào giỏ') ?>"><?= e($size) ?></button>
          <?php endforeach; ?>
        </div>
    <?php endif; ?>
    </div>
    <div class="store-product-body">
        <span class="store-product-category"><?= e($product['category_name']) ?></span>
        <h3>
            <a class="store-product-name" href="<?= e(catalog_url('detail', ['id' => $product['product_id']])) ?>"><?= e($product['product_name']) ?></a>
        </h3>
        <p class="store-product-brand"><?= e($product['brand_name']?:'ProductHub Studio') ?></p>
        <div class="store-product-bottom">
            <span class="store-product-price"><?= number_format((float)$product['price'], 0, '.', ',').'₫' ?></span>
            <a
                class="store-product-detail"
                href="<?= e(catalog_url('detail', ['id' => $product['product_id']])) ?>"
                aria-label="Chi tiết <?= e($product['product_name']) ?>"
            ><?= icon('arrow') ?></a>
        </div>
    </div>
</article>
