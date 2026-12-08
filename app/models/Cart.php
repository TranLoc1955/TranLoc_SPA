<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model Cart - Quản lý giỏ hàng (`carts` và `cart_items`)
 */
class Cart extends Model
{
    protected string $table = 'carts';

    /**
     * Tìm hoặc khởi tạo giỏ hàng cho Customer đã đăng nhập
     */
    public function findOrCreateByUserId(int $userId): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id LIMIT 1";
        $cart = $this->fetch($sql, ['user_id' => $userId]);

        if (!$cart) {
            $insertSql = "INSERT INTO {$this->table} (user_id, session_id, created_at, updated_at)
                          VALUES (:user_id, NULL, NOW(), NOW())";
            $this->execute($insertSql, ['user_id' => $userId]);
            $cartId = (int) $this->lastInsertId();
            $cart = $this->fetch("SELECT * FROM {$this->table} WHERE id = :id", ['id' => $cartId]);
        }

        return $cart;
    }

    /**
     * Tìm hoặc khởi tạo giỏ hàng cho Guest qua session_id
     */
    public function findOrCreateBySessionId(string $sessionId): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE session_id = :session_id AND user_id IS NULL LIMIT 1";
        $cart = $this->fetch($sql, ['session_id' => $sessionId]);

        if (!$cart) {
            $insertSql = "INSERT INTO {$this->table} (user_id, session_id, created_at, updated_at)
                          VALUES (NULL, :session_id, NOW(), NOW())";
            $this->execute($insertSql, ['session_id' => $sessionId]);
            $cartId = (int) $this->lastInsertId();
            $cart = $this->fetch("SELECT * FROM {$this->table} WHERE id = :id", ['id' => $cartId]);
        }

        return $cart;
    }

    /**
     * Hợp nhất giỏ hàng Guest vào giỏ hàng Customer sau khi đăng nhập
     */
    public function mergeGuestCartToUser(string $sessionId, int $userId): void
    {
        $guestCart = $this->fetch("SELECT * FROM {$this->table} WHERE session_id = :session_id AND user_id IS NULL LIMIT 1", [
            'session_id' => $sessionId
        ]);

        if (!$guestCart) {
            return;
        }

        $userCart = $this->fetch("SELECT * FROM {$this->table} WHERE user_id = :user_id LIMIT 1", [
            'user_id' => $userId
        ]);

        if (!$userCart) {
            // Nếu User chưa có giỏ hàng, gán trực tiếp giỏ Guest cho User
            $this->execute("UPDATE {$this->table} SET user_id = :user_id, session_id = NULL, updated_at = NOW() WHERE id = :id", [
                'user_id' => $userId,
                'id'      => $guestCart['id']
            ]);
            return;
        }

        // Nếu cả hai đều có giỏ hàng, hợp nhất cart_items
        $guestItems = $this->fetchAll("SELECT * FROM cart_items WHERE cart_id = :cart_id", [
            'cart_id' => $guestCart['id']
        ]);

        foreach ($guestItems as $item) {
            $existing = $this->fetch("SELECT * FROM cart_items WHERE cart_id = :cart_id AND product_id = :prod_id LIMIT 1", [
                'cart_id' => $userCart['id'],
                'prod_id' => $item['product_id']
            ]);

            if ($existing) {
                // Cộng dồn số lượng
                $this->execute("UPDATE cart_items SET quantity = quantity + :qty, updated_at = NOW() WHERE id = :id", [
                    'qty' => $item['quantity'],
                    'id'  => $existing['id']
                ]);
            } else {
                // Chuyển item sang user cart
                $this->execute("UPDATE cart_items SET cart_id = :user_cart_id, updated_at = NOW() WHERE id = :id", [
                    'user_cart_id' => $userCart['id'],
                    'id'           => $item['id']
                ]);
            }
        }

        // Xóa giỏ hàng guest cũ
        $this->execute("DELETE FROM cart_items WHERE cart_id = :cart_id", ['cart_id' => $guestCart['id']]);
        $this->execute("DELETE FROM {$this->table} WHERE id = :id", ['id' => $guestCart['id']]);
    }

    /**
     * Lấy danh sách sản phẩm trong giỏ kèm thông tin chi tiết từ bảng `products`
     */
    public function getCartItems(int $cartId): array
    {
        $sql = "SELECT ci.id AS item_id, ci.cart_id, ci.product_id, ci.quantity,
                       p.sku, p.name, p.slug, p.price, p.original_price,
                       p.stock_quantity, p.thumbnail, p.status AS product_status,
                       c.name AS category_name,
                       (ci.quantity * p.price) AS subtotal
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.id
                JOIN categories c ON p.category_id = c.id
                WHERE ci.cart_id = :cart_id
                ORDER BY ci.id DESC";

        return $this->fetchAll($sql, ['cart_id' => $cartId]);
    }

    /**
     * Thêm hoặc cập nhật số lượng sản phẩm vào giỏ
     */
    public function addOrUpdateItem(int $cartId, int $productId, int $quantity): bool
    {
        $existing = $this->fetch("SELECT * FROM cart_items WHERE cart_id = :cart_id AND product_id = :prod_id LIMIT 1", [
            'cart_id' => $cartId,
            'prod_id' => $productId
        ]);

        if ($existing) {
            $newQty = (int)$existing['quantity'] + $quantity;
            $sql = "UPDATE cart_items SET quantity = :qty, updated_at = NOW() WHERE id = :id";
            return $this->execute($sql, [
                'qty' => $newQty,
                'id'  => $existing['id']
            ]);
        }

        $sql = "INSERT INTO cart_items (cart_id, product_id, quantity, created_at, updated_at)
                VALUES (:cart_id, :prod_id, :qty, NOW(), NOW())";
        return $this->execute($sql, [
            'cart_id' => $cartId,
            'prod_id' => $productId,
            'qty'     => $quantity
        ]);
    }

    /**
     * Cập nhật chính xác số lượng của một mục giỏ hàng
     */
    public function updateItemQuantity(int $cartId, int $itemId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->removeItem($cartId, $itemId);
        }

        $sql = "UPDATE cart_items SET quantity = :qty, updated_at = NOW() WHERE id = :id AND cart_id = :cart_id";
        return $this->execute($sql, [
            'qty'     => $quantity,
            'id'      => $itemId,
            'cart_id' => $cartId
        ]);
    }

    /**
     * Xóa một sản phẩm khỏi giỏ hàng
     */
    public function removeItem(int $cartId, int $itemId): bool
    {
        $sql = "DELETE FROM cart_items WHERE id = :id AND cart_id = :cart_id";
        return $this->execute($sql, [
            'id'      => $itemId,
            'cart_id' => $cartId
        ]);
    }

    /**
     * Làm trống giỏ hàng (Sau khi hoàn tất đặt hàng)
     */
    public function clearCart(int $cartId): bool
    {
        $sql = "DELETE FROM cart_items WHERE cart_id = :cart_id";
        return $this->execute($sql, ['cart_id' => $cartId]);
    }

    /**
     * Đếm tổng số lượng sản phẩm trong giỏ hàng
     */
    public function getTotalQuantity(int $cartId): int
    {
        $sql = "SELECT COALESCE(SUM(ci.quantity), 0) AS total_qty
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.id
                JOIN categories c ON p.category_id = c.id
                WHERE ci.cart_id = :cart_id";
        $row = $this->fetch($sql, ['cart_id' => $cartId]);
        return (int) ($row['total_qty'] ?? 0);
    }
}
