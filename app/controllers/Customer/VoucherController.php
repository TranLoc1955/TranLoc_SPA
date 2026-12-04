<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Voucher;
use App\Models\VoucherUsage;
use App\Services\VoucherService;

/**
 * Controller Customer\VoucherController - Quản lý Voucher, Khuyến mãi & Lịch sử sử dụng của Khách hàng
 */
class VoucherController extends Controller
{
    protected Voucher $voucherModel;
    protected VoucherUsage $voucherUsageModel;
    protected VoucherService $voucherService;

    public function __construct()
    {
        $this->voucherModel = new Voucher();
        $this->voucherUsageModel = new VoucherUsage();
        $this->voucherService = new VoucherService($this->voucherModel);
    }

    /**
     * Danh sách voucher công khai đang phát hành và có hiệu lực
     * Tuyến đường: [GET] /vouchers
     */
    public function index(): void
    {
        $vouchers = $this->voucherModel->getActivePublicVouchers();

        $this->render('customer/vouchers/index', [
            'pageTitle' => 'Ưu Đãi & Mã Giảm Giá Đặc Quyền — ' . config('app.name', 'TranLoc SPA'),
            'vouchers'  => $vouchers
        ], 'main');
    }

    /**
     * API kiểm tra tính hợp lệ của mã giảm giá và tính số tiền giảm
     * Tuyến đường: [POST] /api/vouchers/validate
     */
    public function validate(): void
    {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Phương thức HTTP không hợp lệ.'], 405);
            return;
        }

        $code = trim((string) $this->input('code', ''));
        $subtotal = (float) $this->input('subtotal', 0);
        $orderType = (string) $this->input('order_type', 'product');

        if (empty($code)) {
            $this->json(['success' => false, 'message' => 'Vui lòng nhập mã giảm giá.'], 422);
            return;
        }

        $userId = is_logged_in() ? (int) session_get('user_id') : null;

        $result = $this->voucherService->validateAndCalculate($code, $subtotal, $userId, $orderType);

        if (!$result['valid']) {
            $this->json([
                'success' => false,
                'message' => $result['message'],
                'code'    => $result['code']
            ], 422);
            return;
        }

        $voucher = $result['voucher'];
        $discountAmount = $result['discount_amount'];
        $finalTotal = max(0, $subtotal - $discountAmount);

        $this->json([
            'success'         => true,
            'message'         => 'Áp dụng mã giảm giá thành công!',
            'voucher'         => [
                'id'                  => (int) $voucher['id'],
                'code'                => $voucher['code'],
                'name'                => $voucher['name'],
                'discount_type'       => $voucher['discount_type'],
                'discount_value'      => (float) $voucher['discount_value'],
                'max_discount_amount' => $voucher['max_discount_amount'] !== null ? (float) $voucher['max_discount_amount'] : null,
                'min_order_value'     => (float) $voucher['min_order_value'],
                'applicable_to'       => $voucher['applicable_to']
            ],
            'discount_amount' => $discountAmount,
            'subtotal'        => $subtotal,
            'final_total'     => $finalTotal
        ]);
    }

    /**
     * Lịch sử các mã giảm giá khách hàng đã sử dụng
     * Tuyến đường: [GET] /account/vouchers
     */
    public function userHistory(): void
    {
        if (!is_logged_in()) {
            session_set('intended_url', 'account/vouchers');
            flash('warning', 'Vui lòng đăng nhập để xem lịch sử mã ưu đãi của bạn.');
            $this->redirect('login');
            return;
        }

        $userId = (int) session_get('user_id');
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $usages = $this->voucherUsageModel->getByUserId($userId, $perPage, $offset);
        $total = $this->voucherUsageModel->countByUserId($userId);
        $totalPages = (int) ceil($total / $perPage);

        $this->render('customer/vouchers/history', [
            'pageTitle'   => 'Mã Ưu Đãi Của Tôi — ' . config('app.name', 'TranLoc SPA'),
            'usages'      => $usages,
            'total'       => $total,
            'page'        => $page,
            'perPage'     => $perPage,
            'totalPages'  => $totalPages
        ], 'main');
    }
}
