<?php
/** @var array<string, string> $titles */
/** @var string $page */
/** @var string $content */
?>
<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title><?= e($titles[$page]) ?> – HuMi</title>
        <meta name="description" content="HuMi — thời trang nữ hiện đại. Khám phá áo, quần, đầm, chân váy, áo khoác và đồ bộ dành cho phong cách của bạn.">
        <link rel="stylesheet" href="assets/css/common.css?v=<?= filemtime(PUBLIC_ROOT . '/assets/css/common.css') ?>">
        <link rel="stylesheet" href="assets/css/customer.css?v=<?= filemtime(PUBLIC_ROOT . '/assets/css/customer.css') ?>">
        <script src="assets/js/customer.js?v=<?= filemtime(PUBLIC_ROOT . '/assets/js/customer.js') ?>" defer></script>
    </head>
    <body class="storefront">
        <a class="store-skip" href="#main-content">Đến nội dung chính</a>
        <div id="shop-shell">
        <?php require __DIR__.'/partials/header.php'; ?>
        <main class="store-main store-container" id="main-content" tabindex="-1">
            <?php require dirname(__DIR__) . '/shared/flash.php'; ?>
            <?= $content ?>
        </main>
        <footer class="lb-footer">
          <section class="lb-news">
            <div><h2>ĐĂNG KÝ CÙNG HuMi!</h2><p>Bạn sẽ không phải bỏ lỡ những thiết kế mới nhất, ưu đãi đặc biệt nhất và những sự kiện nổi bật nhất chỉ dành riêng cho bạn.</p></div>
            <form id="subscribe"><input aria-label="Nhập email" type="email" required placeholder="Nhập email"><button>ĐĂNG KÝ</button><output></output></form>
          </section>
          <div class="lb-columns" id="about-humi">
            <section><h2>HuMi</h2>
              <span>HuMi - Hành trình thương hiệu</span>
              <span>Hệ thống cửa hàng HuMi</span>
              <span>Cơ hội làm việc tại HuMi</span>
            </section>
            <section><h2>HỖ TRỢ</h2>
              <span>HuMi GIRLS CLUB REWARD</span>
              <span>HuMi community</span>
              <span>Chính sách đổi - trả</span>
              <span>Gợi ý kích cỡ chuẩn</span>
              <span>Theo dõi đơn hàng</span>
              <span>Phương thức thanh toán</span>
              <span>Chính sách bảo mật</span>
            </section>
            <section><h2>THÔNG TIN LIÊN HỆ</h2>
              <span>(+84) 909 408 169</span><span>support@libe.clothing</span>
              <div class="lb-social">
                <span><img src="assets/images/114-face.png" alt="Facebook"></span>
                <span><img src="assets/images/115-insta.png" alt="Instagram"></span>
                <span><img src="assets/images/116-maill.png" alt="Email"></span>
              </div>
            </section>
            <section><h2>© HuMi</h2>Công ty TNHH CORÉ COLLECTIVE<br>Giấy ĐKKD số 0319338322</section>
          </div>
          <p>Copyright © <?= date('Y') ?> HuMi</p>
        </footer></div>
        <?php require __DIR__.'/partials/panels.php'; ?>
    </body>
</html>
