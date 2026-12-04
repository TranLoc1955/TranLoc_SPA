<?php

namespace App\Services;

/**
 * Service ChatbotService - Điều phối trung tâm cho LUMIÈRE AI Smart Consultation
 * 
 * Luồng hoạt động:
 * 1. Phân tích Intent & Thực thể từ câu hỏi (ChatbotIntentService).
 * 2. Truy vấn dữ liệu thực tế từ MySQL và xây dựng Ngữ cảnh bảo mật (ChatbotContextService).
 * 3. Chuyển tiếp tới Google Gemini API kèm theo Context thời gian thực (GeminiService).
 * 4. Đóng gói phản hồi gồm nội dung hội thoại tự nhiên + Dữ liệu cấu trúc (Rich Cards).
 */
class ChatbotService
{
    protected GeminiService $geminiService;
    protected ChatbotIntentService $intentService;
    protected ChatbotContextService $contextService;
    protected ChatbotBookingStateService $bookingStateService;

    public function __construct(
        ?GeminiService $geminiService = null,
        ?ChatbotIntentService $intentService = null,
        ?ChatbotContextService $contextService = null,
        ?ChatbotBookingStateService $bookingStateService = null
    ) {
        $this->geminiService       = $geminiService ?? new GeminiService();
        $this->intentService       = $intentService ?? new ChatbotIntentService();
        $this->contextService      = $contextService ?? new ChatbotContextService();
        $this->bookingStateService = $bookingStateService ?? new ChatbotBookingStateService();
    }

    /**
     * Xử lý câu hỏi của khách hàng từ đầu đến cuối
     *
     * @param string $userMessage Nội dung câu hỏi
     * @param array $history Lịch sử hội thoại trước đó
     * @param int|null $userId ID tài khoản đăng nhập (từ Session)
     * @param int $conversationId ID cuộc hội thoại
     * @return array Kết quả xử lý bao gồm reply, intent, rich_type, items, booking_state, booking_url, referenced_ids...
     */
    public function handleMessage(
        string $userMessage, 
        array $history = [], 
        ?int $userId = null,
        int $conversationId = 0
    ): array {
        // 1. Nhận diện Intent & từ khóa
        $intentData = $this->intentService->detect($userMessage);

        // 2. Tải và đồng bộ trạng thái Đặt lịch (Prompt 21 Booking State Management)
        $bookingState = $this->bookingStateService->getState($conversationId);
        $entities = $intentData['extracted_entities'] ?? [];

        // Hỗ trợ chọn nhanh dịch vụ bằng ID hoặc cú pháp "chọn dịch vụ #ID"
        if (preg_match('/(?:chọn dịch vụ|dịch vụ)\s*(?:#|số|id\s*)?(\d+)/ui', $userMessage, $srvMatch)) {
            $srvId = (int) $srvMatch[1];
            if ($srvId > 0) {
                $curIds = $bookingState['service_ids'] ?? [];
                if (!in_array($srvId, $curIds, true)) {
                    $curIds[] = $srvId;
                }
                $entities['service_ids'] = $curIds;
            }
        }

        // Hỗ trợ chọn nhanh chuyên viên bằng ID "chọn chuyên viên #ID"
        if (preg_match('/(?:chọn chuyên viên|chọn nhân viên|ktv)\s*(?:#|số|id\s*)?(\d+)/ui', $userMessage, $empMatch)) {
            $entities['employee_id'] = (int) $empMatch[1];
        }

        if (!empty($entities)) {
            $bookingState = $this->bookingStateService->updateFromEntities($conversationId, $entities);
        }

        // 3. Truy vấn dữ liệu nghiệp vụ thật từ MySQL
        $contextData = $this->contextService->buildContext($intentData, $userId, $bookingState);

        // Cập nhật booking state nếu Context Service xác nhận kết quả kiểm tra lịch
        if (!empty($contextData['booking_state'])) {
            $bookingState = $contextData['booking_state'];
            if ($conversationId > 0) {
                $this->bookingStateService->saveState($conversationId, $bookingState);
            }
        }

        // 4. Gửi câu hỏi và ngữ cảnh dữ liệu tới Gemini API
        $geminiResult = $this->geminiService->sendMessage(
            $userMessage,
            $history,
            $contextData['context_text']
        );

        $bookingUrl = $contextData['booking_url'] ?? $this->bookingStateService->buildBookingUrl($bookingState);
        $bookingSummary = (!empty($contextData['items']) && ($contextData['rich_type'] ?? '') === 'booking_summary') 
            ? $contextData['items'][0] 
            : null;

        // 5. Nếu Gemini trả lời thành công
        if (!empty($geminiResult['success'])) {
            return [
                'success'                => true,
                'reply'                  => $geminiResult['reply'],
                'intent'                 => $intentData['intent'],
                'rich_type'              => $contextData['rich_type'],
                'items'                  => $contextData['items'],
                'booking_state'          => $bookingState,
                'booking_url'            => $bookingUrl,
                'booking_summary'        => $bookingSummary,
                'comparison'             => $contextData['comparison'] ?? null,
                'referenced_product_ids' => $contextData['referenced_product_ids'] ?? [],
                'referenced_service_ids' => $contextData['referenced_service_ids'] ?? [],
                'usage'                  => $geminiResult['usage'] ?? []
            ];
        }

        // 6. Nếu Gemini API gặp sự cố kỹ thuật (Không tự bịa dữ liệu trả lời)
        return [
            'success'                => false,
            'error'                  => $geminiResult['error'] ?? 'Không thể kết nối đến máy chủ AI lúc này.',
            'code'                   => $geminiResult['code'] ?? 'GEMINI_ERROR',
            'intent'                 => $intentData['intent'],
            'rich_type'              => $contextData['rich_type'],
            'items'                  => $contextData['items'],
            'booking_state'          => $bookingState,
            'booking_url'            => $bookingUrl,
            'booking_summary'        => $bookingSummary,
            'comparison'             => $contextData['comparison'] ?? null,
            'referenced_product_ids' => $contextData['referenced_product_ids'] ?? [],
            'referenced_service_ids' => $contextData['referenced_service_ids'] ?? []
        ];
    }

    public function getBookingStateService(): ChatbotBookingStateService
    {
        return $this->bookingStateService;
    }

    public function getIntentService(): ChatbotIntentService
    {
        return $this->intentService;
    }

    public function getContextService(): ChatbotContextService
    {
        return $this->contextService;
    }

    public function getGeminiService(): GeminiService
    {
        return $this->geminiService;
    }
}
