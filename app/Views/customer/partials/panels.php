<dialog id="lb-panel" aria-labelledby="panel-title">
    <button class="lb-close" aria-label="Đóng">×</button>
    <h2 id="panel-title"></h2>
    <section data-panel="search" hidden>
        <form role="search" action="index.php" method="get" class="lb-search">
            <input type="hidden" name="route" value="products">
            <?php if (\App\Core\Auth::isAdmin()): ?><input type="hidden" name="preview" value="store"><?php endif; ?>
            <input type="search" name="q" maxlength="120" placeholder="Tìm kiếm sản phẩm, mã sản phẩm..." aria-label="Từ khóa" autocomplete="off">
            <button aria-label="Tìm sản phẩm"><?= icon('search') ?></button>
        </form>
        <div id="suggestions" aria-live="polite"></div>
    </section>
    <section data-panel="cart" hidden>
        <div id="bag-lines"></div>
        <div class="bag-total">Tổng tiền: <span></span></div>
        <div class="bag-actions"><button id="review">XEM GIỎ HÀNG</button><button id="checkout">THANH TOÁN</button></div>
        <p id="bag-status" role="status"></p>
    </section>
    <section data-panel="menu" hidden></section>

</dialog>
