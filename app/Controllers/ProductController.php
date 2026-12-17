<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\View;
use App\Models\ProductModel;
use InvalidArgumentException;
use RuntimeException;

final class ProductController extends Controller
{
    public function index(): void
    {
        $productsModel = new ProductModel(Database::connection());
        [$where, $params, $sort] = $productsModel->filters($_GET, \is_catalog_view());

        if (\is_catalog_view()) {
            $catalogCategories = $productsModel->publicCategories();
            $total = $productsModel->count($where, $params);
            $perPage = 12;
            $pageNumber = max(
                1,
                min((int) ($_GET['p'] ?? 1), max(1, (int) ceil($total / $perPage))),
            );
            $offset = ($pageNumber - 1) * $perPage;
            $products = $productsModel->list($where, $params, $sort, $perPage, $offset, true);
            $isBestseller = in_array($_GET['collection'] ?? '', ['hot', 'bestsellers'], true);
            $selectedCategory = null;
            foreach ($catalogCategories as $category) {
                if ((string) $category['category_id'] === (string) ($_GET['category'] ?? '')) {
                    $selectedCategory = $category;
                }
            }
            $catalogParams = array_intersect_key(
                $_GET,
                array_flip([
                    'q',
                    'category',
                    'min_price',
                    'max_price',
                    'sort',
                    'collection',
                    'availability',
                ]),
            );
            $catalogTitle = $isBestseller
                ? 'Sản phẩm bán chạy'
                : $selectedCategory['category_name'] ?? 'Tất cả thiết kế';
            View::render('products', [
                'catalogCategories' => $catalogCategories,
                'total' => $total,
                'perPage' => $perPage,
                'pageNumber' => $pageNumber,
                'offset' => $offset,
                'products' => $products,
                'isBestseller' => $isBestseller,
                'selectedCategory' => $selectedCategory,
                'catalogParams' => $catalogParams,
                'catalogTitle' => $catalogTitle,
            ]);
            return;
        }

        $total = $productsModel->count($where, $params);
        $perPage = 8;
        $lastPage = max(1, (int) ceil($total / $perPage));
        $pageNumber = max(1, min((int) ($_GET['p'] ?? 1), $lastPage));
        $offset = ($pageNumber - 1) * $perPage;
        $products = $productsModel->list($where, $params, $sort, $perPage, $offset);
        $categories = $productsModel->categories();
        $view =
            ($_GET['view'] ?? (Auth::isAdmin() ? 'table' : 'grid')) === 'grid' ? 'grid' : 'table';
        $allCount = $productsModel->allCount(public: false);
        $filterParams = $_GET;
        unset($filterParams['page'], $filterParams['p']);

        View::render('products', [
            'total' => $total,
            'perPage' => $perPage,
            'pageNumber' => $pageNumber,
            'offset' => $offset,
            'products' => $products,
            'categories' => $categories,
            'view' => $view,
            'allCount' => $allCount,
            'filterParams' => $filterParams,
        ]);
    }

    public function show(): void
    {
        $catalog = is_catalog_view();
        $id = \positive_int($_GET['id'] ?? '', 1);
        $products = new ProductModel(Database::connection());
        $product = $id ? $products->find($id, $catalog) : null;
        if (!$product) {
            throw new \RuntimeException('Sản phẩm không tồn tại hoặc đang ngừng hiển thị.', 404);
        }

        $attributes = $products->attributes($id, $catalog);
        if ($catalog) {
            $relatedProducts = $products->related((int) $product['category_id'], $id);
            View::render('detail', [
                'id' => $id,
                'product' => $product,
                'attributes' => $attributes,
                'relatedProducts' => $relatedProducts,
                'catalogCategories' => $products->publicCategories(),
            ]);
            return;
        }

        [$stockClass, $stockText] = \stock($product);
        View::render('detail', [
            'id' => $id,
            'product' => $product,
            'attributes' => $attributes,
            'stockClass' => $stockClass,
            'stockText' => $stockText,
        ]);
    }

