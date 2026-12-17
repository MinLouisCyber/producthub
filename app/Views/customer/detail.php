<?php
/** @var list<array<string, mixed>> $attributes */
/** @var array $product */
/** @var list<array<string, mixed>> $relatedProducts */
$spec = array_column($attributes,'attribute_value','attribute_name');
$sizes = preg_split('~\s*[/,;|]\s*~u', $spec['Kích thước'] ?? '', -1, PREG_SPLIT_NO_EMPTY);
$colour = $spec['Màu sắc'] ?? '';
$material = $spec['Chất liệu'] ?? '';
$swatches = ['Trắng'=>'white','Đen'=>'black','Kem'=>'ivory','Be'=>'beige','Nâu'=>'brown','Xanh'=>'blue','Hồng'=>'pink','Đỏ'=>'red','Xám'=>'gray','Vàng'=>'gold'];
?>
<nav class="lb-crumb" aria-label="Đường dẫn">
    <a href="<?= e(catalog_url('products',['category'=>$product['category_id']])) ?>"><?= e($product['category_name']==='Áo'?'TOPS (New)':$product['category_name']) ?></a>
    <span>/</span> <?= e($product['product_name']) ?>
</nav>
<section class="lb-detail">
    <div class="lb-photo"><img draggable="false" alt="<?= e($product['product_name']) ?>" src="<?= e(image_path($product['image_path'])) ?>" fetchpriority="high"></div>
    <div class="lb-info">
        <h1><?= e($product['product_name']) ?></h1>
        <small>SKU: <?= e($product['product_code']) ?></small>
        <div class="lb-price"><?= number_format((float)$product['price']) ?>₫</div>
        <?php if ($colour): ?>
            <div class="lb-row">Màu sắc: <span id="color-name"><?= e($colour) ?></span>
              <div class="lb-chip"><svg width="40" height="40" aria-hidden="true"><circle cx="20" cy="20" r="17" fill="<?= e($swatches[$colour] ?? '#eee') ?>"/></svg></div>
            </div>
        <?php endif; ?>
        <?php if ($sizes): ?>
            <div class="lb-row">Kích thước:
              <div class="lb-options"><?php foreach ($sizes as $index=>$size): ?>
                <button type="button" aria-pressed="<?= $index?'false':'true' ?>"><?= e($size) ?></button>
              <?php endforeach; ?></div>
            </div>
        <?php endif; ?>
        <?php if ($material): ?><div class="lb-row">Vật liệu:<div><span class="lb-material"><?= e($material) ?></span></div></div><?php endif; ?>
        <div class="lb-qty">Số lượng: <button aria-label="Giảm số lượng">-</button><input aria-label="Số lượng" type="number" value="1" min="1" max="99"><button aria-label="Tăng số lượng">+</button></div>
        <div class="lb-actions">
            <button id="add-item" data-id="<?= (int)$product['product_id'] ?>" data-price="<?= (float)$product['price'] ?>" <?= !$product['available']?'disabled':'' ?>><?= $product['available']?'THÊM VÀO GIỎ HÀNG':'HẾT HÀNG' ?></button>
            <?php if ($sizes): ?><button data-open="sizes">BẢNG SIZE</button><?php endif; ?>
        </div>
        <h2>THÔNG TIN SẢN PHẨM</h2>
        <p><?= e(mb_strtoupper($product['product_name'])) ?><br><?= nl2br(e($product['description'] ?: '')) ?></p>
        <?php foreach ($spec as $key=>$value): ?><div><?= e($key) ?>: <?= e($value) ?></div><?php endforeach; ?>
    </div>
</section>
<dialog id="size-chart" aria-label="Bảng kích thước HuMi"><button aria-label="Đóng bảng size">×</button><div class="size-heading">BẢNG SIZE <b>HuMi</b></div><img src="assets/images/size-libe.jpg" alt="Bảng kích thước và hướng dẫn đo HuMi"></dialog>
<?php if ($product['available']): ?><div class="lb-buy"><input type="number" aria-label="Số lượng mua ngay" min="1" max="99" value="1"><button>MUA NGAY</button></div><?php endif; ?>
<?php if ($relatedProducts): ?>
    <section class="lb-related">
        <h2>SẢN PHẨM LIÊN QUAN</h2>
        <div class="store-product-grid">
            <?php foreach ($relatedProducts as $product): ?>
                <?php require __DIR__.'/partials/card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
