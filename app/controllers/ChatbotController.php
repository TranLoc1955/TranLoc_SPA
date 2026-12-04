<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use App\Services\GeminiService;
use App\Services\ChatbotService;

/**
 * Controller ChatbotController - Xử lý các API tương tác với Trợ lý ảo AI Gemini
 */
class ChatbotController extends Controller
{
    protected ChatbotConversation $conversationModel;
    protected ChatbotMessage $messageModel;
    protected GeminiService $geminiService;
    protected ChatbotService $chatbotService;

    public function __construct()
    {
        $this->conversationModel = new ChatbotConversation();
        $this->messageModel = new ChatbotMessage();
        $this->geminiService = new GeminiService();
        $this->chatbotService = new ChatbotService($this->geminiService);
    }

    /**
     * Gửi tin nhắn và nhận phản hồi từ Gemini AI
     * Tuyến đường: POST /api/chatbot/send
     */
    public function send(): void
    {
        // 1. Kiểm tra CSRF Token bảo mật
        $csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!verify_csrf_token($csrfToken)) {
            // Cho phép bỏ qua kiểm tra CSRF khi đang ở môi trường TESTING_MODE
            if (!defined('TESTING_MODE') || !TESTING_MODE) {
                $this->json([
                    'success' => false,
                    'error'   => 'Phiên làm việc bảo mật (CSRF) đã hết hạn. Vui lòng tải lại trang và thử lại.',
                    'code'    => 'CSRF_INVALID'
                ], 403);
                return;
            }
        }

        // 2. Kiểm soát tần suất gửi tin (Rate Limiting: Tối đa 15 request/phút)
        if (!$this->checkRateLimit()) {
            $this->json([
                'success' => false,
                'error'   => 'Quý khách đang gửi tin nhắn quá nhanh. Vui lòng đợi trong giây lát trước khi gửi câu hỏi tiếp theo.',
                'code'    => 'RATE_LIMIT'
            ], 429);
            return;
        }

        // 3. Tiếp nhận và Validate nội dung tin nhắn
        $message = trim((string) ($this->input('message') ?? ''));
        $conversationId = (int) ($this->input('conversation_id') ?? 0);

        if ($message === '') {
            $this->json([
                'success' => false,
                'error'   => 'Vui lòng nhập nội dung câu hỏi trước khi gửi.',
                'code'    => 'EMPTY_MESSAGE'
            ], 422);
            return;
        }

        $maxLength = (int) config('gemini.max_message_length', 1000);
        if (mb_strlen($message) > $maxLength) {
            $this->json([
                'success' => false,
                'error'   => "Nội dung câu hỏi quá dài (tối đa {$maxLength} ký tự). Quý khách vui lòng rút gọn câu hỏi.",
                'code'    => 'MESSAGE_TOO_LONG'
            ], 422);
            return;
        }

        // 4. Định danh Người dùng hoặc Khách vãng lai
        $userId = is_logged_in() ? (int) current_user_id() : null;
        $sessionToken = $this->getOrCreateSessionToken();

        // 5. Giải quyết cuộc hội thoại (Conversation Resolution & IDOR Check)
        if ($conversationId > 0) {
            // Kiểm tra nghiêm ngặt quyền sở hữu hội thoại chống IDOR
            $isOwner = $this->conversationModel->verifyOwnership($conversationId, $userId, $sessionToken);
            if (!$isOwner) {
                $this->json([
                    'success' => false,
                    'error'   => 'Bạn không có quyền truy cập hoặc gửi tin nhắn vào cuộc hội thoại này.',
                    'code'    => 'FORBIDDEN_CONVERSATION'
                ], 403);
                return;
            }
            $conversation = $this->conversationModel->findById($conversationId);
        } else {
            // Tìm hội thoại active hiện tại hoặc tạo mới
            $conversation = $userId 
                ? $this->conversationModel->findActiveByUserId($userId)
                : $this->conversationModel->findActiveBySessionToken($sessionToken);

            if (!$conversation) {
                $initialTitle = mb_substr($message, 0, 40) . (mb_strlen($message) > 40 ? '...' : '');
                $conversationId = $this->conversationModel->create([
                    'session_token' => $sessionToken,
                    'user_id'       => $userId,
                    'title'         => $initialTitle,
                    'status'        => 'active'
                ]);
                $conversation = $this->conversationModel->findById($conversationId);
            } else {
                $conversationId = (int) $conversation['id'];
            }
        }

        // 6. Lưu tin nhắn của Người dùng vào CSDL trước khi gọi AI
        $userMsgId = $this->messageModel->create([
            'conversation_id' => $conversationId,
            'sender_role'     => 'user',
            'message'         => $message
        ]);

