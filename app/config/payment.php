<?php
/**
 * ==============================================================================
 * TranLoc SPA - CẤU HÌNH PHƯƠNG THỨC THANH TOÁN (PAYMENT CONFIGURATION)
 * Quản lý tập trung thông tin tài khoản ngân hàng và chính sách thanh toán
 * ==============================================================================
 */

return [
    // 1. Cấu hình Chuyển khoản ngân hàng (Bank Transfer / VietQR)
    'bank_transfer' => [
        'bank_name'       => env('BANK_NAME', 'VietComBank'),
        'bank_code'       => env('BANK_CODE', 'VCB'),
        'branch'          => env('BANK_BRANCH', 'Đà Nẵng'),
        'account_number'  => env('BANK_ACCOUNT_NUMBER', '1036646124'),
        'account_holder'  => env('BANK_ACCOUNT_HOLDER', 'TRAN VAN LOC'),
        'transfer_prefix' => env('BANK_TRANSFER_PREFIX', 'Tran Loc SPA'),
        'is_demo'         => false,
        'instructions'    => 'Quý khách vui lòng chuyển khoản đúng số tiền và nội dung ghi chú theo hướng dẫn để hệ thống đối soát nhanh chóng trong vòng 15-30 phút.',
    ],

    // 2. Cấu hình Thanh toán tiền mặt khi nhận hàng (Cash on Delivery - COD)
    'cod' => [
        'enabled'      => true,
        'title'        => 'Thanh toán tiền mặt khi nhận hàng (COD)',
        'description'  => 'Quý khách thanh toán trực tiếp số tiền tương ứng cho nhân viên giao hàng sau khi đã kiểm tra kiện hàng niêm phong.',
        'instructions' => 'Vui lòng chuẩn bị sẵn tiền mặt khi nhận hàng. Đơn hàng sẽ được nhân viên Spa xác nhận qua điện thoại trước khi bàn giao đơn vị vận chuyển.',
    ]
];
