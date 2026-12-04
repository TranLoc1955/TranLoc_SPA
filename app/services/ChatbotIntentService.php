<?php

namespace App\Services;

/**
 * Service ChatbotIntentService - Nhận diện ý định (Intent Detection) và trích xuất thực thể
 * 
 * Phân loại câu hỏi của người dùng vào các nhóm Intent nghiệp vụ:
 * - product_search, product_recommendation, product_comparison, product_price, product_stock
 * - service_search, service_recommendation, service_comparison, service_price
 * - voucher_inquiry
 * - order_inquiry, appointment_inquiry, booking_guidance
 * - general_inquiry, unknown
 */
class ChatbotIntentService
{
    /**
     * Phân tích câu hỏi và trả về dữ liệu Intent
     *
     * @param string $message Câu hỏi thô của khách hàng
     * @return array Cấu trúc intent, keywords, code, comparison_requested, v.v.
     */
    public function detect(string $message): array
    {
        $clean = trim($message);
        $normalized = mb_strtolower($clean, 'UTF-8');
        // Chuẩn hóa loại bỏ khoảng trắng thừa
        $normalized = preg_replace('/\s+/', ' ', $normalized);

        $orderCode = $this->extractOrderCode($clean);
        $appointmentCode = $this->extractAppointmentCode($clean);

        // 1. Kiểm tra Order Inquiry
        if ($orderCode !== null || $this->isOrderInquiry($normalized)) {
            return [
                'intent'               => 'order_inquiry',
                'entity_type'          => 'order',
                'code'                 => $orderCode,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized, ['đơn', 'hàng', 'order', 'mã']),
                'raw_message'          => $clean
            ];
        }

        // 2. KIỂM TRA CÁC Ý ĐỊNH ĐẶT LỊCH HẸN AI BOOKING ASSISTANT (PROMPT 21)
        $bookingIntent = $this->detectBookingIntent($normalized, $clean);
        if ($bookingIntent !== null) {
            return $bookingIntent;
        }

