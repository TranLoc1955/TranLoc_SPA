<?php

namespace App\Services;

/**
 * Service GeminiService - Quản lý giao tiếp và tích hợp Google Gemini API
 * 
 * Đảm bảo:
 * - Bảo mật tuyệt đối API Key: Chỉ đọc từ .env phía máy chủ, không lộ ra client/logs/exceptions.
 * - Chuẩn hóa định dạng hội thoại: Chuyển đổi sender_role 'assistant' sang role 'model' của Gemini.
 * - Xử lý lỗi toàn diện: Xử lý timeout, lỗi kết nối, rate limit, HTTP error và kiểm duyệt an toàn.
 * - Định hình phong cách: Gắn System Prompt chuẩn LUMIÈRE Concierge và các ràng buộc khước từ y tế.
 */
class GeminiService
{
    protected string $apiKey;
    protected string $model;
    protected string $apiUrl;
    protected int $timeout;
    protected float $temperature;
    protected int $maxTokens;
    protected float $topP;
    protected int $topK;
    protected string $systemPrompt;

    public function __construct(?array $overrideConfig = null)
    {
        $this->apiKey       = trim((string) ($overrideConfig['api_key'] ?? config('gemini.api_key', env('GEMINI_API_KEY', '')))); //Điền API key AI vào dấu gạch
        $this->model        = trim((string) ($overrideConfig['model'] ?? config('gemini.model', env('GEMINI_MODEL', 'gemini-3.5-flash-lite'))));
        $this->apiUrl       = trim((string) ($overrideConfig['api_url'] ?? config('gemini.api_url', env('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent'))));
        $this->timeout      = (int) ($overrideConfig['timeout'] ?? config('gemini.timeout', env('GEMINI_TIMEOUT', 30)));
        $this->temperature  = (float) ($overrideConfig['temperature'] ?? config('gemini.temperature', 0.7));
        $this->maxTokens    = (int) ($overrideConfig['max_tokens'] ?? config('gemini.max_tokens', 1024));
        $this->topP         = (float) ($overrideConfig['top_p'] ?? config('gemini.top_p', 0.95));
        $this->topK         = (int) ($overrideConfig['top_k'] ?? config('gemini.top_k', 40));
        $this->systemPrompt = (string) ($overrideConfig['system_prompt'] ?? config('gemini.system_prompt', ''));
    }

    /**
     * Gửi tin nhắn đến Google Gemini API kèm lịch sử hội thoại và ngữ cảnh CSDL thực tế
     * 
     * @param string $userMessage Nội dung câu hỏi của khách hàng
     * @param array $history Lịch sử các tin nhắn trước (dạng [['sender_role' => 'user'|'assistant', 'message' => '...']])
     * @param string|null $context Dữ liệu ngữ cảnh nghiệp vụ từ CSDL MySQL (sản phẩm, dịch vụ, đơn hàng...)
     * @return array Kết quả trả về: ['success' => bool, 'reply' => string, 'code' => string, 'error' => string]
     */
    public function sendMessage(string $userMessage, array $history = [], ?string $context = null): array
    {
        $trimmedMessage = trim($userMessage);

        // 1. Kiểm tra đầu vào rỗng
        if ($trimmedMessage === '') {
            return [
                'success' => false,
                'error'   => 'Nội dung tin nhắn không được để trống.',
                'code'    => 'EMPTY_MESSAGE'
            ];
        }

        // 2. Kiểm tra cấu hình API Key
        if (empty($this->apiKey)) {
            $this->logError('GEMINI_CONFIG_ERROR', 'Khóa GEMINI_API_KEY chưa được thiết lập trong tệp cấu hình .env.');
            return [
                'success' => false,
                'error'   => 'Trợ lý ảo AI đang trong quá trình cấu hình khóa kết nối. Quý khách vui lòng thử lại sau hoặc liên hệ Hotline: ' . config('app.hotline', '0778591167') . '.',
                'code'    => 'MISSING_API_KEY'
            ];
        }

        // 3. Chuẩn bị Payload cho Gemini API kèm context
        $payload = $this->buildPayload($trimmedMessage, $history, $context);

        // 4. Xác định URL Endpoint (Thay thế {model})
        $endpoint = str_replace('{model}', $this->model, $this->apiUrl);

        // 5. Gửi HTTP Request qua cURL
        return $this->executeCurlRequest($endpoint, $payload);
    }

