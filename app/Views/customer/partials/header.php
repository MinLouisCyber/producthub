<?php
/** @var list<array<string, mixed>> $catalogCategories */
/** @var array|null $user */
$shop = static fn(array $params=[]) => e(catalog_url('products',$params));
$ids = array_column($catalogCategories, 'category_id', 'category_name');
$categoryLink = static fn($name) => $shop(isset($ids[$name]) ? ['category'=>$ids[$name]] : ['q'=>$name]);
$groups = [
    'Tất cả sản phẩm'=>[$shop(),[]],
    'Áo'=>[$categoryLink('Áo'),['Áo hai dây'=>'hai dây','Áo thun'=>'áo thun','Áo sơ mi & Áo kiểu'=>'blouse','Áo khoác'=>'Áo khoác']],
    'Quần'=>[$categoryLink('Quần'),['Quần dài'=>'Quần','Váy & Quần ngắn'=>'Chân váy','Quần Jeans'=>'jeans']],
    'Denim'=>[$categoryLink('Denim'),[]],
    'Đầm & Jumpsuits'=>[$categoryLink('Đầm'),[]],
    'Đồ bơi'=>[$categoryLink('Đồ bơi'),[]],
    'Phụ kiện'=>[$categoryLink('Phụ kiện'),[]]
];
?>
<header class="lb-head">
  <div class="lb-top">
    <a class="lb-logo" href="<?= $shop() ?>">HuMi</a>
    <div class="lb-icons">
      <button data-open="search" aria-label="Tìm kiếm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M15.5 15.5L12.5834 12.5833M14.6667 7.58333C14.6667 11.4954 11.4954 14.6667 7.58333 14.6667C3.67132 14.6667 0.5 11.4954 0.5 7.58333C0.5 3.67132 3.67132 0.5 7.58333 0.5C11.4954 0.5 14.6667 3.67132 14.6667 7.58333Z" stroke="#2D2A2C" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
      <details class="store-account">
        <summary aria-label="Tài khoản"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 12.5C7.35831 12.5 5.00904 13.7755 3.51337 15.755C3.19146 16.181 3.0305 16.394 3.03577 16.6819C3.03984 16.9043 3.17951 17.1849 3.35451 17.3222C3.58103 17.5 3.89493 17.5 4.52273 17.5H15.4773C16.1051 17.5 16.4191 17.5 16.6456 17.3222C16.8206 17.1849 16.9602 16.9043 16.9643 16.6819C16.9696 16.394 16.8086 16.181 16.4867 15.755C14.991 13.7755 12.6418 12.5 10 12.5Z" stroke="#2D2A2C" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10 10C12.0711 10 13.75 8.32107 13.75 6.25C13.75 4.17893 12.0711 2.5 10 2.5C7.92897 2.5 6.25004 4.17893 6.25004 6.25C6.25004 8.32107 7.92897 10 10 10Z" stroke="#2D2A2C" stroke-linecap="round" stroke-linejoin="round"></path></svg></summary>
        <div class="store-account-menu">
                        <?php if ($user): ?>
                            <strong><?= e($user['full_name']) ?></strong>
                            <p>@<?= e($user['username']) ?></p>
                            <?php if (\App\Core\Auth::isAdmin()): ?>
                                <a href="<?= e(url('dashboard')) ?>"><?= icon('grid') ?> Về trang quản trị</a>
                            <?php endif; ?>
                            <form action="index.php" method="post"><?= \App\Core\Auth::csrfInput() ?>
                                <input type="hidden" name="action" value="logout">
                                <button type="submit"><?= icon('logout') ?> Đăng xuất</button>
                            </form>
                        <?php else: ?>
                            <strong>Khách tham quan</strong>
                            <p>Xem sản phẩm không cần đăng nhập.</p>
                            <a href="<?= e(url('login')) ?>"><?= icon('user') ?> Đăng nhập</a>
                            <a href="<?= e(url('register')) ?>"><?= icon('plus') ?> Tạo tài khoản</a>
                        <?php endif; ?>
                    </div>
                
      </details>
      <button data-open="cart" aria-label="Giỏ hàng"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M13.3337 7.5V5C13.3337 3.15905 11.8413 1.66667 10.0004 1.66667C8.15944 1.66667 6.66706 3.15905 6.66706 5V7.5M2.99373 8.62664L2.49373 13.96C2.35156 15.4764 2.28048 16.2346 2.5321 16.8202C2.75314 17.3347 3.14049 17.7601 3.63207 18.0282C4.19166 18.3333 4.95319 18.3333 6.47626 18.3333H13.5245C15.0476 18.3333 15.8091 18.3333 16.3687 18.0282C16.8603 17.7601 17.2476 17.3347 17.4687 16.8202C17.7203 16.2346 17.6492 15.4764 17.5071 13.96L17.0071 8.62664C16.887 7.34612 16.827 6.70587 16.539 6.2218C16.2854 5.79549 15.9107 5.45426 15.4625 5.24154C14.9537 5 14.3106 5 13.0245 5L6.97626 5C5.69013 5 5.04707 5 4.53824 5.24154C4.09011 5.45426 3.7154 5.79549 3.46177 6.2218C3.1738 6.70586 3.11377 7.34612 2.99373 8.62664Z" stroke="#2D2A2C" stroke-linecap="round" stroke-linejoin="round"></path></svg><b id="bag-count">0</b></button>
      <details class="lb-lang">
        <summary><img src="assets/images/vn.png" alt=""> VN <i></i></summary>
        <div><button data-lang="vi"><img src="assets/images/vn.png" alt=""> VN</button><button data-lang="en"><img src="assets/images/gb.png" alt=""> ENG</button></div>
      </details>
      <button data-open="menu" aria-label="Mở danh mục"><svg width="20px" height="20px" fill="currentColor" stroke="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M442 114H6a6 6 0 0 1-6-6V84a6 6 0 0 1 6-6h436a6 6 0 0 1 6 6v24a6 6 0 0 1-6 6zm0 160H6a6 6 0 0 1-6-6v-24a6 6 0 0 1 6-6h436a6 6 0 0 1 6 6v24a6 6 0 0 1-6 6zm0 160H6a6 6 0 0 1-6-6v-24a6 6 0 0 1 6-6h436a6 6 0 0 1 6 6v24a6 6 0 0 1-6 6z"></path></svg></button>
    </div>
  </div>
  <nav class="lb-nav" aria-label="Danh mục thời trang">
    <a href="<?= $shop(['sort'=>'newest']) ?>">NEW IN</a>
    <div><a href="<?= e(catalog_url('categories')) ?>">BỘ SƯU TẬP <i></i></a>
      <ul>
        <?php foreach($catalogCategories as $item): ?>
          <li><a href="<?= $shop(['category'=>$item['category_id']]) ?>"><?= e($item['category_name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div><a href="<?= $shop() ?>#catalog-list">SẢN PHẨM <i></i></a>
      <ul>
        <?php foreach($groups as $label=>[$link,$children]): ?>
          <li><a href="<?= $link ?>"><?= e($label) ?><?= $children?'<i></i>':'' ?></a>
          <?php if($children): ?>
            <ul><?php foreach($children as $title=>$term): ?>
              <li><a href="<?= $categoryLink($term) ?>"><?= e($title) ?></a></li>
            <?php endforeach; ?></ul>
          <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div><a href="<?= $shop(['sort'=>'price_asc']) ?>">SPECIAL OFFER <i></i></a>
      <ul><?php foreach([99,169,189] as $price): ?>
        <li><a href="<?= $shop(['max_price'=>$price*1000]) ?>"><?= $price ?>K</a></li>
      <?php endforeach; ?></ul>
    </div>
    <a href="#about-humi">VỀ HuMi</a>
  </nav>
</header>