        // 3. Kiểm tra Appointment Inquiry (Tra cứu lịch hẹn đã đặt trước đó)
        if ($appointmentCode !== null || $this->isAppointmentInquiry($normalized)) {
            return [
                'intent'               => 'appointment_inquiry',
                'entity_type'          => 'appointment',
                'code'                 => $appointmentCode,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized, ['lịch', 'hẹn', 'đặt', 'booking', 'mã']),
                'raw_message'          => $clean
            ];
        }

        // 4. Kiểm tra Voucher / Khuyến mãi Inquiry
        if ($this->isVoucherInquiry($normalized)) {
            return [
                'intent'               => 'voucher_inquiry',
                'entity_type'          => 'voucher',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => [],
                'raw_message'          => $clean
            ];
        }

        // 4. Kiểm tra So sánh (Comparison)
        $isComparison = $this->isComparisonRequest($normalized);

        // 5. Kiểm tra Dịch vụ Spa (Service) vs Sản phẩm (Product)
        $isServiceTarget = $this->hasServiceKeywords($normalized);
        $isProductTarget = $this->hasProductKeywords($normalized);
        $isExplicitService = $this->hasExplicitServiceTerms($normalized);

        // Xử lý so sánh
        if ($isComparison) {
            if ($isExplicitService || ($isServiceTarget && !$isProductTarget)) {
                return [
                    'intent'               => 'service_comparison',
                    'entity_type'          => 'service',
                    'code'                 => null,
                    'comparison_requested' => true,
                    'keywords'             => $this->extractKeywords($normalized),
                    'raw_message'          => $clean
                ];
            }
            // Mặc định hoặc nếu có từ khóa sản phẩm: product_comparison
            return [
                'intent'               => 'product_comparison',
                'entity_type'          => 'product',
                'code'                 => null,
                'comparison_requested' => true,
                'keywords'             => $this->extractKeywords($normalized),
                'raw_message'          => $clean
            ];
        }

        // 6. Kiểm tra Giá (Price)
        if ($this->isPriceInquiry($normalized)) {
            if ($isExplicitService || ($isServiceTarget && !$isProductTarget)) {
                return [
                    'intent'               => 'service_price',
                    'entity_type'          => 'service',
                    'code'                 => null,
                    'comparison_requested' => false,
                    'keywords'             => $this->extractKeywords($normalized),
                    'raw_message'          => $clean
                ];
            }
            return [
                'intent'               => 'product_price',
                'entity_type'          => 'product',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'raw_message'          => $clean
            ];
        }

        // 7. Kiểm tra Tồn kho sản phẩm (Stock)
        if ($this->isStockInquiry($normalized)) {
            return [
                'intent'               => 'product_stock',
                'entity_type'          => 'product',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'raw_message'          => $clean
            ];
        }

        // 8. Đề xuất / Tư vấn (Recommendation)
        if ($this->isRecommendationRequest($normalized)) {
            if ($isExplicitService || ($isServiceTarget && !$isProductTarget)) {
                return [
                    'intent'               => 'service_recommendation',
                    'entity_type'          => 'service',
                    'code'                 => null,
                    'comparison_requested' => false,
                    'keywords'             => $this->extractKeywords($normalized),
                    'raw_message'          => $clean
                ];
            }
            return [
                'intent'               => 'product_recommendation',
                'entity_type'          => 'product',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'raw_message'          => $clean
            ];
        }

        // 9. Tìm kiếm Dịch vụ (Service Search)
        if ($isServiceTarget) {
            return [
                'intent'               => 'service_search',
                'entity_type'          => 'service',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'raw_message'          => $clean
            ];
        }

        // 10. Tìm kiếm Sản phẩm (Product Search)
        if ($isProductTarget || $this->hasCosmeticTerms($normalized)) {
            return [
                'intent'               => 'product_search',
                'entity_type'          => 'product',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'raw_message'          => $clean
            ];
        }

        // 11. Thông tin chung về Spa (General Inquiry: giờ mở cửa, địa chỉ, hotline, quy định)
        if ($this->isGeneralInquiry($normalized)) {
            return [
                'intent'               => 'general_inquiry',
                'entity_type'          => 'general',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => [],
                'raw_message'          => $clean
            ];
        }

        // 12. Không xác định cụ thể -> general/unknown
        return [
            'intent'               => 'unknown',
            'entity_type'          => 'unknown',
            'code'                 => null,
            'comparison_requested' => false,
            'keywords'             => $this->extractKeywords($normalized),
            'raw_message'          => $clean
        ];
    }

    /**
     * Trích xuất mã đơn hàng dạng ORD-...
     */
    protected function extractOrderCode(string $text): ?string
    {
        if (preg_match('/(ORD-[A-Z0-9\-]+)/i', $text, $matches)) {
            return strtoupper($matches[1]);
        }
        return null;
    }

    /**
     * Trích xuất mã lịch hẹn dạng LMR-... hoặc BK-...
     */
    protected function extractAppointmentCode(string $text): ?string
    {
        if (preg_match('/((?:LMR|BK)-[A-Z0-9\-]+)/i', $text, $matches)) {
            return strtoupper($matches[1]);
        }
        return null;
    }

    protected function isOrderInquiry(string $t): bool
    {
        $patterns = [
            'đơn hàng', 'đơn của tôi', 'mã đơn', 'tình trạng đơn', 'tra cứu đơn',
            'order của tôi', 'đơn hàng đã đặt', 'kiểm tra đơn hàng', 'giao hàng'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function isAppointmentInquiry(string $t): bool
    {
        $patterns = [
            'lịch hẹn', 'lịch đặt', 'lịch của tôi', 'lịch sắp tới', 'tra cứu lịch',
            'khi nào đến hẹn', 'booking của tôi', 'lịch spa', 'kiểm tra lịch hẹn'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function isBookingGuidance(string $t): bool
    {
        $patterns = [
            'hướng dẫn đặt lịch', 'cách đặt lịch', 'làm sao để đặt lịch',
            'quy định hủy', 'chính sách hủy', 'hủy lịch thế nào', 'các bước đặt hẹn'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function isVoucherInquiry(string $t): bool
    {
        $patterns = [
            'voucher', 'khuyến mãi', 'ưu đãi', 'mã giảm', 'giảm giá',
            'discount', 'mã khuyến mãi', 'chương trình ưu đãi', 'coupon'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function isComparisonRequest(string $t): bool
    {
        $patterns = [
            'so sánh', 'khác nhau', 'nên chọn cái nào', 'giữa', 'và', 'nào tốt hơn',
            'sự khác biệt', 'phân vân'
        ];
        // Phải có ít nhất "so sánh" hoặc kết hợp "khác nhau", hoặc "nên chọn... nào"
        if (str_contains($t, 'so sánh') || str_contains($t, 'khác nhau')) {
            return true;
        }
        if ((str_contains($t, 'nên chọn') || str_contains($t, 'tốt hơn')) && str_contains($t, 'hay')) {
            return true;
        }
        return false;
    }

    protected function isPriceInquiry(string $t): bool
    {
        $patterns = [
            'giá bao nhiêu', 'nhiêu tiền', 'giá cả', 'bảng giá', 'chi phí',
            'bao nhiêu 1', 'hết bao nhiêu', 'mức giá'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function isStockInquiry(string $t): bool
    {
        $patterns = [
            'còn hàng', 'hết hàng', 'tồn kho', 'có sẵn không', 'còn bao nhiêu chai',
            'còn lại bao nhiêu', 'sắp hết'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function isRecommendationRequest(string $t): bool
    {
        $patterns = [
            'tư vấn', 'đề xuất', 'gợi ý', 'khuyên', 'phù hợp', 'nên dùng',
            'da dầu', 'da khô', 'da mụn', 'da nhạy cảm', 'lão hóa', 'thâm nám',
            'mệt mỏi', 'xả stress', 'thư giãn', 'ngủ không ngon', 'đau mỏi'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function hasExplicitServiceTerms(string $t): bool
    {
        $patterns = [
            'dịch vụ', 'liệu trình', 'gói spa', 'gói dịch vụ', 'massage', 'mát xa', 'trị liệu', 'chăm sóc da mặt'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function hasServiceKeywords(string $t): bool
    {
        $patterns = [
            'dịch vụ', 'massage', 'mát xa', 'trị liệu', 'liệu trình', 'chăm sóc da mặt',
            'body detox', 'tắm trắng', 'đá nóng', 'cổ vai gáy', 'day spa', 'thư giãn',
            'kỹ thuật viên', 'làm mặt'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function hasProductKeywords(string $t): bool
    {
        $patterns = [
            'sản phẩm', 'mỹ phẩm', 'tinh dầu', 'serum', 'kem dưỡng', 'hoa sen',
            'hoa trà', 'tràm trà', 'lavender', 'oải hương', 'cam ngọt', 'mua sản phẩm',
            'chai', 'hộp', 'lọ'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function hasCosmeticTerms(string $t): bool
    {
        $patterns = [
            'dưỡng ẩm', 'tái tạo', 'tẩy trang', 'sữa rửa mặt', 'toner', 'kem',
            'serum', 'tinh dầu', 'vitamin e', 'tế bào gốc'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    protected function isGeneralInquiry(string $t): bool
    {
        $patterns = [
            'địa chỉ', 'ở đâu', 'mở cửa', 'đóng cửa', 'khung giờ', 'giờ làm việc',
            'hotline', 'số điện thoại', 'liên hệ', 'giới thiệu', 'tranloc spa là gì', 'tranloc là gì', 'lumière spa là gì'
        ];
        foreach ($patterns as $p) {
            if (str_contains($t, $p)) return true;
        }
        return false;
    }

    /**
     * Tách các từ khóa tìm kiếm có ý nghĩa
     */
    protected function extractKeywords(string $normalized, array $stopWords = []): array
    {
        $defaultStops = [
            'tôi', 'mình', 'em', 'anh', 'chị', 'spa', 'tranloc', 'tran', 'loc', 'lumiere', 'lumière',
            'có', 'những', 'nào', 'gì', 'không', 'với', 'cho', 'và', 'hay',
            'muốn', 'cần', 'tìm', 'xem', 'hỏi', 'giá', 'bao', 'nhiêu',
            'thế', 'nào', 'ạ', 'dạ', 'xin', 'ơi', 'hộ', 'giúp',
            'sản', 'phẩm', 'hàng', 'mặt'
        ];
        $allStops = array_merge($defaultStops, $stopWords);

        // Bỏ ký tự đặc biệt
        $clean = preg_replace('/[^\p{L}\p{N}\s\-]/u', ' ', $normalized);
        $words = explode(' ', $clean);

        $keywords = [];
        foreach ($words as $w) {
            $w = trim($w);
            if ($w !== '' && mb_strlen($w) >= 2 && !in_array($w, $allStops, true)) {
                $keywords[] = $w;
            }
        }

        return array_values(array_unique($keywords));
    }

    /**
     * Kiểm tra xem chuỗi có chứa bất kỳ pattern nào trong danh sách không
     */
    protected function hasMatch(string $text, array $patterns): bool
    {
        foreach ($patterns as $p) {
            if (str_contains($text, $p)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Kiểm tra câu hỏi có ngữ cảnh đặt lịch hay không
     */
    protected function hasBookingContext(string $text): bool
    {
        return $this->hasMatch($text, [
            'đặt', 'lịch', 'hẹn', 'booking', 'chiều', 'sáng', 'tối', 'ngày', 'giờ', 'chuyên viên', 'dịch vụ'
        ]);
    }

    /**
     * Nhận diện các ý định đặt lịch hẹn chuyên sâu (Prompt 21 AI Booking Assistant)
     */
    public function detectBookingIntent(string $normalized, string $clean): ?array
    {
        $entities = $this->extractBookingEntities($normalized, $clean);

        // 1. BOOKING_GUIDANCE (Quy trình / hướng dẫn cụ thể)
        if ($this->hasMatch($normalized, [
            'hướng dẫn đặt lịch', 'cách đặt lịch', 'làm sao để đặt lịch', 'các bước đặt', 'quy trình đặt lịch',
            'tư vấn đặt lịch', 'các bước đặt hẹn'
        ])) {
            return [
                'intent'               => 'BOOKING_GUIDANCE',
                'entity_type'          => 'booking_guidance',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 2. BOOKING_CANCEL_GUIDANCE: Hướng dẫn hủy / dời lịch hẹn
        if ($this->hasMatch($normalized, [
            'hủy lịch', 'hủy hẹn', 'dời lịch', 'đổi lịch', 'chính sách hủy', 'hủy cuộc hẹn', 'hủy booking', 'làm sao để hủy'
        ])) {
            return [
                'intent'               => 'BOOKING_CANCEL_GUIDANCE',
                'entity_type'          => 'booking_cancel',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => [],
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 3. BOOKING_REDIRECT: Chuyển sang hoàn tất đặt lịch trên website (/booking)
        if ($this->hasMatch($normalized, [
            'tiếp tục đặt lịch', 'chuyển sang đặt lịch', 'chuyển sang booking', 'đến trang đặt lịch',
            'tiến hành đặt lịch', 'đặt lịch ngay bây giờ', 'hoàn tất đặt lịch', 'xác nhận chuyển', 'chuyển tôi sang trang'
        ])) {
            return [
                'intent'               => 'BOOKING_REDIRECT',
                'entity_type'          => 'booking_redirect',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => [],
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 4. BOOKING_REVIEW: Tóm tắt thông tin đặt lịch dự kiến
        if ($this->hasMatch($normalized, [
            'tóm tắt lịch hẹn', 'tóm tắt đặt lịch', 'tóm tắt lại', 'tóm tắt', 'xem lại thông tin', 'xem lại lịch đã chọn',
            'xem lại lịch', 'tôi đã chọn những gì', 'kiểm tra lại thông tin đặt', 'xem lại đặt lịch'
        ])) {
            return [
                'intent'               => 'BOOKING_REVIEW',
                'entity_type'          => 'booking_review',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => [],
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 5. BOOKING_AVAILABILITY_CHECK: Kiểm tra lịch trống thực tế
        if ($this->hasMatch($normalized, [
            'kiểm tra lịch trống', 'còn lịch trống không', 'check lịch', 'check slot', 'còn slot không', 'còn slot',
            'còn chỗ không', 'còn chỗ', 'khung giờ này còn không', 'giờ này có trống không', 'còn trống không', 
            'còn khung giờ nào', 'slot trống', 'còn lịch', 'trống nào'
        ])) {
            return [
                'intent'               => 'BOOKING_AVAILABILITY_CHECK',
                'entity_type'          => 'booking_availability',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 5. BOOKING_TIME_SELECTION: Khách chọn giờ mong muốn (VD: "Tôi muốn đặt lúc 15:00", "Lúc 14h chiều")
        $hasTime = !empty($entities['time']);
        $hasTimeTrigger = $this->hasMatch($normalized, ['lúc ', 'vào lúc', 'khung giờ', 'giờ chiều', 'giờ sáng', 'chọn giờ', 'đặt lúc']);
        if ($hasTime && ($hasTimeTrigger || $this->hasBookingContext($normalized))) {
            return [
                'intent'               => 'BOOKING_TIME_SELECTION',
                'entity_type'          => 'booking_time',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => [$entities['time']],
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 6. BOOKING_EMPLOYEE_SELECTION: Khách chọn nhân viên / chuyên viên KTV hoặc tự động phân công
        if ($this->hasMatch($normalized, [
            'nhân viên', 'chuyên viên', 'kỹ thuật viên', 'ktv', 'nhân viên nữ', 'nhân viên nam',
            'tự động phân công', 'phân công tự động', 'spa tự chọn', 'ai thực hiện', 'có ai làm'
        ])) {
            return [
                'intent'               => 'BOOKING_EMPLOYEE_SELECTION',
                'entity_type'          => 'booking_employee',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 7. BOOKING_DATE_SELECTION: Khách chọn ngày mong muốn (VD: "Chiều mai", "Thứ 7 tuần này", "Ngày 15/11")
        $hasDate = !empty($entities['date']);
        $hasDateTrigger = $this->hasMatch($normalized, ['ngày mai', 'chiều mai', 'sáng mai', 'hôm nay', 'thứ hai', 'thứ ba', 'thứ tư', 'thứ năm', 'thứ sáu', 'thứ bảy', 'chủ nhật', 'cuối tuần', 'chọn ngày']);
        if ($hasDate && ($hasDateTrigger || $this->hasBookingContext($normalized))) {
            return [
                'intent'               => 'BOOKING_DATE_SELECTION',
                'entity_type'          => 'booking_date',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => [$entities['date']],
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 8. BOOKING_SERVICE_SELECTION: Khách chọn dịch vụ cụ thể hoặc tìm theo thời lượng/tiêu chí đặt lịch
        if ($this->hasMatch($normalized, [
            'tôi chọn dịch vụ', 'chọn dịch vụ', 'thời lượng khoảng', 'dịch vụ khoảng', 'thời lượng 60', 'thời lượng 90',
            'dịch vụ 60 phút', 'dịch vụ 90 phút', 'đặt dịch vụ', 'tôi muốn làm dịch vụ', 'tôi muốn làm gói'
        ]) || (!empty($entities['duration']) && $this->hasBookingContext($normalized))) {
            return [
                'intent'               => 'BOOKING_SERVICE_SELECTION',
                'entity_type'          => 'booking_service',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        // 9. BOOKING_GUIDANCE: Khách bày tỏ nhu cầu đặt lịch chung chung (Fallback cho booking)
        if ($this->hasMatch($normalized, [
            'tôi muốn đặt lịch', 'muốn đặt lịch', 'đặt lịch hẹn', 'đặt lịch spa', 'book lịch', 'booking lịch'
        ])) {
            return [
                'intent'               => 'BOOKING_GUIDANCE',
                'entity_type'          => 'booking_guidance',
                'code'                 => null,
                'comparison_requested' => false,
                'keywords'             => $this->extractKeywords($normalized),
                'extracted_entities'   => $entities,
                'raw_message'          => $clean
            ];
        }

        return null;
    }

    /**
     * Trích xuất các thực thể đặt lịch từ câu hỏi người dùng
     */
    public function extractBookingEntities(string $normalized, string $clean): array
    {
        return [
            'date'            => $this->parseRelativeDate($normalized),
            'time'            => $this->parseTime($normalized),
            'duration'        => $this->parseDuration($normalized),
            'employee_choice' => $this->parseEmployeePreference($normalized),
            'keywords'        => $this->extractKeywords($normalized)
        ];
    }

    /**
     * Nhận diện và chuyển đổi ngày tương đối sang YYYY-MM-DD
     */
    public function parseRelativeDate(string $t): ?string
    {
        // 1. Hôm nay
        if (str_contains($t, 'hôm nay')) {
            return date('Y-m-d');
        }

        // 2. Ngày mai, chiều mai, sáng mai, tối mai
        if (str_contains($t, 'ngày mai') || str_contains($t, 'chiều mai') || str_contains($t, 'sáng mai') || str_contains($t, 'tối mai') || preg_match('/\bmai\b/', $t)) {
            return date('Y-m-d', strtotime('+1 day'));
        }

        // 3. Ngày kia / ngày mốt
        if (str_contains($t, 'ngày kia') || str_contains($t, 'ngày mốt')) {
            return date('Y-m-d', strtotime('+2 days'));
        }

        // 4. Các thứ trong tuần: thứ hai -> thứ bảy, chủ nhật
        $days = [
            'thứ hai'  => 'next Monday',
            'thứ 2'    => 'next Monday',
            'thứ ba'   => 'next Tuesday',
            'thứ 3'    => 'next Tuesday',
            'thứ tư'   => 'next Wednesday',
            'thứ 4'    => 'next Wednesday',
            'thứ năm'  => 'next Thursday',
            'thứ 5'    => 'next Thursday',
            'thứ sáu'  => 'next Friday',
            'thứ 6'    => 'next Friday',
            'thứ bảy'  => 'next Saturday',
            'thứ 7'    => 'next Saturday',
            'chủ nhật' => 'next Sunday',
            'cn'       => 'next Sunday'
        ];
        foreach ($days as $k => $rel) {
            if (str_contains($t, $k)) {
                return date('Y-m-d', strtotime($rel));
            }
        }

        // 5. Cuối tuần
        if (str_contains($t, 'cuối tuần')) {
            return date('Y-m-d', strtotime('next Saturday'));
        }

        // 6. Định dạng ngày dd/mm hoặc dd-mm
        if (preg_match('/(\d{1,2})[\/\-](\d{1,2})(?:[\/\-](\d{4}))?/', $t, $m)) {
            $day = (int) $m[1];
            $month = (int) $m[2];
            $year = !empty($m[3]) ? (int) $m[3] : (int) date('Y');
            if (checkdate($month, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        return null;
    }

    /**
     * Nhận diện và chuẩn hóa giờ hẹn sang HH:MM
     */
    public function parseTime(string $t): ?string
    {
        // 1. Định dạng chuẩn HH:MM (VD: 14:00, 15:30, 09:00)
        if (preg_match('/\b([0-1]?[0-9]|2[0-3]):([0-5][0-9])\b/', $t, $m)) {
            return sprintf('%02d:%02d', (int)$m[1], (int)$m[2]);
        }

        // 2. Định dạng tiếng Việt: 14h, 15h30, 9h
        if (preg_match('/\b([0-1]?[0-9]|2[0-3])h([0-5][0-9])?\b/', $t, $m)) {
            $hour = (int) $m[1];
            $minute = !empty($m[2]) ? (int) $m[2] : 0;
            return sprintf('%02d:%02d', $hour, $minute);
        }

        // 3. Định dạng buổi: 3 giờ chiều -> 15:00, 2 giờ chiều -> 14:00, 9 giờ sáng -> 09:00
        if (preg_match('/\b([1-9]|1[0-2])\s*giờ(?:\s*(sáng|trưa|chiều|tối))?\b/', $t, $m)) {
            $hour = (int) $m[1];
            $period = $m[2] ?? '';
            if (in_array($period, ['chiều', 'tối'], true) && $hour < 12) {
                $hour += 12;
            }
            return sprintf('%02d:00', $hour);
        }

        return null;
    }

    /**
     * Nhận diện thời lượng dịch vụ mong muốn (phút)
     */
    public function parseDuration(string $t): ?int
    {
        if (preg_match('/(\d+)\s*(?:phút|p\b)/i', $t, $m)) {
            return (int) $m[1];
        }

        if (str_contains($t, '1 tiếng rưỡi') || str_contains($t, '1h30')) {
            return 90;
        }

        if (str_contains($t, '1 tiếng') || str_contains($t, '1 giờ')) {
            return 60;
        }

        if (str_contains($t, '2 tiếng') || str_contains($t, '2 giờ')) {
            return 120;
        }

        return null;
    }

    /**
     * Nhận diện sở thích chọn chuyên viên KTV
     */
    public function parseEmployeePreference(string $t): array
    {
        if ($this->hasMatch($t, ['tự động', 'phân công tự động', 'spa tự chọn', 'ai cũng được', 'hệ thống tự chọn'])) {
            return ['type' => 'auto', 'id' => 'auto', 'name' => 'Tự động phân công'];
        }

        if (str_contains($t, 'nhân viên nữ') || str_contains($t, 'chuyên viên nữ') || str_contains($t, 'ktv nữ')) {
            return ['type' => 'gender', 'gender' => 'female'];
        }

        if (str_contains($t, 'nhân viên nam') || str_contains($t, 'chuyên viên nam') || str_contains($t, 'ktv nam')) {
            return ['type' => 'gender', 'gender' => 'male'];
        }

        return ['type' => 'none'];
    }

}
