<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\Voucher;
use App\Services\VoucherService;

/**
 * Controller Admin\VoucherController - Quản trị mã giảm giá & Khuyến mãi Spa
 * Bảo vệ bởi AuthMiddleware và RoleMiddleware('admin')
 */
class VoucherController extends Controller
{
    protected Voucher $voucherModel;
    protected VoucherService $voucherService;

    public function __construct()
    {
        // Kiểm tra quyền Quản trị viên
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();

        $roleMiddleware = new RoleMiddleware('admin');
        $roleMiddleware->handle();

        $this->voucherModel = new Voucher();
        $this->voucherService = new VoucherService($this->voucherModel);
    }

    /**
     * Danh sách mã voucher & bộ lọc tìm kiếm
     * Tuyến đường: [GET] /admin/vouchers
     */
    public function index(): void
    {
        $page = max(1, (int) ($this->input('page', 1)));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $filters = [
            'search'        => trim((string) $this->input('search', '')),
            'status'        => trim((string) $this->input('status', '')),
            'discount_type' => trim((string) $this->input('discount_type', '')),
            'applicable_to' => trim((string) $this->input('applicable_to', ''))
        ];

        $vouchers = $this->voucherModel->getAdminVouchers($filters, $perPage, $offset);
        $total = $this->voucherModel->countAdminVouchers($filters);
        $totalPages = (int) ceil($total / $perPage);

        // Thống kê nhanh theo trạng thái
        $counts = [
            'all'       => $this->voucherModel->countAdminVouchers([]),
            'active'    => $this->voucherModel->countAdminVouchers(['status' => 'active']),
            'inactive'  => $this->voucherModel->countAdminVouchers(['status' => 'inactive']),
            'expired'   => $this->voucherModel->countAdminVouchers(['status' => 'expired']),
            'depleted'  => $this->voucherModel->countAdminVouchers(['status' => 'depleted']),
            'scheduled' => $this->voucherModel->countAdminVouchers(['status' => 'scheduled'])
        ];

        $this->render('admin/vouchers/index', [
            'pageTitle'   => 'Quản Lý Mã Giảm Giá & Voucher — ' . config('app.name', 'TranLoc SPA') . ' Admin',
            'vouchers'    => $vouchers,
            'filters'     => $filters,
            'counts'      => $counts,
            'total'       => $total,
            'page'        => $page,
            'perPage'     => $perPage,
            'totalPages'  => $totalPages
        ], 'admin');
    }

    /**
     * Màn hình tạo voucher mới
     * Tuyến đường: [GET] /admin/vouchers/create
     */
    public function create(): void
    {
        $this->render('admin/vouchers/create', [
            'pageTitle' => 'Thêm Mã Voucher Mới — ' . config('app.name', 'TranLoc SPA') . ' Admin',
            'errors'    => flash('voucher_errors') ?: [],
            'old'       => flash('voucher_old') ?: [
                'code'                => '',
                'name'                => '',
                'discount_type'       => 'percentage',
                'discount_value'      => '',
                'max_discount_amount' => '',
                'min_order_value'     => '0',
                'start_date'          => date('Y-m-d\TH:i'),
                'end_date'            => date('Y-m-d\TH:i', strtotime('+30 days')),
                'usage_limit'         => '100',
                'per_user_limit'      => '1',
                'applicable_to'       => 'all',
                'is_active'           => '1'
            ]
        ], 'admin');
    }

