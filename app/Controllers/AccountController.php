<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\View;
use App\Models\AccountModel;
use InvalidArgumentException;

final class AccountController extends Controller
{
    public function profile(): void
    {
        View::render('profile', ['user' => Auth::requireLogin()]);
    }

    public function index(): void
    {
        $accounts = (new AccountModel(Database::connection()))->all();
        View::render('accounts', [
            'accounts' => $accounts,
        ]);
    }

    public function updateProfile(): void
    {
        $user = Auth::requireLogin();
        $this->target = url('profile');
        $name = trim((string) ($_POST['full_name'] ?? ''));
        if (text_length($name) < 2 || text_length($name) > 100) {
            invalid_form(['full_name' => 'Họ tên từ 2 đến 100 ký tự.'], $this->target);
        }
        (new AccountModel(Database::connection()))->updateName((int) $user['user_id'], $name);
        flash('success', 'Đã cập nhật thông tin cá nhân.');
        redirect($this->target);
    }

    public function changePassword(): void
    {
        $user = Auth::requireLogin();
        $this->target = url('profile');
        $accountModel = new AccountModel(Database::connection());
        $hash = $accountModel->passwordHash((int) $user['user_id']);
        $password = (string) ($_POST['new_password'] ?? '');
        $errors = [];
        if (!password_verify((string) ($_POST['current_password'] ?? ''), $hash)) {
            $errors['current_password'] = 'Mật khẩu hiện tại chưa đúng.';
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['new_password'] = 'Mật khẩu mới từ 8 đến 72 byte.';
        }
        if ($password !== (string) ($_POST['password_confirm'] ?? '')) {
            $errors['password_confirm'] = 'Mật khẩu nhập lại chưa khớp.';
        }
        if ($errors) {
            invalid_form($errors, $this->target);
        }
        $accountModel->updatePassword(
            (int) $user['user_id'],
            password_hash($password, PASSWORD_DEFAULT),
        );
        session_regenerate_id(true);
        flash('success', 'Đã đổi mật khẩu.');
        redirect($this->target);
    }

    public function toggle(): void
    {
        $this->target = url('accounts');
        $id = positive_int($_POST['user_id'] ?? '', 1);
        $active = (string) ($_POST['is_active'] ?? '');
        if (!$id || !in_array($active, ['0', '1'], true)) {
            throw new InvalidArgumentException('Thông tin tài khoản không hợp lệ.');
        }
        (new AccountModel(Database::connection()))->toggleCustomer($id, $active);
        flash('success', 'Đã cập nhật trạng thái tài khoản khách.');
        redirect($this->target);
    }
}
