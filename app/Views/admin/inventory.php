<?php
/** @var array $summary */
/** @var list<array<string, mixed>> $products */
/** @var int $total */
/** @var int $pageNumber */
/** @var int $perPage */
/** @var array $filterParams */
?>
<section class="page-heading">
    <div>
        <h1>Tồn kho</h1>
    </div>
    <a href="index.php?route=export" class="button secondary"><?= icon('download') ?> Xuất kiểm kê</a>
</section>
<nav class="inventory-summary" aria-label="Lọc nhanh tồn kho">
    <?php foreach ([['','units','Tổng số lượng','units'],['low','low','Sắp hết','low_count'],['out','out','Hết hàng','out_count']] as [$filter,$key,$label,$field]): ?>
        <a href="<?= e(url('inventory',$filter ? ['stock'=>$filter] : [])) ?>" <?= ($_GET['stock'] ?? '') === $filter ? 'aria-current="page"' : '' ?>>
            <?= $label ?> <strong data-inventory-summary="<?= $key ?>"><?= number($summary[$field]) ?></strong>
        </a>
    <?php endforeach; ?>
</nav>
<section class="panel inventory-list">
    <form class="filter-form inventory-filter" method="get" action="index.php">
        <input type="hidden" name="route" value="inventory">
        <div class="filter-main">
            <div class="search-input"><?= icon('search') ?>
                <input
                    name="q"
                    value="<?= e($_GET['q'] ?? '') ?>"
                    placeholder="Tìm theo tên hoặc mã sản phẩm"
                    aria-label="Tìm sản phẩm tồn kho"
                >
            </div>
            <select name="stock" aria-label="Tình trạng tồn kho">
                <option value="">Tất cả tồn kho</option>
                <?php foreach (['out' => 'Hết hàng','low'=>'Sắp hết hàng','in'=>'Còn hàng'] as $key=>$label): ?>
                    <option value="<?= $key ?>" <?= ($_GET['stock'] ?? '') === $key?'selected':'' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <button class="button dark">Tìm</button>
            <a href="<?= e(url('inventory')) ?>" class="button ghost">Đặt lại</a>
        </div>
    </form>
    <div class="table-scroll">
        <table aria-label="Danh sách tồn kho" class="data-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Hiện có</th>
                    <th>Ngưỡng</th>
                    <th>Tình trạng</th>
                    <th>Cập nhật</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <?php [$class, $label] = stock($p); ?>
                    <tr data-stock-row="<?= $p['product_id'] ?>">
                        <td>
                            <a class="product-cell" href="<?= e(url('detail', ['id' => $p['product_id']])) ?>">
                                <img class="product-thumb" src="<?= e(image_path($p['image_path'])) ?>" alt="">
                                <span>
                                    <strong><?= e($p['product_name']) ?></strong>
                                    <small><?= e($p['product_code']) ?>
                                    <?= $p['status'] === 'inactive'?' · Đang ẩn':'' ?></small>
                                </span>
                            </a>
                        </td>
                        <td>
                            <strong class="quantity-number" data-stock-quantity><?= number($p['quantity']) ?></strong>
                            <small class="quantity-unit"><?= e($p['unit']) ?></small>
                        </td>
                        <td><?= number($p['low_stock_threshold']) ?>
                            <small class="muted"><?= e($p['unit']) ?></small>
                        </td>
                        <td>
                            <span class="badge <?= $class ?>" data-stock-status><?= $label ?></span>
                        </td>
                        <td>
                            <button
                                class="button secondary small-button stock-open"
                                type="button"
                                data-id="<?= $p['product_id'] ?>"
                                data-name="<?= e($p['product_name']) ?>"
                                data-quantity="<?= $p['quantity'] ?>"
                            ><?= icon('edit') ?>
                                Điều chỉnh</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$products): ?>
                    <tr>
                        <td class="empty-cell" colspan="5">Không có sản phẩm phù hợp.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination-bar">
        <span><?= $total ?> sản phẩm phù hợp</span>
        <nav class="pagination" aria-label="Phân trang tồn kho">
            <?php for ($n=max(1,$pageNumber-2);$n<=min(max(1,(int)ceil($total/$perPage)),$pageNumber+2);$n++): ?>
                <a class="<?= $n === $pageNumber?'active':'' ?>" href="<?= e(url('inventory', array_merge($filterParams, ['p' => $n]))) ?>"><?= $n ?></a>
            <?php endfor; ?>
        </nav>
    </div>
</section>
<div class="page-footnote"><?= icon('shield') ?> Cập nhật số lượng hiện tại; hệ thống chưa lưu lịch sử từng lần điều chỉnh.</div>
<dialog id="stock-dialog" aria-labelledby="stock-title" aria-describedby="stock-product-name">
    <?php /*
    Nút Điều chỉnh mở dialog; form được JavaScript chặn submit để fetch POST tới index.php.
    PHP khóa dòng, cập nhật MySQL và trả JSON; JavaScript chỉ cập nhật dòng tồn kho khi success=true.
    */ ?>
    <form action="index.php" method="post" class="stock-dialog-content" id="stock-update-form"><?= \App\Core\Auth::csrfInput() ?>
        <input type="hidden" name="action" value="stock_update">
        <input type="hidden" name="product_id" id="stock-product-id">
        <div class="dialog-heading">
            <h2 id="stock-title">Điều chỉnh tồn kho</h2>
            <button type="button" class="icon-button close-dialog" aria-label="Đóng"><?= icon('close') ?></button>
        </div>
        <p id="stock-product-name"></p>
        <span class="stock-current">Hiện có: <b id="stock-current">
            </b>
        </span>
        <label>Thao tác<select name="mode" id="stock-mode">
                <option value="add">Nhập thêm hàng</option>
                <option value="subtract">Xuất bớt hàng</option>
                <option value="set">Đặt lại số lượng sau kiểm kê</option>
            </select>
        </label>
        <label>Số lượng
            <input name="amount" id="stock-amount" type="number" min="1" max="10000000" required placeholder="Nhập số lượng">
        </label>
        <p class="field-hint" id="stock-feedback" role="status" aria-live="polite">Kiểm tra số lượng trước khi xác nhận.</p>
        <div class="form-actions">
            <button type="button" class="button secondary close-dialog">Hủy</button>
            <button class="button primary" type="submit" data-stock-submit><?= icon('check') ?> Lưu cập nhật</button>
        </div>
    </form>
</dialog>