    public function form(): void
    {
        $products = new ProductModel(Database::connection());
        $id = \positive_int($_GET['id'] ?? '0') ?? 0;
        $product = $id ? $products->find($id, false) : null;
        if ($id && !$product) {
            throw new \RuntimeException('Sản phẩm không tồn tại.', 404);
        }

        $categories = $products->categories();
        $attributes = $id ? $products->attributes($id) : [];
        $catalogBestseller = false;
        foreach ($attributes as $attribute) {
            if ($attribute['attribute_name'] === 'catalog_hot') {
                $catalogBestseller = $attribute['attribute_value'] === '1';
            }
        }
        $attributes = array_values(
            array_filter(
                $attributes,
                static fn($attribute) => !in_array(
                    $attribute['attribute_name'],
                    ['catalog_hot', 'catalog_demo_sold'],
                    true,
                ),
            ),
        );
        if (
            isset($_SESSION['form_old']['attribute_name']) &&
            is_array($_SESSION['form_old']['attribute_name'])
        ) {
            $attributes = [];
            foreach ($_SESSION['form_old']['attribute_name'] as $i => $name) {
                $attributes[] = [
                    'attribute_name' => $name,
                    'attribute_value' => $_SESSION['form_old']['attribute_value'][$i] ?? '',
                ];
            }
        }
        if (!$attributes) {
            $attributes = [['attribute_name' => '', 'attribute_value' => '']];
        }
        $value = static fn($key, $default = '') => \old($key, $product[$key] ?? $default);

        View::render('product_form', [
            'id' => $id,
            'product' => $product,
            'categories' => $categories,
            'attributes' => $attributes,
            'catalogBestseller' => $catalogBestseller,
            'value' => $value,
        ]);
    }

