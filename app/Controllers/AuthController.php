<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\View;
use App\Models\AccountModel;
use App\Models\ProductModel;

final class AuthController extends Controller
{
    public function form(): void
    {
        if (Auth::currentUser()) {
            redirect(url(Auth::isAdmin() ? 'dashboard' : 'products'));
        }
        $products = new ProductModel(Database::connection());
        View::render($_GET['page'], [
            'catalogCategories' => $products->publicCategories(),
        ]);
    }

    public function login(): void
    {
        // Xác thực hash mật khẩu và trạng thái users; đổi session ID sau đăng nhập để tránh cố định phiên.
        $this->target = url('login');
        $attempts = $_SESSION['login_attempts'] ?? [
            'count' => 0,
            'time' => time(),
        ];
        if (time() - $attempts['time'] > 300) {
            $attempts = ['count' => 0, 'time' => time()];
        }
        if ($attempts['count'] >= 8) {
            flash('error', 'Bạn đã thử nhiều lần. Vui lòng chờ 5 phút rồi đăng nhập lại.');
            redirect($this->target);
        }
        $username = trim((string) ($_POST['username'] ?? ''));
        $user = (new AccountModel(Database::connection()))->findByUsername($username);
        if (
            !$user ||
            !password_verify((string) ($_POST['password'] ?? ''), $user['password_hash']) ||
            !(int) $user['is_active']
        ) {
            $attempts['count']++;
            $_SESSION['login_attempts'] = $attempts;
            invalid_form(
                [
                    'username' =>
                        'Tên đăng nhập hoặc mật khẩu không đúng, hoặc tài khoản đã bị khóa.',
                ],
                $this->target,
            );
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        unset(
            $_SESSION['login_attempts'],
            $_SESSION['csrf'],
            $_SESSION['form_old'],
            $_SESSION['form_errors'],
        );
        flash('success', 'Chào mừng ' . $user['full_name'] . ' quay lại ProductHub!');
        redirect(url($user['role'] === 'admin' ? 'dashboard' : 'products'));
    }

    public function register(): void
    {
        $this->target = url('register');
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];
        if (text_length($name) < 2 || text_length($name) > 100) {
            $errors['full_name'] = 'Họ tên từ 2 đến 100 ký tự.';
        }
        if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
            $errors['username'] = 'Từ 3–50 ký tự: chữ không dấu, số hoặc dấu gạch dưới.';
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Mật khẩu từ 8 đến 72 byte.';
        }
        if ($password !== (string) ($_POST['password_confirm'] ?? '')) {
            $errors['password_confirm'] = 'Mật khẩu nhập lại chưa khớp.';
        }
        if (!$errors && (new AccountModel(Database::connection()))->usernameExists($username)) {
            $errors['username'] = 'Tên đăng nhập đã được sử dụng.';
        }
        if ($errors) {
            invalid_form($errors, $this->target);
        }
        // Role always comes from the server; a submitted role=admin is ignored.
        (new AccountModel(Database::connection()))->createCustomer(
            $name,
            $username,
            password_hash($password, PASSWORD_DEFAULT),
        );
        flash('success', 'Tạo tài khoản khách thành công.');
        redirect(url('login'));
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'Bạn đã đăng xuất an toàn.');
        redirect(url('login'));
    }
}
