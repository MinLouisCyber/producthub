<?php if (!empty($_SESSION['flash'])): $notice = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="notice <?= e($notice['type']) ?>" role="status"><?= icon($notice['type'] === 'error' ? 'warning' : 'check') ?>
    <span><?= e($notice['message']) ?></span>
    <button type="button" class="dismiss-notice" aria-label="Đóng thông báo"><?= icon('close') ?></button>
</div>
<?php endif; ?>
