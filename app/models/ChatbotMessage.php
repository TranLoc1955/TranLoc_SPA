<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Model ChatbotMessage - Quản lý CSDL bảng `chatbot_messages` (Tin nhắn đàm thoại AI)
 */
class ChatbotMessage extends Model
{
    protected string $table = 'chatbot_messages';

    /**
     * Thêm tin nhắn mới vào cuộc hội thoại
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    conversation_id, sender_role, message, 
                    referenced_service_ids, referenced_product_ids, disclaimer_included, created_at
                ) VALUES (
                    :conversation_id, :sender_role, :message, 
                    :referenced_service_ids, :referenced_product_ids, :disclaimer_included, NOW()
                )";

        $params = [
            'conversation_id'        => (int) $data['conversation_id'],
            'sender_role'            => $data['sender_role'], // 'user', 'assistant', 'system'
            'message'                => trim($data['message']),
            'referenced_service_ids' => !empty($data['referenced_service_ids']) ? json_encode($data['referenced_service_ids']) : null,
            'referenced_product_ids' => !empty($data['referenced_product_ids']) ? json_encode($data['referenced_product_ids']) : null,
            'disclaimer_included'    => !empty($data['disclaimer_included']) ? 1 : 0
        ];

        $this->execute($sql, $params);
        return (int) $this->lastInsertId();
    }

    /**
     * Lấy toàn bộ danh sách tin nhắn của một cuộc hội thoại theo thứ tự thời gian tăng dần
     */
    public function getByConversationId(int $conversationId, int $limit = 100): array
    {
        $sql = "SELECT id, conversation_id, sender_role, message, referenced_service_ids, referenced_product_ids, disclaimer_included, created_at
                FROM {$this->table}
                WHERE conversation_id = :conversation_id
                ORDER BY created_at ASC, id ASC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy lịch sử hội thoại gần nhất (dùng làm ngữ cảnh context đưa vào Gemini API)
     * Trả về danh sách theo thứ tự thời gian tăng dần
     */
    public function getRecentHistory(int $conversationId, int $limit = 10): array
    {
        // Lấy $limit tin gần nhất theo DESC rồi đảo lại ASC
        $sql = "SELECT sender_role, message 
                FROM (
                    SELECT id, sender_role, message, created_at 
                    FROM {$this->table} 
                    WHERE conversation_id = :conversation_id 
                    ORDER BY id DESC 
                    LIMIT :limit
                ) AS sub 
                ORDER BY sub.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số tin nhắn trong cuộc hội thoại
     */
    public function countByConversationId(int $conversationId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE conversation_id = :conv_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['conv_id' => $conversationId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Xóa toàn bộ tin nhắn thuộc cuộc hội thoại
     */
    public function deleteByConversationId(int $conversationId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE conversation_id = :conv_id";
        return $this->execute($sql, ['conv_id' => $conversationId]);
    }
}
