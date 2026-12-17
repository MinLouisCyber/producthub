<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\View;
use App\Models\InventoryModel;
use App\Models\ProductModel;
use InvalidArgumentException;

final class InventoryController extends Controller
{
    public function index(): void
    {
        $productsModel = new ProductModel(Database::connection());
        [$where, $params] = $productsModel->filters($_GET, false);
        $total = $productsModel->count($where, $params);
        $perPage = 10;
        $pageNumber = max(1, min((int) ($_GET['p'] ?? 1), max(1, (int) ceil($total / $perPage))));
        $offset = ($pageNumber - 1) * $perPage;
        $products = $productsModel->list(
            $where,
            $params,
            'p.quantity ASC,p.product_id DESC',
            $perPage,
            $offset,
            false,
            false,
        );
        $summary = $productsModel->inventorySummary();
        $filterParams = $_GET;
        unset($filterParams['page'], $filterParams['p']);

        View::render('inventory', [
            'total' => $total,
            'perPage' => $perPage,
            'pageNumber' => $pageNumber,
            'offset' => $offset,
            'products' => $products,
            'summary' => $summary,
            'filterParams' => $filterParams,
        ]);
    }

    public function update(): void
    {
        $this->target = url('inventory');
        $id = positive_int($_POST['product_id'] ?? '', 1);
        $amount = positive_int($_POST['amount'] ?? '', 0);
        $mode = (string) ($_POST['mode'] ?? '');
        if (
            !$id ||
            $amount === null ||
            !in_array($mode, ['add', 'subtract', 'set'], true) ||
            ($mode !== 'set' && $amount === 0)
        ) {
            throw new InvalidArgumentException(
                'Nhập số lượng hợp lệ; lượng nhập/xuất phải lớn hơn 0.',
            );
        }
        [$product, $quantity] = (new InventoryModel(Database::connection()))->update(
            $id,
            $mode,
            $amount,
        );
        /*
         * SELECT ... FOR UPDATE giữ khóa dòng trong transaction; số lượng mới được
         * tính từ dữ liệu thật trong MySQL rồi UPDATE bằng PDO prepared statement.
         */
        $message =
            'Đã cập nhật số lượng từ ' .
            number($product['quantity']) .
            ' thành ' .
            number($quantity) .
            '.';
        [$oldStockClass] = stock($product);
        [$stockClass, $stockLabel] = stock([
            'quantity' => $quantity,
            'low_stock_threshold' => $product['low_stock_threshold'],
        ]);
        if (expects_json()) {
            json_response(true, $message, $quantity, 200, [
                'product_id' => $id,
                'old_quantity' => (int) $product['quantity'],
                'old_stock_class' => $oldStockClass,
                'stock_class' => $stockClass,
                'stock_label' => $stockLabel,
            ]);
        }
        flash('success', $message);
        redirect($this->target);
    }
}
