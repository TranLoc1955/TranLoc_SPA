<?php

namespace App\Services;

/**
 * Service FileUploader - Xử lý tải lên tập tin an toàn (Security-first File Upload)
 */
class FileUploader
{
    protected string $uploadDir;
    protected string $publicPrefix;
    protected int $maxSize; // Byte
    protected array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    protected array $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

    public function __construct(string $subDir = 'products', int $maxSizeMb = 5)
    {
        $this->uploadDir = BASE_DIR . '/public/uploads/' . trim($subDir, '/');
        $this->publicPrefix = '/uploads/' . trim($subDir, '/');
        $this->maxSize = $maxSizeMb * 1024 * 1024;

        $this->ensureDirectoryExists();
    }

    /**
     * Đảm bảo thư mục lưu trữ tồn tại và có file .htaccess bảo vệ chống thực thi mã độc
     */
    protected function ensureDirectoryExists(): void
    {
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        // Tạo .htaccess bảo vệ trong public/uploads nếu chưa có
        $uploadsRoot = BASE_DIR . '/public/uploads';
        $htaccessPath = $uploadsRoot . '/.htaccess';
        if (!file_exists($htaccessPath)) {
            $rules = "# Chặn hoàn toàn việc thực thi mã PHP trong thư mục tải lên\n"
                   . "<FilesMatch \"\\.(php|phtml|php3|php4|php5|php7|php8|phps|cgi|pl|sh)$\">\n"
                   . "    Order Deny,Allow\n"
                   . "    Deny from all\n"
                   . "</FilesMatch>\n"
                   . "Options -Indexes -ExecCGI\n";
            file_put_contents($htaccessPath, $rules);
        }
    }

    /**
     * Tải lên một file ảnh từ mảng $_FILES
     * 
     * @param array $file Mảng con từ $_FILES (ví dụ: $_FILES['thumbnail'])
     * @return array ['success' => bool, 'path' => string|null, 'error' => string|null]
     */
    public function uploadImage(array $file): array
    {
        // 1. Kiểm tra mã lỗi upload PHP
        if (!isset($file['error']) || is_array($file['error'])) {
            $msg = 'Dữ liệu file tải lên không hợp lệ.';
            return ['success' => false, 'path' => null, 'error' => $msg, 'message' => $msg];
        }

        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            $msg = 'Chưa chọn tập tin nào để tải lên.';
            return ['success' => false, 'path' => null, 'error' => $msg, 'message' => $msg];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $msg = 'Lỗi máy chủ khi tải tập tin (Mã lỗi: ' . $file['error'] . ').';
            return ['success' => false, 'path' => null, 'error' => $msg, 'message' => $msg];
        }

        // 2. Kiểm tra dung lượng file
        if ($file['size'] > $this->maxSize) {
            $mb = round($this->maxSize / 1024 / 1024);
            $msg = "Dung lượng hình ảnh vượt quá giới hạn cho phép ({$mb}MB).";
            return ['success' => false, 'path' => null, 'error' => $msg, 'message' => $msg];
        }

        // 3. Kiểm tra phần mở rộng file (Extension)
        $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedExtensions, true)) {
            $msg = 'Chỉ chấp nhận các định dạng hình ảnh an toàn: JPG, JPEG, PNG, WEBP.';
            return ['success' => false, 'path' => null, 'error' => $msg, 'message' => $msg];
        }

        // 4. Kiểm tra MIME type thực tế của file bằng finfo (Không tin tưởng client mime)
        $tmpName = $file['tmp_name'];
        $isUploaded = is_uploaded_file($tmpName) || (defined('TESTING_MODE') && file_exists($tmpName));
        if (!$isUploaded) {
            $msg = 'Tập tin không phải là file tải lên hợp lệ từ trình duyệt.';
            return ['success' => false, 'path' => null, 'error' => $msg, 'message' => $msg];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = finfo_file($finfo, $tmpName);
        finfo_close($finfo);

        if (!in_array($realMime, $this->allowedMimeTypes, true)) {
            $msg = 'Nội dung tập tin không phải là hình ảnh hợp lệ (MIME phát hiện: ' . htmlspecialchars($realMime) . ').';
            return ['success' => false, 'path' => null, 'error' => $msg, 'message' => $msg];
        }

        // 5. Sinh tên file ngẫu nhiên an toàn (chống Directory Traversal và trùng lặp)
        $folderPrefix = preg_replace('/[^a-zA-Z0-9_-]/', '', basename($this->uploadDir));
        if (empty($folderPrefix)) {
            $folderPrefix = 'upload';
        }
        $randomName = $folderPrefix . '_' . bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
        $destination = $this->uploadDir . '/' . $randomName;

        // 6. Di chuyển file vào thư mục đích
        $moved = defined('TESTING_MODE') ? copy($tmpName, $destination) : move_uploaded_file($tmpName, $destination);
        if (!$moved) {
            $msg = 'Không thể lưu trữ hình ảnh trên máy chủ. Vui lòng kiểm tra quyền ghi thư mục.';
            return ['success' => false, 'path' => null, 'error' => $msg, 'message' => $msg];
        }

        $publicPath = ltrim($this->publicPrefix, '/') . '/' . $randomName;
        return [
            'success'   => true,
            'path'      => $publicPath,
            'file_name' => $randomName,
            'error'     => null,
            'message'   => 'Tải tập tin lên thành công.'
        ];
    }

    /**
     * Phương thức tương thích ngược / Alias cho uploadImage
     */
    public function upload(array $file): array
    {
        $res = $this->uploadImage($file);
        if (!$res['success']) {
            $res['message'] = $res['error'] ?? 'Lỗi tải lên tập tin.';
        }
        return $res;
    }

    /**
     * Xóa file ảnh an toàn khi không còn sử dụng
     */
    public function deleteFile(?string $relativePath): bool
    {
        if (empty($relativePath)) {
            return false;
        }

        // Nếu là URL bên ngoài (Unsplash, CDN) thì không xóa local
        if (preg_match('#^https?://#i', $relativePath)) {
            return false;
        }

        $fullPath = BASE_DIR . '/public' . '/' . ltrim($relativePath, '/');
        if (file_exists($fullPath) && is_file($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }
}
