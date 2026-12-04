<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Employee;
use App\Models\EmployeeService as EmployeeServiceModel;
use App\Models\EmployeeSchedule;
use App\Models\EmployeeTimeOff;
use App\Models\User;
use App\Models\Service;

/**
 * Service EmployeeService - Quản lý toàn bộ nghiệp vụ Nhân sự, KTV & Chuyên môn dịch vụ
 */
class EmployeeService
{
    protected Employee $employeeModel;
    protected EmployeeServiceModel $employeeServiceModel;
    protected EmployeeSchedule $scheduleModel;
    protected EmployeeTimeOff $timeOffModel;
    protected User $userModel;
    protected Service $serviceModel;
    protected FileUploader $uploader;

    public function __construct()
    {
        $this->employeeModel = new Employee();
        $this->employeeServiceModel = new EmployeeServiceModel();
        $this->scheduleModel = new EmployeeSchedule();
        $this->timeOffModel = new EmployeeTimeOff();
        $this->userModel = new User();
        $this->serviceModel = new Service();
        $this->uploader = new FileUploader('avatars', 5);
    }

    /**
     * Tạo mới nhân viên KTV kèm tài khoản đăng nhập và ca làm việc mặc định
     */
    public function create(array $data, ?array $avatarFile = null): array
    {
        $errors = $this->validateInput($data, null, null);

        // Xử lý upload ảnh đại diện nếu có
        $avatarUrl = trim($data['avatar'] ?? '');
        if ($avatarFile && !empty($avatarFile['name']) && $avatarFile['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadRes = $this->uploader->uploadImage($avatarFile);
            if ($uploadRes['success']) {
                $avatarUrl = $uploadRes['path'];
            } else {
                $errors['avatar'] = $uploadRes['error'];
            }
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Dữ liệu nhân viên không hợp lệ. Vui lòng kiểm tra lại.',
                'errors'  => $errors
            ];
        }

        // Tự động sinh mã nhân viên nếu để trống
        $empCode = trim($data['employee_code'] ?? '');
        if (empty($empCode)) {
            $empCode = $this->generateEmployeeCode();
        } else {
            $empCode = strtoupper($empCode);
        }

        // Mật khẩu mặc định hoặc do Admin chỉ định
        $rawPassword = !empty($data['password']) ? trim($data['password']) : 'Staff@2026';
        $passwordHash = password_hash($rawPassword, PASSWORD_DEFAULT);

        $db = Database::getInstance();
        $inTransaction = $db->inTransaction();
        if (!$inTransaction) {
            $db->beginTransaction();
        }

        try {
            // 1. Tạo tài khoản trong bảng users (role_id = 2 'staff')
            $userId = $this->userModel->createUser([
                'role_id'       => 2, // Staff
                'full_name'     => trim($data['full_name']),
                'email'         => strtolower(trim($data['email'])),
                'phone'         => !empty($data['phone']) ? trim($data['phone']) : null,
                'password_hash' => $passwordHash,
                'avatar'        => !empty($avatarUrl) ? $avatarUrl : null,
                'address'       => !empty($data['address']) ? trim($data['address']) : null,
                'tier'          => 'standard',
                'status'        => 'active'
            ]);

            // 2. Tạo hồ sơ nhân viên trong bảng employees
            $employeeId = $this->employeeModel->create([
                'user_id'          => $userId,
                'employee_code'    => $empCode,
                'title'            => trim($data['title']),
                'bio'              => !empty($data['bio']) ? trim($data['bio']) : null,
                'experience_years' => max(0, (int) ($data['experience_years'] ?? 1)),
                'rating'           => 5.00,
                'review_count'     => 0,
                'status'           => in_array($data['status'] ?? '', ['active', 'on_leave', 'resigned'], true) ? $data['status'] : 'active'
            ]);

            // 3. Khởi tạo lịch tuần 7 ngày mặc định
            $this->scheduleModel->initDefaultSchedule($employeeId);

            // 4. Phân công dịch vụ ban đầu nếu có truyền danh sách service_ids
            if (!empty($data['service_ids']) && is_array($data['service_ids'])) {
                $this->employeeServiceModel->assignServices($employeeId, $data['service_ids']);
            }

            if (!$inTransaction) {
                $db->commit();
            }

            return [
                'success'     => true,
                'id'          => $employeeId,
                'user_id'     => $userId,
                'message'     => "Đã thêm mới nhân viên [{$data['full_name']}] thành công với mã [{$empCode}]."
            ];
        } catch (\Throwable $e) {
            if (!$inTransaction && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("[EmployeeService::create] Lỗi: " . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Lỗi hệ thống khi lưu nhân viên: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cập nhật thông tin hồ sơ nhân viên và tài khoản
     */
    public function update(int $id, array $data, ?array $avatarFile = null): array
    {
        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy hồ sơ nhân viên trong hệ thống.'
            ];
        }

        $userId = (int) $employee['user_id'];
        $errors = $this->validateInput($data, $id, $userId);

        // Xử lý upload avatar mới nếu có
        $avatarUrl = $employee['avatar'];
        if ($avatarFile && !empty($avatarFile['name']) && $avatarFile['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadRes = $this->uploader->uploadImage($avatarFile);
            if ($uploadRes['success']) {
                $avatarUrl = $uploadRes['path'];
            } else {
                $errors['avatar'] = $uploadRes['error'];
            }
        } elseif (isset($data['avatar']) && trim($data['avatar']) !== '') {
            $avatarUrl = trim($data['avatar']);
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Thông tin cập nhật không hợp lệ. Vui lòng kiểm tra lại.',
                'errors'  => $errors
            ];
        }

        $db = Database::getInstance();
        $inTransaction = $db->inTransaction();
        if (!$inTransaction) {
            $db->beginTransaction();
        }

        try {
            // 1. Cập nhật bảng users
            $userUpdateData = [
                'full_name' => trim($data['full_name']),
                'email'     => strtolower(trim($data['email'])),
                'phone'     => !empty($data['phone']) ? trim($data['phone']) : null,
                'avatar'    => $avatarUrl,
                'address'   => $data['address'] ?? $employee['address']
            ];

            // Nếu thay đổi mật khẩu
            if (!empty($data['password'])) {
                $userUpdateData['password_hash'] = password_hash(trim($data['password']), PASSWORD_DEFAULT);
            }

            // Đồng bộ trạng thái user nếu nhân viên thôi việc
            $newStatus = in_array($data['status'] ?? '', ['active', 'on_leave', 'resigned'], true) ? $data['status'] : $employee['status'];
            if ($newStatus === 'resigned') {
                $userUpdateData['status'] = 'inactive';
            } elseif ($employee['user_status'] === 'inactive' && $newStatus === 'active') {
                $userUpdateData['status'] = 'active';
            }

            $this->userModel->updateUser($userId, $userUpdateData);

            // 2. Cập nhật bảng employees
            $empUpdateData = [
                'title'            => trim($data['title']),
                'bio'              => $data['bio'] ?? null,
                'experience_years' => max(0, (int) ($data['experience_years'] ?? $employee['experience_years'])),
                'status'           => $newStatus
            ];

            if (!empty($data['employee_code'])) {
                $empUpdateData['employee_code'] = strtoupper(trim($data['employee_code']));
            }

            $this->employeeModel->update($id, $empUpdateData);

            // 3. Cập nhật phân công dịch vụ nếu có truyền vào
            if (isset($data['service_ids']) && is_array($data['service_ids'])) {
                $this->employeeServiceModel->assignServices($id, $data['service_ids']);
            }

            if (!$inTransaction) {
                $db->commit();
            }

            return [
                'success' => true,
                'message' => "Cập nhật hồ sơ nhân viên [{$data['full_name']}] thành công."
            ];
        } catch (\Throwable $e) {
            if (!$inTransaction && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("[EmployeeService::update] Lỗi: " . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Lỗi hệ thống khi cập nhật: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Bật/Tắt nhanh trạng thái làm việc (active <-> on_leave)
     */
    public function toggleStatus(int $id): array
    {
        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            return ['success' => false, 'message' => 'Nhân viên không tồn tại.'];
        }

        // Nếu đang resigned thì không toggle bừa bãi
        if ($employee['status'] === 'resigned') {
            return ['success' => false, 'message' => 'Nhân viên đã thôi việc. Để phục hồi, vui lòng chỉnh sửa chi tiết hồ sơ.'];
        }

        $newStatus = ($employee['status'] === 'active') ? 'on_leave' : 'active';
        $this->employeeModel->updateStatus($id, $newStatus);

        $statusText = ($newStatus === 'active') ? 'Đang làm việc' : 'Đang nghỉ phép';
        return [
            'success'   => true,
            'status'    => $newStatus,
            'message'   => "Đã chuyển trạng thái nhân viên [{$employee['full_name']}] sang '{$statusText}'."
        ];
    }

    /**
     * Phân công lại dịch vụ chuyên môn cho nhân viên
     */
    public function assignServices(int $id, array $serviceIds): array
    {
        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            return ['success' => false, 'message' => 'Nhân viên không tồn tại trong hệ thống.'];
        }

        if ($employee['status'] === 'resigned') {
            return ['success' => false, 'message' => 'Không thể phân công dịch vụ cho nhân viên đã thôi việc (Resigned).'];
        }

        // Lọc các dịch vụ hợp lệ
        $cleanServiceIds = [];
        foreach ($serviceIds as $srvId) {
            $srvId = (int) $srvId;
            if ($srvId > 0 && $this->serviceModel->findById($srvId)) {
                $cleanServiceIds[] = $srvId;
            }
        }

        $ok = $this->employeeServiceModel->assignServices($id, $cleanServiceIds);

        if ($ok) {
            $count = count($cleanServiceIds);
            return [
                'success' => true,
                'message' => "Đã phân công thành công {$count} dịch vụ chuyên môn cho nhân viên [{$employee['full_name']}]."
            ];
        }

        return [
            'success' => false,
            'message' => 'Lỗi khi cập nhật danh sách dịch vụ phân công.'
        ];
    }

    /**
     * Xóa nhân viên theo cơ chế Safe-Delete & Snapshot Preservation
     * Nếu đã có lịch sử đặt hẹn: Chuyển status = 'resigned' thay vì xóa cứng
     * Nếu chưa từng có lịch hẹn: Xóa vĩnh viễn khỏi CSDL
     */
    public function delete(int $id): array
    {
        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            return ['success' => false, 'message' => 'Nhân viên không tồn tại trong hệ thống.'];
        }

        $hasAppointments = $this->employeeModel->hasAppointments($id);

        if ($hasAppointments) {
            // TỰ ĐỘNG CHUYỂN SANG 'resigned' ĐỂ BẢO VỆ DỮ LIỆU
            $this->employeeModel->updateStatus($id, 'resigned');
            $this->userModel->updateStatus((int) $employee['user_id'], 'inactive');

            $count = $this->employeeModel->getAppointmentsCount($id);
            return [
                'success'             => true,
                'is_soft_deactivated' => true,
                'message'             => "Nhân viên [{$employee['full_name']}] đã có lịch sử phục vụ {$count} cuộc hẹn trong hệ thống nên không thể xóa cứng. Để bảo toàn lịch sử kế toán và snapshot cuộc hẹn, hệ thống đã tự động chuyển trạng thái sang 'Đã thôi việc' (Resigned)."
            ];
        }

        // XÓA CỨNG KHI CHƯA TỪNG PHÁT SINH LỊCH HẸN
        $db = Database::getInstance();
        $inTransaction = $db->inTransaction();
        if (!$inTransaction) {
            $db->beginTransaction();
        }

        try {
            $this->employeeServiceModel->deleteByEmployee($id);
            $this->scheduleModel->deleteByEmployee($id);
            $this->timeOffModel->deleteByEmployee($id);
            $this->employeeModel->delete($id);
            $this->userModel->deleteUser((int) $employee['user_id']);

            if (!$inTransaction) {
                $db->commit();
            }

            return [
                'success'             => true,
                'is_soft_deactivated' => false,
                'message'             => "Đã xóa vĩnh viễn nhân viên [{$employee['full_name']}] và tài khoản liên kết khỏi hệ thống."
            ];
        } catch (\Throwable $e) {
            if (!$inTransaction && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("[EmployeeService::delete] Lỗi: " . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Lỗi khi xóa nhân viên: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Tự động sinh mã nhân viên chuẩn định dạng EMP-XXX
     */
    public function generateEmployeeCode(): string
    {
        $prefix = 'EMP-';
        for ($i = 1; $i <= 999; $i++) {
            $candidate = $prefix . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            if (!$this->employeeModel->codeExists($candidate)) {
                return $candidate;
            }
        }
        return $prefix . strtoupper(substr(uniqid(), -4));
    }

    /**
     * Validate dữ liệu đầu vào cho hồ sơ nhân viên
     */
    protected function validateInput(array $data, ?int $excludeEmpId = null, ?int $excludeUserId = null): array
    {
        $errors = [];

        // 1. Họ và tên
        $fullName = trim($data['full_name'] ?? '');
        if ($fullName === '') {
            $errors['full_name'] = 'Vui lòng nhập họ và tên nhân viên.';
        } elseif (mb_strlen($fullName, 'UTF-8') < 2 || mb_strlen($fullName, 'UTF-8') > 100) {
            $errors['full_name'] = 'Họ và tên phải từ 2 đến 100 ký tự.';
        }

        // 2. Email
        $email = trim($data['email'] ?? '');
        if ($email === '') {
            $errors['email'] = 'Vui lòng nhập địa chỉ email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Địa chỉ email không đúng định dạng.';
        } elseif ($this->userModel->emailExists($email, $excludeUserId)) {
            $errors['email'] = 'Địa chỉ email này đã được sử dụng trong hệ thống.';
        }

        // 3. Số điện thoại (nếu có)
        $phone = trim($data['phone'] ?? '');
        if ($phone !== '') {
            if (!preg_match('/^(0[3|5|7|8|9])+([0-9]{8})$/', $phone)) {
                $errors['phone'] = 'Số điện thoại không hợp lệ (gồm 10 chữ số bắt đầu bằng 03, 05, 07, 08, 09).';
            } elseif ($this->userModel->phoneExists($phone, $excludeUserId)) {
                $errors['phone'] = 'Số điện thoại này đã được sử dụng bởi một tài khoản khác.';
            }
        }

        // 4. Chức vụ / Tiêu đề
        $title = trim($data['title'] ?? '');
        if ($title === '') {
            $errors['title'] = 'Vui lòng nhập chức vụ hoặc chuyên môn của nhân viên.';
        } elseif (mb_strlen($title, 'UTF-8') > 100) {
            $errors['title'] = 'Chức vụ không được vượt quá 100 ký tự.';
        }

        // 5. Mã nhân viên (nếu nhập thủ công)
        $code = trim($data['employee_code'] ?? '');
        if ($code !== '') {
            if ($this->employeeModel->codeExists($code, $excludeEmpId)) {
                $errors['employee_code'] = "Mã nhân viên [{$code}] đã tồn tại trong hệ thống. Vui lòng chọn mã khác.";
            }
        }

        // 6. Số năm kinh nghiệm
        if (isset($data['experience_years']) && (!is_numeric($data['experience_years']) || (int)$data['experience_years'] < 0)) {
            $errors['experience_years'] = 'Số năm kinh nghiệm không được là số âm.';
        }

        return $errors;
    }
}
