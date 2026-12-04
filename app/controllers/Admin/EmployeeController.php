<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\Employee;
use App\Models\EmployeeService as EmployeeServiceModel;
use App\Models\EmployeeSchedule;
use App\Models\EmployeeTimeOff;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\EmployeeService;

/**
 * Controller EmployeeController (Admin) - Quản lý Nhân sự, Kỹ thuật viên & Chuyên môn
 */
class EmployeeController extends Controller
{
    protected Employee $employeeModel;
    protected EmployeeServiceModel $employeeServiceModel;
    protected EmployeeSchedule $scheduleModel;
    protected EmployeeTimeOff $timeOffModel;
    protected Service $serviceModel;
    protected ServiceCategory $categoryModel;
    protected EmployeeService $employeeService;

    public function __construct()
    {
        parent::__construct();
        $this->employeeModel = new Employee();
        $this->employeeServiceModel = new EmployeeServiceModel();
        $this->scheduleModel = new EmployeeSchedule();
        $this->timeOffModel = new EmployeeTimeOff();
        $this->serviceModel = new Service();
        $this->categoryModel = new ServiceCategory();
        $this->employeeService = new EmployeeService();

        // Bảo vệ đặc quyền Quản trị viên
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();

        $roleMiddleware = new RoleMiddleware('admin');
        $roleMiddleware->handle();
    }

    /**
     * Danh sách nhân viên KTV
     * Tuyến đường: [GET] /admin/employees
     */
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;

        $filters = [
            'search'     => trim($_GET['search'] ?? ''),
            'status'     => trim($_GET['status'] ?? ''),
            'service_id' => trim($_GET['service_id'] ?? ''),
            'sort'       => trim($_GET['sort'] ?? 'id-asc')
        ];

        $employees = $this->employeeModel->getPaginated($page, $perPage, $filters);
        $total = $this->employeeModel->getTotalCount($filters);
        $totalPages = (int) ceil($total / $perPage);

        $services = $this->serviceModel->getPaginated(1, 100, ['status' => 'active']);