    /**
     * Xử lý lưu voucher mới
     * Tuyến đường: [POST] /admin/vouchers/store
     */
    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('admin/vouchers');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('error', 'Mã bảo mật không hợp lệ hoặc phiên làm việc đã hết hạn.');
            $this->redirect('admin/vouchers/create');
            return;
        }

        $adminId = (int) session_get('user_id');
        $data = [
            'code'                => (string) $this->input('code', ''),
            'name'                => (string) $this->input('name', ''),
            'discount_type'       => (string) $this->input('discount_type', 'percentage'),
            'discount_value'      => (string) $this->input('discount_value', '0'),
            'max_discount_amount' => $this->input('max_discount_amount'),
            'min_order_value'     => (string) $this->input('min_order_value', '0'),
            'start_date'          => (string) $this->input('start_date', ''),
            'end_date'            => (string) $this->input('end_date', ''),
            'usage_limit'         => (string) $this->input('usage_limit', '1'),
            'per_user_limit'      => (string) $this->input('per_user_limit', '1'),
            'applicable_to'       => (string) $this->input('applicable_to', 'all'),
            'is_active'           => $this->input('is_active') ? 1 : 0
        ];

        $result = $this->voucherService->createVoucher($data, $adminId);

        if (!$result['success']) {
            flash('error', $result['message']);
            flash('voucher_errors', $result['errors'] ?? []);
            flash('voucher_old', $_POST);
            $this->redirect('admin/vouchers/create');
            return;
        }

        flash('success', $result['message']);
        $this->redirect('admin/vouchers');
    }

    /**
     * Màn hình cập nhật voucher
     * Tuyến đường: [GET] /admin/vouchers/{id}/edit hoặc /admin/vouchers/edit/{id}
     */
    public function edit(int $id): void
    {
        $voucher = $this->voucherModel->findById($id);
        if (!$voucher) {
            flash('error', 'Không tìm thấy thông tin mã voucher yêu cầu.');
            $this->redirect('admin/vouchers');
            return;
        }

        $hasUsage = $this->voucherModel->hasUsageHistory($id);

        $this->render('admin/vouchers/edit', [
            'pageTitle' => 'Chỉnh Sửa Mã Voucher #' . $voucher['code'] . ' — ' . config('app.name', 'TranLoc SPA') . ' Admin',
            'voucher'   => $voucher,
            'hasUsage'  => $hasUsage,
            'errors'    => flash('voucher_errors') ?: [],
            'old'       => flash('voucher_old') ?: [
                'code'                => $voucher['code'],
                'name'                => $voucher['name'],
                'discount_type'       => $voucher['discount_type'],
                'discount_value'      => $voucher['discount_value'],
                'max_discount_amount' => $voucher['max_discount_amount'],
                'min_order_value'     => $voucher['min_order_value'],
                'start_date'          => date('Y-m-d\TH:i', strtotime($voucher['start_date'])),
                'end_date'            => date('Y-m-d\TH:i', strtotime($voucher['end_date'])),
                'usage_limit'         => $voucher['usage_limit'],
                'per_user_limit'      => $voucher['per_user_limit'],
                'applicable_to'       => $voucher['applicable_to'],
                'is_active'           => $voucher['is_active']
            ]
        ], 'admin');
    }

    /**
     * Xử lý cập nhật thông tin voucher
     * Tuyến đường: [POST] /admin/vouchers/{id}/update hoặc /admin/vouchers/update/{id}
     */
    public function update(int $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('admin/vouchers');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('error', 'Mã bảo mật không hợp lệ hoặc phiên làm việc đã hết hạn.');
            $this->redirect('admin/vouchers/' . $id . '/edit');
            return;
        }

        $adminId = (int) session_get('user_id');
        $data = [
            'code'                => (string) $this->input('code', ''),
            'name'                => (string) $this->input('name', ''),
            'discount_type'       => (string) $this->input('discount_type', 'percentage'),
            'discount_value'      => (string) $this->input('discount_value', '0'),
            'max_discount_amount' => $this->input('max_discount_amount'),
            'min_order_value'     => (string) $this->input('min_order_value', '0'),
            'start_date'          => (string) $this->input('start_date', ''),
            'end_date'            => (string) $this->input('end_date', ''),
            'usage_limit'         => (string) $this->input('usage_limit', '1'),
            'per_user_limit'      => (string) $this->input('per_user_limit', '1'),
            'applicable_to'       => (string) $this->input('applicable_to', 'all'),
            'is_active'           => $this->input('is_active') ? 1 : 0
        ];

        $result = $this->voucherService->updateVoucher($id, $data, $adminId);

        if (!$result['success']) {
            flash('error', $result['message']);
            flash('voucher_errors', $result['errors'] ?? []);
            flash('voucher_old', $_POST);
            $this->redirect('admin/vouchers/' . $id . '/edit');
            return;
        }

        flash('success', $result['message']);
        $this->redirect('admin/vouchers');
    }

    /**
     * Bật / tắt trạng thái kích hoạt (Active / Inactive)
     * Tuyến đường: [POST] /admin/vouchers/{id}/toggle
     */
    public function toggle(int $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('admin/vouchers');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'CSRF Token không hợp lệ.'], 403);
            }
            flash('error', 'Mã bảo mật không hợp lệ.');
            $this->redirect('admin/vouchers');
            return;
        }

        $adminId = (int) session_get('user_id');
        $result = $this->voucherService->toggleVoucher($id, $adminId);

        if ($this->isAjax()) {
            $this->json($result);
            return;
        }

        flash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('admin/vouchers');
    }

    /**
     * Xóa an toàn voucher (Soft Inactive nếu đã có lịch sử dùng)
     * Tuyến đường: [POST] /admin/vouchers/{id}/delete
     */
    public function delete(int $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('admin/vouchers');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('error', 'Mã bảo mật không hợp lệ.');
            $this->redirect('admin/vouchers');
            return;
        }

        $adminId = (int) session_get('user_id');
        $result = $this->voucherService->deleteVoucher($id, $adminId);

        flash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('admin/vouchers');
    }

    /**
     * Kiểm tra yêu cầu Ajax
     */
    protected function isAjax(): bool
    {
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);
    }
}
