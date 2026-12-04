<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;

/**
 * Service CartService - Xử lý toàn bộ nghiệp vụ giỏ hàng
 */
class CartService
{
    protected Cart $cartModel;
    protected Product $productModel;

    public function __construct()
    {
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }

    /**
     * Xác định và lấy giỏ hàng hiện tại của phiên làm việc (Guest hoặc Customer)
     */
    public function getCurrentCart(): array
    {
        if (is_logged_in()) {
            $userId = (int) session_get('user_id');
            // Nếu có session_id cũ, tự động hợp nhất
            if (session_id()) {
                $this->cartModel->mergeGuestCartToUser(session_id(), $userId);
            }
            return $this->cartModel->findOrCreateByUserId($userId);
        }

        // Với khách vãng lai (Guest)
        $sessionId = session_id();
        if (empty($sessionId)) {
            session_start_safe();
            $sessionId = session_id();
        }
        return $this->cartModel->findOrCreateBySessionId($sessionId);
    }

    /**
     * Lấy toàn bộ chi tiết giỏ hàng và tính toán tiền bạc hoàn toàn từ Backend
     */
    public function getCartDetails(): array
    {
        $cart = $this->getCurrentCart();
        $items = $this->cartModel->getCartItems((int) $cart['id']);

        $subtotal = 0.0;
        $totalQuantity = 0;
        $hasOutOfStock = false;
        $warnings = [];

        foreach ($items as &$item) {
            $itemQty = (int) $item['quantity'];
            $stock = (int) $item['stock_quantity'];
            $price = (float) $item['price'];

            // Kiểm tra trạng thái kinh doanh và tồn kho
            if ($item['product_status'] !== 'active') {
                $item['is_available'] = false;
                $item['warning'] = "Sản phẩm [{$item['name']}] đã tạm dừng kinh doanh.";
                $hasOutOfStock = true;
                $warnings[] = $item['warning'];
            } elseif ($stock <= 0) {
                $item['is_available'] = false;
                $item['warning'] = "Sản phẩm [{$item['name']}] hiện đã hết hàng.";
                $hasOutOfStock = true;
                $warnings[] = $item['warning'];
            } elseif ($itemQty > $stock) {
                $item['is_available'] = false;
                $item['warning'] = "Sản phẩm [{$item['name']}] chỉ còn {$stock} món trong kho (bạn đang chọn {$itemQty}).";
                $hasOutOfStock = true;
                $warnings[] = $item['warning'];
            } else {
                $item['is_available'] = true;
            }

            $lineTotal = $itemQty * $price;
            $item['line_total'] = $lineTotal;

            $subtotal += $lineTotal;
            $totalQuantity += $itemQty;
        }
        unset($item);

        $shippingFee = 0.0; // Miễn phí vận chuyển toàn quốc theo Luxury Wellness Spa SRS
        $totalPrice = $subtotal + $shippingFee;

        return [
            'cart_id'         => (int) $cart['id'],
            'items'           => $items,
            'item_count'      => count($items),
            'total_quantity'  => $totalQuantity,
            'subtotal'        => $subtotal,
            'shipping_fee'    => $shippingFee,
            'total_price'     => $totalPrice,
            'has_out_of_stock'=> $hasOutOfStock,
            'warnings'        => $warnings
        ];
    }

    /**
     * Thêm sản phẩm vào giỏ hàng
     */
    public function addItem(int $productId, int $quantity = 1): array
    {
        if ($quantity <= 0) {
            return ['success' => false, 'message' => 'Số lượng sản phẩm thêm vào giỏ phải lớn hơn 0.'];
        }

        $product = $this->productModel->findById($productId);
        if (!$product || $product['status'] !== 'active') {
            return ['success' => false, 'message' => 'Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.'];
        }

        $stock = (int) $product['stock_quantity'];
        if ($stock <= 0) {
            return ['success' => false, 'message' => "Rất tiếc, sản phẩm [{$product['name']}] hiện đã hết hàng trong kho."];
        }

        $cart = $this->getCurrentCart();
        $cartId = (int) $cart['id'];

        // Lấy số lượng sản phẩm này đã có trong giỏ hàng hiện tại (nếu có)
        $existingItems = $this->cartModel->getCartItems($cartId);
        $currentInCart = 0;
        foreach ($existingItems as $it) {
            if ((int)$it['product_id'] === $productId) {
                $currentInCart = (int)$it['quantity'];
                break;
            }
        }

        $totalRequested = $currentInCart + $quantity;
        if ($totalRequested > $stock) {
            $availableToAdd = max(0, $stock - $currentInCart);
            if ($availableToAdd <= 0) {
                return [
                    'success' => false,
                    'message' => "Bạn đã có {$currentInCart} món trong giỏ hàng. Kho chỉ còn {$stock} món nên không thể thêm tiếp."
                ];
            }
            return [
                'success' => false,
                'message' => "Kho chỉ còn {$stock} món. Bạn có thể thêm tối đa thêm {$availableToAdd} món vào giỏ hàng."
            ];
        }

        $this->cartModel->addOrUpdateItem($cartId, $productId, $quantity);

        return [
            'success'        => true,
            'message'        => "Đã thêm [{$product['name']}] vào giỏ hàng thành công!",
            'total_quantity' => $this->cartModel->getTotalQuantity($cartId)
        ];
    }

    /**
     * Cập nhật số lượng của một mục trong giỏ
     */
    public function updateQuantity(int $itemId, int $quantity): array
    {
        $cart = $this->getCurrentCart();
        $cartId = (int) $cart['id'];

        if ($quantity <= 0) {
            $this->cartModel->removeItem($cartId, $itemId);
            return [
                'success' => true,
                'message' => 'Đã xóa sản phẩm khỏi giỏ hàng.'
            ];
        }

        // Lấy thông tin item để kiểm tra tồn kho
        $items = $this->cartModel->getCartItems($cartId);
        $targetItem = null;
        foreach ($items as $it) {
            if ((int)$it['item_id'] === $itemId) {
                $targetItem = $it;
                break;
            }
        }

        if (!$targetItem) {
            return ['success' => false, 'message' => 'Mục giỏ hàng không tồn tại.'];
        }

        $stock = (int) $targetItem['stock_quantity'];
        if ($quantity > $stock) {
            return [
                'success' => false,
                'message' => "Rất tiếc, kho chỉ còn {$stock} món cho sản phẩm [{$targetItem['name']}]."
            ];
        }

        $this->cartModel->updateItemQuantity($cartId, $itemId, $quantity);

        return [
            'success' => true,
            'message' => 'Cập nhật số lượng thành công.'
        ];
    }

    /**
     * Xóa sản phẩm khỏi giỏ hàng
     */
    public function removeItem(int $itemId): array
    {
        $cart = $this->getCurrentCart();
        $cartId = (int) $cart['id'];

        $this->cartModel->removeItem($cartId, $itemId);

        return [
            'success' => true,
            'message' => 'Đã xóa sản phẩm khỏi giỏ hàng.'
        ];
    }

    /**
     * Xóa sạch toàn bộ giỏ hàng
     */
    public function clearCart(): bool
    {
        $cart = $this->getCurrentCart();
        return $this->cartModel->clearCart((int) $cart['id']);
    }

    /**
     * Đếm tổng số lượng món hàng hiện có trong giỏ
     */
    public function getTotalQuantity(): int
    {
        $cart = $this->getCurrentCart();
        return $this->cartModel->getTotalQuantity((int) $cart['id']);
    }
}
