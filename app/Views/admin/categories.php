<?php
/** @var list<array<string, mixed>> $categories */
/** @var array|null $editing */
?>
<section class="page-heading">
    <div>
        <h1>Danh mục
            <span class="heading-count"><?= count($categories) ?></span>
        </h1>
    </div>
</section>
<div class="category-page-grid">
    <div class="category-cards panel">
        <?php foreach ($categories as $index => $c): ?>
            <article class="category-card">
                <div class="category-copy"><h2><?= e($c['category_name']) ?>
                </h2>
                <?php if ($c['description']): ?><p><?= e($c['description']) ?></p><?php endif; ?></div>
                <div class="category-card-bottom">
                    <a href="<?= e(url('products', ['category' => $c['category_id']])) ?>">
                        <b><?= (int)$c['product_count'] ?></b> sản phẩm <?= icon('arrow') ?></a>
                    <div class="row-actions">
                        <a
                            class="icon-button"
                            href="<?= e(url('categories', ['edit' => $c['category_id']])) ?>#category-editor"
                            aria-label="Sửa <?= e($c['category_name']) ?>"
                        ><?= icon('edit') ?></a>
                        <form
                            action="index.php"
                            method="post"
                            data-confirm="Xóa danh mục “<?= e($c['category_name']) ?>”? Danh mục chỉ xóa được khi không còn sản phẩm."
                        ><?= \App\Core\Auth::csrfInput() ?>
                            <input type="hidden" name="action" value="category_delete">
                            <input type="hidden" name="category_id" value="<?= $c['category_id'] ?>">
                            <button class="icon-button delete-button" aria-label="Xóa <?= e($c['category_name']) ?>"><?= icon('trash') ?></button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        <?php if (!$categories): ?>
            <div class="panel empty-state">
                <span><?= icon('layers') ?></span>
                <h2>Tạo danh mục đầu tiên</h2>
                <p>Nhập tên danh mục để bắt đầu.</p>
            </div>
        <?php endif; ?>
    </div>
    <section class="panel category-form" id="category-editor">
        <div class="panel-heading">
            <div>
                <h2><?= $editing?'Chỉnh sửa danh mục':'Thêm danh mục' ?></h2>

            </div>
        </div>
        <form action="index.php" method="post" class="form-fields"><?= \App\Core\Auth::csrfInput() ?>
            <input type="hidden" name="action" value="category_save">
            <input type="hidden" name="category_id" value="<?= $editing['category_id'] ?? 0 ?>">
            <label>Tên danh mục
                <span class="required">*</span>
                <input
                    name="category_name"
                    required
                    maxlength="100"
                    value="<?= e(old('category_name', $editing['category_name'] ?? '')) ?>"
                    placeholder="VD: Đầm dự tiệc"
                >
            </label>
            <small class="field-error"><?= e(field_error('category_name')) ?></small>
            <label>Mô tả
                <textarea name="description" rows="3" maxlength="255" placeholder="Không bắt buộc"><?= e(old('description', $editing['description'] ?? '')) ?></textarea>
            </label>
            <small class="field-error"><?= e(field_error('description')) ?></small>
            <button class="button primary"><?= icon($editing?'check':'plus') ?>
            <?= $editing?'Lưu thay đổi':'Thêm danh mục' ?></button>
            <?php if ($editing): ?>
                <a href="<?= e(url('categories')) ?>" class="button ghost">Hủy chỉnh sửa</a>
            <?php endif; ?>
        </form>
    </section>
</div>