    public function save(): void
    {
        /*
         * Form gửi POST action=product_save và product_id; ID=0 là thêm, ID>0 là sửa.
         * Quyền admin/CSRF đã được kiểm tra phía trên. Đọc $_POST, validation mã/giá/kho/
         * thuộc tính/ảnh trước transaction; dữ liệu sai được trả về form qua session.
         */
        $id = positive_int($_POST['product_id'] ?? '0') ?? 0;
        $existing = $id ? (new ProductModel(Database::connection()))->find($id, false) : null;
        if ($id && !$existing) {
            throw new RuntimeException('Sản phẩm không tồn tại.', 404);
        }
        $this->target = url('product_form', $id ? ['id' => $id] : []);
        $data = [];
        foreach (
            ['product_code', 'product_name', 'brand_name', 'unit', 'description', 'status']
            as $key
        ) {
            $data[$key] = trim((string) ($_POST[$key] ?? ''));
        }
        $data['category_id'] = positive_int($_POST['category_id'] ?? '', 1);
        $data['quantity'] = positive_int($_POST['quantity'] ?? '');
        $data['low_stock_threshold'] = positive_int(
            $_POST['low_stock_threshold'] ?? '',
            0,
            1000000,
        );
        $data['price'] = trim((string) ($_POST['price'] ?? ''));
        $errors = [];
        if (!preg_match('/^[A-Za-z0-9_-]{2,40}$/', $data['product_code'])) {
            $errors['product_code'] =
                'Mã từ 2–40 ký tự: chữ không dấu, số, gạch ngang hoặc gạch dưới.';
        }
        if (text_length($data['product_name']) < 2 || text_length($data['product_name']) > 150) {
            $errors['product_name'] = 'Tên sản phẩm từ 2 đến 150 ký tự.';
        }
        if (
            !$data['category_id'] ||
            !(new ProductModel(Database::connection()))->categoryExists($data['category_id'])
        ) {
            $errors['category_id'] = 'Chọn danh mục hợp lệ.';
        }
        if (
            !preg_match('/^\d{1,10}(?:\.\d{1,2})?$/', $data['price']) ||
            (float) $data['price'] > 9999999999.99
        ) {
            $errors['price'] = 'Giá không âm, tối đa 9.999.999.999,99; dùng dấu chấm cho phần lẻ.';
        }
        if ($data['quantity'] === null) {
            $errors['quantity'] = 'Số lượng phải là số nguyên từ 0 đến 10.000.000.';
        }
        if ($data['low_stock_threshold'] === null) {
            $errors['low_stock_threshold'] = 'Ngưỡng là số nguyên từ 0 đến 1.000.000.';
        }
        if ($data['unit'] === '' || text_length($data['unit']) > 30) {
            $errors['unit'] = 'Nhập đơn vị tính, tối đa 30 ký tự.';
        }
        if (text_length($data['brand_name']) > 100) {
            $errors['brand_name'] = 'Thương hiệu tối đa 100 ký tự.';
        }
        if (strlen($data['description']) > 20000) {
            $errors['description'] = 'Mô tả quá dài (tối đa 20.000 byte).';
        }
        if (!in_array($data['status'], ['active', 'inactive'], true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }
        if ((new ProductModel(Database::connection()))->codeExists($data['product_code'], $id)) {
            $errors['product_code'] = 'Mã sản phẩm đã tồn tại.';
        }
        $attributes = [];
        $names = $_POST['attribute_name'] ?? [];
        $values = $_POST['attribute_value'] ?? [];
        if (!is_array($names) || !is_array($values) || count($names) > 20 || count($values) > 20) {
            $errors['attributes'] = 'Tối đa 20 thuộc tính.';
        } else {
            $seen = [];
            foreach ($names as $i => $name) {
                $name = trim((string) $name);
                $value = trim((string) ($values[$i] ?? ''));
                if ($name === '' && $value === '') {
                    continue;
                }
                $normalized = mb_strtolower($name, 'UTF-8');
                if (in_array($normalized, ['catalog_hot', 'catalog_demo_sold'], true)) {
                    $errors['attributes'] =
                        'Thông tin catalog được quản lý tại phần Trưng bày sản phẩm.';
                    break;
                }
                if (
                    $name === '' ||
                    $value === '' ||
                    text_length($name) > 50 ||
                    text_length($value) > 255 ||
                    isset($seen[$normalized])
                ) {
                    $errors['attributes'] =
                        'Điền đủ tên và giá trị; tên không trùng, tối đa 50 ký tự; giá trị tối đa 255 ký tự.';
                    break;
                }
                $seen[$normalized] = true;
                $attributes[] = [$name, $value];
            }
        }
        if (!in_array((string) ($_POST['catalog_hot'] ?? '0'), ['0', '1'], true)) {
            $errors['catalog_hot'] = 'Chọn đánh dấu bán chạy hợp lệ.';
        }
        if (($_POST['catalog_hot'] ?? '0') === '1') {
            $attributes[] = ['catalog_hot', '1'];
        }
        // Preserve historical metadata on an old database, but never read it as sales.
        // No form field or forged POST can create demo sales in the new application.
        if ($existing) {
            $legacySales = (new ProductModel(Database::connection()))->legacySales($id);
            if ($legacySales !== false) {
                $attributes[] = ['catalog_demo_sold', (string) $legacySales];
            }
        }
        if ($errors) {
            invalid_form($errors, $this->target);
        }
        try {
            $data['image_path'] = upload_product_image($existing['image_path'] ?? null);
        } catch (InvalidArgumentException $error) {
            invalid_form(['image' => $error->getMessage()], $this->target);
        }
        if ($data['image_path'] !== ($existing['image_path'] ?? null)) {
            $this->uploaded = $data['image_path'];
        }
        $id = (new ProductModel(Database::connection()))->saveWithAttributes(
            $data,
            $id,
            $attributes,
        );
        delete_uploaded_image($existing['image_path'] ?? null);
        flash('success', $existing ? 'Đã cập nhật sản phẩm.' : 'Đã thêm sản phẩm mới.');
        redirect(url('detail', ['id' => $id]));
    }

    public function delete(): void
    {
        /*
         * POST nhận product_id sau quyền admin/CSRF, tìm sản phẩm rồi DELETE với WHERE.
         * FK ON DELETE CASCADE xóa thuộc tính; ảnh upload chỉ dọn khi hết tham chiếu.
         * Không dùng GET để xóa vì GET chỉ dành cho đọc/mở trang.
         */
        $id = positive_int($_POST['product_id'] ?? '', 1);
        $product = $id ? (new ProductModel(Database::connection()))->find($id, false) : null;
        if (!$product) {
            throw new RuntimeException('Sản phẩm không tồn tại.', 404);
        }
        (new ProductModel(Database::connection()))->delete($id);
        delete_uploaded_image($product['image_path']);
        flash('success', 'Đã xóa sản phẩm và các thuộc tính liên quan.');
        redirect(url('products'));
    }
}
