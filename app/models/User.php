<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model User - Quản lý tương tác CSDL bảng `users` và `roles`
 */
class User extends Model
{
    protected string $table = 'users';

    /**
     * Tìm người dùng theo địa chỉ Email kèm thông tin vai trò
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT u.*, r.code AS role_code, r.name AS role_name
                FROM {$this->table} u
                JOIN roles r ON u.role_id = r.id
                WHERE LOWER(u.email) = LOWER(:email)
                LIMIT 1";

        return $this->fetch($sql, ['email' => trim($email)]);
    }

    /**
     * Tìm người dùng theo ID kèm thông tin vai trò
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT u.*, r.code AS role_code, r.name AS role_name
                FROM {$this->table} u
                JOIN roles r ON u.role_id = r.id
                WHERE u.id = :id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Kiểm tra Email đã tồn tại trong hệ thống hay chưa
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE LOWER(email) = LOWER(:email)";
        $params = ['email' => trim($email)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $result = $this->fetch($sql, $params);
        return ((int) ($result['total'] ?? 0)) > 0;
    }

    /**
     * Lấy ID vai trò từ mã code (ví dụ: 'customer', 'staff', 'admin')
     */
    public function getRoleIdByCode(string $code = 'customer'): int
    {
        $sql = "SELECT id FROM roles WHERE code = :code LIMIT 1";
        $role = $this->fetch($sql, ['code' => strtolower($code)]);

        // Mặc định ID 1 là customer theo seed.sql nếu không tìm thấy
        return (int) ($role['id'] ?? 1);
    }

    /**
     * Tạo mới tài khoản khách hàng (Customer Registration)
     * Backend bắt buộc tự gán role_id = 1 (Customer), tuyệt đối không nhận role từ client
     */
    public function createCustomer(array $data): int
    {
        $roleId = $this->getRoleIdByCode('customer');

        $sql = "INSERT INTO {$this->table} (
                    role_id, full_name, email, phone, password_hash, 
                    avatar, address, tier, status, created_at, updated_at
                ) VALUES (
                    :role_id, :full_name, :email, :phone, :password_hash,
                    :avatar, :address, :tier, :status, NOW(), NOW()
                )";

        $this->execute($sql, [
            'role_id'       => $roleId,
            'full_name'     => trim($data['full_name']),
            'email'         => strtolower(trim($data['email'])),
            'phone'         => !empty($data['phone']) ? trim($data['phone']) : null,
            'password_hash' => $data['password_hash'],
            'avatar'        => $data['avatar'] ?? null,
            'address'       => $data['address'] ?? null,
            'tier'          => 'standard',
            'status'        => 'active'
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật thời điểm đăng nhập gần nhất
     */
    public function updateLastLogin(int $userId): bool
    {
        $sql = "UPDATE {$this->table} SET last_login_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $userId]);
    }

    /**
     * Cập nhật mật khẩu băm mới cho tài khoản (dùng cho password_needs_rehash hoặc đổi mật khẩu)
     */
    public function updatePassword(int $userId, string $newHash): bool
    {
        $sql = "UPDATE {$this->table} SET password_hash = :hash, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $userId, 'hash' => $newHash]);
    }

    /**
     * Kiểm tra số điện thoại đã tồn tại trong hệ thống hay chưa
     */
    public function phoneExists(string $phone, ?int $excludeId = null): bool
    {
        if (empty(trim($phone))) return false;
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE phone = :phone";
        $params = ['phone' => trim($phone)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $result = $this->fetch($sql, $params);
        return ((int) ($result['total'] ?? 0)) > 0;
    }

    /**
     * Tạo tài khoản người dùng đa vai trò (dùng cho Admin tạo Staff/KTV)
     */
    public function createUser(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    role_id, full_name, email, phone, password_hash, 
                    avatar, address, tier, status, created_at, updated_at
                ) VALUES (
                    :role_id, :full_name, :email, :phone, :password_hash,
                    :avatar, :address, :tier, :status, NOW(), NOW()
                )";

        $this->execute($sql, [
            'role_id'       => (int) ($data['role_id'] ?? 2),
            'full_name'     => trim($data['full_name']),
            'email'         => strtolower(trim($data['email'])),
            'phone'         => !empty($data['phone']) ? trim($data['phone']) : null,
            'password_hash' => $data['password_hash'],
            'avatar'        => $data['avatar'] ?? null,
            'address'       => $data['address'] ?? null,
            'tier'          => $data['tier'] ?? 'standard',
            'status'        => $data['status'] ?? 'active'
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật thông tin tài khoản người dùng
     */
    public function updateUser(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        if (isset($data['full_name'])) {
            $fields[] = 'full_name = :full_name';
            $params['full_name'] = trim($data['full_name']);
        }
        if (isset($data['email'])) {
            $fields[] = 'email = :email';
            $params['email'] = strtolower(trim($data['email']));
        }
        if (array_key_exists('phone', $data)) {
            $fields[] = 'phone = :phone';
            $params['phone'] = !empty($data['phone']) ? trim($data['phone']) : null;
        }
        if (array_key_exists('avatar', $data)) {
            $fields[] = 'avatar = :avatar';
            $params['avatar'] = $data['avatar'];
        }
        if (array_key_exists('address', $data)) {
            $fields[] = 'address = :address';
            $params['address'] = $data['address'];
        }
        if (isset($data['status'])) {
            $fields[] = 'status = :status';
            $params['status'] = $data['status'];
        }
        if (!empty($data['password_hash'])) {
            $fields[] = 'password_hash = :password_hash';
            $params['password_hash'] = $data['password_hash'];
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = 'updated_at = NOW()';
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->execute($sql, $params);
    }

    /**
     * Cập nhật trạng thái tài khoản
     */
    public function updateStatus(int $id, string $status): bool
    {
        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $id, 'status' => $status]);
    }

    /**
     * Xóa tài khoản người dùng (nếu không có ràng buộc FK chặn)
     */
    public function deleteUser(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
