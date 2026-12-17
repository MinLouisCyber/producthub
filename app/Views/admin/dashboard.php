<?php
/** @var array $period */
/** @var array $data */
/** @var array $inventory */
/** @var array $chartPoints */
/** @var array $axisLabels */
/** @var int $maxValue */
/** @var string $line */

$reportOpen = isset($_GET['period']) || isset($_GET['date']);
$anchor = $period['date']->format('Y-m-d');
$kpis = [
    ['products', 'box', 'Sản phẩm mới'],
    ['updated', 'edit', 'Đã cập nhật'],
    ['categories', 'layers', 'Danh mục mới'],
    ['users', 'users', 'Tài khoản mới'],
];
?>
<div class="analytics-dashboard">
    <header class="analytics-heading">
        <div>
            <h1>Tổng quan</h1>
            <p class="dashboard-date"><?= e($period['todayLabel']) ?></p>
        </div>
        <div class="analytics-heading-actions">
            <a class="button primary" href="<?= e(url('product_form')) ?>">
                <?= icon('plus') ?> Thêm sản phẩm
            </a>
        </div>
    </header>

    <section class="stock-snapshot" aria-label="Tồn kho hiện tại">
        <?php foreach ([
            ['Sản phẩm', 'total', url('products')],
            ['Số lượng tồn', 'units', url('inventory')],
            ['Sắp hết hàng', 'low_count', url('inventory', ['stock'=>'low'])],
            ['Hết hàng', 'out_count', url('inventory', ['stock'=>'out'])],
        ] as [$label, $key, $link]): ?>
            <a href="<?= e($link) ?>">
                <span><?= e($label) ?></span>
                <strong class="<?= $inventory[$key] ? e($key) : '' ?>">
                    <?= number($inventory[$key]) ?>
                </strong>
            </a>
        <?php endforeach; ?>
    </section>

    <div class="overview-panels">
        <section class="overview-card">
            <header>
                <h2>Cần nhập hàng</h2>
                <a href="<?= e(url('inventory')) ?>">Xem kho <?= icon('arrow') ?></a>
            </header>
            <div class="stock-list">
                <?php foreach ($data['alerts'] as $item): ?>
                    <a href="<?= e(url('detail', ['id'=>$item['product_id']])) ?>">
                        <img width="40" height="48" alt="" src="<?= e(image_path($item['image_path'])) ?>">
                        <span>
                            <?= e($item['product_name']) ?>
                            <small><?= e($item['product_code']) ?></small>
                        </span>
                        <b class="<?= $item['quantity'] ? 'low_count' : 'out_count' ?>">
                            <?php if ($item['quantity']): ?>
                                Còn <?= number($item['quantity']) ?> <?= e($item['unit']) ?>
                            <?php else: ?>
                                Hết hàng
                            <?php endif; ?>
                        </b>
                    </a>
                <?php endforeach; ?>
                <?php if (!$data['alerts']): ?>
                    <p>
                        <?= $inventory['total'] ? 'Không có sản phẩm sắp hết hoặc hết hàng.' : 'Chưa có sản phẩm trong kho.' ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="stock-worth">
                <span>Giá trị tồn kho theo giá bán</span>
                <strong><?= money($inventory['value']) ?></strong>
            </div>
        </section>
        <section class="overview-card">
            <header>
                <h2>Sản phẩm theo danh mục</h2>
                <a href="<?= e(url('categories')) ?>" aria-label="Quản lý danh mục">
                    <?= icon('arrow') ?>
                </a>
            </header>
            <div class="category-bars">
                <?php foreach ($data['categories'] as $category): ?>
                    <div>
                        <span><?= e($category['category_name']) ?></span>
                        <progress
                            value="<?= (int) $category['total'] ?>"
                            max="<?= max(1, (int) $inventory['total']) ?>"
                            aria-label="<?= e($category['category_name']) ?>"
                        ></progress>
                        <strong><?= number($category['total']) ?></strong>
                    </div>
                <?php endforeach; ?>
                <?php if (!$data['categories']): ?>
                    <p>Chưa có danh mục.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <details class="overview-more" id="report" <?= $reportOpen ? 'open' : '' ?>>
        <summary>
            Báo cáo theo thời gian
            <small><?= e($period['short']) ?></small>
            <?= icon('down') ?>
        </summary>
        <div class="report-content">
            <?php if ($period['invalid']): ?>
                <p class="analytics-validation" role="status">
                    <?= icon('info') ?> Bộ lọc thời gian không hợp lệ đã được đưa về một kỳ hợp lệ.
                    Vui lòng kiểm tra lại lựa chọn.
                </p>
            <?php endif; ?>
            <form class="period-toolbar" method="get" action="index.php#report" data-period-form
                data-anchor="<?= e($anchor) ?>"
                data-today="<?= e($period['now']->format('Y-m-d')) ?>"
                aria-label="Bộ lọc thời gian"
            >
                <input type="hidden" name="route" value="dashboard">
                <div class="period-tabs" role="group" aria-label="Chế độ thống kê">
                    <?php foreach ($period['names'] as $value => $label): ?>
                        <label>
                            <input type="radio" name="period" value="<?= e($value) ?>"
                                <?= $period['period'] === $value ? 'checked' : '' ?>>
                            <span><?= e($label) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="period-picker">
                    <label for="dashboard-date">Chọn thời điểm</label>
                    <input id="dashboard-date" name="date" type="date"
                        value="<?= e($anchor) ?>"
                        min="1001-01-01" max="9998-12-31" required
                    >
                    <button class="button secondary" type="submit">Áp dụng</button>
                </div>
                <div class="period-navigation" hidden>
                    <button class="icon-button" type="button" data-period-shift="-1"
                        aria-label="Kỳ trước"
                        title="Kỳ trước"
                    ><?= icon('back') ?></button>
                    <button class="period-today" type="button" data-period-shift="now">Hiện tại</button>
                    <button class="icon-button" type="button" data-period-shift="1"
                        aria-label="Kỳ sau"
                        title="Kỳ sau"
                    ><?= icon('arrow') ?></button>
                </div>
                <div class="period-caption">
                    <span class="period-dot" aria-hidden="true"></span>
                    <strong><?= e($period['range']) ?></strong>
                    <span>Giờ Việt Nam</span>
                </div>
            </form>

            <section class="analytics-kpis" aria-label="Thống kê theo kỳ">
                <?php foreach ($kpis as $i => [$key, $symbol, $label]): ?>
                    <article class="analytics-kpi<?= $i === 0?' analytics-kpi-featured':'' ?>">
                        <div class="analytics-kpi-top">
                            <h2><?= e($label) ?></h2><?= icon($symbol) ?>
                        </div>
                        <strong class="analytics-kpi-value" data-kpi="<?= $key ?>">
                            <?= number($data['current'][$key]) ?>
                        </strong>
                        <span class="analytics-kpi-period"><?= e($period['short']) ?></span>
                        <?php if ($data['previous'][$key] > 0): ?>
                            <?php
                            $current = $data['current'][$key];
                            $previous = $data['previous'][$key];
                            ?>
                            <div class="analytics-kpi-change">
                                <?= icon($current > $previous ? 'arrow' : 'minus') ?>
                                <span><?= e(dashboard_change($current, $previous)) ?></span>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="analytics-panel trend-panel" aria-labelledby="trend-heading">
                <header class="analytics-panel-heading">
                    <div>
                        <h2 id="trend-heading">Sản phẩm mới theo thời gian</h2>
                        <p><?= e($period['range']) ?></p>
                    </div>
                    <div class="trend-total">
                        <strong><?= number($data['current']['products']) ?></strong>
                        <span>sản phẩm</span>
                    </div>
                </header>
                <div class="trend-legend">
                    <span class="period-dot" aria-hidden="true"></span> Sản phẩm thêm mới <span class="trend-unit">Đơn vị: sản phẩm</span>
                </div>
                <div class="trend-chart" data-trend-chart>
                    <svg class="trend-svg" viewBox="0 0 840 280" role="group" aria-labelledby="trend-svg-title trend-svg-desc">
                        <title id="trend-svg-title">Xu hướng sản phẩm thêm mới · <?= e($period['short']) ?>
                        </title>
                        <desc id="trend-svg-desc">
                            Dữ liệu từ ngày tạo sản phẩm. Các khoảng không phát sinh có giá trị 0. Xem bảng dữ liệu ngay dưới biểu đồ.
                        </desc>
                        <g class="trend-grid">
                            <?php for ($n=0;$n<=4;$n++): ?>
                                <line x1="56" x2="816" y1="<?= 50+$n*45 ?>" y2="<?= 50+$n*45 ?>" data-grid="<?= $n ?>"/>
                            <?php endfor; ?>
                        </g>
                        <g class="trend-y-labels">
                            <?php for ($n=0;$n<=4;$n++): ?>
                                <text
                                    x="44"
                                    y="<?= 54+$n*45 ?>"
                                    text-anchor="end"
                                    data-y-label="<?= $n ?>"
                                ><?= e((string)round($maxValue*(4-$n)/4, 1)) ?>
                                </text>
                            <?php endfor; ?>
                        </g>
                        <polygon class="trend-area" points="56,230 <?= e($line) ?> 816,230"/>
                        <polyline class="trend-line" points="<?= e($line) ?>"/>
                        <?php foreach ($data['trend'] as $i => $bucket): ?>
                            <?php [$x, $y] = $chartPoints[$i]; ?>
                            <g
                                class="trend-point"
                                tabindex="0"
                                role="img"
                                aria-label="<?= e($bucket['full'].': '.$bucket['value'].' sản phẩm') ?>"
                                data-value="<?= $bucket['value'] ?>"
                                data-label="<?= e($bucket['label']) ?>"
                                data-full="<?= e($bucket['full']) ?>"
                            >
                                <circle class="trend-visible-point" cx="<?= round($x, 2) ?>" cy="<?= round($y, 2) ?>" r="3"/>
                                <circle class="trend-hit" cx="<?= round($x, 2) ?>" cy="<?= round($y, 2) ?>" r="12"/>
                            </g>
                        <?php endforeach; ?>
                        <g class="trend-x-labels">
                            <?php foreach ($axisLabels as $i => $bucket): ?>
                                <text
                                    x="<?= round($chartPoints[$i][0], 2) ?>"
                                    y="260"
                                    text-anchor="middle"
                                    data-label-index="<?= $i ?>"
                                ><?= e($bucket['label']) ?>
                                </text>
                            <?php endforeach; ?>
                        </g>
                        <g class="trend-tooltip" aria-hidden="true" hidden>
                            <rect width="150" height="56" rx="6"/>
                            <text x="12" y="20" data-tooltip-label=""></text>
                            <text x="12" y="40" data-tooltip-value=""></text>
                        </g>
                    </svg>
                </div>
                <?php if ($data['current']['products']===0): ?>
                    <p class="analytics-empty trend-empty">
                        Chưa có sản phẩm mới trong khoảng thời gian này. Biểu đồ giữ các mốc ở giá trị 0.
                    </p>
                <?php endif; ?>
                <details class="trend-data">
                    <summary>Xem dữ liệu biểu đồ</summary>
                    <div class="table-scroll">
                        <table class="data-table">
                            <caption>Sản phẩm thêm mới theo <?= e(mb_strtolower($period['names'][$period['period']])) ?>
                            </caption>
                            <thead>
                                <tr>
                                    <th>Thời điểm</th>
                                    <th>Sản phẩm thêm mới</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data['trend'] as $bucket): ?>
                                    <tr>
                                        <td><?= e($bucket['full']) ?></td>
                                        <td><?= number($bucket['value']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </details>
            </section>

            <section class="analytics-panel period-products" aria-labelledby="period-products-heading">
                <header class="analytics-panel-heading">
                    <div>
                        <h2 id="period-products-heading">Sản phẩm được thêm trong kỳ</h2>
                        <p>
                            <?= e($period['range']) ?> · <?= number($data['current']['products']) ?> sản phẩm
                            <?= $data['current']['products'] > 8 ? ' · Hiển thị 8 sản phẩm mới nhất' : '' ?>
                        </p>
                    </div>
                    <a class="text-link" href="<?= e(url('products')) ?>">
                        Toàn bộ sản phẩm <?= icon('arrow') ?>
                    </a>
                </header>
                <div class="table-scroll">
                    <table class="data-table analytics-products-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm / mã</th>
                                <th>Danh mục</th>
                                <th>Giá</th>
                                <th>Tồn kho</th>
                                <th>Ngày tạo</th>
                                <th>
                                    <span class="sr-only">Chi tiết</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['latest'] as $product): ?>
                                <tr>
                                    <td>
                                        <a class="product-cell" href="<?= e(url('detail', ['id' => $product['product_id']])) ?>">
                                            <img class="product-thumb" src="<?= e(image_path($product['image_path'])) ?>" alt="">
                                            <span>
                                                <strong><?= e($product['product_name']) ?></strong>
                                                <small><?= e($product['product_code']) ?></small>
                                            </span>
                                        </a>
                                    </td>
                                    <td><?= e($product['category_name']) ?></td>
                                    <td class="price-cell"><?= money($product['price']) ?></td>
                                    <td><?= number($product['quantity']) ?></td>
                                    <td>
                                        <time datetime="<?= e(str_replace(' ', 'T', $product['created_at']).'+07:00') ?>">
                                            <?= e((new DateTimeImmutable($product['created_at']))->format('d/m/Y H:i')) ?>
                                        </time>
                                    </td>
                                    <td>
                                        <a
                                            class="icon-button"
                                            href="<?= e(url('detail', ['id' => $product['product_id']])) ?>"
                                            aria-label="Chi tiết <?= e($product['product_name']) ?>"
                                        ><?= icon('arrow') ?></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$data['latest']): ?>
                                <tr>
                                    <td colspan="6" class="empty-cell">Chưa có sản phẩm mới trong khoảng thời gian này.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </details>

    <details class="overview-more">
        <summary>
            Sản phẩm bán chạy
            <small><?= number($data['bestsellerCount']) ?> đã đánh dấu</small>
            <?= icon('down') ?>
        </summary>
        <section class="analytics-panel selected-panel" aria-label="Sản phẩm bán chạy">
            <div class="analytics-selected-list">
                <?php foreach ($data['bestsellers'] as $product): ?>
                    <a class="analytics-selected-item" href="<?= e(url('detail', ['id' => $product['product_id']])) ?>">
                        <img src="<?= e(image_path($product['image_path'])) ?>" width="54" height="68" alt="">
                        <span>
                            <strong><?= e($product['product_name']) ?></strong>
                            <small><?= e($product['category_name']) ?>
                            <?= $product['status'] === 'inactive'?' · Tạm ẩn':'' ?></small>
                            <b><?= money($product['price']) ?></b>
                        </span>
                        <span class="selected-stock">
                            <strong><?= number($product['quantity']) ?></strong>
                            <small>tồn kho</small>
                        </span>
                    </a>
                <?php endforeach; ?>
                <?php if (!$data['bestsellers']): ?>
                    <p class="analytics-empty">Chưa có sản phẩm được đánh dấu bán chạy.</p>
                <?php endif; ?>
            </div>
            <a class="analytics-panel-link" href="<?= e(url('products', ['collection' => 'bestsellers'])) ?>">
                Xem tất cả sản phẩm được chọn <?= icon('arrow') ?>
            </a>
        </section>
    </details>
</div>
