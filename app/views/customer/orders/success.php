<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('products') ?>">Sản phẩm</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Đặt hàng thành công</span>
    </nav>
  </div>
</div>

<main class="container section">
  <div class="card" style="max-width: 680px; margin: 0 auto; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-2xl); text-align: center; box-shadow: var(--shadow-1);">
    
    <div style="width: 64px; height: 64px; background: #F6FFED; border: 2px solid #52C41A; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: var(--space-md);">
      ✓
    </div>

    <h1 style="font-family: var(--font-serif); font-size: 2rem; color: var(--color-primary-dark); margin-bottom: 6px;">
      Đặt Hàng Thành Công!
    </h1>
    <p style="color: var(--color-text-muted); font-size: 14.5px; margin-bottom: var(--space-xl);">
      Cảm ơn quý khách đã tin tưởng và lựa chọn các liệu pháp chăm sóc sức khỏe &amp; sắc đẹp của <strong><?= e(config('app.name', 'TranLoc SPA')) ?></strong>.
    </p>

    <div style="background: #FAF9F6; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); text-align: left; margin-bottom: var(--space-xl);">
      <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
        <span style="color: var(--color-text-muted);">Mã đơn hàng:</span>
        <strong style="color: var(--color-primary-dark); font-family: monospace; font-size: 15px;"><?= e($order['order_code']) ?></strong>
      </div>
      <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
        <span style="color: var(--color-text-muted);">Người nhận hàng:</span>
        <strong><?= e($order['customer_name']) ?> &bull; <?= e($order['customer_phone']) ?></strong>
      </div>
      <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
        <span style="color: var(--color-text-muted);">Địa chỉ giao:</span>
        <span style="text-align: right; max-width: 340px;"><?= e($order['shipping_address']) ?></span>
      </div>
      <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
        <span style="color: var(--color-text-muted);">Hình thức thanh toán:</span>
        <strong><?= $order['payment_method'] === 'bank_transfer' ? 'Chuyển khoản ngân hàng (VietQR)' : 'Thanh toán tiền mặt khi nhận hàng (COD)' ?></strong>
      </div>
      <div style="height: 1px; background: var(--color-border-subtle); margin: 10px 0;"></div>
      <div style="display: flex; justify-content: space-between; font-size: 15px;">
        <span style="font-weight: 600;">Tổng thanh toán:</span>
        <strong style="color: var(--color-primary-dark); font-size: 1.25rem;"><?= format_vnd($order['total_price']) ?></strong>
      </div>
    </div>

    <!-- Hướng Dẫn Thanh Toán Nếu Chọn Chuyển Khoản Ngân Hàng -->
    <?php if ($order['payment_method'] === 'bank_transfer'): ?>
      <?php
        $bankCfg = config('payment.bank_transfer', [
            'bank_name'       => 'VietComBank',
            'bank_code'       => 'VCB',
            'branch'          => 'Đà Nẵng',
            'account_number'  => '1036646124',
            'account_holder'  => 'TRAN VAN LOC',
            'transfer_prefix' => 'Tran Loc SPA'
        ]);
        $transferSyntax = trim(($bankCfg['transfer_prefix'] ?? 'Tran Loc SPA') . ' ' . $order['order_code']);
        $qrData = "https://img.vietqr.io/image/" . ($bankCfg['bank_code'] ?? 'VCB') . "-" . ($bankCfg['account_number'] ?? '1036646124') . "-compact2.png?amount=" . (int)$order['total_price'] . "&addInfo=" . urlencode($transferSyntax) . "&accountName=" . urlencode($bankCfg['account_holder'] ?? '');
      ?>
      <div style="background: #FFFFFF; border: 1px dashed var(--color-accent-gold); border-radius: var(--radius-md); padding: var(--space-lg); margin-bottom: var(--space-xl); text-align: center;">
        <h3 style="font-size: 1.1rem; color: var(--color-primary-dark); margin-bottom: 4px;">
          📲 Quét Mã VietQR Chuyển Khoản Nhanh
        </h3>
        <p style="color: var(--color-text-muted); font-size: 13px; margin-bottom: var(--space-md);">
          Mở ứng dụng ngân hàng bất kỳ để quét mã thanh toán tự động điền số tiền và cú pháp
        </p>

        <div style="display: inline-block; padding: 10px; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-sm); margin-bottom: var(--space-md);">
          <img src="<?= e($qrData) ?>" alt="VietQR Payment Code" style="max-width: 220px; width: 100%; display: block;">
        </div>

        <div style="font-size: 13.5px; text-align: left; max-width: 420px; margin: 0 auto var(--space-md); line-height: 1.6; background: #FAF9F6; padding: 12px; border-radius: 4px;">
          <div>Ngân hàng: <strong><?= e($bankCfg['bank_name']) ?></strong></div>
          <div>Số tài khoản: <strong style="font-family: monospace; color: var(--color-primary-dark); font-size: 14px;"><?= e($bankCfg['account_number']) ?></strong></div>
          <div>Chủ tài khoản: <strong><?= e($bankCfg['account_holder']) ?></strong></div>
          <div>Cú pháp chuyển khoản: <strong style="color: #CF1322; font-family: monospace;"><?= e($transferSyntax) ?></strong></div>
        </div>

        <a href="<?= base_url('account/orders/' . $order['id'] . '/payment') ?>" class="btn btn-outline btn-sm">
          💳 Xem Trang Chi Tiết & Gửi Xác Nhận Chuyển Khoản &rarr;
        </a>
      </div>
    <?php endif; ?>

    <div style="display: flex; gap: var(--space-sm); justify-content: center; flex-wrap: wrap;">
      <a href="<?= base_url('account/orders/' . $order['id']) ?>" class="btn btn-primary" style="min-width: 170px;">
        📦 Theo Dõi Đơn Hàng
      </a>
      <a href="<?= base_url('products') ?>" class="btn btn-outline" style="min-width: 160px;">
        🌿 Tiếp Tục Mua Sắm
      </a>
    </div>
  </div>
</main>
