<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Cart;
use App\Services\VoucherService;
use App\Services\NotificationService;
use PDO;
use Exception;
use Throwable;

/**
 * Service OrderService - Quản lý quy trình Đặt hàng, Giao dịch CSDL & Tồn kho
 */
class OrderService
{
    protected Order $orderModel;
    protected OrderItem $orderItemModel;
    protected Payment $paymentModel;
    protected Product $productModel;
    protected Cart $cartModel;
    protected CartService $cartService;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->paymentModel = new Payment();
        $this->productModel = new Product();
        $this->cartModel = new Cart();
        $this->cartService = new CartService();
    }

    /**
     * Xác thực dữ liệu người nhận khi đặt hàng
     */
    public function validateCheckoutData(array $data): array
    {
        $errors = [];

        $name = trim($data['customer_name'] ?? '');
        if ($name === '') {
            $errors['customer_name'] = 'Vui lòng nhập họ và tên người nhận hàng.';
        } elseif (mb_strlen($name) < 2) {
            $errors['customer_name'] = 'Họ và tên người nhận phải có ít nhất 2 ký tự.';
        }

        $phone = trim($data['customer_phone'] ?? '');
        if ($phone === '') {
            $errors['customer_phone'] = 'Vui lòng cung cấp số điện thoại liên hệ.';
        } elseif (!preg_match('/^(0[3|5|7|8|9])[0-9]{8}$/', $phone)) {
            $errors['customer_phone'] = 'Số điện thoại không đúng định dạng hợp lệ của Việt Nam (10 chữ số).';
        }

        $address = trim($data['shipping_address'] ?? '');
        if ($address === '') {
            $errors['shipping_address'] = 'Vui lòng nhập địa chỉ nhận hàng chi tiết.';
        } elseif (mb_strlen($address) < 6) {
            $errors['shipping_address'] = 'Địa chỉ nhận hàng quá ngắn, vui lòng nhập đầy đủ số nhà, tên đường, phường/xã.';
        }

        $paymentMethod = $data['payment_method'] ?? 'COD';
        if (!in_array($paymentMethod, ['COD', 'bank_transfer'], true)) {
            $errors['payment_method'] = 'Phương thức thanh toán được chọn không hợp lệ.';
        }

        return $errors;
    }

    /**
     * Tạo Đơn Hàng Mới (Thực thi Transaction & Pessimistic Locking)
     */
    public function createOrder(int $userId, array $shippingData): array
    {
        // 1. Kiểm tra giỏ hàng hiện tại
        $cartDetails = $this->cartService->getCartDetails();
        if (empty($cartDetails['items'])) {
            return [
                'success' => false,
                'message' => 'Giỏ hàng của quý khách đang trống. Vui lòng chọn sản phẩm trước khi thanh toán.'
            ];
        }

        if ($cartDetails['has_out_of_stock']) {
            return [
                'success' => false,
                'message' => 'Một số sản phẩm trong giỏ hàng hiện đã hết hoặc vượt quá số lượng tồn kho. Vui lòng kiểm tra lại giỏ hàng.',
                'errors'  => $cartDetails['warnings']
            ];
        }

        // 2. Validate thông tin người nhận
        $valErrors = $this->validateCheckoutData($shippingData);
        if (!empty($valErrors)) {
            return [
                'success' => false,
                'message' => 'Vui lòng hoàn thiện đúng và đầy đủ thông tin giao hàng.',
                'errors'  => $valErrors
            ];
        }

        $db = Database::getInstance();
        $db->beginTransaction();

        try {
            $cartItems = $cartDetails['items'];
            $calculatedSubtotal = 0.0;
            $itemsToProcess = [];

            // 3. Khóa hàng và kiểm tra tồn kho bằng FOR UPDATE trong Transaction
            foreach ($cartItems as $cItem) {
                $productId = (int) $cItem['product_id'];
                $requestedQty = (int) $cItem['quantity'];

                $stmt = $db->prepare("SELECT id, name, sku, price, stock_quantity, status 
                                      FROM products 
                                      WHERE id = :id FOR UPDATE");
                $stmt->execute(['id' => $productId]);
                $product = $stmt->fetch();

                if (!$product || $product['status'] !== 'active') {
                    throw new Exception("Sản phẩm [{$cItem['name']}] đã tạm ngừng kinh doanh.");
                }

                $currentStock = (int) $product['stock_quantity'];
                if ($currentStock < $requestedQty) {
                    throw new Exception("Sản phẩm [{$product['name']}] vừa hết hàng hoặc chỉ còn {$currentStock} món trong kho (bạn đặt {$requestedQty} món).");
                }

                $unitPrice = (float) $product['price'];
                $lineTotal = $unitPrice * $requestedQty;
                $calculatedSubtotal += $lineTotal;

                $itemsToProcess[] = [
                    'product_id'   => $product['id'],
                    'product_name' => $product['name'],
                    'product_sku'  => $product['sku'],
                    'unit_price'   => $unitPrice,
                    'quantity'     => $requestedQty,
                    'subtotal'     => $lineTotal
                ];
            }

            // 4. Xử lý Mã Voucher Khuyến Mãi (Nếu có)
            $voucherId = null;
            $voucherCode = null;
            $discountAmount = 0.0;

            if (!empty($shippingData['voucher_code'])) {
                $vCode = strtoupper(trim($shippingData['voucher_code']));
                // Khóa dòng voucher để kiểm tra và cập nhật chống race condition
                $vStmt = $db->prepare("SELECT * FROM vouchers WHERE UPPER(code) = :code FOR UPDATE");
                $vStmt->execute(['code' => $vCode]);
                $voucherRow = $vStmt->fetch(PDO::FETCH_ASSOC);

                if (!$voucherRow) {
                    throw new Exception("Mã giảm giá [{$vCode}] không tồn tại trên hệ thống.");
                }
                if ((int)$voucherRow['is_active'] !== 1) {
                    throw new Exception("Mã giảm giá [{$vCode}] hiện đang tạm dừng áp dụng.");
                }
                $now = time();
                if (strtotime($voucherRow['start_date']) > $now) {
                    throw new Exception("Chương trình ưu đãi cho mã [{$vCode}] chưa bắt đầu.");
                }
                if (strtotime($voucherRow['end_date']) < $now) {
                    throw new Exception("Mã giảm giá [{$vCode}] đã hết hạn sử dụng.");
                }
                if ((int)$voucherRow['used_count'] >= (int)$voucherRow['usage_limit']) {
                    throw new Exception("Mã giảm giá [{$vCode}] vừa hết lượt sử dụng.");
                }
                if ($voucherRow['applicable_to'] !== 'all' && $voucherRow['applicable_to'] !== 'product') {
                    throw new Exception("Mã giảm giá [{$vCode}] không áp dụng cho đơn mua mỹ phẩm.");
                }
                if ((float)$voucherRow['min_order_value'] > 0 && $calculatedSubtotal < (float)$voucherRow['min_order_value']) {
                    throw new Exception("Đơn hàng chưa đạt giá trị tối thiểu " . number_format((float)$voucherRow['min_order_value'], 0, ',', '.') . " đ để áp dụng mã này.");
                }
                if ($userId > 0) {
                    $uUsageStmt = $db->prepare("SELECT COUNT(*) FROM voucher_usages WHERE voucher_id = :vid AND user_id = :uid");
                    $uUsageStmt->execute(['vid' => $voucherRow['id'], 'uid' => $userId]);
                    if ((int)$uUsageStmt->fetchColumn() >= (int)$voucherRow['per_user_limit']) {
                        throw new Exception("Bạn đã sử dụng hết giới hạn lượt áp dụng cho mã giảm giá [{$vCode}].");
                    }
                }

                $voucherService = new VoucherService(null, null, null, $db);
                $discountAmount = $voucherService->calculateDiscount($voucherRow, $calculatedSubtotal);
                $voucherId = (int)$voucherRow['id'];
                $voucherCode = $voucherRow['code'];

                // Cập nhật tăng used_count có điều kiện
                $incStmt = $db->prepare("UPDATE vouchers SET used_count = used_count + 1, updated_at = NOW() WHERE id = :vid AND used_count < usage_limit");
                $incStmt->execute(['vid' => $voucherId]);
                if ($incStmt->rowCount() === 0) {
                    throw new Exception("Mã giảm giá [{$vCode}] vừa hết lượt sử dụng.");
                }
            }

            $shippingFee = 0.0;
            $totalPrice = max(0.0, $calculatedSubtotal - $discountAmount + $shippingFee);

            // 5. Sinh mã đơn hàng duy nhất: ORD-[Ymd]-[5 ký tự ngẫu nhiên]
            $orderCode = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            // 6. Lưu bản ghi Order chính
            $orderStmt = $db->prepare("INSERT INTO orders (
                order_code, user_id, customer_name, customer_phone, customer_email,
                shipping_address, subtotal, voucher_id, voucher_code, discount_amount,
                shipping_fee, total_price, payment_method, payment_status, status,
                is_stock_deducted, notes, created_at, updated_at
            ) VALUES (
                :order_code, :user_id, :customer_name, :customer_phone, :customer_email,
                :shipping_address, :subtotal, :voucher_id, :voucher_code, :discount_amount,
                :shipping_fee, :total_price, :payment_method, :payment_status, 'pending',
                1, :notes, NOW(), NOW()
            )");

            $orderStmt->execute([
                'order_code'       => $orderCode,
                'user_id'          => $userId,
                'customer_name'    => trim($shippingData['customer_name']),
                'customer_phone'   => trim($shippingData['customer_phone']),
                'customer_email'   => !empty($shippingData['customer_email']) ? trim($shippingData['customer_email']) : null,
                'shipping_address' => trim($shippingData['shipping_address']),
                'subtotal'         => $calculatedSubtotal,
                'voucher_id'       => $voucherId,
                'voucher_code'     => $voucherCode,
                'discount_amount'  => $discountAmount,
                'shipping_fee'     => $shippingFee,
                'total_price'      => $totalPrice,
                'payment_method'   => $shippingData['payment_method'],
                'payment_status'   => 'unpaid',
                'notes'            => !empty($shippingData['notes']) ? trim($shippingData['notes']) : null
            ]);

            $orderId = (int) $db->lastInsertId();

            // Nếu có áp dụng voucher, ghi nhận vào voucher_usages
            if ($voucherId) {
                $vuStmt = $db->prepare("INSERT INTO voucher_usages (voucher_id, user_id, order_id, discount_amount, used_at) VALUES (:vid, :uid, :oid, :disc, NOW())");
                $vuStmt->execute([
                    'vid'  => $voucherId,
                    'uid'  => $userId,
                    'oid'  => $orderId,
                    'disc' => $discountAmount
                ]);
            }

            // 7. Lưu bản ghi snapshot Order Items & Trừ tồn kho đồng thời
            $itemStmt = $db->prepare("INSERT INTO order_items (
                order_id, product_id, product_name, product_sku, unit_price, quantity, subtotal, created_at
            ) VALUES (
                :order_id, :product_id, :product_name, :product_sku, :unit_price, :quantity, :subtotal, NOW()
            )");

            $deductStockStmt = $db->prepare("UPDATE products 
                SET stock_quantity = stock_quantity - :deduct_qty,
                    sales_count = sales_count + :sales_qty,
                    updated_at = NOW() 
                WHERE id = :id");

            foreach ($itemsToProcess as $item) {
                $itemStmt->execute([
                    'order_id'     => $orderId,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_sku'  => $item['product_sku'],
                    'unit_price'   => $item['unit_price'],
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $item['subtotal']
                ]);

                $deductStockStmt->execute([
                    'deduct_qty' => $item['quantity'],
                    'sales_qty'  => $item['quantity'],
                    'id'         => $item['product_id']
                ]);
            }

            // 7. Tạo bản ghi giao dịch Payment ban đầu
            $paymentCode = 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            $paymentStmt = $db->prepare("INSERT INTO payments (
                order_id, payment_code, payment_method, amount, payment_status, notes, created_at, updated_at
            ) VALUES (
                :order_id, :payment_code, :payment_method, :amount, 'pending', :notes, NOW(), NOW()
            )");

            $paymentStmt->execute([
                'order_id'       => $orderId,
                'payment_code'   => $paymentCode,
                'payment_method' => $shippingData['payment_method'],
                'amount'         => $totalPrice,
                'notes'          => $shippingData['payment_method'] === 'bank_transfer' 
                    ? "Cú pháp chuyển khoản: {$orderCode}" 
                    : "Thu tiền mặt khi nhận hàng (COD)"
            ]);

            // 8. Làm trống giỏ hàng sau khi đặt hàng thành công
            $cartId = (int) $cartDetails['cart_id'];
            $clearStmt = $db->prepare("DELETE FROM cart_items WHERE cart_id = :cart_id");
            $clearStmt->execute(['cart_id' => $cartId]);

            // Commit Transaction thành công
            $db->commit();

            // Gửi thông báo đặt hàng thành công cho người dùng
            if ($userId > 0) {
                $notifService = new NotificationService();
                $notifService->notifyOrderEvent($userId, $orderId, $orderCode, 'pending');
            }

            return [
                'success'      => true,
                'order_id'     => $orderId,
                'order_code'   => $orderCode,
                'total_price'  => $totalPrice,
                'payment_code' => $paymentCode,
                'message'      => "Đặt hàng thành công! Mã đơn hàng của bạn là [{$orderCode}]."
            ];

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Không thể hoàn tất đơn hàng: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Khách hàng hoặc Admin hủy đơn hàng (Xử lý hoàn lại tồn kho đúng một lần)
     */
    public function cancelOrder(int $orderId, string $reason, ?int $requestUserId = null, bool $isAdmin = false): array
    {
        $order = $this->orderModel->findById($orderId);
        if (!$order) {
            return ['success' => false, 'message' => 'Đơn hàng không tồn tại.'];
        }

        // Nếu là Customer, bắt buộc kiểm tra quyền sở hữu và chỉ cho phép hủy khi đang 'pending'
        if (!$isAdmin) {
            if ((int)$order['user_id'] !== $requestUserId) {
                return ['success' => false, 'message' => 'Bạn không có quyền thao tác trên đơn hàng này.'];
            }
            if ($order['status'] !== 'pending') {
                return [
                    'success' => false,
                    'message' => 'Đơn hàng đã được xác nhận hoặc đang vận chuyển nên không thể tự hủy. Vui lòng liên hệ hotline hỗ trợ.'
                ];
            }
        } else {
            // Admin không thể hủy đơn đã giao thành công (delivered)
            if ($order['status'] === 'delivered') {
                return ['success' => false, 'message' => 'Đơn hàng đã giao thành công không thể chuyển sang trạng thái Hủy.'];
            }
        }

        if ($order['status'] === 'cancelled') {
            return ['success' => false, 'message' => 'Đơn hàng này trước đó đã bị hủy.'];
        }

        $db = Database::getInstance();
        $db->beginTransaction();

        try {
            // Khóa đơn hàng để tránh race condition hoàn tồn kho nhiều lần
            $lockStmt = $db->prepare("SELECT id, status, is_stock_deducted FROM orders WHERE id = :id FOR UPDATE");
            $lockStmt->execute(['id' => $orderId]);
            $currentOrder = $lockStmt->fetch();

            if ($currentOrder['status'] === 'cancelled') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Đơn hàng đã bị hủy trước đó.'];
            }

            // Hoàn lại số lượng tồn kho nếu trước đó đã bị trừ
            if ((int)$currentOrder['is_stock_deducted'] === 1) {
                $items = $this->orderItemModel->getByOrderId($orderId);
                $restoreStmt = $db->prepare("UPDATE products 
                    SET stock_quantity = stock_quantity + :restore_qty,
                        sales_count = GREATEST(0, CAST(sales_count AS SIGNED) - :reduce_sales_qty),
                        updated_at = NOW()
                    WHERE id = :id");

                foreach ($items as $item) {
                    $restoreStmt->execute([
                        'restore_qty'      => (int) $item['quantity'],
                        'reduce_sales_qty' => (int) $item['quantity'],
                        'id'               => (int) $item['product_id']
                    ]);
                }
            }

            // Cập nhật trạng thái đơn hàng sang 'cancelled' và đặt is_stock_deducted = 0
            $cancelStmt = $db->prepare("UPDATE orders 
                SET status = 'cancelled',
                    cancelled_reason = :reason,
                    cancelled_at = NOW(),
                    is_stock_deducted = 0,
                    updated_at = NOW()
                WHERE id = :id");
            $cancelStmt->execute([
                'reason' => trim($reason) ?: 'Khách hàng yêu cầu hủy đơn',
                'id'     => $orderId
            ]);

            // Cập nhật trạng thái giao dịch:
            // Nếu đã hoàn thành (completed) -> đánh dấu đã hoàn tiền (refunded)
            $payStmt = $db->prepare("UPDATE payments SET payment_status = 'refunded', updated_at = NOW() WHERE order_id = :order_id AND payment_status = 'completed'");
            $payStmt->execute(['order_id' => $orderId]);

            // Nếu đang chờ (pending) -> đánh dấu thất bại (failed) vì đơn bị hủy
            $failStmt = $db->prepare("UPDATE payments SET payment_status = 'failed', notes = CONCAT(COALESCE(notes, ''), '\n[Hệ thống] Đơn hàng đã bị hủy bỏ.'), updated_at = NOW() WHERE order_id = :order_id AND payment_status = 'pending'");
            $failStmt->execute(['order_id' => $orderId]);

            // Hoàn lại lượt sử dụng voucher nếu đơn hàng có áp dụng
            $voucherService = new VoucherService(null, null, null, $db);
            $voucherService->rollbackOrderVoucher($orderId, $db);

            $db->commit();

            if (!empty($order['user_id'])) {
                $notifService = new NotificationService();
                $notifService->notifyOrderEvent((int)$order['user_id'], $orderId, $order['order_code'], 'cancelled');
            }

            return [
                'success' => true,
                'message' => "Đã hủy đơn hàng [{$order['order_code']}] thành công và hoàn trả số lượng vào kho hàng."
            ];

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Lỗi khi hủy đơn hàng: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Admin cập nhật trạng thái đơn hàng theo luồng chuẩn
     */
    public function updateOrderStatusByAdmin(int $orderId, string $newStatus, ?string $paymentStatus = null, string $note = ''): array
    {
        $order = $this->orderModel->findById($orderId);
        if (!$order) {
            return ['success' => false, 'message' => 'Đơn hàng không tồn tại.'];
        }

        $validStatuses = ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled'];
        if (!in_array($newStatus, $validStatuses, true)) {
            return ['success' => false, 'message' => 'Trạng thái đơn hàng không hợp lệ.'];
        }

        // Nếu chuyển sang Cancelled thì dùng hàm cancelOrder để bảo đảm hoàn kho an toàn
        if ($newStatus === 'cancelled') {
            return $this->cancelOrder($orderId, $note ?: 'Quản trị viên hủy đơn hàng', null, true);
        }

        $currentStatus = $order['status'];

        // Kiểm tra logic luồng trạng thái
        if ($currentStatus === 'cancelled') {
            return ['success' => false, 'message' => 'Đơn hàng đã hủy không thể mở lại trạng thái khác.'];
        }

        // Quy tắc Prompt 11: Không tự động chuyển thanh toán sang 'paid' khi đơn chuyển sang 'delivered'
        // Chỉ cập nhật payment_status khi Admin xác nhận thanh toán rõ ràng hoặc truyền tham số cụ thể
        $this->orderModel->updateStatus($orderId, $newStatus, $paymentStatus);

        // Cập nhật trạng thái payment tương ứng
        if ($paymentStatus === 'paid') {
            $payment = $this->paymentModel->findByOrderId($orderId);
            if ($payment) {
                $adminId = session_get('user_id');
                $this->paymentModel->updateStatus((int)$payment['id'], 'completed', $adminId ? (int)$adminId : null);
            }
        }

        // Gửi thông báo sự kiện trạng thái đơn hàng tới khách hàng
        if (!empty($order['user_id'])) {
            $notifService = new NotificationService();
            $notifService->notifyOrderEvent((int)$order['user_id'], $orderId, $order['order_code'], $newStatus);
            if ($paymentStatus === 'paid' && !empty($payment)) {
                $notifService->notifyPaymentEvent((int)$order['user_id'], (int)$payment['id'], $order['order_code'], 'paid');
            }
        }

        return [
            'success' => true,
            'message' => "Cập nhật đơn hàng [{$order['order_code']}] sang trạng thái [" . strtoupper($newStatus) . "] thành công!"
        ];
    }
}
