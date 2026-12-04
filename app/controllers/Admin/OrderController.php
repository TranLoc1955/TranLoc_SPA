<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\OrderService;

/**
 * Controller Admin OrderController - Quản trị và Xử lý Đơn hàng phía Admin
 */
class OrderController extends Controller
{
    protected Order $orderModel;
    protected OrderItem $orderItemModel;
    protected Payment $paymentModel;
    protected OrderService $orderService;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->paymentModel = new Payment();
        $this->orderService = new OrderService();
    }

    /**
     * Danh sách đơn hàng phía Quản trị (Hỗ trợ lọc, tìm kiếm, phân trang)
     */
    public function index(): void
    {
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 10;

        $filters = [
            'search'         => trim((string) $this->input('search', '')),
            'status'         => $this->input('status'),
            'payment_status' => $this->input('payment_status'),
            'payment_method' => $this->input('payment_method')
        ];

        $total = $this->orderModel->getTotalCountForAdmin($filters);
        $totalPages = (int) ceil($total / $perPage);
        $orders = $this->orderModel->getPaginatedForAdmin($page, $perPage, $filters);

        $this->render('admin/orders/index', [
            'pageTitle'   => 'Quản Lý Đơn Hàng Mỹ Phẩm — ' . config('app.name', 'TranLoc SPA'),
            'orders'      => $orders,
            'filters'     => $filters,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalItems'  => $total,
            'perPage'     => $perPage
        ], 'admin');
    }

    /**
     * Chi tiết đơn hàng phía Quản trị
     */
    public function show(int $id): void
    {
        $order = $this->orderModel->findById($id);
        if (!$order) {
            flash('warning', 'Không tìm thấy thông tin đơn hàng yêu cầu.');
            $this->redirect('admin/orders');
            return;
        }

        $items = $this->orderItemModel->getByOrderId($id);
        $payment = $this->paymentModel->findByOrderId($id);

        $this->render('admin/orders/show', [
            'pageTitle' => "Chi Tiết Đơn Hàng #{$order['order_code']} — " . config('app.name', 'TranLoc SPA'),
            'order'     => $order,
            'items'     => $items,
            'payment'   => $payment
        ], 'admin');
    }

    /**
     * Cập nhật trạng thái đơn hàng (POST)
     */
    public function updateStatus(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect("admin/orders/{$id}");
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật không hợp lệ hoặc đã hết hạn.');
            $this->redirect("admin/orders/{$id}");
            return;
        }

        $status = (string) $this->input('status', '');
        $paymentStatus = $this->input('payment_status');
        $notes = (string) $this->input('notes', '');

        $result = $this->orderService->updateOrderStatusByAdmin($id, $status, $paymentStatus, $notes);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('warning', $result['message']);
        }

        $this->redirect("admin/orders/{$id}");
    }
}
