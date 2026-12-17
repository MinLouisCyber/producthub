<?php
/** @var array $filterParams */
/** @var int $allCount */
/** @var string $view */
/** @var list<array<string, mixed>> $categories */
/** @var list<array<string, mixed>> $products */
/** @var int $total */
/** @var int $offset */
/** @var int $perPage */
/** @var int $pageNumber */
/*
* Form dưới gửi GET q/category/... tới index.php?route=products; ProductModel::filters()
* tạo điều kiện SELECT, COUNT và LIMIT/OFFSET cho trang hiện tại, rồi foreach render kết quả.
*/
?>
<section class="page-heading">
    <div>
        <h1><?= \App\Core\Auth::isAdmin()?'Sản phẩm':'Khám phá sản phẩm' ?></h1>
    </div>
    <div class="heading-actions">
        <?php if (\App\Core\Auth::isAdmin()): ?>
            <a href="<?= e(url('export', $filterParams)) ?>" class="button secondary"><?= icon('download') ?> Xuất CSV</a>
            <a class="button primary" href="<?= e(url('product_form')) ?>"><?= icon('plus') ?> Thêm sản phẩm</a>
        <?php endif; ?>
    </div>
</section>
<section class="panel products-panel">
    <div class="product-toolbar">
        <div class="tabs">
            <a class="<?= empty($_GET['status']) && empty($_GET['collection'])?'active':'' ?>" href="<?= e(url('products', array_merge($filterParams, ['status' => '', 'collection' => '']))) ?>">Tất cả <span><?= $allCount ?></span>
            </a>
            <?php if (\App\Core\Auth::isAdmin()): ?>
                <a class="<?= ($_GET['status'] ?? '') === 'active'?'active':'' ?>" href="<?= e(url('products', array_merge($filterParams, ['status' => 'active','collection'=>'']))) ?>">Hiển thị</a>
                <a class="<?= ($_GET['status'] ?? '') === 'inactive'?'active':'' ?>" href="<?= e(url('products', array_merge($filterParams, ['status' => 'inactive','collection'=>'']))) ?>">Đã ẩn</a>
            <?php endif; ?>
            <a class="<?= ($_GET['collection'] ?? '') === 'bestsellers'?'active':'' ?>" href="<?= e(url('products', array_merge($filterParams, ['collection' => 'bestsellers','status'=>'']))) ?>">Bán chạy</a>
        </div>
        <div class="view-toggle">
            <a
                class="<?= $view === 'table'?'selected':'' ?>"
                href="<?= e(url('products', array_merge($filterParams, ['view' => 'table']))) ?>"
                aria-label="Xem dạng bảng"
            ><?= icon('filter') ?></a>
            <a
                class="<?= $view === 'grid'?'selected':'' ?>"
                href="<?= e(url('products', array_merge($filterParams, ['view' => 'grid']))) ?>"
                aria-label="Xem dạng lưới"
            ><?= icon('grid') ?></a>
        </div>
    </div>
    <form action="index.php" method="get" class="filter-form">
        <input type="hidden" name="route" value="products">
        <input type="hidden" name="view" value="<?= e($view) ?>">
        <?php if (($_GET['collection']??'')==='bestsellers'): ?>
            <input type="hidden" name="collection" value="bestsellers">
        <?php endif; ?>
        <?php if (\App\Core\Auth::isAdmin() && in_array($_GET['status']??'',['active','inactive'],true)): ?>
            <input type="hidden" name="status" value="<?= e($_GET['status']) ?>">
        <?php endif; ?>
        <div class="filter-main">
            <div class="search-input"><?= icon('search') ?>
                <input
                    name="q"
                    value="<?= e($_GET['q'] ?? '') ?>"
                    placeholder="Tìm theo tên, mã, thương hiệu…"
                    aria-label="Từ khóa tìm kiếm"
                >
            </div>
            <select name="category" aria-label="Danh mục">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['category_id'] ?>" <?= (string)($_GET['category'] ?? '') === (string)$c['category_id']?'selected':'' ?>><?= e($c['category_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <button class="button dark" type="submit">Tìm</button>
        </div>
        <details class="advanced-filters" <?= (($_GET['stock'] ?? '') !== '' || ($_GET['min_price'] ?? '') !== '' || ($_GET['max_price'] ?? '') !== '' || ($_GET['sort'] ?? 'newest') !== 'newest')?'open':'' ?>>
            <summary><?= icon('filter') ?> Bộ lọc</summary>
            <div class="advanced-row">
                <label>Tồn kho<select name="stock" aria-label="Tình trạng tồn kho">
                <option value="">Tất cả tồn kho</option>
                <?php foreach (['in' => 'Còn hàng','low'=>'Sắp hết hàng','out'=>'Hết hàng'] as $value=>$label): ?>
                    <option value="<?= $value ?>" <?= ($_GET['stock'] ?? '') === $value?'selected':'' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select></label>
                <label>Giá từ
                    <input type="number" name="min_price" min="0" step="0.01" value="<?= e($_GET['min_price'] ?? '') ?>" placeholder="0 ₫">
                </label>
                <label>Giá đến
                    <input type="number" name="max_price" min="0" step="0.01" value="<?= e($_GET['max_price'] ?? '') ?>" placeholder="Không giới hạn">
                </label>
                <label>Sắp xếp<select name="sort">
                        <?php foreach (['newest' => 'Mới nhất','name'=>'Tên A → Z','price_asc'=>'Giá thấp → cao','price_desc'=>'Giá cao → thấp','quantity'=>'Tồn kho ít → nhiều'] as $value=>$label): ?>
                            <option value="<?= $value ?>" <?= ($_GET['sort'] ?? 'newest') === $value?'selected':'' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <a class="text-link" href="<?= e(url('products', ['view' => $view])) ?>">Xóa bộ lọc</a>
            </div>
        </details>
    </form>
    <?php if (!$products): ?>
        <div class="empty-state">
            <span><?= icon('search') ?></span>
            <h2>Chưa tìm thấy sản phẩm</h2>
            <p>Thử từ khóa khác hoặc bỏ bớt điều kiện lọc.</p>
            <a class="button secondary" href="<?= e(url('products')) ?>">Xem tất cả sản phẩm</a>
        </div>
    <?php elseif ($view==='grid'): ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php [$stockClass, $stockText] = stock($product); ?>
                <article class="product-card">
                    <a href="<?= e(url('detail', ['id' => $product['product_id']])) ?>" class="product-card-image">
                        <img
                            src="<?= e(image_path($product['image_path'])) ?>"
                            alt="<?= e($product['product_name']) ?>"
                            loading="lazy"
                        >
                        <span class="badge <?= $stockClass ?>"><?= $stockText ?></span>
                    </a>
                    <div class="product-card-body">
                        <span class="product-category"><?= e($product['category_name']) ?>
                        <?= $product['status'] === 'inactive'?' · Đang ẩn':'' ?></span>
                        <a class="product-card-name" href="<?= e(url('detail', ['id' => $product['product_id']])) ?>"><?= e($product['product_name']) ?></a>
                        <span class="product-card-code"><?= e($product['product_code']) ?>
                        <?= $product['brand_name']?' · '.e($product['brand_name']):'' ?></span>
                        <?php if ($product['is_bestseller']): ?>
                            <span class="badge visible">Bán chạy</span>
                        <?php endif; ?>
                        <span class="product-card-stock">Tồn kho: <?= number($product['quantity']) ?>
                        <?= e($product['unit']) ?></span>
                        <div class="product-card-bottom">
                            <strong><?= money($product['price']) ?></strong>
                            <a
                                class="icon-button"
                                href="<?= e(url('detail', ['id' => $product['product_id']])) ?>"
                                aria-label="Xem <?= e($product['product_name']) ?>"
                            ><?= icon('arrow') ?></a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table aria-label="Danh sách sản phẩm" class="data-table products-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá bán</th>
                        <th>Số lượng</th>
                        <th>Tồn kho</th>

                        <th class="actions-col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $index => $product): ?>
                        <?php [$stockClass, $stockText] = stock($product); ?>
                        <tr>
                            <td>
                                <a class="product-cell" href="<?= e(url('detail', ['id' => $product['product_id']])) ?>">
                                    <img
                                        class="product-thumb"
                                        src="<?= e(image_path($product['image_path'])) ?>"
                                        alt=""
                                        loading="lazy"
                                    >
                                    <span>
                                        <strong><?= e($product['product_name']) ?></strong>
                                        <small><?= e($product['product_code']) ?>
                                            <?= $product['is_bestseller']?' · Bán chạy':'' ?>
                                        <?= $product['status'] === 'inactive'?' · Đang ẩn':'' ?></small>
                                    </span>
                                </a>
                            </td>
                            <td>
                                <span class="category-chip"><?= e($product['category_name']) ?></span>
                            </td>
                            <td class="price-cell"><?= money($product['price']) ?></td>
                            <td>
                                <strong class="quantity-number"><?= number($product['quantity']) ?></strong>
                                <small class="quantity-unit"><?= e($product['unit']) ?></small>
                            </td>
                            <td>
                                <span class="badge <?= $stockClass ?>"><?= $stockText ?></span>
                            </td>

                            <td>
                                <div class="row-actions">
                                    <?php if (\App\Core\Auth::isAdmin()): ?>
                                        <?php /*
                                        Nút bút chì trong bảng sản phẩm mở index.php?route=product_form&id=product_id.
                                        GET truyền ID để server SELECT đúng sản phẩm và điền form; bấm Sửa chưa ghi dữ liệu.
                                        */ ?>
                                        <a
                                            class="icon-button"
                                            href="<?= e(url('product_form', ['id' => $product['product_id']])) ?>"
                                            aria-label="Sửa <?= e($product['product_name']) ?>"
                                        ><?= icon('edit') ?></a>
                                        <form
                                            action="index.php"
                                            method="post"
                                            data-confirm="Xóa sản phẩm “<?= e($product['product_name']) ?>” và toàn bộ thuộc tính? Thao tác này không thể hoàn tác."
                                        ><?= \App\Core\Auth::csrfInput() ?>
                                            <input type="hidden" name="action" value="product_delete">
                                            <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                            <button class="icon-button delete-button" aria-label="Xóa <?= e($product['product_name']) ?>"><?= icon('trash') ?></button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <div class="pagination-bar">
        <span><?= $total?'Hiển thị '.($offset+1).'–'.min($offset+$perPage, $total).' trong '.$total.' sản phẩm':'0 sản phẩm' ?></span>
        <nav class="pagination" aria-label="Phân trang">
            <?php $lastPage=max(1,(int)ceil($total/$perPage)); if($pageNumber>1): ?>
            <a href="<?= e(url('products', array_merge($filterParams, ['p' => $pageNumber-1]))) ?>" aria-label="Trang trước">‹</a>
        <?php endif; ?>
        <?php for ($n=max(1,$pageNumber-2);$n<=min($lastPage,$pageNumber+2);$n++): ?>
            <a href="<?= e(url('products', array_merge($filterParams, ['p' => $n]))) ?>" class="<?= $n === $pageNumber?'active':'' ?>" <?= $n === $pageNumber?'aria-current="page"':'' ?>><?= $n ?></a>
        <?php endfor; ?>
        <?php if ($pageNumber<$lastPage): ?>
            <a href="<?= e(url('products', array_merge($filterParams, ['p' => $pageNumber+1]))) ?>" aria-label="Trang sau">›</a>
        <?php endif; ?>
    </nav>
</div>
</section>
