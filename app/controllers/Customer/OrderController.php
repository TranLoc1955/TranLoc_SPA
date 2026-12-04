<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\OrderService;
use App\Core\View;

/**
 * Controller Customer OrderController - Lịch sử đơn hàng & Chi tiết phía Khách hàng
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
     * Danh sách đơn hàng của khách hàng hiện tại
     */
    public function index(): void
    {
        $userId = (int) session_get('user_id');
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 10;

        $total = $this->orderModel->countByUserId($userId);
        $totalPages = (int) ceil($total / $perPage);
        $orders = $this->orderModel->getByUserId($userId, $page, $perPage);

        $this->render('customer/orders/index', [
            'pageTitle'   => 'Lịch Sử Đơn Hàng Của Tôi — ' . config('app.name', 'TranLoc SPA'),
            'orders'      => $orders,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalItems'  => $total
        ], 'main');
    }

    /**
     * Chi tiết đơn hàng (Kiểm tra quyền sở hữu ID)
     */
    public function show(int $id): void
    {
        $userId = (int) session_get('user_id');
        $order = $this->orderModel->findById($id);

        if (!$order) {
            flash('warning', 'Không tìm thấy đơn hàng yêu cầu.');
            $this->redirect('account/orders');
            return;
        }

        // BẢO MẬT: Kiểm tra quyền sở hữu đơn hàng (Chống IDOR Attack)
        if ((int)$order['user_id'] !== $userId) {
            View::renderError('403', [
                'message' => 'Bạn không có quyền truy cập hoặc xem đơn hàng của khách hàng khác.'
            ], 403);
            return;
        }

        $items = $this->orderItemModel->getByOrderId($id);
        $payment = $this->paymentModel->findByOrderId($id);

        $this->render('customer/orders/show', [
            'pageTitle' => "Chi Tiết Đơn Hàng #{$order['order_code']} — " . config('app.name', 'TranLoc SPA'),
            'order'     => $order,
            'items'     => $items,
            'payment'   => $payment
        ], 'main');
    }

    /**
     * Hủy đơn hàng (POST - Chỉ cho phép khi đơn ở trạng thái 'pending')
     */
    public function cancel(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect("account/orders/{$id}");
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật không hợp lệ hoặc đã hết hạn.');
            $this->redirect("account/orders/{$id}");
            return;
        }

        $userId = (int) session_get('user_id');
        $reason = (string) $this->input('cancelled_reason', 'Khách hàng yêu cầu hủy đơn');

        $result = $this->orderService->cancelOrder($id, $reason, $userId, false);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('warning', $result['message']);
        }

        $this->redirect("account/orders/{$id}");
    }
}
