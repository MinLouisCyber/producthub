<?php
declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\DashboardController;
use App\Controllers\ExportController;
use App\Controllers\InventoryController;
use App\Controllers\ProductController;
use App\Core\Auth;
use App\Core\ErrorHandler;

require dirname(__DIR__) . '/app/Core/bootstrap.php';

$routes = [
    'GET' => [
        'login' => [AuthController::class, 'form'],
        'register' => [AuthController::class, 'form'],
        'dashboard' => [DashboardController::class, 'index'],
        'products' => [ProductController::class, 'index'],
        'detail' => [ProductController::class, 'show'],
        'product_form' => [ProductController::class, 'form'],
        'categories' => [CategoryController::class, 'index'],
        'inventory' => [InventoryController::class, 'index'],
        'accounts' => [AccountController::class, 'index'],
        'profile' => [AccountController::class, 'profile'],
        'export' => [ExportController::class, 'handle'],
    ],
    'POST' => [
        'login' => [AuthController::class, 'login'],
        'register' => [AuthController::class, 'register'],
        'logout' => [AuthController::class, 'logout'],
        'profile' => [AccountController::class, 'updateProfile'],
        'password' => [AccountController::class, 'changePassword'],
        'product_save' => [ProductController::class, 'save'],
        'product_delete' => [ProductController::class, 'delete'],
        'category_save' => [CategoryController::class, 'save'],
        'category_delete' => [CategoryController::class, 'delete'],
        'stock_update' => [InventoryController::class, 'update'],
        'account_toggle' => [AccountController::class, 'toggle'],
    ],
];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'HEAD') {
    $method = 'GET';
}
$route = '';
$controller = null;

try {
    // Giữ liên kết ?page= cũ và biểu mẫu có trường action khi chuyển sang ?route=.
    if ($method === 'POST') {
        $route = (string) ($_POST['action'] ?? ($_GET['route'] ?? ''));
        Auth::verifyCsrf();
    } else {
        $route =
            (string) ($_GET['route'] ??
                ($_GET['page'] ?? (Auth::isAdmin() ? 'dashboard' : 'products')));
        $_GET['page'] = $route;
        unset($_GET['route']);
    }
    if (!isset($routes[$method]) || ($method === 'GET' && $route === 'action')) {
        header('Allow: GET, POST');
        http_response_code(405);
        exit('Phương thức không được hỗ trợ.');
    }
    if (!isset($routes[$method][$route])) {
        throw new RuntimeException('Không tìm thấy trang yêu cầu.', 404);
    }

    // Mặc định chỉ quản trị viên có quyền truy cập các chức năng mới.
    $public =
        $method === 'GET'
            ? ['login', 'register', 'products', 'categories', 'detail']
            : ['login', 'register'];
    if ($route === 'logout') {
        Auth::requireLogin();
    } elseif (!in_array($route, $public, true)) {
        if ($route === 'stock_update' && expects_json() && !Auth::currentUser()) {
            json_response(false, 'Phiên đăng nhập đã hết hạn.', null, 401);
        }
        Auth::requireAdmin();
    }

    [$class, $action] = $routes[$method][$route];
    $controller = new $class();
    $controller->$action();
} catch (Throwable $error) {
    if ($method === 'POST') {
        ErrorHandler::post($error, $controller, $route);
    } else {
        ErrorHandler::page($error);
    }
}
