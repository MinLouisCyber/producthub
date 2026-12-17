<?php
/** @var array $galleryCategories */
// Chọn ảnh bìa cho các nhóm ảnh mẫu. Giữ ảnh riêng của danh mục mới.
$covers = [
    'fashion-top-01.jpg' => 'fashion-top-03.jpg',
    'fashion-trouser-01.jpg' => 'fashion-trouser-03.jpg',
    'fashion-dress-01.jpg' => 'fashion-dress-02.jpg',
    'fashion-jacket-01.jpg' => 'fashion-jacket-03.jpg',
    'fashion-set-01.jpg' => 'fashion-set-02.jpg',
];
?>
<div class="hb-gallery">
    <?php foreach ($galleryCategories as $index => $category): ?>
        <?php
        $cover = image_path($category['image_path']);
        $file = basename($cover);
        if ($cover === 'assets/images/'.$file && isset($covers[$file]) && is_file(PUBLIC_ROOT.'/assets/images/'.$covers[$file])) {
            $cover = 'assets/images/'.$covers[$file];
        }
        ?>
        <a class="hb-category" href="<?= e(catalog_url('products', ['category' => $category['category_id']])) ?>">
            <span class="hb-cover">
                <img src="<?= e($cover) ?>" alt="" loading="<?= $index < 3 ? 'eager' : 'lazy' ?>">
            </span>
            <span class="hb-label"><?= e($category['category_name']) ?>
                <small><?= (int)$category['product_count'] ?> sản phẩm</small>
            </span>
        </a>
    <?php endforeach; ?>
</div>
