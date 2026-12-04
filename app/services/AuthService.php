<?php

namespace App\Services;

use App\Models\User;

/**
 * Service AuthService - Xử lý logic nghiệp vụ Xác thực (Authentication) & Kiểm soát bảo mật
 */
class AuthService
{
    protected User $userModel;

    // Giới hạn số lần thử đăng nhập tối đa và thời gian khóa tạm thời (giây)
    protected const MAX_ATTEMPTS = 5;
    protected const LOCKOUT_TIME = 900; // 15 phút

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Xác thực dữ liệu đầu vào khi Đăng ký tài khoản
     */
    public function validateRegister(array $data): array
    {
        $errors = [];

        // 1. Kiểm tra Họ và tên
        $fullName = trim($data['full_name'] ?? '');
        if ($fullName === '') {
            $errors['full_name'] = 'Vui lòng nhập họ và tên của bạn.';
        } elseif (mb_strlen($fullName) < 2) {
            $errors['full_name'] = 'Họ và tên phải có tối thiểu 2 ký tự.';
        } elseif (mb_strlen($fullName) > 100) {
            $errors['full_name'] = 'Họ và tên không được vượt quá 100 ký tự.';
        }

        // 2. Kiểm tra Email
        $email = trim($data['email'] ?? '');
        if ($email === '') {
            $errors['email'] = 'Vui lòng nhập địa chỉ email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Địa chỉ email không đúng định dạng (Ví dụ: name@example.com).';
        } elseif (strlen($email) > 150) {
            $errors['email'] = 'Email không được vượt quá 150 ký tự.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors['email'] = 'Địa chỉ email này đã được sử dụng. Vui lòng đăng nhập hoặc dùng email khác.';
        }

        // 3. Kiểm tra Số điện thoại
        $phone = trim($data['phone'] ?? '');
        if ($phone === '') {
            $errors['phone'] = 'Vui lòng nhập số điện thoại liên hệ.';
        } elseif (!preg_match('/^(0[3|5|7|8|9])[0-9]{8}$/', $phone) && !preg_match('/^[0-9+\-\s()]{9,15}$/', $phone)) {
            $errors['phone'] = 'Số điện thoại không hợp lệ (Ví dụ: 0912345678).';
        }

        // 4. Kiểm tra Mật khẩu
        $password = $data['password'] ?? '';
        if ($password === '') {
            $errors['password'] = 'Vui lòng nhập mật khẩu.';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Mật khẩu phải có độ dài tối thiểu từ 6 ký tự trở lên.';
        }

        // 5. Kiểm tra Xác nhận mật khẩu
        $confirmPassword = $data['confirm_password'] ?? '';
        if ($confirmPassword === '') {
            $errors['confirm_password'] = 'Vui lòng nhập lại mật khẩu xác nhận.';
        } elseif ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Mật khẩu xác nhận không trùng khớp.';
        }

        // 6. Kiểm tra Đồng ý điều khoản
        if (empty($data['terms'])) {
            $errors['terms'] = 'Bạn cần đồng ý với Điều khoản dịch vụ & Chính sách của ' . config('app.name', 'TranLoc SPA') . '.';
        }

