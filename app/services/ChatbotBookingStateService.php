<?php

namespace App\Services;

use App\Models\ChatbotConversation;
use App\Models\Service;
use App\Models\Employee;
use App\Services\AppointmentAvailabilityService;

/**
 * Service ChatbotBookingStateService - Quản lý trạng thái hội thoại đặt lịch Spa
 * 
 * Theo dõi và duy trì xuyên suốt các thực thể khách hàng đã chọn:
 * - Dịch vụ (service_ids)
 * - Chuyên viên (employee_id: int hoặc 'auto')
 * - Ngày hẹn (date: YYYY-MM-DD)
 * - Giờ hẹn (time: HH:MM)
 * - Tổng thời lượng & Chi phí dự kiến
 * - Trạng thái kiểm tra lịch trống thực tế từ MySQL
 */
class ChatbotBookingStateService
{
    protected ChatbotConversation $conversationModel;
    protected Service $serviceModel;
    protected Employee $employeeModel;
    protected AppointmentAvailabilityService $availabilityService;

    public function __construct(
        ?ChatbotConversation $conversationModel = null,
        ?Service $serviceModel = null,
        ?Employee $employeeModel = null,
        ?AppointmentAvailabilityService $availabilityService = null
    ) {
        $this->conversationModel   = $conversationModel ?? new ChatbotConversation();
        $this->serviceModel        = $serviceModel ?? new Service();
        $this->employeeModel       = $employeeModel ?? new Employee();
        $this->availabilityService = $availabilityService ?? new AppointmentAvailabilityService();
    }

    /**
     * Khung cấu trúc mặc định của Booking State
     */
    public function getDefaultState(): array
    {
        return [
            'service_ids'             => [],
            'services'                => [],
            'employee_id'             => 'auto',
            'employee_name'           => 'Tự động phân công chuyên viên tối ưu',
            'date'                    => null,
            'time'                    => null,
            'total_duration'          => 0,
            'buffer_minutes'          => 15,
            'total_required_duration' => 0,
            'total_price'             => 0.0,
            'formatted_price'         => '0 đ',
            'is_available'            => null,
            'availability_checked_at' => null,
            'status'                  => 'browsing', // browsing, services_selected, employee_selected, datetime_selected, ready_to_book
            'booking_url'             => null
        ];
    }

    /**
     * Lấy trạng thái đặt lịch hiện tại từ cuộc hội thoại
     */
    public function getState(int $conversationId): array
    {
        if ($conversationId <= 0) {
            return $this->getDefaultState();
        }

        $state = $this->conversationModel->getBookingState($conversationId);
        if (empty($state)) {
            return $this->getDefaultState();
        }

        return array_merge($this->getDefaultState(), $state);
    }

    /**
     * Lưu trạng thái đặt lịch vào metadata của hội thoại
     */
    public function saveState(int $conversationId, array $state): bool
    {
        if ($conversationId <= 0) {
            return false;
        }

        // Tự động tính toán lại tổng thời lượng và giá nếu danh sách dịch vụ thay đổi
        $state = $this->recalculateFinancials($state);
        $state['booking_url'] = $this->buildBookingUrl($state);

        return $this->conversationModel->updateBookingState($conversationId, $state);
    }

    /**
     * Xóa sạch trạng thái đặt lịch để bắt đầu lại
     */
    public function clearState(int $conversationId): bool
    {
        if ($conversationId <= 0) {
            return false;
        }

        return $this->conversationModel->updateBookingState($conversationId, $this->getDefaultState());
    }

