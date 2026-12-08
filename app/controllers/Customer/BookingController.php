<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Employee;
use App\Models\User;
use App\Models\Appointment;
use App\Models\AppointmentService as AppointmentServiceModel;
use App\Services\AppointmentAvailabilityService;
use App\Services\AppointmentBookingService;
use App\Core\View;

/**
 * Controller Customer BookingController - Quy trình Đặt lịch Dịch vụ Spa 6 bước
 */
class BookingController extends Controller
{
    protected ServiceCategory $categoryModel;
    protected Service $serviceModel;
    protected Employee $employeeModel;
    protected User $userModel;
    protected Appointment $appointmentModel;
    protected AppointmentServiceModel $appointmentServiceModel;
    protected AppointmentAvailabilityService $availabilityService;
    protected AppointmentBookingService $bookingService;

    public function __construct()
    {
        $this->categoryModel = new ServiceCategory();
        $this->serviceModel = new Service();
        $this->employeeModel = new Employee();
        $this->userModel = new User();
        $this->appointmentModel = new Appointment();
        $this->appointmentServiceModel = new AppointmentServiceModel();
        $this->availabilityService = new AppointmentAvailabilityService();
        $this->bookingService = new AppointmentBookingService();
    }

    /**
     * Màn hình chính quy trình đặt lịch 6 bước (Guest và Customer đều xem được)
     */
    public function index(): void
    {
        // 1. Lấy danh mục dịch vụ đang kích hoạt
        $categories = $this->categoryModel->getAllWithServiceCount(true);

        // 2. Lấy toàn bộ dịch vụ spa đang kích hoạt
        $servicesResult = $this->serviceModel->getPaginated(1, 100, ['status' => 'active']);
        $services = $servicesResult;

        // 3. Thông tin người dùng hiện tại nếu đã đăng nhập
        $currentUser = null;
        if (is_logged_in()) {
            $userId = (int) session_get('user_id');
            $currentUser = $this->userModel->findById($userId);
        }

        // 4. Lấy các thông số prefilled từ AI Booking Assistant hoặc liên kết trực tiếp
        $rawServiceIds = $this->input('service_ids', '');
        $preselectedServiceIds = [];
        if (!empty($rawServiceIds)) {
            $parts = is_array($rawServiceIds) ? $rawServiceIds : explode(',', (string) $rawServiceIds);
            $preselectedServiceIds = array_unique(array_filter(array_map('intval', $parts)));
        }

        $singleServiceId = (int) $this->input('service_id', 0);
        if ($singleServiceId > 0 && !in_array($singleServiceId, $preselectedServiceIds, true)) {
            $preselectedServiceIds[] = $singleServiceId;
        }

        $preselectedEmployeeId = $this->input('employee_id', null);
        if ($preselectedEmployeeId !== null && $preselectedEmployeeId !== 'auto') {
            $preselectedEmployeeId = (int) $preselectedEmployeeId;
        }

        $preselectedDate = $this->input('date', null);
        if ($preselectedDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $preselectedDate)) {
            $preselectedDate = null;
        }

        $preselectedTime = $this->input('time', null);
        if ($preselectedTime && !preg_match('/^\d{2}:\d{2}$/', $preselectedTime)) {
            $preselectedTime = null;
        }

        $preselectedServiceId = !empty($preselectedServiceIds) ? $preselectedServiceIds[0] : 0;

