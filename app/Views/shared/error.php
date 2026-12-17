<?php
/** @var string $title */
/** @var string $message */
?>
<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> · ProductHub</title>
        <link rel="stylesheet" href="assets/css/common.css?v=<?= filemtime(PUBLIC_ROOT . '/assets/css/common.css') ?>">
    </head>
    <body class="standalone">
        <main class="error-card">
            <a class="brand dark-brand" href="index.php">ProductHub<span class="brand-dot">.</span></a>
            <div class="error-illustration"><?= icon('shield') ?>
            </div>
            <h1><?= e($title) ?></h1>
            <p><?= e($message) ?></p>
            <a class="button primary" href="<?= e(url(\App\Core\Auth::currentUser() ? 'products' : 'login')) ?>"><?= icon('back') ?> Quay lại</a>
        </main>
    </body>
</html>
