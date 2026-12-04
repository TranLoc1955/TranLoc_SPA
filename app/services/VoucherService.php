<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Voucher;
use App\Models\VoucherUsage;
use App\Models\ActivityLog;
use PDO;
use Exception;

/**
 * Service VoucherService - Xử lý nghiệp vụ mã khuyến mãi, kiểm tra điều kiện, tính toán giảm giá và kiểm toán
 */
class VoucherService
{
    protected Voucher $voucherModel;
    protected VoucherUsage $usageModel;
    protected ActivityLog $activityLog;
    protected PDO $db;

    public function __construct(
        ?Voucher $voucherModel = null,
        ?VoucherUsage $usageModel = null,
        ?ActivityLog $activityLog = null,
        ?PDO $db = null
    ) {
        $this->voucherModel = $voucherModel ?? new Voucher();
        $this->usageModel   = $usageModel ?? new VoucherUsage();
        $this->activityLog  = $activityLog ?? new ActivityLog();
        $this->db           = $db ?? Database::getInstance();
    }

    /**
     * Xác thực voucher và tính toán số tiền giảm giá chính xác tại Backend
     * 
     * @param string $code Mã voucher khách nhập
     * @param float $subtotal Tổng tiền hàng trước giảm giá
     * @param int $userId ID khách hàng đăng nhập (0 nếu khách vãng lai)
     * @param string $orderType 'product' hoặc 'service'
     * @return array [valid => bool, voucher => array|null, discount_amount => float, final_total => float, error => string, code => string]
     */
    public function validateAndCalculate(string $code, float $subtotal, int $userId = 0, string $orderType = 'product'): array
    {
        $cleanCode = strtoupper(trim($code));

        if ($cleanCode === '') {
            $msg = 'Vui lòng nhập mã giảm giá.';
            return [
                'valid'           => false,
                'voucher'         => null,
                'discount_amount' => 0.0,
                'final_total'     => $subtotal,
                'error'           => $msg,
                'message'         => $msg,
                'code'            => 'CODE_EMPTY'
            ];
        }

        $voucher = $this->voucherModel->findByCode($cleanCode);

        // 1. Kiểm tra tồn tại
        if (!$voucher) {
            $msg = 'Mã giảm giá không tồn tại hoặc không chính xác.';
            return [
                'valid'           => false,
                'voucher'         => null,
                'discount_amount' => 0.0,
                'final_total'     => $subtotal,
                'error'           => $msg,
                'message'         => $msg,
                'code'            => 'NOT_FOUND'
            ];
        }

        // 2. Kiểm tra trạng thái kích hoạt (Active)
        if ((int)$voucher['is_active'] !== 1) {
            $msg = 'Mã giảm giá này hiện đang tạm dừng áp dụng.';
            return [
                'valid'           => false,
                'voucher'         => $voucher,
                'discount_amount' => 0.0,
                'final_total'     => $subtotal,
                'error'           => $msg,
                'message'         => $msg,
                'code'            => 'INACTIVE'
            ];
        }

        $now = time();
        $start = strtotime($voucher['start_date']);
        $end = strtotime($voucher['end_date']);

        // 3. Kiểm tra ngày bắt đầu
        if ($start > $now) {
            $msg = 'Chương trình ưu đãi này chưa bắt đầu (Hiệu lực từ: ' . date('d/m/Y H:i', $start) . ').';
            return [
                'valid'           => false,
                'voucher'         => $voucher,
                'discount_amount' => 0.0,
                'final_total'     => $subtotal,
                'error'           => $msg,
                'message'         => $msg,
                'code'            => 'NOT_STARTED'
            ];
        }

        // 4. Kiểm tra ngày kết thúc (Hết hạn)
        if ($end < $now) {
            $msg = 'Mã giảm giá này đã hết hạn sử dụng vào ngày ' . date('d/m/Y', $end) . '.';
            return [
                'valid'           => false,
                'voucher'         => $voucher,
                'discount_amount' => 0.0,
                'final_total'     => $subtotal,
                'error'           => $msg,
                'message'         => $msg,
                'code'            => 'EXPIRED'
            ];
        }

        // 5. Kiểm tra tổng số lượt sử dụng toàn hệ thống
        if ((int)$voucher['used_count'] >= (int)$voucher['usage_limit']) {
            $msg = 'Mã giảm giá này đã hết lượt sử dụng.';
            return [
                'valid'           => false,
                'voucher'         => $voucher,
                'discount_amount' => 0.0,
                'final_total'     => $subtotal,
                'error'           => $msg,
                'message'         => $msg,
                'code'            => 'DEPLETED'
            ];
        }

        // 6. Kiểm tra phạm vi áp dụng (Product / Service / All)
        if ($voucher['applicable_to'] !== 'all' && $voucher['applicable_to'] !== $orderType) {
            $typeLabel = $voucher['applicable_to'] === 'product' ? 'đơn mua mỹ phẩm' : 'lịch hẹn dịch vụ Spa';
            $msg = "Mã giảm giá này chỉ áp dụng cho {$typeLabel}.";
            return [
                'valid'           => false,
                'voucher'         => $voucher,
                'discount_amount' => 0.0,
                'final_total'     => $subtotal,
                'error'           => $msg,
                'message'         => $msg,
                'code'            => 'SCOPE_MISMATCH'
            ];
        }

        // 7. Kiểm tra giá trị đơn hàng tối thiểu (Minimum Order Amount)
        $minVal = (float)$voucher['min_order_value'];
        if ($minVal > 0 && $subtotal < $minVal) {
            $formattedMin = number_format($minVal, 0, ',', '.') . ' đ';
            $msg = "Đơn hàng chưa đạt giá trị tối thiểu {$formattedMin} để áp dụng mã giảm giá này.";
            return [
                'valid'           => false,
                'voucher'         => $voucher,
                'discount_amount' => 0.0,
                'final_total'     => $subtotal,
                'error'           => $msg,
                'message'         => $msg,
                'code'            => 'MIN_ORDER_NOT_MET'
            ];
        }

        // 8. Kiểm tra số lần sử dụng của khách hàng cá nhân (Per User Limit)
        if ($userId > 0) {
            $userUsageCount = $this->usageModel->getUserUsageCount((int)$voucher['id'], $userId);
            $perUserLimit = (int)$voucher['per_user_limit'];
            if ($userUsageCount >= $perUserLimit) {
                $msg = "Bạn đã sử dụng hết giới hạn ({$perUserLimit} lần) cho mã giảm giá này.";
                return [
                    'valid'           => false,
                    'voucher'         => $voucher,
                    'discount_amount' => 0.0,
                    'final_total'     => $subtotal,
                    'error'           => $msg,
                    'message'         => $msg,
                    'code'            => 'PER_USER_LIMIT_EXCEEDED'
                ];
            }
        }

        // 9. Tính toán số tiền giảm giá thực tế (Discount Amount)
        $discountAmount = $this->calculateDiscount($voucher, $subtotal);
        $finalTotal = max(0.0, $subtotal - $discountAmount);

        return [
            'valid'           => true,
            'voucher'         => $voucher,
            'discount_amount' => $discountAmount,
            'final_total'     => $finalTotal,
            'message'         => 'Áp dụng mã ưu đãi thành công!',
            'code'            => 'SUCCESS'
        ];
    }