    /**
     * Đóng gói Payload theo đúng đặc tả của Google Gemini API
     */
    public function buildPayload(string $userMessage, array $history = [], ?string $context = null): array
    {
        $contents = [];

        // Thêm lịch sử hội thoại
        foreach ($history as $item) {
            $rawRole = $item['sender_role'] ?? $item['role'] ?? 'user';
            // Gemini API chấp nhận: 'user' hoặc 'model' (không nhận 'assistant')
            $geminiRole = ($rawRole === 'assistant' || $rawRole === 'model') ? 'model' : 'user';
            $msgText = trim((string) ($item['message'] ?? ''));

            if ($msgText !== '') {
                $contents[] = [
                    'role'  => $geminiRole,
                    'parts' => [
                        ['text' => $msgText]
                    ]
                ];
            }
        }

        // Thêm câu hỏi hiện tại của người dùng
        $contents[] = [
            'role'  => 'user',
            'parts' => [
                ['text' => $userMessage]
            ]
        ];

        $payload = [
            'contents'         => $contents,
            'generationConfig' => [
                'temperature'     => $this->temperature,
                'maxOutputTokens' => $this->maxTokens,
                'topP'            => $this->topP,
                'topK'            => $this->topK
            ]
        ];

        // Gắn System Instruction kèm ngữ cảnh CSDL thực tế nếu có
        $fullSystemPrompt = $this->systemPrompt;
        if (!empty($context)) {
            $fullSystemPrompt .= "\n\n" . trim($context);
        }

        if (!empty($fullSystemPrompt)) {
            $payload['system_instruction'] = [
                'parts' => [
                    ['text' => $fullSystemPrompt]
                ]
            ];
        }

        return $payload;
    }

    /**
     * Thực thi HTTP Request cURL đến Gemini API
     */
    protected function executeCurlRequest(string $endpoint, array $payload): array
    {
        $ch = curl_init();

        $headers = [
            'Content-Type: application/json',
            'x-goog-api-key: ' . $this->apiKey
        ];

        $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE);

        curl_setopt_array($ch, [
            CURLOPT_URL            => $endpoint,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $jsonPayload,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false, // Hỗ trợ local XAMPP không có sẵn CA cert
            CURLOPT_SSL_VERIFYHOST => 2
        ]);

