<?php
/** @var array $user */
?>
<section class="page-heading">
    <div>
        <h1>Hồ sơ cá nhân</h1>
    </div>
</section>
<div class="profile-grid">
    <section class="panel profile-card">
        <span class="avatar large"><?= e(initials($user['full_name'])) ?></span>
        <h2><?= e($user['full_name']) ?></h2>
        <p>@<?= e($user['username']) ?></p>
        <span class="badge <?= \App\Core\Auth::isAdmin()?'visible':'in' ?>"><?= icon(\App\Core\Auth::isAdmin()?'shield':'user') ?>
        <?= \App\Core\Auth::isAdmin()?'Quản trị viên':'Khách hàng' ?></span>
        <div class="profile-joined">
            <span>Tham gia từ</span>
            <strong><?= date('d/m/Y', strtotime($user['created_at'])) ?></strong>
        </div>
    </section>
    <div>
        <section class="panel form-panel">
            <div class="panel-heading">
                <div>
                    <h2>Thông tin cá nhân</h2>
                </div>
            </div>
            <form action="index.php" method="post" class="form-fields"><?= \App\Core\Auth::csrfInput() ?>
                <input type="hidden" name="action" value="profile">
                <label>Họ và tên
                    <input name="full_name" required maxlength="100" value="<?= e(old('full_name', $user['full_name'])) ?>">
                </label>
                <small class="field-error"><?= e(field_error('full_name')) ?></small>
                <label>Tên đăng nhập
                    <input value="<?= e($user['username']) ?>" disabled>
                </label>
                <button class="button primary fit-content"><?= icon('check') ?> Lưu thông tin</button>
            </form>
        </section>
        <details class="panel form-panel password-panel" <?= field_error('current_password') || field_error('new_password') || field_error('password_confirm') ? 'open' : '' ?>>
            <summary><?= icon('lock') ?> Đổi mật khẩu <?= icon('down') ?></summary>
            <form action="index.php" method="post" class="form-fields"><?= \App\Core\Auth::csrfInput() ?>
                <input type="hidden" name="action" value="password">
                <label>Mật khẩu hiện tại
                    <input name="current_password" type="password" autocomplete="current-password" required>
                </label>
                <small class="field-error"><?= e(field_error('current_password')) ?></small>
                <div class="form-row">
                    <div>
                        <label>Mật khẩu mới (từ 8 ký tự)
                            <input name="new_password" type="password" autocomplete="new-password" required minlength="8">
                        </label>
                        <small class="field-error"><?= e(field_error('new_password')) ?></small>
                    </div>
                    <div>
                        <label>Nhập lại mật khẩu mới
                            <input name="password_confirm" type="password" autocomplete="new-password" required minlength="8">
                        </label>
                        <small class="field-error"><?= e(field_error('password_confirm')) ?></small>
                    </div>
                </div>
                <button class="button secondary fit-content"><?= icon('lock') ?> Đổi mật khẩu</button>
            </form>
        </details>
    </div>
</div>