    /**
     * Tính toán số tiền được giảm theo công thức phần trăm hoặc số tiền cố định
     */
    public function calculateDiscount(array $voucher, float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        $type = $voucher['discount_type'];
        $val  = (float)$voucher['discount_value'];
        $discount = 0.0;

        if ($type === 'percentage') {
            // Giảm theo %: (subtotal * value) / 100
            $discount = ($subtotal * $val) / 100.0;
            // Áp dụng mức giảm tối đa nếu có cấu hình
            if (!empty($voucher['max_discount_amount']) && (float)$voucher['max_discount_amount'] > 0) {
                $discount = min($discount, (float)$voucher['max_discount_amount']);
            }
        } elseif ($type === 'fixed') {
            // Giảm số tiền cố định
            $discount = min($val, $subtotal);
        }

        // Không bao giờ giảm vượt quá giá trị đơn hàng
        $discount = min($discount, $subtotal);
        // Làm tròn số tiền thành số nguyên VND
        return (float) max(0, round($discount));
    }

    /**
     * Ghi nhận việc sử dụng voucher trong Transaction (có kiểm tra khóa bi quan và cập nhật có điều kiện)
     */
    public function recordVoucherUsage(
        int $voucherId,
        int $userId,
        float $discountAmount,
        ?int $orderId = null,
        ?int $appointmentId = null,
        ?PDO $db = null
    ): bool {
        $conn = $db ?? $this->db;

        // Cập nhật có điều kiện để chống race condition: chỉ tăng used_count nếu used_count < usage_limit
        $sql = "UPDATE vouchers 
                SET used_count = used_count + 1, updated_at = NOW() 
                WHERE id = :id AND used_count < usage_limit";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['id' => $voucherId]);

        if ($stmt->rowCount() === 0) {
            // Thất bại vì đã bị người khác dùng hết lượt ở cùng thời điểm
            return false;
        }

        // Ghi bản ghi vào voucher_usages
        $sqlUsage = "INSERT INTO voucher_usages (
                        voucher_id, user_id, order_id, appointment_id, discount_amount, used_at
                     ) VALUES (
                        :vid, :uid, :oid, :aid, :disc, NOW()
                     )";
        $uStmt = $conn->prepare($sqlUsage);
        $uStmt->execute([
            'vid'  => $voucherId,
            'uid'  => $userId,
            'oid'  => $orderId,
            'aid'  => $appointmentId,
            'disc' => $discountAmount
        ]);