        return $errors;
    }

    /**
     * Thực hiện quy trình đăng ký tài khoản khách hàng mới
     */
    public function register(array $data): array
    {
        // 1. Validation
        $errors = $this->validateRegister($data);
        if (!empty($errors)) {
            return [
                'success' => false,
                'errors'  => $errors
            ];
        }

        // 2. Hash mật khẩu bằng PHP BCRYPT chuẩn bảo mật
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        // 3. Lưu vào CSDL qua Model (Tự động gán role Customer)
        $userId = $this->userModel->createCustomer([
            'full_name'     => $data['full_name'],
            'email'         => $data['email'],
            'phone'         => $data['phone'] ?? null,
            'password_hash' => $passwordHash,
            'avatar'        => null,
            'address'       => null
        ]);

        return [
            'success' => true,
            'user_id' => $userId
        ];
    }

    /**
     * Xác thực dữ liệu đầu vào khi Đăng nhập
     */
    public function validateLogin(array $data): array
    {
        $errors = [];

        $email = trim($data['email'] ?? '');
        if ($email === '') {
            $errors['email'] = 'Vui lòng nhập địa chỉ email.';
        }

        $password = $data['password'] ?? '';
        if ($password === '') {
            $errors['password'] = 'Vui lòng nhập mật khẩu.';
        }

        return $errors;
    }

    /**
     * Thực hiện quy trình xác thực đăng nhập
     */
    public function login(string $email, string $password): array
    {
        $email = trim($email);

        // 1. Kiểm tra giới hạn số lần thử (Rate Limiting Protection)
        $rateKey = $this->getRateLimitKey($email);
        if ($this->isRateLimited($rateKey)) {
            $remaining = $this->getRemainingLockTime($rateKey);
            $minutes = ceil($remaining / 60);
            return [
                'success' => false,
                'errors'  => [
                    'general' => "Bạn đã thử đăng nhập sai quá nhiều lần. Để bảo mật tài khoản, vui lòng thử lại sau {$minutes} phút."
                ]
            ];
        }

        // 2. Truy vấn tài khoản trong CSDL kèm vai trò
        $user = $this->userModel->findByEmail($email);

        // 3. Nếu không tìm thấy người dùng
        if (!$user) {
            $this->recordFailedAttempt($rateKey);
            return [
                'success' => false,
                'errors'  => ['general' => 'Email hoặc mật khẩu không chính xác.']
            ];
        }

        // 4. Kiểm tra trạng thái tài khoản
        if ($user['status'] === 'banned') {
            return [
                'success' => false,
                'errors'  => ['general' => 'Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ ban quản lý ' . config('app.name', 'TranLoc SPA') . ' để được hỗ trợ.']
            ];
        }

        if ($user['status'] !== 'active') {
            return [
                'success' => false,
                'errors'  => ['general' => 'Tài khoản của bạn hiện đang tạm khóa hoặc chưa được kích hoạt.']
            ];
        }

        // 5. Xác thực mật khẩu qua password_verify()
        if (!password_verify($password, $user['password_hash'])) {
            $this->recordFailedAttempt($rateKey);
            return [
                'success' => false,
                'errors'  => ['general' => 'Email hoặc mật khẩu không chính xác.']
            ];
        }

        // 6. Đăng nhập thành công -> Xóa bộ đếm thất bại
        $this->clearFailedAttempts($rateKey);

        // 7. Cập nhật hash mới nếu thuật toán mật khẩu hệ thống nâng cấp
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $this->userModel->updatePassword((int) $user['id'], $newHash);
        }

        // 8. Cập nhật thời điểm đăng nhập gần nhất
        $this->userModel->updateLastLogin((int) $user['id']);

        return [
            'success' => true,
            'user'    => $user
        ];
    }

    /**
     * Tạo khóa định danh cho Rate Limiting dựa trên IP và Email
     */
    protected function getRateLimitKey(string $email): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        return md5(strtolower($email) . '|' . $ip);
    }

    /**
     * Kiểm tra xem định danh hiện tại có đang bị tạm khóa đăng nhập không
     */
    public function isRateLimited(string $key): bool
    {
        $attempts = session_get("login_attempts_{$key}", 0);
        $lockedUntil = session_get("login_locked_until_{$key}", 0);

        if ($lockedUntil > time()) {
            return true;
        }

        // Nếu đã hết thời gian khóa thì reset
        if ($lockedUntil > 0 && $lockedUntil <= time()) {
            session_remove("login_attempts_{$key}");
            session_remove("login_locked_until_{$key}");
            return false;
        }

        return $attempts >= self::MAX_ATTEMPTS;
    }

    /**
     * Ghi nhận một lần thử đăng nhập thất bại
     */
    public function recordFailedAttempt(string $key): void
    {
        $attempts = (int) session_get("login_attempts_{$key}", 0) + 1;
        session_set("login_attempts_{$key}", $attempts);

        if ($attempts >= self::MAX_ATTEMPTS) {
            session_set("login_locked_until_{$key}", time() + self::LOCKOUT_TIME);
        }
    }

    /**
     * Xóa sạch lịch sử thử đăng nhập khi đăng nhập thành công
     */
    public function clearFailedAttempts(string $key): void
    {
        session_remove("login_attempts_{$key}");
        session_remove("login_locked_until_{$key}");
    }

    /**
     * Lấy số giây còn lại bị khóa
     */
    public function getRemainingLockTime(string $key): int
    {
        $lockedUntil = (int) session_get("login_locked_until_{$key}", 0);
        return max(0, $lockedUntil - time());
    }
}
