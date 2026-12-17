<?php
/** @var int $id */
/** @var list<array<string, mixed>> $categories */
/** @var Closure $value */
/** @var list<array<string, mixed>> $attributes */
/** @var bool $catalogBestseller */
/** @var array|null $product */
/*
* Controller nạp sản phẩm, thuộc tính và giá trị form cũ trước khi render.
* e() vẫn escape dữ liệu khi đưa ra HTML; thao tác POST tiếp tục qua index.php.
*/
?>
<section class="page-heading">
    <div>
        <h1><?= $id?'Chỉnh sửa sản phẩm':'Thêm sản phẩm' ?></h1>
    </div>
</section>
<?php if (!$categories): ?>
    <div class="notice info"><?= icon('layers') ?>
        <span>Chưa có danh mục. <a href="<?= e(url('categories')) ?>">Tạo danh mục</a> trước khi thêm sản phẩm.</span>
    </div>
<?php endif; ?>
<form action="index.php" method="post" enctype="multipart/form-data" class="product-form" id="product-form">
    <?= \App\Core\Auth::csrfInput() ?>
    <input type="hidden" name="action" value="product_save">
    <input type="hidden" name="product_id" value="<?= $id ?>">
    <div class="form-main">
        <section class="panel form-panel">
            <div class="form-section-heading">
                <div>
                    <h2>Thông tin cơ bản</h2>
                </div>
            </div>
            <div class="form-fields">
                <label>Tên sản phẩm
                    <span class="required">*</span>
                    <input
                        name="product_name"
                        required
                        maxlength="150"
                        value="<?= e($value('product_name')) ?>"
                        placeholder="Ví dụ: Áo sơ mi dáng rộng"
                    >
                </label>
                <small class="field-error"><?= e(field_error('product_name')) ?></small>
                <div class="form-row">
                    <div>
                        <label>Mã sản phẩm
                            <span class="required">*</span>
                            <input
                                name="product_code"
                                required
                                maxlength="40"
                                value="<?= e($value('product_code')) ?>"
                                placeholder="VD: WF-TOP-001"
                            >
                        </label>
                        <small class="field-error"><?= e(field_error('product_code')) ?></small>
                    </div>
                    <div>
                        <label>Danh mục
                            <span class="required">*</span>
                            <select name="category_id" required>
                                <option value="">Chọn danh mục</option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= $c['category_id'] ?>" <?= (string)$value('category_id') === (string)$c['category_id']?'selected':'' ?>><?= e($c['category_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <small class="field-error"><?= e(field_error('category_id')) ?></small>
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label>Thương hiệu
                            <input name="brand_name" maxlength="100" value="<?= e($value('brand_name')) ?>" placeholder="Tên thương hiệu">
                        </label>
                        <small class="field-error"><?= e(field_error('brand_name')) ?></small>
                    </div>
                    <div>
                        <label>Đơn vị tính
                            <span class="required">*</span>
                            <input
                                name="unit"
                                required
                                maxlength="30"
                                value="<?= e($value('unit', 'chiếc')) ?>"
                                placeholder="cái, chiếc, hộp…"
                            >
                        </label>
                        <small class="field-error"><?= e(field_error('unit')) ?></small>
                    </div>
                </div>
                <label>Mô tả sản phẩm
                    <textarea name="description" rows="3" placeholder="Điểm nổi bật, công dụng và những điều cần biết…"><?= e($value('description')) ?></textarea>
                </label>
                <small class="field-error"><?= e(field_error('description')) ?></small>
            </div>
        </section>
        <section class="panel form-panel">
            <div class="form-section-heading">
                <div>
                    <h2>Giá & tồn kho</h2>
                </div>
            </div>
            <div class="form-fields">
                <label>Giá bán (VNĐ)
                    <span class="required">*</span>
                    <input
                        type="number"
                        name="price"
                        min="0"
                        max="9999999999.99"
                        step="0.01"
                        required
                        value="<?= e($value('price')) ?>"
                        placeholder="0"
                    >
                </label>
                <small class="field-error"><?= e(field_error('price')) ?></small>
                <div class="form-row">
                    <div>
                        <label>Số lượng hiện có
                            <span class="required">*</span>
                            <input
                                type="number"
                                name="quantity"
                                min="0"
                                max="10000000"
                                required
                                value="<?= e($value('quantity', 0)) ?>"
                            >
                        </label>
                        <small class="field-error"><?= e(field_error('quantity')) ?></small>
                    </div>
                    <div>
                        <label>Ngưỡng cảnh báo
                            <span class="required">*</span>
                            <input
                                type="number"
                                name="low_stock_threshold"
                                min="0"
                                max="1000000"
                                required
                                value="<?= e($value('low_stock_threshold', 5)) ?>"
                            >
                        </label>
                        <small class="field-error"><?= e(field_error('low_stock_threshold')) ?></small>
                    </div>
                </div>
                <div class="field-hint"><?= icon('warning') ?>
                    <span>Số lượng bằng 0: hết hàng. Lớn hơn 0 và không vượt ngưỡng: sắp hết hàng.</span>
                </div>
            </div>
        </section>
        <details class="panel form-panel extra-fields" <?= field_error('attributes') || !empty($attributes[0]['attribute_name']) ? 'open' : '' ?>>
            <summary>Thuộc tính <small>Màu sắc, kích thước, chất liệu</small><?= icon('down') ?></summary>
            <div class="form-fields">
                <div class="attribute-labels">
                    <span>Tên thuộc tính</span>
                    <span>Giá trị</span>
                    <span></span>
                </div>
                <div id="attribute-rows">
                    <?php foreach ($attributes as $a): ?>
                        <div class="attribute-row">
                            <input
                                name="attribute_name[]"
                                aria-label="Tên thuộc tính"
                                maxlength="50"
                                value="<?= e($a['attribute_name']) ?>"
                                placeholder="VD: Màu sắc"
                            >
                            <input
                                name="attribute_value[]"
                                aria-label="Giá trị thuộc tính"
                                maxlength="255"
                                value="<?= e($a['attribute_value']) ?>"
                                placeholder="VD: Đen"
                            >
                            <button
                                type="button"
                                class="icon-button remove-attribute"
                                aria-label="Xóa thuộc tính"
                            ><?= icon('close') ?></button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <small class="field-error"><?= e(field_error('attributes')) ?></small>
                <button
                    type="button"
                    id="add-attribute"
                    class="button secondary small-button"
                ><?= icon('plus') ?> Thêm thuộc tính</button>
                <small class="muted">Tối đa 20 thuộc tính, không trùng tên.</small>
            </div>
        </details>
    </div>
    <aside class="form-side">
        <section class="panel form-panel">
            <div class="panel-heading">
                <h2>Hình ảnh sản phẩm</h2>
            </div>
            <div class="image-upload-area">
                <img id="image-preview" src="<?= e(image_path($product['image_path'] ?? null)) ?>" alt="Ảnh xem trước">
                <label class="upload-label"><?= icon('image') ?>
                    <strong>Chọn ảnh sản phẩm</strong>
                    <span>JPG, PNG hoặc WebP · Tối đa 2 MB · 8000 × 8000 px</span>
                    <input
                        type="file"
                        name="image"
                        id="image-input"
                        aria-describedby="upload-feedback"
                        accept="image/jpeg,image/png,image/webp"
                    >
                </label>
                <small
                    class="upload-feedback"
                    id="upload-feedback"
                    role="status"
                    aria-live="polite"
                ><?= $id ? 'Để trống để giữ ảnh hiện tại.' : '' ?></small>
                <small class="field-error"><?= e(field_error('image')) ?></small>
            </div>
        </section>
        <section class="panel form-panel">
            <div class="form-fields">
                <label>Hiển thị trên cửa hàng
                    <select name="status">
                        <option value="active" <?= $value('status','active')==='active'?'selected':'' ?>>Hiển thị</option>
                        <option value="inactive" <?= $value('status','active')==='inactive'?'selected':'' ?>>Tạm ẩn</option>
                    </select>
                </label>
                <small class="field-error"><?= e(field_error('status')) ?></small>
                <input type="hidden" name="catalog_hot" value="0">
                <label class="radio-option bestseller-option">
                    <input type="checkbox" name="catalog_hot" value="1" <?= (string)old('catalog_hot', $catalogBestseller?'1':'0') === '1'?'checked':'' ?>>
                    <span>
                        <strong>Đánh dấu bán chạy</strong>
                    </span>
                </label>
                <small class="field-error"><?= e(field_error('catalog_hot')) ?></small>
            </div>
        </section>
        <div class="save-card">
            <button type="submit" class="button primary" <?= !$categories?'disabled':'' ?>><?= icon('check') ?>
            <?= $id?'Lưu thay đổi':'Thêm sản phẩm' ?></button>
            <a class="button ghost" href="<?= e(url('products')) ?>">Hủy</a>
        </div>
    </aside>
</form>
