<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Services\CartService;

/**
 * Controller Customer CartController - Quản lý Giỏ hàng mua sắm
 */
class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct()
    {
        $this->cartService = new CartService();
    }

    /**
     * Xem giỏ hàng
     */
    public function index(): void
    {
        $cartDetails = $this->cartService->getCartDetails();

        $this->render('customer/cart/index', [
            'pageTitle'   => 'Giỏ Hàng Của Quý Khách — ' . config('app.name', 'TranLoc SPA'),
            'cartDetails' => $cartDetails
        ], 'main');
    }

    /**
     * Thêm sản phẩm vào giỏ hàng (POST)
     */
    public function add(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('cart');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn hoặc token CSRF không hợp lệ.'], 403);
                return;
            }
            flash('warning', 'Mã xác thực bảo mật không hợp lệ.');
            $this->redirect('products');
            return;
        }

        $productId = (int) $this->input('product_id', 0);
        $quantity = max(1, (int) $this->input('quantity', 1));

        $result = $this->cartService->addItem($productId, $quantity);

        if ($this->isAjax()) {
            $this->json([
                'success'    => $result['success'],
                'message'    => $result['message'],
                'cart_count' => cart_count()
            ]);
            return;
        }

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('warning', $result['message']);
        }

        $redirectUrl = (string) $this->input('redirect_to', 'cart');
        $this->redirect($redirectUrl);
    }

    /**
     * Cập nhật số lượng sản phẩm trong giỏ (POST)
     */
    public function update(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('cart');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'CSRF Token không hợp lệ.'], 403);
                return;
            }
            flash('warning', 'Mã xác thực bảo mật không hợp lệ.');
            $this->redirect('cart');
            return;
        }

        $itemId = (int) $this->input('item_id', 0);
        $quantity = (int) $this->input('quantity', 1);

        $result = $this->cartService->updateQuantity($itemId, $quantity);

        if ($this->isAjax()) {
            $cartDetails = $this->cartService->getCartDetails();
            $this->json([
                'success'     => $result['success'],
                'message'     => $result['message'],
                'cart_count'  => cart_count(),
                'cartDetails' => $cartDetails
            ]);
            return;
        }

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('warning', $result['message']);
        }

        $this->redirect('cart');
    }

    /**
     * Xóa sản phẩm khỏi giỏ hàng (POST)
     */
    public function remove(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('cart');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật không hợp lệ.');
            $this->redirect('cart');
            return;
        }

        $itemId = (int) $this->input('item_id', 0);
        $result = $this->cartService->removeItem($itemId);

        flash('success', $result['message']);
        $this->redirect('cart');
    }

    /**
     * Kiểm tra request AJAX
     */
    protected function isAjax(): bool
    {
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'));
    }
}
