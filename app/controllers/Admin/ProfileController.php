<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\User;
use App\Services\ProfileAvatarService;

/**
 * Controller ProfileController (Admin) - Quản lý hồ sơ & ảnh đại diện Quản trị viên
 */
class ProfileController extends Controller
{
    protected User $userModel;
    protected ProfileAvatarService $avatarService;

    public function __construct()
    {
        parent::__construct();
        (new AuthMiddleware())->handle();
        (new RoleMiddleware('admin'))->handle();

        $this->userModel = new User();
        $this->avatarService = new ProfileAvatarService();
    }

    /**
     * Trang hồ sơ cá nhân Quản trị viên (/admin/profile)
     */
    public function index(): void
    {
        $userId = (int) session_get('user_id');
        $user = $this->userModel->findById($userId);

        if (!$user) {
            flash('danger', 'Không tìm thấy thông tin tài khoản quản trị.');
            redirect('admin/dashboard');
            return;
        }

        $this->render('admin/profile/index', [
            'pageTitle' => 'Hồ Sơ Quản Trị Viên | ' . config('app.name', 'TranLoc SPA'),
            'user'      => $user
        ], 'admin');
    }

    /**
     * Cập nhật ảnh đại diện Quản trị viên (/admin/profile/avatar)
     */
    public function updateAvatar(): void
    {
        validate_csrf();

        $userId = (int) session_get('user_id');
        $result = $this->avatarService->updateAvatar($userId, $_FILES['avatar_file'] ?? null);
        flash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('admin/profile');
    }

    /**
     * Khôi phục ảnh đại diện mặc định Quản trị viên (/admin/profile/avatar/remove)
     */
    public function removeAvatar(): void
    {
        validate_csrf();

        $userId = (int) session_get('user_id');
        $result = $this->avatarService->removeAvatar($userId);
        flash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('admin/profile');
    }

    /**
     * Đổi mật khẩu tài khoản Quản trị viên (/admin/profile/change-password)
     */
    public function changePassword(): void
    {
        validate_csrf();

        $userId = (int) session_get('user_id');
        $user = $this->userModel->findById($userId);

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if (!password_verify($currentPassword, $user['password_hash'] ?? '')) {
            flash('danger', 'Mật khẩu hiện tại không chính xác.');
            redirect('admin/profile');
            return;
        }

        if (mb_strlen($newPassword) < 6) {
            flash('danger', 'Mật khẩu mới phải có độ dài tối thiểu 6 ký tự.');
            redirect('admin/profile');
            return;
        }

        if ($newPassword !== $confirmPassword) {
            flash('danger', 'Xác nhận mật khẩu mới không trùng khớp.');
            redirect('admin/profile');
            return;
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->userModel->updatePassword($userId, $newHash);

        flash('success', 'Đã đổi mật khẩu tài khoản quản trị thành công!');
        redirect('admin/profile');
    }
}