    /**
     * Cập nhật trạng thái đặt lịch dựa trên các thực thể trích xuất được từ câu hỏi của người dùng
     */
    public function updateFromEntities(int $conversationId, array $entities): array
    {
        $state = $this->getState($conversationId);
        $hasChanges = false;

        // 1. Cập nhật Dịch vụ (service_ids)
        if (!empty($entities['service_ids']) && is_array($entities['service_ids'])) {
            $newIds = array_unique(array_filter(array_map('intval', $entities['service_ids'])));
            if ($newIds !== $state['service_ids']) {
                $state['service_ids'] = $newIds;
                $state['is_available'] = null; // Reset lịch trống khi đổi dịch vụ
                $hasChanges = true;
            }
        }

        // 2. Cập nhật Chuyên viên (employee_id)
        if (isset($entities['employee_id'])) {
            $newEmpId = $entities['employee_id'];
            if ($newEmpId === 'auto' || (is_numeric($newEmpId) && (int)$newEmpId > 0)) {
                $formattedEmpId = $newEmpId === 'auto' ? 'auto' : (int)$newEmpId;
                if ($formattedEmpId !== $state['employee_id']) {
                    $state['employee_id'] = $formattedEmpId;
                    if ($formattedEmpId === 'auto') {
                        $state['employee_name'] = 'Tự động phân công chuyên viên tối ưu';
                    } else {
                        $emp = $this->employeeModel->findById($formattedEmpId);
                        $state['employee_name'] = $emp ? $emp['full_name'] : "Chuyên viên #{$formattedEmpId}";
                    }
                    $state['is_available'] = null; // Reset lịch trống khi đổi chuyên viên
                    $hasChanges = true;
                }
            }
        }

        // 3. Cập nhật Ngày (date: YYYY-MM-DD)
        if (!empty($entities['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $entities['date'])) {
            if ($entities['date'] !== $state['date']) {
                $state['date'] = $entities['date'];
                $state['is_available'] = null; // Reset khi đổi ngày
                $hasChanges = true;
            }
        }

        // 4. Cập nhật Giờ (time: HH:MM)
        if (!empty($entities['time']) && preg_match('/^\d{2}:\d{2}$/', $entities['time'])) {
            if ($entities['time'] !== $state['time']) {
                $state['time'] = $entities['time'];
                $state['is_available'] = null; // Reset khi đổi giờ
                $hasChanges = true;
            }
        }

        // 5. Kiểm tra và cập nhật tiến trình trạng thái
        if (!empty($state['service_ids'])) {
            if (!empty($state['date']) && !empty($state['time'])) {
                $state['status'] = 'datetime_selected';
            } elseif ($state['employee_id'] !== null && $state['employee_id'] !== '') {
                $state['status'] = 'employee_selected';
            } else {
                $state['status'] = 'services_selected';
            }
        }

        if ($hasChanges && $conversationId > 0) {
            $this->saveState($conversationId, $state);
        }

        return $state;
    }

    /**
     * Tự động tính toán lại dịch vụ, thời lượng đệm và giá tiền từ MySQL
     */
    protected function recalculateFinancials(array $state): array
    {
        $serviceIds = $state['service_ids'] ?? [];
        if (empty($serviceIds)) {
            $state['services'] = [];
            $state['total_duration'] = 0;
            $state['total_required_duration'] = 0;
            $state['total_price'] = 0.0;
            $state['formatted_price'] = '0 đ';
            return $state;
        }

        $srvVal = $this->availabilityService->validateAndFetchServices($serviceIds);
        if ($srvVal['valid']) {
            $servicesList = [];
            foreach ($srvVal['services'] as $s) {
                $servicesList[] = [
                    'id'              => (int) $s['id'],
                    'name'            => $s['name'],
                    'price'           => (float) $s['price'],
                    'formatted_price' => number_format((float) $s['price'], 0, ',', '.') . ' đ',
                    'duration'        => (int) $s['duration_minutes'],
                    'duration_label'  => (int) $s['duration_minutes'] . ' phút'
                ];
            }
            $state['services']                = $servicesList;
            $state['total_duration']          = $srvVal['total_duration'];
            $state['buffer_minutes']          = $srvVal['buffer_minutes'];
            $state['total_required_duration'] = $srvVal['total_required_duration'];
            $state['total_price']             = $srvVal['subtotal'];
            $state['formatted_price']         = number_format($srvVal['subtotal'], 0, ',', '.') . ' đ';
        }

        return $state;
    }

    /**
     * Sinh đường dẫn liên kết chuyển sang quy trình đặt lịch chính thức (/booking)
     */
    public function buildBookingUrl(array $state): string
    {
        $params = [];
        if (!empty($state['service_ids'])) {
            $params['service_ids'] = implode(',', $state['service_ids']);
        }
        if (!empty($state['employee_id'])) {
            $params['employee_id'] = $state['employee_id'];
        }
        if (!empty($state['date'])) {
            $params['date'] = $state['date'];
        }
        if (!empty($state['time'])) {
            $params['time'] = $state['time'];
        }

        if (empty($params)) {
            return base_url('booking');
        }

        return base_url('booking?' . http_build_query($params));
    }

    /**
     * Kiểm tra trạng thái đã đủ điều kiện hiển thị Booking Summary Card hay chưa
     */
    public function isReadyForSummary(array $state): bool
    {
        return !empty($state['service_ids']) 
            && !empty($state['date']) 
            && !empty($state['time']);
    }
}
