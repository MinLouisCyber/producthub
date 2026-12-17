<?php
/** @var string $catalogTitle */
/** @var array|null $selectedCategory */
/** @var list<array<string, mixed>> $products */
/** @var int $total */
/** @var int $offset */
/** @var int $perPage */
/** @var int $pageNumber */
/** @var array $catalogParams */
?>
<?php if ($pageNumber === 1 && trim($_GET['q'] ?? '') === ''): ?>
    <?php
    $collectionBanners = [
        'Áo' => 'tops',
        'Quần' => 'trousers-new',
        'Đầm' => 'dresses-jumpsuits-new',
        'Chân váy' => 'skirts-shorts-new',
        'Áo khoác' => 'outer-wear-new',
        'Đồ bộ' => 'out-about-collection',
    ];
    $banner = $collectionBanners[$selectedCategory['category_name'] ?? 'Áo'] ?? null;
    ?>
    <?php if ($banner): ?>
        <img class="collection-banner" src="assets/images/<?= e($banner) ?>-banner.jpg"
             alt="<?= e($catalogTitle) ?>" fetchpriority="high">
    <?php endif; ?>
<?php endif; ?>
<section class="store-section store-catalog" id="catalog-list">
    <div class="catalog-toolbar">
        <div class="catalog-heading">
            <h1><?= e(($selectedCategory['category_name'] ?? '') === 'Áo' ? 'TOPS (New)' : $catalogTitle) ?></h1>
        </div>
    </div>
    <nav class="collection-sort" aria-label="Sắp xếp sản phẩm">
        <span>Sắp xếp theo:</span>
        <?php foreach (['price_asc'=>'Giá tăng dần','price_desc'=>'Giá giảm dần','oldest'=>'Cũ nhất','newest'=>'Mới nhất','featured'=>'Bán chạy nhất'] as $key=>$label): ?>
            <a href="<?= e(catalog_url('products', array_merge($catalogParams, ['sort'=>$key]))) ?>#catalog-list"
               <?= ($_GET['sort'] ?? '') === $key ? 'aria-current="true"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <?php if ($products): ?>
        <div class="store-product-grid" id="catalog-results">
            <?php foreach ($products as $product): ?>
                <?php require __DIR__.'/partials/card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="store-empty"><?= icon('search') ?>
            <h2>Chưa tìm thấy thiết kế phù hợp.</h2>
            <p>Thử một từ khóa khác hoặc điều chỉnh bộ lọc.</p>
            <a class="store-button store-button-outline" href="<?= e(catalog_url()) ?>">Khám phá tất cả</a>
        </div>
    <?php endif; ?>
    <div class="store-pagination-bar">
        <span><?= $total?'Hiển thị '.($offset+1).'–'.min($offset+$perPage, $total).' / '.$total.' thiết kế':'0 thiết kế' ?></span>
        <nav class="store-pagination" aria-label="Phân trang">
            <?php $lastPage=max(1,(int)ceil($total/$perPage)); if($pageNumber>1): ?>
            <a href="<?= e(catalog_url('products', array_merge($catalogParams, ['p' => $pageNumber-1]))) ?>" aria-label="Trang trước"><?= icon('back') ?></a>
        <?php endif; ?>
        <?php for ($n=max(1,$pageNumber-2);$n<=min($lastPage,$pageNumber+2);$n++): ?>
            <a href="<?= e(catalog_url('products', array_merge($catalogParams, ['p' => $n]))) ?>" <?= $n === $pageNumber?'aria-current="page"':'' ?>><?= $n ?></a>
        <?php endfor; ?>
        <?php if ($pageNumber<$lastPage): ?>
            <a href="<?= e(catalog_url('products', array_merge($catalogParams, ['p' => $pageNumber+1]))) ?>" aria-label="Trang sau"><?= icon('arrow') ?></a>
        <?php endif; ?>
    </nav>
</div>
</section>