        // 7. Lấy lịch sử hội thoại gần nhất (tối đa 10 tin trước đó làm ngữ cảnh cho Gemini)
        $history = $this->messageModel->getRecentHistory($conversationId, 10);
        // Loại bỏ tin nhắn người dùng vừa mới lưu ra khỏi mảng history để không bị gửi lặp 2 lần
        if (!empty($history) && end($history)['message'] === $message) {
            array_pop($history);
        }

        // 8. Điều phối qua ChatbotService (Intent -> MySQL Context -> Gemini -> Rich Cards)
        $chatbotResult = $this->chatbotService->handleMessage($message, $history, $userId, $conversationId);

        // 9. Xử lý phản hồi từ Gemini
        if (!empty($chatbotResult['success'])) {
            $replyText = $chatbotResult['reply'];

            // Lưu tin nhắn phản hồi của Trợ lý AI vào CSDL kèm referenced IDs
            $assistantMsgId = $this->messageModel->create([
                'conversation_id'        => $conversationId,
                'sender_role'            => 'assistant',
                'message'                => $replyText,
                'referenced_product_ids' => $chatbotResult['referenced_product_ids'] ?? [],
                'referenced_service_ids' => $chatbotResult['referenced_service_ids'] ?? []
            ]);

            // Cập nhật thời điểm tương tác của cuộc hội thoại
            $this->conversationModel->touch($conversationId);

            // Tự động cập nhật tiêu đề nếu vẫn đang để tiêu đề mặc định
            if (empty($conversation['title']) || $conversation['title'] === 'Cuộc trò chuyện mới') {
                $newTitle = mb_substr($message, 0, 40) . (mb_strlen($message) > 40 ? '...' : '');
                $this->conversationModel->updateTitle($conversationId, $newTitle);
            }

            $this->json([
                'success'                => true,
                'conversation_id'        => $conversationId,
                'user_message_id'        => $userMsgId,
                'message_id'             => $assistantMsgId,
                'reply'                  => $replyText,
                'intent'                 => $chatbotResult['intent'] ?? 'general_inquiry',
                'rich_type'              => $chatbotResult['rich_type'] ?? null,
                'items'                  => $chatbotResult['items'] ?? [],
                'booking_state'          => $chatbotResult['booking_state'] ?? null,
                'booking_url'            => $chatbotResult['booking_url'] ?? null,
                'booking_summary'        => $chatbotResult['booking_summary'] ?? null,
                'comparison'             => $chatbotResult['comparison'] ?? null,
                'referenced_product_ids' => $chatbotResult['referenced_product_ids'] ?? [],
                'referenced_service_ids' => $chatbotResult['referenced_service_ids'] ?? [],
                'created_at'             => date('H:i')
            ]);
            return;
        }

