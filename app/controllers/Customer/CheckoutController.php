<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\User;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;

/**
 * Controller Customer CheckoutController - Xử lý thủ tục Đặt hàng & Thanh toán
 */
class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected OrderService $orderService;
    protected User $userModel;
    protected Order $orderModel;

    public function __construct()
    {
        $this->cartService = new CartService();
        $this->orderService = new OrderService();
        $this->userModel = new User();
        $this->orderModel = new Order();
    }

    /**
     * Màn hình Thanh toán & Thông tin nhận hàng (Yêu cầu đăng nhập)
     */
    public function index(): void
    {
        if (!is_logged_in()) {
            session_set('intended_url', 'checkout');
            flash('warning', 'Vui lòng đăng nhập tài khoản thành viên để hoàn tất thủ tục thanh toán.');
            $this->redirect('login');
            return;
        }

        $cartDetails = $this->cartService->getCartDetails();
        if (empty($cartDetails['items'])) {
            flash('warning', 'Giỏ hàng của bạn đang trống. Vui lòng chọn sản phẩm trước khi thanh toán.');
            $this->redirect('cart');
            return;
        }

        $userId = (int) session_get('user_id');
        $user = $this->userModel->findById($userId);

        $this->render('customer/checkout/index', [
            'pageTitle'   => 'Thanh Toán & Đặt Hàng — ' . config('app.name', 'TranLoc SPA'),
            'cartDetails' => $cartDetails,
            'user'        => $user,
            'errors'      => flash('checkout_errors') ?: [],
            'old'         => flash('checkout_old') ?: [
                'customer_name'    => $user['full_name'] ?? '',
                'customer_phone'   => $user['phone'] ?? '',
                'customer_email'   => $user['email'] ?? '',
                'shipping_address' => $user['address'] ?? '',
                'payment_method'   => 'COD',
                'notes'            => '',
                'voucher_code'     => ''
            ]
        ], 'main');
    }

    /**
     * Tiếp nhận xác nhận đặt hàng (POST)
     */
    public function process(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('checkout');
            return;
        }

        if (!is_logged_in()) {
            $this->redirect('login');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật không hợp lệ hoặc phiên làm việc đã hết hạn.');
            $this->redirect('checkout');
            return;
        }

        $userId = (int) session_get('user_id');
        $data = [
            'customer_name'    => (string) $this->input('customer_name', ''),
            'customer_phone'   => (string) $this->input('customer_phone', ''),
            'customer_email'   => (string) $this->input('customer_email', ''),
            'shipping_address' => (string) $this->input('shipping_address', ''),
            'payment_method'   => (string) $this->input('payment_method', 'COD'),
            'notes'            => (string) $this->input('notes', ''),
            'voucher_code'     => trim((string) $this->input('voucher_code', ''))
        ];

        $result = $this->orderService->createOrder($userId, $data);

        if (!$result['success']) {
            flash('warning', $result['message']);
            if (!empty($result['errors'])) {
                flash('checkout_errors', $result['errors']);
                flash('checkout_old', $data);
            }
            $this->redirect('checkout');
            return;
        }

        flash('success', $result['message']);
        $this->redirect('checkout/success/' . $result['order_code']);
    }

    /**
     * Màn hình Đặt hàng thành công
     */
    public function success(string $orderCode): void
    {
        $order = $this->orderModel->findByOrderCode($orderCode);
        if (!$order) {
            flash('warning', 'Không tìm thấy thông tin đơn hàng yêu cầu.');
            $this->redirect('products');
            return;
        }

        $this->render('customer/orders/success', [
            'pageTitle' => "Đặt Hàng Thành Công #{$order['order_code']} — " . config('app.name', 'TranLoc SPA'),
            'order'     => $order
        ], 'main');
    }
}
