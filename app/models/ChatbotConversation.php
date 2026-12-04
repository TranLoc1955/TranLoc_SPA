<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Model ChatbotConversation - Quản lý CSDL bảng `chatbot_conversations` (Phiên hội thoại Trợ lý AI)
 */
class ChatbotConversation extends Model
{
    protected string $table = 'chatbot_conversations';

    /**
     * Tạo mới một cuộc hội thoại
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (session_token, user_id, title, metadata, status, created_at, updated_at)
                VALUES (:session_token, :user_id, :title, :metadata, :status, NOW(), NOW())";

        $params = [
            'session_token' => $data['session_token'],
            'user_id'       => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'title'         => $data['title'] ?? 'Cuộc trò chuyện mới',
            'metadata'      => !empty($data['metadata']) ? json_encode($data['metadata'], JSON_UNESCAPED_UNICODE) : null,
            'status'        => $data['status'] ?? 'active'
        ];

        $this->execute($sql, $params);
        return (int) $this->lastInsertId();
    }

    /**
     * Tìm cuộc hội thoại theo ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm cuộc hội thoại đang hoạt động (active) gần nhất của User
     */
    public function findActiveByUserId(int $userId): ?array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = :user_id AND status = 'active' 
                ORDER BY updated_at DESC, id DESC 
                LIMIT 1";
        return $this->fetch($sql, ['user_id' => $userId]);
    }

    /**
     * Tìm cuộc hội thoại đang hoạt động (active) gần nhất của Guest qua session_token
     */
    public function findActiveBySessionToken(string $sessionToken): ?array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE session_token = :session_token AND user_id IS NULL AND status = 'active' 
                ORDER BY updated_at DESC, id DESC 
                LIMIT 1";
        return $this->fetch($sql, ['session_token' => $sessionToken]);
    }

    /**
     * Lấy danh sách hội thoại của Customer đã đăng nhập
     */
    public function getByUserId(int $userId, int $limit = 20): array
    {
        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM chatbot_messages m WHERE m.conversation_id = c.id) AS message_count,
                       (SELECT MAX(m.created_at) FROM chatbot_messages m WHERE m.conversation_id = c.id) AS last_message_at
                FROM {$this->table} c
                WHERE c.user_id = :user_id
                ORDER BY c.updated_at DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy danh sách hội thoại của Guest theo session_token
     */
    public function getBySessionToken(string $sessionToken, int $limit = 20): array
    {
        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM chatbot_messages m WHERE m.conversation_id = c.id) AS message_count,
                       (SELECT MAX(m.created_at) FROM chatbot_messages m WHERE m.conversation_id = c.id) AS last_message_at
                FROM {$this->table} c
                WHERE c.session_token = :session_token AND c.user_id IS NULL
                ORDER BY c.updated_at DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':session_token', $sessionToken, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Kiểm tra quyền sở hữu cuộc hội thoại (IDOR Protection)
     * 
     * @param int $conversationId
     * @param int|null $userId ID người dùng đăng nhập (nếu có)
     * @param string $sessionToken Session token của người dùng / khách
     * @return bool
     */
    public function verifyOwnership(int $conversationId, ?int $userId, string $sessionToken): bool
    {
        $conv = $this->findById($conversationId);
        if (!$conv) {
            return false;
        }

        // Nếu đã đăng nhập: user_id phải khớp chính xác
        if ($userId !== null && $userId > 0) {
            return (int) ($conv['user_id'] ?? 0) === $userId;
        }

        // Nếu là khách vãng lai: user_id phải là NULL và session_token phải khớp
        return empty($conv['user_id']) && ($conv['session_token'] === $sessionToken);
    }

    /**
     * Cập nhật tiêu đề hội thoại
     */
    public function updateTitle(int $id, string $title): bool
    {
        $sql = "UPDATE {$this->table} SET title = :title, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['title' => mb_substr(trim($title), 0, 190), 'id' => $id]);
    }

    /**
     * Cập nhật thời điểm tương tác gần nhất
     */
    public function touch(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Đóng cuộc hội thoại
     */
    public function endConversation(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET status = 'ended', updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Xóa vĩnh viễn cuộc hội thoại và cascade tin nhắn
     */
    public function deleteConversation(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Gán user_id cho cuộc hội thoại của Guest khi đăng nhập
     */
    public function associateGuestToUser(string $sessionToken, int $userId): int
    {
        $sql = "UPDATE {$this->table} SET user_id = :user_id, updated_at = NOW() 
                WHERE session_token = :session_token AND user_id IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId, 'session_token' => $sessionToken]);
        return $stmt->rowCount();
    }

    /**
     * Lấy toàn bộ metadata dạng mảng của cuộc hội thoại
     */
    public function getMetadata(int $id): array
    {
        $conv = $this->findById($id);
        if (!$conv || empty($conv['metadata'])) {
            return [];
        }

        if (is_array($conv['metadata'])) {
            return $conv['metadata'];
        }

        $decoded = json_decode((string)$conv['metadata'], true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Cập nhật metadata JSON của cuộc hội thoại
     */
    public function updateMetadata(int $id, array $metadata): bool
    {
        $json = json_encode($metadata, JSON_UNESCAPED_UNICODE);
        $sql = "UPDATE {$this->table} SET metadata = :metadata, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['metadata' => $json, 'id' => $id]);
    }

    /**
     * Lấy trạng thái đặt lịch (booking_state) từ metadata
     */
    public function getBookingState(int $id): array
    {
        $meta = $this->getMetadata($id);
        return $meta['booking_state'] ?? [];
    }

    /**
     * Cập nhật trạng thái đặt lịch (booking_state) trong metadata
     */
    public function updateBookingState(int $id, array $bookingState): bool
    {
        $meta = $this->getMetadata($id);
        $meta['booking_state'] = array_merge($meta['booking_state'] ?? [], $bookingState);
        return $this->updateMetadata($id, $meta);
    }
}
