<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\View;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use RuntimeException;

final class CategoryController extends Controller
{
    public function index(): void
    {
        if (\is_catalog_view()) {
            $catalogCategories = (new ProductModel(Database::connection()))->publicCategories();
            View::render('categories', [
                'catalogCategories' => $catalogCategories,
                'galleryCategories' => $catalogCategories,
            ]);
            return;
        }

        $categories = (new CategoryModel(Database::connection()))->allWithProductCounts();
        $editId = \positive_int($_GET['edit'] ?? '', 1);
        $editing = null;
        foreach ($categories as $category) {
            if ((int) $category['category_id'] === $editId) {
                $editing = $category;
            }
        }

        View::render('categories', [
            'categories' => $categories,
            'editId' => $editId,
            'editing' => $editing,
        ]);
    }

    public function save(): void
    {
        $user = Auth::requireLogin();
        $this->target = url('categories');
        $id = positive_int($_POST['category_id'] ?? '0') ?? 0;
        $name = trim((string) ($_POST['category_name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $errors = [];
        if (text_length($name) < 2 || text_length($name) > 100) {
            $errors['category_name'] = 'Tên danh mục từ 2 đến 100 ký tự.';
        }
        if (text_length($description) > 255) {
            $errors['description'] = 'Mô tả tối đa 255 ký tự.';
        }
        $categoryModel = new CategoryModel(Database::connection());
        if ($id && !$categoryModel->exists($id)) {
            throw new RuntimeException('Danh mục không tồn tại.', 404);
        }
        if ($categoryModel->nameExists($name, $id)) {
            $errors['category_name'] = 'Tên danh mục đã tồn tại.';
        }
        if ($errors) {
            invalid_form($errors, url('categories', $id ? ['edit' => $id] : []));
        }
        $categoryModel->save($id, $name, $description, (int) $user['user_id']);
        flash('success', $id ? 'Đã cập nhật danh mục.' : 'Đã thêm danh mục.');
        redirect($this->target);
    }

    public function delete(): void
    {
        $this->target = url('categories');
        $id = positive_int($_POST['category_id'] ?? '', 1);
        $categoryModel = new CategoryModel(Database::connection());
        if (!$id || !$categoryModel->exists($id)) {
            throw new RuntimeException('Danh mục không tồn tại.', 404);
        }
        if ($categoryModel->productCount($id) > 0) {
            flash('error', 'Danh mục còn sản phẩm. Hãy chuyển hoặc xóa các sản phẩm trước.');
            redirect($this->target);
        }
        $categoryModel->delete($id);
        flash('success', 'Đã xóa danh mục trống.');
        redirect($this->target);
    }
}