        return true;
    }

    /**
     * Hoàn lại lượt sử dụng voucher khi đơn hàng bị hủy
     */
    public function rollbackOrderVoucher(int $orderId, ?PDO $db = null): bool
    {
        $conn = $db ?? $this->db;

        // Tìm bản ghi sử dụng theo order_id
        $sql = "SELECT voucher_id, discount_amount FROM voucher_usages WHERE order_id = :oid LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['oid' => $orderId]);
        $usage = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usage) {
            return false; // Đơn không dùng voucher hoặc đã rollback rồi
        }

        $voucherId = (int)$usage['voucher_id'];

        // Giảm số lượt used_count
        $updateSql = "UPDATE vouchers 
                      SET used_count = GREATEST(0, CAST(used_count AS SIGNED) - 1), updated_at = NOW() 
                      WHERE id = :vid";
        $conn->prepare($updateSql)->execute(['vid' => $voucherId]);

        // Xóa bản ghi lịch sử sử dụng
        $delSql = "DELETE FROM voucher_usages WHERE order_id = :oid";
        $conn->prepare($delSql)->execute(['oid' => $orderId]);

        return true;
    }

    /**
     * Hoàn lại lượt sử dụng voucher khi lịch hẹn bị hủy
     */
    public function rollbackAppointmentVoucher(int $appointmentId, ?PDO $db = null): bool
    {
        $conn = $db ?? $this->db;

        $sql = "SELECT voucher_id FROM voucher_usages WHERE appointment_id = :aid LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['aid' => $appointmentId]);
        $usage = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usage) {
            return false;
        }

        $voucherId = (int)$usage['voucher_id'];
        $updateSql = "UPDATE vouchers 
                      SET used_count = GREATEST(0, CAST(used_count AS SIGNED) - 1), updated_at = NOW() 
                      WHERE id = :vid";
        $conn->prepare($updateSql)->execute(['vid' => $voucherId]);

        $delSql = "DELETE FROM voucher_usages WHERE appointment_id = :aid";
        $conn->prepare($delSql)->execute(['aid' => $appointmentId]);

        return true;
    }

    /**
     * Admin tạo mới voucher
     */
    public function createVoucher($arg1, $arg2 = null): array
    {
        if (is_array($arg1)) {
            $data = $arg1;
            $adminId = (int)$arg2;
        } else {
            $adminId = (int)$arg1;
            $data = (array)$arg2;
        }

        $val = $this->validateVoucherForm($data);
        if (!$val['valid']) {
            return [
                'success' => false,
                'message' => $val['error'],
                'error'   => $val['error'],
                'errors'  => $val['errors'] ?? [],
                'code'    => 'VALIDATION_FAILED'
            ];
        }

        // Kiểm tra mã voucher duy nhất
        $code = strtoupper(trim((string)$data['code']));
        if ($this->voucherModel->codeExists($code)) {
            return [
                'success' => false,
                'message' => 'Mã voucher này đã tồn tại trên hệ thống. Vui lòng chọn mã khác.',
                'error'   => 'Mã voucher này đã tồn tại trên hệ thống.',
                'errors'  => ['code' => 'Mã voucher này đã tồn tại trên hệ thống.'],
                'code'    => 'CODE_EXISTS'
            ];
        }

        try {
            $voucherId = $this->voucherModel->create($data);

            if ($adminId > 0) {
                $this->activityLog->log(
                    $adminId,
                    'create',
                    'vouchers',
                    $voucherId,
                    "Admin tạo mã khuyến mãi mới {$code} (" . ($data['name'] ?? '') . ")",
                    null,
                    $data
                );
            }

            return [
                'success'    => true,
                'voucher_id' => $voucherId,
                'message'    => 'Tạo mã voucher khuyến mãi mới thành công!'
            ];
        } catch (Exception $e) {
            error_log('[VoucherService Error] ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Không thể tạo voucher lúc này: ' . $e->getMessage(),
                'error'   => 'Không thể tạo voucher lúc này: ' . $e->getMessage(),
                'code'    => 'DB_ERROR'
            ];
        }
    }

    /**
     * Admin cập nhật voucher
     */
    public function updateVoucher($arg1, $arg2, $arg3 = null): array
    {
        if (is_int($arg1) && is_array($arg2)) {
            $id = $arg1;
            $data = $arg2;
            $adminId = (int)$arg3;
        } elseif (is_int($arg1) && is_int($arg2) && is_array($arg3)) {
            $adminId = $arg1;
            $id = $arg2;
            $data = $arg3;
        } else {
            $id = (int)$arg1;
            $data = (array)$arg2;
            $adminId = (int)$arg3;
        }

        $existing = $this->voucherModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'message' => 'Không tìm thấy voucher.', 'error' => 'Không tìm thấy voucher.', 'code' => 'NOT_FOUND'];
        }

        $val = $this->validateVoucherForm($data, $id);
        if (!$val['valid']) {
            return [
                'success' => false,
                'message' => $val['error'],
                'error'   => $val['error'],
                'errors'  => $val['errors'] ?? [],
                'code'    => 'VALIDATION_FAILED'
            ];
        }

        $code = strtoupper(trim((string)($data['code'] ?? $existing['code'])));
        if ($this->voucherModel->codeExists($code, $id)) {
            return [
                'success' => false,
                'message' => 'Mã voucher này đã bị trùng lặp với voucher khác.',
                'error'   => 'Mã voucher này đã bị trùng lặp với voucher khác.',
                'errors'  => ['code' => 'Mã voucher này đã bị trùng lặp với voucher khác.'],
                'code'    => 'CODE_EXISTS'
            ];
        }

        try {
            $this->voucherModel->update($id, $data);

            if ($adminId > 0) {
                $this->activityLog->log(
                    $adminId,
                    'update',
                    'vouchers',
                    $id,
                    "Admin cập nhật thông tin mã voucher #{$id} ({$code})",
                    $existing,
                    $data
                );
            }

            return [
                'success' => true,
                'message' => 'Cập nhật mã voucher thành công!'
            ];
        } catch (Exception $e) {
            error_log('[VoucherService Error] ' . $e->getMessage());
            return ['success' => false, 'message' => 'Không thể cập nhật voucher: ' . $e->getMessage(), 'error' => 'Không thể cập nhật voucher: ' . $e->getMessage(), 'code' => 'DB_ERROR'];
        }
    }

    /**
     * Admin bật/tắt voucher
     */
    public function toggleVoucher($arg1, $arg2 = null): array
    {
        $id = is_int($arg1) && $arg2 !== null ? $arg1 : (int)$arg1;
        $adminId = (int)($arg2 ?? 0);

        $existing = $this->voucherModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'message' => 'Không tìm thấy voucher.', 'error' => 'Không tìm thấy voucher.', 'code' => 'NOT_FOUND'];
        }

        $this->voucherModel->toggleActive($id);
        $newStatus = $existing['is_active'] ? 'tắt' : 'bật';

        if ($adminId > 0) {
            $this->activityLog->log(
                $adminId,
                'toggle',
                'vouchers',
                $id,
                "Admin {$newStatus} kích hoạt mã voucher {$existing['code']}",
                ['is_active' => $existing['is_active']],
                ['is_active' => !$existing['is_active']]
            );
        }

        return [
            'success' => true,
            'message' => "Đã {$newStatus} hoạt động mã voucher thành công."
        ];
    }

    /**
     * Admin xóa voucher (Safe Delete)
     * Nếu voucher đã có lịch sử sử dụng, không được xóa làm mất dữ liệu lịch sử -> Chuyển sang Inactive
     */
    public function deleteVoucher($arg1, $arg2 = null): array
    {
        $id = (int)$arg1;
        $adminId = (int)($arg2 ?? 0);

        $existing = $this->voucherModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'message' => 'Không tìm thấy voucher.', 'error' => 'Không tìm thấy voucher.', 'code' => 'NOT_FOUND'];
        }

        if ($this->voucherModel->hasUsageHistory($id)) {
            // Đã có giao dịch sử dụng -> chỉ chuyển sang Inactive để bảo toàn tính toàn vẹn dữ liệu
            $this->voucherModel->update($id, ['is_active' => 0]);

            if ($adminId > 0) {
                $this->activityLog->log(
                    $adminId,
                    'deactivate_on_delete',
                    'vouchers',
                    $id,
                    "Voucher {$existing['code']} đã có lịch sử đơn hàng. Hệ thống chuyển sang Inactive thay vì xóa cứng.",
                    ['is_active' => 1],
                    ['is_active' => 0]
                );
            }

            return [
                'success' => true,
                'message' => "Mã voucher '{$existing['code']}' đã có lịch sử giao dịch nên đã được chuyển sang trạng thái Ngừng hoạt động (Inactive) để bảo toàn dữ liệu đối soát."
            ];
        }

        // Chưa từng có lịch sử sử dụng -> Xóa an toàn
        $this->voucherModel->delete($id);

        if ($adminId > 0) {
            $this->activityLog->log(
                $adminId,
                'delete',
                'vouchers',
                $id,
                "Admin xóa vĩnh viễn mã voucher chưa sử dụng {$existing['code']}",
                $existing,
                null
            );
        }

        return [
            'success' => true,
            'message' => "Đã xóa vĩnh viễn mã voucher '{$existing['code']}' thành công."
        ];
    }

    /**
     * Validate dữ liệu form tạo / sửa voucher
     */
    protected function validateVoucherForm(array $data, ?int $id = null): array
    {
        $errors = [];

        $code = trim((string)($data['code'] ?? ''));
        if ($code === '') {
            $errors['code'] = 'Mã voucher không được để trống.';
        } elseif (!preg_match('/^[A-Z0-9_\-]{3,50}$/i', $code)) {
            $errors['code'] = 'Mã voucher chỉ được chứa chữ cái, số, dấu gạch nối và có độ dài từ 3-50 ký tự.';
        }

        $name = trim((string)($data['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'Tên chương trình ưu đãi không được để trống.';
        }

        $type = $data['discount_type'] ?? '';
        if (!in_array($type, ['percentage', 'fixed'], true)) {
            $errors['discount_type'] = 'Loại giảm giá phải là theo phần trăm (percentage) hoặc số tiền cố định (fixed).';
        }

        $val = (float)($data['discount_value'] ?? 0);
        if ($val <= 0) {
            $errors['discount_value'] = 'Giá trị giảm giá phải lớn hơn 0.';
        } elseif ($type === 'percentage' && $val > 100) {
            $errors['discount_value'] = 'Mức giảm giá theo phần trăm không được vượt quá 100%.';
        }

        $minOrder = (float)($data['min_order_value'] ?? 0);
        if ($minOrder < 0) {
            $errors['min_order_value'] = 'Giá trị đơn hàng tối thiểu không được âm.';
        }

        $start = strtotime($data['start_date'] ?? '');
        $end = strtotime($data['end_date'] ?? '');
        if (!$start || !$end) {
            $errors['end_date'] = 'Vui lòng nhập đầy đủ ngày bắt đầu và ngày kết thúc hợp lệ.';
        } elseif ($start >= $end) {
            $errors['end_date'] = 'Ngày bắt đầu phải diễn ra trước ngày kết thúc chương trình.';
        }

        $limit = (int)($data['usage_limit'] ?? 0);
        if ($limit <= 0) {
            $errors['usage_limit'] = 'Giới hạn số lượt sử dụng toàn hệ thống phải lớn hơn 0.';
        }

        $perUser = (int)($data['per_user_limit'] ?? 0);
        if ($perUser <= 0) {
            $errors['per_user_limit'] = 'Giới hạn số lượt dùng cho mỗi khách hàng phải lớn hơn 0.';
        }

        if (!empty($errors)) {
            return [
                'valid'  => false,
                'error'  => reset($errors),
                'errors' => $errors
            ];
        }

        return ['valid' => true];
    }

    public function getVoucherModel(): Voucher
    {
        return $this->voucherModel;
    }

    public function getUsageModel(): VoucherUsage
    {
        return $this->usageModel;
    }
}