        $rawResponse = curl_exec($ch);
        $curlError = curl_error($ch);
        $curlErrno = curl_errno($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // 1. Xử lý lỗi cURL cấp mạng / timeout
        if ($curlErrno !== 0) {
            $this->logError('CURL_ERROR_' . $curlErrno, $curlError);

            if ($curlErrno === CURLE_OPERATION_TIMEDOUT) {
                return [
                    'success' => false,
                    'error'   => 'Yêu cầu tới trợ lý AI bị gián đoạn do quá thời gian chờ (' . $this->timeout . 's). Quý khách vui lòng thử lại câu hỏi ngắn gọn hơn.',
                    'code'    => 'TIMEOUT'
                ];
            }

            return [
                'success' => false,
                'error'   => 'Không thể kết nối đến máy chủ Google Gemini lúc này. Quý khách vui lòng kiểm tra kết nối mạng và thử lại.',
                'code'    => 'NETWORK_ERROR'
            ];
        }

        // 2. Xử lý phản hồi JSON
        $data = json_decode((string) $rawResponse, true);

        // 3. Phản hồi thành công (HTTP 200)
        if ($httpCode === 200 && is_array($data)) {
            $candidates = $data['candidates'] ?? [];
            if (!empty($candidates)) {
                $candidate = $candidates[0];
                $finishReason = $candidate['finishReason'] ?? 'STOP';

                // Kiểm tra nếu bị chặn do bộ lọc an toàn
                if ($finishReason === 'SAFETY') {
                    return [
                        'success' => false,
                        'error'   => 'Câu hỏi chạm đến chủ đề nhạy cảm hoặc vi phạm chính sách an toàn của hệ thống. Quý khách vui lòng đặt câu hỏi khác liên quan đến dịch vụ Spa.',
                        'code'    => 'SAFETY_BLOCK'
                    ];
                }

                $parts = $candidate['content']['parts'] ?? [];
                if (!empty($parts) && isset($parts[0]['text'])) {
                    $replyText = trim($parts[0]['text']);
                    return [
                        'success' => true,
                        'reply'   => $replyText,
                        'usage'   => $data['usageMetadata'] ?? []
                    ];
                }
            }

            return [
                'success' => false,
                'error'   => 'Trợ lý AI không sinh được câu trả lời cho nội dung này. Quý khách vui lòng thử diễn đạt lại câu hỏi.',
                'code'    => 'EMPTY_CANDIDATE'
            ];
        }

        // 4. Xử lý lỗi HTTP từ Google Gemini API (400, 401, 403, 429, 500, 503)
        $errorMessage = $data['error']['message'] ?? 'Lỗi không xác định từ máy chủ Gemini.';
        $this->logError("HTTP_ERROR_{$httpCode}", $errorMessage);

        return match ($httpCode) {
            400 => [
                'success' => false,
                'error'   => 'Yêu cầu không đúng định dạng hoặc vượt quá dung lượng cho phép của mô hình AI.',
                'code'    => 'BAD_REQUEST'
            ],
            401, 403 => [
                'success' => false,
                'error'   => 'Khóa API Google Gemini không hợp lệ hoặc đã hết hạn cấp quyền.',
                'code'    => 'AUTH_FAILED'
            ],
            404 => [
                'success' => false,
                'error'   => 'Mô hình AI được cấu hình không còn hỗ trợ trên Google Gemini API. Vui lòng cập nhật GEMINI_MODEL.',
                'code'    => 'MODEL_NOT_FOUND'
            ],
            429 => [
                'success' => false,
                'error'   => 'Hệ thống AI đang tiếp nhận lưu lượng hỏi đáp quá tải. Quý khách vui lòng chờ 30 giây và gửi lại.',
                'code'    => 'RATE_LIMIT_EXCEEDED'
            ],
            500, 503 => [
                'success' => false,
                'error'   => 'Máy chủ Google Gemini đang tạm thời bảo trì hoặc gián đoạn. Vui lòng thử lại sau giây lát.',
                'code'    => 'SERVER_UNAVAILABLE'
            ],
            default => [
                'success' => false,
                'error'   => 'Không thể nhận phản hồi từ trợ lý ảo AI (Mã lỗi: ' . $httpCode . '). Quý khách vui lòng thử lại sau.',
                'code'    => 'HTTP_' . $httpCode
            ]
        };
    }

    /**
     * Ghi nhật ký lỗi kỹ thuật an toàn (Triệt tiêu toàn bộ API Key)
     */
    protected function logError(string $type, string $message): void
    {
        // Loại bỏ mọi chuỗi giống API Key hoặc URL chứa Key
        $sanitizedMessage = preg_replace('/key=[a-zA-Z0-9_\-]+/i', 'key=***', $message);
        if (!empty($this->apiKey)) {
            $sanitizedMessage = str_replace($this->apiKey, '***GEMINI_API_KEY***', $sanitizedMessage);
        }

        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . '/gemini.log';
        $logEntry = sprintf(
            "[%s] [%s] %s\n",
            date('Y-m-d H:i:s'),
            $type,
            $sanitizedMessage
        );

        @file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Getter lấy Model đang dùng
     */
    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * Getter kiểm tra xem API Key đã được cấu hình hay chưa
     */
    public function hasApiKey(): bool
    {
        return !empty($this->apiKey);
    }
}