        $this->render('admin/employees/index', [
            'employees'   => $employees,
            'services'    => $services,
            'filters'     => $filters,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'total'       => $total,
            'title'       => 'Quản Lý Đội Ngũ Kỹ Thuật Viên | ' . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Giao diện thêm mới nhân viên
     * Tuyến đường: [GET] /admin/employees/create
     */
    public function create(): void
    {
        $categories = $this->categoryModel->getAllWithServiceCount();
        $allServices = $this->serviceModel->getPaginated(1, 100, ['status' => 'active']);

        $this->render('admin/employees/create', [
            'categories'  => $categories,
            'allServices' => $allServices,
            'title'       => 'Thêm Nhân Viên Kỹ Thuật Mới | ' . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Xử lý lưu nhân viên mới
     * Tuyến đường: [POST] /admin/employees
     */
    public function store(): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc phiên làm việc đã hết hạn.');
            redirect('admin/employees/create');
            return;
        }

        $avatarFile = $_FILES['avatar_file'] ?? null;
        $result = $this->employeeService->create($_POST, $avatarFile);

        if ($result['success']) {
            flash('success', $result['message']);
            redirect('admin/employees');
        } else {
            flash('error', $result['message']);
            session_set('form_errors', $result['errors'] ?? []);
            session_set('old_input', $_POST);
            redirect('admin/employees/create');
        }
    }

    /**
     * Xem hồ sơ chi tiết nhân viên (thông tin cá nhân, dịch vụ đảm nhận, lịch tuần, ngày nghỉ)
     * Tuyến đường: [GET] /admin/employees/{id}
     */
    public function detail(int $id): void
    {
        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            flash('error', 'Hồ sơ nhân viên không tồn tại trong hệ thống.');
            redirect('admin/employees');
            return;
        }

        $assignedServices = $this->employeeServiceModel->getServicesByEmployee($id);
        $schedules = $this->scheduleModel->getByEmployee($id);
        $timeOffList = $this->timeOffModel->getByEmployee($id);

        $this->render('admin/employees/show', [
            'employee'         => $employee,
            'assignedServices' => $assignedServices,
            'schedules'        => $schedules,
            'timeOffList'      => $timeOffList,
            'title'            => "Hồ Sơ Kỹ Thuật Viên: {$employee['full_name']} | " . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Giao diện chỉnh sửa nhân viên
     * Tuyến đường: [GET] /admin/employees/{id}/edit
     */
    public function edit(int $id): void
    {
        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            flash('error', 'Hồ sơ nhân viên không tồn tại trong hệ thống.');
            redirect('admin/employees');
            return;
        }

        $categories = $this->categoryModel->getAllWithServiceCount();
        $allServices = $this->serviceModel->getPaginated(1, 100, ['status' => 'active']);
        $assignedServiceIds = $this->employeeServiceModel->getServiceIdsByEmployee($id);

        $this->render('admin/employees/edit', [
            'employee'           => $employee,
            'categories'         => $categories,
            'allServices'        => $allServices,
            'assignedServiceIds' => $assignedServiceIds,
            'title'              => "Chỉnh Sửa Hồ Sơ: {$employee['full_name']} | " . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Xử lý cập nhật hồ sơ nhân viên
     * Tuyến đường: [POST] /admin/employees/{id}
     */
    public function update(int $id): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc phiên làm việc đã hết hạn.');
            redirect("admin/employees/{$id}/edit");
            return;
        }

        $avatarFile = $_FILES['avatar_file'] ?? null;
        $result = $this->employeeService->update($id, $_POST, $avatarFile);

        if ($result['success']) {
            flash('success', $result['message']);
            redirect("admin/employees/{$id}");
        } else {
            flash('error', $result['message']);
            session_set('form_errors', $result['errors'] ?? []);
            session_set('old_input', $_POST);
            redirect("admin/employees/{$id}/edit");
        }
    }

    /**
     * Bật/Tắt nhanh trạng thái làm việc (active <-> on_leave)
     * Tuyến đường: [POST] /admin/employees/{id}/toggle-status
     */
    public function toggleStatus(int $id): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã bảo mật CSRF không hợp lệ.');
            redirect('admin/employees');
            return;
        }

        $result = $this->employeeService->toggleStatus($id);
        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('error', $result['message']);
        }

        redirect('admin/employees');
    }

    /**
     * Xóa nhân viên theo quy tắc Safe-Delete
     * Tuyến đường: [POST] /admin/employees/{id}/delete
     */
    public function delete(int $id): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã bảo mật CSRF không hợp lệ.');
            redirect('admin/employees');
            return;
        }

        $result = $this->employeeService->delete($id);
        if ($result['success']) {
            flash($result['is_soft_deactivated'] ? 'warning' : 'success', $result['message']);
        } else {
            flash('error', $result['message']);
        }

        redirect('admin/employees');
    }

    /**
     * Giao diện phân công chuyên môn dịch vụ cho nhân viên
     * Tuyến đường: [GET] /admin/employees/{id}/services
     */
    public function services(int $id): void
    {
        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            flash('error', 'Nhân viên không tồn tại trong hệ thống.');
            redirect('admin/employees');
            return;
        }

        $categories = $this->categoryModel->getAllWithServiceCount();
        $allServices = $this->serviceModel->getPaginated(1, 100, ['status' => 'active']);
        $assignedServiceIds = $this->employeeServiceModel->getServiceIdsByEmployee($id);

        $this->render('admin/employees/services', [
            'employee'           => $employee,
            'categories'         => $categories,
            'allServices'        => $allServices,
            'assignedServiceIds' => $assignedServiceIds,
            'title'              => "Phân Công Dịch Vụ: {$employee['full_name']} | " . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Cập nhật danh sách dịch vụ chuyên môn phân công
     * Tuyến đường: [POST] /admin/employees/{id}/services/update
     */
    public function updateServices(int $id): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã bảo mật CSRF không hợp lệ.');
            redirect("admin/employees/{$id}/services");
            return;
        }

        $serviceIds = $_POST['service_ids'] ?? [];
        if (!is_array($serviceIds)) {
            $serviceIds = [];
        }

        $result = $this->employeeService->assignServices($id, $serviceIds);
        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('error', $result['message']);
        }

        redirect("admin/employees/{$id}");
    }
}
