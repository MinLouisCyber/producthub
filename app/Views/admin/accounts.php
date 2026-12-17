<?php /** @var list<array<string, mixed>> $accounts */ ?>
<section class="page-heading">
    <div>
        <h1>Tài khoản
            <span class="heading-count"><?= count($accounts) ?></span>
        </h1>
    </div>
</section>
<section class="panel member-list">
    <div class="member-filter">
        <div class="search-input"><?= icon('search') ?><input type="search" id="member-search" placeholder="Tìm theo họ tên hoặc tên đăng nhập" aria-label="Tìm tài khoản"></div>
        <select aria-label="Lọc tài khoản" id="member-filter">
            <option value="">Tất cả tài khoản</option>
            <option value="active">Đang hoạt động</option>
            <option value="locked">Đã khóa</option>
            <option value="admin">Quản trị viên</option>
            <option value="customer">Khách hàng</option>
        </select>
    </div>
    <div class="table-scroll">
        <table aria-label="Tài khoản hệ thống" class="data-table">
            <thead>
                <tr>
                    <th>Tài khoản</th>

                    <th>Vai trò</th>
                    <th>Ngày tạo</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($accounts as $a): ?>
                    <tr data-role="<?= e($a['role']) ?>" data-state="<?= $a['is_active'] ? 'active' : 'locked' ?>">
                        <td>
                            <div class="product-cell">
                                <span class="avatar"><?= e(initials($a['full_name'])) ?></span>
                                <span><strong><?= e($a['full_name']) ?></strong><small>@<?= e($a['username']) ?></small></span>
                            </div>
                        </td>
                        <td>
                            <span class="badge <?= $a['role'] === 'admin'?'visible':'neutral-badge' ?>"><?= $a['role'] === 'admin'?'Admin':'Khách hàng' ?></span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
                        <td>
                            <span class="badge <?= $a['is_active']?'in':'out' ?>"><?= $a['is_active']?'Đang hoạt động':'Đã khóa' ?></span>
                        </td>
                        <td>
                            <?php if ($a['role']==='customer'): ?>
                                <form action="index.php" method="post"><?= \App\Core\Auth::csrfInput() ?>
                                    <input type="hidden" name="action" value="account_toggle">
                                    <input type="hidden" name="user_id" value="<?= $a['user_id'] ?>">
                                    <input type="hidden" name="is_active" value="<?= $a['is_active']?'0':'1' ?>">
                                    <button class="button secondary small-button"><?= icon($a['is_active']?'lock':'check') ?>
                                    <?= $a['is_active']?'Khóa':'Mở khóa' ?></button>
                                </form>
                            <?php else: ?>
                                <span class="muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr id="member-empty" hidden><td colspan="5" class="empty-cell">Không tìm thấy tài khoản.</td></tr>
            </tbody>
        </table>
    </div>
</section>
