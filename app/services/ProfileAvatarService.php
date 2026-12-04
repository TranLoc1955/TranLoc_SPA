<?php

namespace App\Services;

use App\Models\User;

/**
 * Service ProfileAvatarService - Xử lý cập nhật & khôi phục ảnh đại diện cá nhân
 * Dùng chung cho Customer, Staff và Admin thông qua FileUploader bảo mật.
 */
class ProfileAvatarService
{
    protected User $userModel;
    protected FileUploader $uploader;

    public function __construct()
    {
        $this->userModel = new User();
        $this->uploader = new FileUploader('avatars', 5);
    }

    /**
     * Tải lên và thay thế ảnh đại diện cho tài khoản hiện tại
     */
    public function updateAvatar(int $userId, ?array $avatarFile): array
    {
        $user = $this->userModel->findById($userId);
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy thông tin tài khoản người dùng.'
            ];
        }

        if (
            !$avatarFile
            || empty($avatarFile['name'])
            || ($avatarFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
        ) {
            return [
                'success' => false,
                'message' => 'Vui lòng chọn tệp ảnh đại diện mới (JPG, JPEG, PNG, WEBP, tối đa 5MB).'
            ];
        }

        $uploadRes = $this->uploader->uploadImage($avatarFile);
        if (!$uploadRes['success'] || empty($uploadRes['path'])) {
            return [
                'success' => false,
                'message' => $uploadRes['error'] ?? 'Không thể tải ảnh đại diện lên hệ thống.'
            ];
        }

        $newPath = $uploadRes['path'];
        $oldAvatar = $user['avatar'] ?? null;

        $updated = $this->userModel->updateUser($userId, [
            'avatar' => $newPath
        ]);

        if (!$updated) {
            $this->uploader->deleteFile($newPath);
            return [
                'success' => false,
                'message' => 'Không thể lưu ảnh đại diện vào cơ sở dữ liệu. Vui lòng thử lại.'
            ];
        }

        // Chỉ xóa ảnh cũ sau khi lưu DB thành công và khác đường dẫn mới
        if (!empty($oldAvatar) && $oldAvatar !== $newPath) {
            $this->uploader->deleteFile($oldAvatar);
        }

        $this->syncSessionAvatar($userId, $newPath);

        return [
            'success' => true,
            'message' => 'Ảnh đại diện của bạn đã được cập nhật thành công!',
            'avatar'  => $newPath
        ];
    }

    /**
     * Xóa ảnh tùy chỉnh hiện tại để khôi phục ảnh mặc định
     */
    public function removeAvatar(int $userId): array
    {
        $user = $this->userModel->findById($userId);
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy thông tin tài khoản người dùng.'
            ];
        }

        $oldAvatar = $user['avatar'] ?? null;
        if (empty($oldAvatar)) {
            return [
                'success' => true,
                'message' => 'Tài khoản đang sử dụng ảnh đại diện mặc định.'
            ];
        }

        $updated = $this->userModel->updateUser($userId, [
            'avatar' => null
        ]);

        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Không thể khôi phục ảnh đại diện mặc định. Vui lòng thử lại.'
            ];
        }

        $this->uploader->deleteFile($oldAvatar);
        $this->syncSessionAvatar($userId, null);

        return [
            'success' => true,
            'message' => 'Đã khôi phục ảnh đại diện mặc định thành công.'
        ];
    }

    /**
     * Đồng bộ session user_avatar khi người dùng đang thao tác trên chính tài khoản mình
     */
    protected function syncSessionAvatar(int $userId, ?string $avatarPath): void
    {
        if (session_status() === PHP_SESSION_ACTIVE && (int) session_get('user_id') === $userId) {
            session_set('user_avatar', $avatarPath);
        }
    }
}
