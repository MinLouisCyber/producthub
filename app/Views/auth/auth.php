<?php
/** @var string $page */
$register = $page === 'register'; ?>
<section class="hb-access" aria-labelledby="account-title">
    <div class="hb-access-title">
        <h1 id="account-title"><?= $register ? 'Tạo tài khoản' : 'Đăng nhập' ?></h1>
    </div>
    <form class="hb-access-form" action="index.php" method="post">
        <?= \App\Core\Auth::csrfInput() ?>
        <input type="hidden" name="action" value="<?= $register ? 'register' : 'login' ?>">
        <?php if ($register): ?>
            <div>
                <input name="full_name" aria-label="Họ và tên" autocomplete="name" maxlength="100"
                       value="<?= e(old('full_name')) ?>" placeholder="Họ và tên" required>
                <small class="field-error"><?= e(field_error('full_name')) ?></small>
            </div>
        <?php endif; ?>
        <div>
            <input name="username" autocomplete="username" maxlength="50" value="<?= e(old('username')) ?>"
                   aria-label="Tên đăng nhập" placeholder="Tên đăng nhập" required>
            <small class="field-error"><?= e(field_error('username')) ?></small>
        </div>
        <div>
            <span class="password-wrap">
                <input name="password" type="password" autocomplete="<?= $register ? 'new-password' : 'current-password' ?>"
                       aria-label="Mật khẩu" placeholder="<?= $register ? 'Mật khẩu (tối thiểu 8 ký tự)' : 'Mật khẩu' ?>"
                       required <?= $register ? 'minlength="8"' : '' ?>>
                <button type="button" class="password-toggle" aria-label="Hiện mật khẩu"><?= icon('eye') ?></button>
            </span>
            <small class="field-error"><?= e(field_error('password')) ?></small>
        </div>
        <?php if ($register): ?>
            <div>
                <input name="password_confirm" type="password" autocomplete="new-password"
                       aria-label="Xác nhận mật khẩu" placeholder="Xác nhận mật khẩu" required>
                <small class="field-error"><?= e(field_error('password_confirm')) ?></small>
            </div>
        <?php endif; ?>
        <div class="hb-access-actions">
            <button type="submit"><?= $register ? 'Đăng ký' : 'Đăng nhập' ?></button>
            <div><?= $register ? 'Đã có tài khoản?' : 'Chưa có tài khoản?' ?><br>
                <a href="<?= e(url($register ? 'login' : 'register')) ?>"><?= $register ? 'Đăng nhập' : 'Đăng ký' ?></a>
            </div>
        </div>
    </form>
</section>
