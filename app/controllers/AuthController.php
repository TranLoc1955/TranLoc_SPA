<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Services\AuthService;
use App\Services\ProfileAvatarService;

/**
 * Controller AuthController - Xử lý Đăng nhập, Đăng ký, Đăng xuất và Hồ sơ cá nhân
 */
class AuthController extends Controller
{
    protected AuthService $authService;
    protected User $userModel;
    protected ProfileAvatarService $avatarService;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->userModel = new User();
        $this->avatarService = new ProfileAvatarService();
    }

    /**
     * Hiển thị giao diện Đăng nhập
     */
    public function showLogin(): void
    {
        // Nếu đã đăng nhập, chuyển hướng theo vai trò
        if (is_logged_in()) {
            $this->redirectByRole(current_user_role());
            return;
        }

        $this->render('auth/login', [
            'pageTitle'  => 'Đăng Nhập — ' . config('app.name', 'TranLoc SPA'),
            'currentNav' => 'login',
            'errors'     => [],
            'old'        => [
                'email' => session_get('prefill_email', '')
            ]
        ], 'auth');

        session_remove('prefill_email');
    }

    /**
     * Xử lý gửi Form Đăng nhập
     */
    public function login(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('login');
            return;
        }

        // 1. Kiểm tra mã bảo vệ CSRF
        $csrfToken = $this->input('csrf_token');
        if (!verify_csrf_token($csrfToken)) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc phiên làm việc đã hết hạn. Vui lòng thử lại.');
            $this->redirect('login');
            return;
        }

        $email    = trim((string) $this->input('email', ''));
        $password = (string) $this->input('password', '');

        // 2. Xác thực dữ liệu cơ bản
        $validationErrors = $this->authService->validateLogin(['email' => $email, 'password' => $password]);
        if (!empty($validationErrors)) {
            $this->render('auth/login', [
                'pageTitle'  => 'Đăng Nhập — ' . config('app.name', 'TranLoc SPA'),
                'currentNav' => 'login',
                'errors'     => $validationErrors,
                'old'        => ['email' => $email]
            ], 'auth');
            return;
        }

        // 3. Thực hiện đăng nhập qua AuthService
        $result = $this->authService->login($email, $password);

        if (!$result['success']) {
            $this->render('auth/login', [
                'pageTitle'  => 'Đăng Nhập — ' . config('app.name', 'TranLoc SPA'),
                'currentNav' => 'login',
                'errors'     => $result['errors'],
                'old'        => ['email' => $email]
            ], 'auth');
            return;
        }

        // 4. Đăng nhập thành công -> Tái tạo Session ID chống Session Fixation
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $user = $result['user'];
        $roleCode = strtolower((string) ($user['role_code'] ?? 'customer'));

        // Lưu thông tin tối thiểu an toàn vào Session (Không lưu mật khẩu)
        session_set('user_id', (int) $user['id']);
        session_set('user_name', $user['full_name']);
        session_set('user_email', $user['email']);
        session_set('user_role', $roleCode);
        session_set('user_tier', $user['tier'] ?? 'standard');
        session_set('user_avatar', $user['avatar'] ?? null);

        flash('success', "Đăng nhập thành công! Chào mừng quý khách " . htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') . ".");

        // 5. Điều hướng theo intended URL (nếu có và hợp lệ) hoặc theo vai trò
        $intendedUrl = session_get('intended_url');
        session_remove('intended_url');

        if (!empty($intendedUrl) && is_string($intendedUrl)) {
            // Kiểm tra an toàn: chỉ chuyển hướng nội bộ
            $parsed = parse_url($intendedUrl);
            if (empty($parsed['host']) || $parsed['host'] === ($_SERVER['HTTP_HOST'] ?? '')) {
                // Kiểm tra vai trò có phù hợp với URL hay không
                if (str_contains($intendedUrl, '/admin') && $roleCode !== 'admin') {
                    $this->redirectByRole($roleCode);
                    return;
                }
                if (str_contains($intendedUrl, '/staff') && !in_array($roleCode, ['staff', 'admin'], true)) {
                    $this->redirectByRole($roleCode);
                    return;
                }
                header("Location: {$intendedUrl}");
                exit;
            }
        }

        $this->redirectByRole($roleCode);
    }

    /**
     * Hiển thị giao diện Đăng ký tài khoản
     */
    public function showRegister(): void
    {
        if (is_logged_in()) {
            $this->redirectByRole(current_user_role());
            return;
        }

        $this->render('auth/register', [
            'pageTitle'  => 'Đăng Ký Thành Viên — ' . config('app.name', 'TranLoc SPA'),
            'currentNav' => 'register',
            'errors'     => [],
            'old'        => []
        ], 'auth');
    }

    /**
     * Xử lý gửi Form Đăng ký
     */
    public function register(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('register');
            return;
        }

        // 1. Kiểm tra CSRF Token
        $csrfToken = $this->input('csrf_token');
        if (!verify_csrf_token($csrfToken)) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc phiên làm việc đã hết hạn. Vui lòng thử lại.');
            $this->redirect('register');
            return;
        }

        $data = [
            'full_name'        => (string) $this->input('full_name', ''),
            'email'            => (string) $this->input('email', ''),
            'phone'            => (string) $this->input('phone', ''),
            'password'         => (string) $this->input('password', ''),
            'confirm_password' => (string) $this->input('confirm_password', ''),
            'terms'            => $this->input('terms')
        ];

        // 2. Thực hiện đăng ký qua AuthService
        $result = $this->authService->register($data);

        if (!$result['success']) {
            $this->render('auth/register', [
                'pageTitle'  => 'Đăng Ký Thành Viên — ' . config('app.name', 'TranLoc SPA'),
                'currentNav' => 'register',
                'errors'     => $result['errors'],
                'old'        => [
                    'full_name' => $data['full_name'],
                    'email'     => $data['email'],
                    'phone'     => $data['phone']
                ]
            ], 'auth');
            return;
        }

        // 3. Đăng ký thành công -> Chuyển về trang đăng nhập kèm thông báo
        session_set('prefill_email', $data['email']);
        flash('success', 'Đăng ký tài khoản thành công! Quý khách vui lòng đăng nhập để bắt đầu trải nghiệm.');
        $this->redirect('login');
    }

    /**
     * Xử lý Đăng xuất an toàn (Chỉ chấp nhận phương thức POST kèm CSRF token)
     */
    public function logout(): void
    {
        if (!$this->isMethod('POST')) {
            http_response_code(405);
            $this->redirect('');
            return;
        }

        // Kiểm tra CSRF Token
        $csrfToken = $this->input('csrf_token');
        if (!verify_csrf_token($csrfToken)) {
            flash('warning', 'Mã bảo mật không hợp lệ khi đăng xuất.');
            $this->redirect('');
            return;
        }

        // Xóa sạch toàn bộ dữ liệu Session
        $_SESSION = [];

        // Hủy Session Cookie phía Client
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Hủy phiên Session trên Server
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        // Khởi tạo phiên mới để mang Flash message
        session_start_safe();
        flash('success', 'Bạn đã đăng xuất tài khoản an toàn.');

        $this->redirect('login');
    }

    /**
     * Trang Trung Tâm Khách Hàng (Customer Account)
     */
    public function account(): void
    {
        $userId = session_get('user_id');
        $user = $this->userModel->findById((int) $userId);

        if (!$user) {
            flash('warning', 'Không tìm thấy thông tin tài khoản.');
            $this->redirect('login');
            return;
        }

        $this->render('customer/account', [
            'pageTitle'  => 'Tài Khoản Của Tôi — ' . config('app.name', 'TranLoc SPA'),
            'currentNav' => 'account',
            'user'       => $user
        ]);
    }

    /**
     * Cập nhật ảnh đại diện cá nhân từ trang Hồ sơ (/account hoặc /profile)
     */
    public function updateAvatar(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('account');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('danger', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc phiên làm việc đã hết hạn.');
            $this->redirect('account');
            return;
        }

        $userId = (int) session_get('user_id');
        if ($userId <= 0) {
            $this->redirect('login');
            return;
        }

        $result = $this->avatarService->updateAvatar($userId, $_FILES['avatar_file'] ?? null);
        flash($result['success'] ? 'success' : 'danger', $result['message']);
        $this->redirect('account');
    }

    /**
     * Khôi phục ảnh đại diện mặc định từ trang Hồ sơ (/account/avatar/remove)
     */
    public function removeAvatar(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('account');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('danger', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc phiên làm việc đã hết hạn.');
            $this->redirect('account');
            return;
        }

        $userId = (int) session_get('user_id');
        if ($userId <= 0) {
            $this->redirect('login');
            return;
        }

        $result = $this->avatarService->removeAvatar($userId);
        flash($result['success'] ? 'success' : 'danger', $result['message']);
        $this->redirect('account');
    }

    /**
     * Điều hướng người dùng theo vai trò
     */
    protected function redirectByRole(?string $role): void
    {
        switch (strtolower((string) $role)) {
            case 'admin':
                $this->redirect('admin/dashboard');
                break;
            case 'staff':
                $this->redirect('staff/dashboard');
                break;
            case 'customer':
            default:
                $this->redirect('home');
                break;
        }
    }
}
