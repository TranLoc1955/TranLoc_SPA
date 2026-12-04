<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Services\PaymentService;

/**
 * Controller PaymentController (Admin) - Quản lý giao dịch thanh toán & đối soát kế toán
 * Bảo vệ nghiêm ngặt bằng AuthMiddleware và RoleMiddleware('admin')
 */
class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct()
    {
        parent::__construct();
        $this->paymentService = new PaymentService();

        // Kiểm tra xác thực & phân quyền Admin
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();

        $roleMiddleware = new RoleMiddleware('admin');
        $roleMiddleware->handle();
    }

    /**
     * Danh sách các giao dịch thanh toán phía Admin
     * Tuyến đường: [GET] /admin/payments
     */
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;

        $filters = [
            'search'         => trim($_GET['search'] ?? ''),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
            'payment_status' => trim($_GET['payment_status'] ?? ''),
            'date_from'      => trim($_GET['date_from'] ?? ''),
            'date_to'        => trim($_GET['date_to'] ?? '')
        ];

        $paymentData = $this->paymentService->getAdminPaymentList($page, $perPage, $filters);

        $this->render('admin/payments/index', [
            'payments'   => $paymentData['payments'],
            'total'      => $paymentData['total'],
            'page'       => $paymentData['page'],
            'perPage'    => $paymentData['per_page'],
            'totalPages' => $paymentData['total_pages'],
            'filters'    => $filters,
            'pageTitle'  => 'Quản Lý Thanh Toán & Đối Soát — ' . config('app.name', 'TranLoc SPA') . ' Admin'
        ], 'admin');
    }

    /**
     * Chi tiết một giao dịch thanh toán
     * Tuyến đường: [GET] /admin/payments/{id}
     */
    public function show(int $id): void
    {
        $payment = $this->paymentService->getPaymentDetails($id);

        if (!$payment) {
            $this->renderError(404, 'Giao dịch thanh toán không tồn tại.');
            return;
        }

        $bankConfig = $this->paymentService->getBankTransferConfig();
        $codConfig = $this->paymentService->getCodConfig();
        $transferSyntax = $this->paymentService->generateTransferSyntax($payment['order_code']);

        $this->render('admin/payments/show', [
            'payment'        => $payment,
            'bankConfig'     => $bankConfig,
            'codConfig'      => $codConfig,
            'transferSyntax' => $transferSyntax,
            'pageTitle'      => "Chi Tiết Thanh Toán #{$payment['payment_code']} — " . config('app.name', 'TranLoc SPA') . ' Admin'
        ], 'admin');
    }

    /**
     * Admin xác nhận thanh toán thành công (Bank Transfer hoặc COD)
     * Tuyến đường: [POST] /admin/payments/confirm/{id}
     */
    public function confirm(int $id): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Yêu cầu không hợp lệ hoặc đã hết hạn bảo mật (CSRF). Vui lòng thử lại.');
            redirect('admin/payments/' . $id);
            return;
        }

        $adminId = (int) session_get('user_id');
        $result = $this->paymentService->confirmPayment($id, $adminId, $_POST);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['message']);
        }

        redirect('admin/payments/' . $id);
    }

    /**
     * Admin từ chối/hủy thanh toán hoặc ghi nhận hoàn tiền
     * Tuyến đường: [POST] /admin/payments/cancel/{id}
     */
    public function cancel(int $id): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Yêu cầu không hợp lệ hoặc đã hết hạn bảo mật (CSRF). Vui lòng thử lại.');
            redirect('admin/payments/' . $id);
            return;
        }

        $adminId = (int) session_get('user_id');
        $targetStatus = trim($_POST['target_status'] ?? 'failed');
        $reason = trim($_POST['reason'] ?? '');

        $result = $this->paymentService->cancelOrRefundPayment($id, $adminId, $targetStatus, $reason);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['message']);
        }

        redirect('admin/payments/' . $id);
    }
}
