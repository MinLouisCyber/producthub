<?php
/** @var string $title */
/** @var int $code */
/** @var string $message */
?>
<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title><?= e($title) ?> · ProductHub</title>
        <link rel="stylesheet" href="assets/css/common.css?v=<?= filemtime(PUBLIC_ROOT . '/assets/css/common.css') ?>">
    </head>
    <body class="standalone">
        <main class="error-card">
            <div class="brand dark-brand">ProductHub<span class="brand-dot">.</span>
            </div>
            <div class="error-illustration"><?= icon($code === 503 ? 'stock' : 'shield') ?>
            </div>
            <span class="eyebrow">PRODUCTHUB · <?= $code ?></span>
            <h1><?= e($title) ?></h1>
            <p><?= e($message) ?></p>
            <a class="button primary" href="index.php"><?= icon('back') ?> Về trang chính</a>
        </main>
    </body>
</html>