        $this->render('customer/booking/index', [
            'pageTitle'              => 'Đặt Lịch Trải Nghiệm Liệu Trình — ' . config('app.name', 'TranLoc SPA'),
            'categories'             => $categories,
            'services'               => $services,
            'currentUser'            => $currentUser,
            'preselectedServiceId'   => $preselectedServiceId,
            'preselectedServiceIds'  => $preselectedServiceIds,
            'preselectedEmployeeId'  => $preselectedEmployeeId,
            'preselectedDate'        => $preselectedDate,
            'preselectedTime'        => $preselectedTime
        ], 'main');
    }

    /**
     * API JSON: Lấy danh sách dịch vụ Spa đang kích hoạt
     */
    public function services(): void
    {
        $services = $this->serviceModel->getPaginated(1, 100, ['status' => 'active']);

        $formatted = array_map(function ($s) {
            return [
                'id'            => (int) $s['id'],
                'name'          => $s['name'],
                'service_code'  => $s['service_code'],
                'slug'          => $s['slug'],
                'category_id'   => (int) $s['category_id'],
                'category_name' => $s['category_name'] ?? '',
                'category_slug' => $s['category_slug'] ?? '',
                'duration'      => (int) $s['duration_minutes'],
                'price'         => (float) $s['price'],
                'image'         => service_image_url($s['thumbnail'] ?? null),
                'description'   => $s['short_description'] ?? $s['description'] ?? ''
            ];
        }, $services);

        $this->json([
            'success'  => true,
            'services' => $formatted
        ]);
    }

    /**
     * API JSON: Lấy danh sách Kỹ thuật viên đủ điều kiện thực hiện các dịch vụ đã chọn
     * Query Params: service_ids[] hoặc service_ids=1,2,3
     */
    public function availableEmployees(): void
    {
        $rawServiceIds = $this->input('service_ids', []);
        if (is_string($rawServiceIds)) {
            $serviceIds = array_filter(array_map('intval', explode(',', $rawServiceIds)));
        } elseif (is_array($rawServiceIds)) {
            $serviceIds = array_filter(array_map('intval', $rawServiceIds));
        } else {
            $serviceIds = [];
        }

        $employees = $this->availabilityService->getQualifiedEmployees($serviceIds);

        $formatted = array_map(function ($e) {
            return [
                'id'               => (int) $e['id'],
                'full_name'        => $e['full_name'],
                'role_title'       => $e['role_title'] ?? 'Chuyên viên Spa',
                'avatar'           => employee_avatar_url($e['avatar'] ?? null),
                'rating'           => (float) ($e['rating'] ?? 5.0),
                'experience_years' => (int) ($e['experience_years'] ?? 3),
                'bio'              => $e['bio'] ?? ''
            ];
        }, $employees);

        $this->json([
            'success'   => true,
            'employees' => $formatted
        ]);
    }

    /**
     * API JSON: Lấy các khung giờ trống trong ngày đã chọn
     * Query Params: date (YYYY-MM-DD), service_ids[], employee_id ('auto' hoặc int)
     */
    public function availableSlots(): void
    {
        $date = trim((string) $this->input('date', ''));
        $rawServiceIds = $this->input('service_ids', []);
        $employeeChoice = $this->input('employee_id', 'auto');

        if (is_string($rawServiceIds)) {
            $serviceIds = array_filter(array_map('intval', explode(',', $rawServiceIds)));
        } elseif (is_array($rawServiceIds)) {
            $serviceIds = array_filter(array_map('intval', $rawServiceIds));
        } else {
            $serviceIds = [];
        }

        if (empty($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $this->json([
                'success' => false,
                'message' => 'Ngày đặt hẹn không đúng định dạng (YYYY-MM-DD).'
            ], 400);
            return;
        }

        if ($date < date('Y-m-d')) {
            $this->json([
                'success' => false,
                'message' => 'Không thể đặt lịch cho ngày trong quá khứ.'
            ], 400);
            return;
        }

        if (empty($serviceIds)) {
            $this->json([
                'success' => false,
                'message' => 'Vui lòng chọn ít nhất 01 dịch vụ để tính khung giờ.'
            ], 400);
            return;
        }

        $slotsResult = $this->availabilityService->getAvailableSlots($date, $serviceIds, $employeeChoice);

        $this->json([
            'success' => $slotsResult['success'] ?? true,
            'message' => $slotsResult['message'] ?? null,
            'date'    => $date,
            'slots'   => $slotsResult['slots'] ?? []
        ]);
    }

    /**
     * Tiếp nhận xác nhận đặt lịch (POST /booking/confirm)
     */
    public function confirm(): void
    {
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
               || (isset($_SERVER['CONTENT_TYPE']) && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);

        // 1. Kiểm tra đăng nhập (Bảo mật: Phải là thành viên Customer đã đăng nhập)
        if (!is_logged_in()) {
            if ($isAjax) {
                $this->json([
                    'success'       => false,
                    'require_login' => true,
                    'redirect'      => base_url('login'),
                    'message'       => 'Vui lòng đăng nhập tài khoản khách hàng để hoàn tất đặt lịch.'
                ], 401);
                return;
            } else {
                session_set('intended_url', 'booking');
                flash('warning', 'Vui lòng đăng nhập tài khoản khách hàng để hoàn tất đặt lịch.');
                $this->redirect('login');
                return;
            }
        }

        // 2. Kiểm tra CSRF Token
        $csrfToken = $this->input('csrf_token') ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!verify_csrf_token($csrfToken)) {
            if ($isAjax) {
                $this->json([
                    'success' => false,
                    'message' => 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.'
                ], 403);
                return;
            } else {
                flash('warning', 'Phiên làm việc đã hết hạn. Vui lòng thử lại.');
                $this->redirect('booking');
                return;
            }
        }

        $userId = (int) session_get('user_id');

        // 3. Tiếp nhận dữ liệu đặt lịch
        $rawServiceIds = $this->input('service_ids', []);
        if (is_string($rawServiceIds)) {
            $serviceIds = array_filter(array_map('intval', explode(',', $rawServiceIds)));
        } elseif (is_array($rawServiceIds)) {
            $serviceIds = array_filter(array_map('intval', $rawServiceIds));
        } else {
            $serviceIds = [];
        }

        $bookingData = [
            'service_ids'      => $serviceIds,
            'employee_id'      => $this->input('employee_id', 'auto'),
            'appointment_date' => $this->input('appointment_date'),
            'start_time'       => $this->input('start_time'),
            'customer_name'    => $this->input('customer_name'),
            'customer_phone'   => $this->input('customer_phone'),
            'customer_email'   => $this->input('customer_email'),
            'customer_note'    => $this->input('customer_note', '')
        ];

        // 4. Xử lý tạo lịch hẹn với Pessimistic Lock & Transaction
        $result = $this->bookingService->createAppointment($bookingData, $userId);

        if ($result['success']) {
            if ($isAjax) {
                $this->json([
                    'success'          => true,
                    'appointment_id'   => $result['appointment_id'],
                    'appointment_code' => $result['appointment_code'],
                    'redirect_url'     => base_url('booking/complete/' . $result['appointment_code']),
                    'message'          => $result['message']
                ]);
                return;
            } else {
                flash('success', $result['message']);
                $this->redirect('booking/complete/' . $result['appointment_code']);
                return;
            }
        } else {
            if ($isAjax) {
                $httpStatus = ($result['error_code'] ?? '') === 'SLOT_TAKEN' ? 409 : 422;
                $this->json([
                    'success'    => false,
                    'error_code' => $result['error_code'] ?? null,
                    'message'    => $result['message'],
                    'errors'     => $result['errors'] ?? []
                ], $httpStatus);
                return;
            } else {
                flash('warning', $result['message']);
                $this->redirect('booking');
                return;
            }
        }
    }

    /**
     * Màn hình thông báo hoàn tất đặt lịch (Bước 6)
     */
    public function complete(string $code): void
    {
        $code = trim($code);
        $appointment = $this->appointmentModel->findByCode($code);

        if (!$appointment) {
            flash('warning', 'Không tìm thấy thông tin lịch hẹn yêu cầu.');
            $this->redirect('booking');
            return;
        }

        // Nếu là khách hàng đăng nhập, kiểm tra IDOR: chỉ được xem lịch hẹn của chính mình
        if (is_logged_in() && !has_role(['admin', 'staff'])) {
            $userId = (int) session_get('user_id');
            if ((int) $appointment['user_id'] !== $userId) {
                View::renderError('403', [
                    'message' => 'Bạn không có quyền truy cập thông tin lịch hẹn của khách hàng khác.'
                ], 403);
                return;
            }
        }

        // Lấy danh sách dịch vụ đã đặt và thông tin KTV
        $services = $this->appointmentServiceModel->getByAppointment((int) $appointment['id']);
        $employee = $this->employeeModel->findById((int) $appointment['employee_id']);

        $this->render('customer/booking/complete', [
            'pageTitle'   => "Đặt Lịch Thành Công #{$appointment['appointment_code']} — " . config('app.name', 'TranLoc SPA'),
            'appointment' => $appointment,
            'services'    => $services,
            'employee'    => $employee
        ], 'main');
    }
}
