<?php
/** @var list<array<string, mixed>> $catalogCategories */
?>
<section class="hb-collections" aria-labelledby="collections-title">
    <div class="hb-collections-heading">
        <h1 id="collections-title">Bộ sưu tập</h1>
        <a href="<?= e(catalog_url()) ?>#catalog-list">Tất cả sản phẩm <?= icon('arrow') ?></a>
    </div>
    <?php if ($catalogCategories): ?>
        <?php require __DIR__.'/partials/categories.php'; ?>
    <?php else: ?>
        <p>Bộ sưu tập đang được chuẩn bị.</p>
    <?php endif; ?>
</section>