        // 10. Trường hợp Gemini API gặp sự cố (Không lưu tin nhắn giả mạo)
        $this->json([
            'success'         => false,
            'conversation_id' => $conversationId,
            'user_message_id' => $userMsgId,
            'error'           => $chatbotResult['error'] ?? 'Không thể nhận phản hồi từ trợ lý ảo AI.',
            'code'            => $chatbotResult['code'] ?? 'GEMINI_ERROR'
        ], 502);
    }

    /**
     * Lấy danh sách các cuộc hội thoại của người dùng / khách hiện tại
     * Tuyến đường: GET /api/chatbot/conversations
     */
    public function conversations(): void
    {
        $userId = is_logged_in() ? (int) current_user_id() : null;
        $sessionToken = $this->getOrCreateSessionToken();

        $list = $userId 
            ? $this->conversationModel->getByUserId($userId, 20)
            : $this->conversationModel->getBySessionToken($sessionToken, 20);

        $formatted = array_map(function ($c) {
            return [
                'id'            => (int) $c['id'],
                'title'         => $c['title'] ?? 'Cuộc trò chuyện mới',
                'status'        => $c['status'],
                'message_count' => (int) ($c['message_count'] ?? 0),
                'created_at'    => $c['created_at'],
                'updated_at'    => $c['updated_at']
            ];
        }, $list);

        $this->json([
            'success'       => true,
            'conversations' => $formatted
        ]);
    }

    /**
     * Xem nội dung chi tiết tin nhắn của một cuộc hội thoại
     * Tuyến đường: GET /api/chatbot/conversations/{id}
     */
    public function showConversation(string|int $id): void
    {
        $convId = (int) $id;
        $userId = is_logged_in() ? (int) current_user_id() : null;
        $sessionToken = $this->getOrCreateSessionToken();

        // Kiểm tra quyền sở hữu chống IDOR
        if (!$this->conversationModel->verifyOwnership($convId, $userId, $sessionToken)) {
            $this->json([
                'success' => false,
                'error'   => 'Không tìm thấy cuộc hội thoại hoặc bạn không có quyền truy cập.',
                'code'    => 'NOT_FOUND'
            ], 404);
            return;
        }

        $conversation = $this->conversationModel->findById($convId);
        $messages = $this->messageModel->getByConversationId($convId, 100);

        $formattedMessages = array_map(function ($m) {
            return [
                'id'                     => (int) $m['id'],
                'role'                   => $m['sender_role'],
                'message'                => $m['message'],
                'referenced_product_ids' => !empty($m['referenced_product_ids']) ? json_decode($m['referenced_product_ids'], true) : [],
                'referenced_service_ids' => !empty($m['referenced_service_ids']) ? json_decode($m['referenced_service_ids'], true) : [],
                'created_at'             => date('H:i', strtotime($m['created_at']))
            ];
        }, $messages);

        $this->json([
            'success'      => true,
            'conversation' => [
                'id'         => (int) $conversation['id'],
                'title'      => $conversation['title'],
                'status'     => $conversation['status'],
                'created_at' => $conversation['created_at']
            ],
            'messages'     => $formattedMessages
        ]);
    }

    /**
     * Tạo mới một cuộc hội thoại trắng
     * Tuyến đường: POST /api/chatbot/conversations
     */
    public function createConversation(): void
    {
        $csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!verify_csrf_token($csrfToken)) {
            if (!defined('TESTING_MODE') || !TESTING_MODE) {
                $this->json([
                    'success' => false,
                    'error'   => 'Phiên làm việc bảo mật (CSRF) đã hết hạn.',
                    'code'    => 'CSRF_INVALID'
                ], 403);
                return;
            }
        }

        $userId = is_logged_in() ? (int) current_user_id() : null;
        $sessionToken = $this->getOrCreateSessionToken();

        $convId = $this->conversationModel->create([
            'session_token' => $sessionToken,
            'user_id'       => $userId,
            'title'         => 'Cuộc trò chuyện mới',
            'status'        => 'active'
        ]);

        $this->json([
            'success'         => true,
            'conversation_id' => $convId,
            'title'           => 'Cuộc trò chuyện mới'
        ]);
    }

    /**
     * Xóa cuộc hội thoại
     * Tuyến đường: DELETE /api/chatbot/conversations/{id}
     */
    public function deleteConversation(string|int $id): void
    {
        $convId = (int) $id;
        $userId = is_logged_in() ? (int) current_user_id() : null;
        $sessionToken = $this->getOrCreateSessionToken();

        // Kiểm tra quyền sở hữu chống IDOR
        if (!$this->conversationModel->verifyOwnership($convId, $userId, $sessionToken)) {
            $this->json([
                'success' => false,
                'error'   => 'Không tìm thấy cuộc hội thoại hoặc bạn không có quyền thao tác.',
                'code'    => 'FORBIDDEN'
            ], 403);
            return;
        }

        $this->conversationModel->deleteConversation($convId);

        $this->json([
            'success' => true,
            'message' => 'Đã xóa cuộc hội thoại thành công.'
        ]);
    }

    /**
     * Lấy hoặc khởi tạo Session Token định danh phiên của khách / người dùng
     */
    protected function getOrCreateSessionToken(): string
    {
        session_start_safe();
        $token = session_get('chatbot_session_token');

        if (empty($token)) {
            $token = 'chat_tok_' . bin2hex(random_bytes(16));
            session_set('chatbot_session_token', $token);
        }

        return (string) $token;
    }

    /**
     * Kiểm tra Rate Limit (Tối đa 15 request / 60 giây)
     */
    protected function checkRateLimit(): bool
    {
        session_start_safe();
        $now = time();
        $maxPerMinute = (int) config('gemini.rate_limit_per_minute', 15);

        $windowStart = (int) session_get('chat_rate_window_start', 0);
        $requestCount = (int) session_get('chat_rate_count', 0);

        if ($now - $windowStart >= 60) {
            // Bắt đầu một cửa sổ 60s mới
            session_set('chat_rate_window_start', $now);
            session_set('chat_rate_count', 1);
            return true;
        }

        if ($requestCount >= $maxPerMinute) {
            return false;
        }

        session_set('chat_rate_count', $requestCount + 1);
        return true;
    }
}
