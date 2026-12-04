<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('cart') ?>">Giỏ hàng</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Thanh toán</span>
    </nav>
    <h1 style="font-size: 2.25rem; margin-bottom: 0;">Thông Tin Đặt Hàng & Giao Hàng</h1>
  </div>
</div>

<main class="container section">
  <!-- Flash & Validation Errors -->
  <?php if ($flashWarning = flash('warning')): ?>
    <div style="background-color: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #874D00; font-size: 14px;">
      ⚠️ <?= e($flashWarning) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div style="background-color: #FFF2F0; border: 1px solid #FFCCC7; padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 13.5px;">
      <strong>⚠️ Vui lòng kiểm tra lại các thông tin giao hàng:</strong>
      <ul style="margin: 6px 0 0 18px; padding: 0;">
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" action="<?= base_url('checkout/process') ?>" class="checkout-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-xl); align-items: start;">
    <?= csrf_field() ?>

    <!-- CỘT TRÁI: THÔNG TIN GIAO HÀNG & PHƯƠNG THỨC THANH TOÁN -->
    <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
      
      <!-- Card 1: Thông tin người nhận -->
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-xl);">
        <h2 style="font-family: var(--font-serif); font-size: 1.35rem; margin-bottom: var(--space-lg); color: var(--color-primary-dark); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle);">
          1. Thông Tin Người Nhận Hàng
        </h2>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
          <div class="form-group <?= isset($errors['customer_name']) ? 'has-error' : '' ?>">
            <label for="customer_name" class="form-label">Họ và tên người nhận <span class="required">*</span></label>
            <input 
              type="text" 
              id="customer_name" 
              name="customer_name" 
              class="form-input" 
              placeholder="Ví dụ: Hoàng Yến" 
              value="<?= e($old['customer_name'] ?? '') ?>" 
              required
            >
            <?php if (isset($errors['customer_name'])): ?>
              <span class="form-error"><?= e($errors['customer_name']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= isset($errors['customer_phone']) ? 'has-error' : '' ?>">
            <label for="customer_phone" class="form-label">Số điện thoại liên hệ <span class="required">*</span></label>
            <input 
              type="tel" 
              id="customer_phone" 
              name="customer_phone" 
              class="form-input" 
              placeholder="Ví dụ: 0912345678" 
              value="<?= e($old['customer_phone'] ?? '') ?>" 
              required
            >
            <?php if (isset($errors['customer_phone'])): ?>
              <span class="form-error"><?= e($errors['customer_phone']) ?></span>
            <?php endif; ?>
          </div>
        </div>

        <div class="form-group" style="margin-top: var(--space-md);">
          <label for="customer_email" class="form-label">Địa chỉ Email (Nhận mã đơn & hóa đơn)</label>
          <input 
            type="email" 
            id="customer_email" 
            name="customer_email" 
            class="form-input" 
            placeholder="<?= e(config('app.email', 'tranlocqb05@gmail.com')) ?>" 
            value="<?= e($old['customer_email'] ?? '') ?>"
          >
        </div>

        <div class="form-group <?= isset($errors['shipping_address']) ? 'has-error' : '' ?>" style="margin-top: var(--space-md);">
          <label for="shipping_address" class="form-label">Địa chỉ nhận hàng chi tiết <span class="required">*</span></label>
          <textarea 
            id="shipping_address" 
            name="shipping_address" 
            class="form-textarea" 
            rows="3" 
            placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố..." 
            required
          ><?= e($old['shipping_address'] ?? '') ?></textarea>
          <?php if (isset($errors['shipping_address'])): ?>
            <span class="form-error"><?= e($errors['shipping_address']) ?></span>
          <?php endif; ?>
        </div>

        <div class="form-group" style="margin-top: var(--space-md); margin-bottom: 0;">
          <label for="notes" class="form-label">Ghi chú giao hàng (Tùy chọn)</label>
          <input 
            type="text" 
            id="notes" 
            name="notes" 
            class="form-input" 
            placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi đến..." 
            value="<?= e($old['notes'] ?? '') ?>"
          >
        </div>
      </div>

      <!-- Card 2: Phương thức thanh toán -->
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-xl);">
        <h2 style="font-family: var(--font-serif); font-size: 1.35rem; margin-bottom: var(--space-lg); color: var(--color-primary-dark); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle);">
          2. Phương Thức Thanh Toán
        </h2>

        <div style="display: flex; flex-direction: column; gap: var(--space-md);">
          <!-- COD -->
          <label style="display: flex; gap: 12px; align-items: flex-start; padding: 14px 16px; border: 1px solid var(--color-border-default); border-radius: var(--radius-sm); cursor: pointer; background: #FAF9F6;">
            <input 
              type="radio" 
              name="payment_method" 
              value="COD" 
              <?= ($old['payment_method'] ?? 'COD') === 'COD' ? 'checked' : '' ?>
              onchange="toggleBankTransfer(false)"
              style="margin-top: 3px; accent-color: var(--color-primary-dark);"
            >
            <div>
              <strong style="color: var(--color-primary-dark); font-size: 14.5px;">Thanh toán khi nhận hàng (COD)</strong>
              <div style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">
                Quý khách thanh toán tiền mặt trực tiếp cho nhân viên vận chuyển khi nhận kiện hàng.
              </div>
            </div>
          </label>

          <!-- Bank Transfer VietQR -->
          <label style="display: flex; gap: 12px; align-items: flex-start; padding: 14px 16px; border: 1px solid var(--color-border-default); border-radius: var(--radius-sm); cursor: pointer; background: #FAF9F6;">
            <input 
              type="radio" 
              name="payment_method" 
              value="bank_transfer" 
              <?= ($old['payment_method'] ?? '') === 'bank_transfer' ? 'checked' : '' ?>
              onchange="toggleBankTransfer(true)"
              style="margin-top: 3px; accent-color: var(--color-primary-dark);"
            >
            <div>
              <strong style="color: var(--color-primary-dark); font-size: 14.5px;">Chuyển khoản ngân hàng qua VietQR</strong>
              <div style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">
                Chuyển khoản nhanh 24/7 qua Internet Banking. Mã QR và cú pháp chuyển khoản sẽ hiển thị ngay sau khi xác nhận đơn.
              </div>
            </div>
          </label>
        </div>

        <!-- Khung Hướng Dẫn Chuyển Khoản Ngân Hàng -->
        <?php $bankCfg = config('payment.bank_transfer', []); ?>
        <div id="bankTransferNotice" style="display: <?= ($old['payment_method'] ?? '') === 'bank_transfer' ? 'block' : 'none' ?>; margin-top: var(--space-lg); padding: 16px; background: #F8F9F8; border: 1px dashed var(--color-accent-gold); border-radius: var(--radius-sm);">
          <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 13.5px; margin-bottom: 6px;">
            🏦 THÔNG TIN TÀI KHOẢN NGÂN HÀNG <?= e(mb_strtoupper(config('app.name', 'TranLoc SPA'), 'UTF-8')) ?>
          </div>
          <div style="font-size: 13px; color: var(--color-text-muted); line-height: 1.6;">
            &bull; Ngân hàng: <strong><?= e($bankCfg['bank_name'] ?? 'VietComBank') ?> - Chi nhánh <?= e($bankCfg['branch'] ?? 'Đà Nẵng') ?></strong><br>
            &bull; Số tài khoản: <strong style="font-family: monospace; font-size: 14px; color: var(--color-primary-dark);"><?= e($bankCfg['account_number'] ?? '1036646124') ?></strong><br>
            &bull; Tên tài khoản: <strong><?= e($bankCfg['account_holder'] ?? 'TRAN VAN LOC') ?></strong><br>
            &bull; <em>Lưu ý: Mã đơn hàng chính thức sẽ được cấp ngay sau khi quý khách ấn "Xác Nhận Đặt Hàng".</em>
          </div>
        </div>
      </div>
    </div>

    <!-- CỘT PHẢI: TÓM TẮT ĐƠN HÀNG & NÚT XÁC NHẬN -->
    <div>
      <div class="sticky-order-summary" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-xl); box-shadow: var(--shadow-1);">
        <h2 style="font-family: var(--font-serif); font-size: 1.35rem; margin-bottom: var(--space-md); color: var(--color-primary-dark); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle);">
          Kiện Hàng Của Bạn (<?= count($cartDetails['items']) ?>)
        </h2>

        <!-- Danh sách rút gọn các món -->
        <div style="max-height: 260px; overflow-y: auto; margin-bottom: var(--space-md); padding-right: 4px;">
          <?php foreach ($cartDetails['items'] as $it): ?>
            <div style="display: flex; gap: 10px; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px dashed var(--color-border-subtle);">
              <img 
                src="<?= e(product_image_url($it['thumbnail'])) ?>" 
                alt="<?= e($it['name']) ?>" 
                style="width: 44px; height: 44px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle); background: #FAF9F6; flex-shrink: 0;"
                onerror="this.src='<?= product_image_url(null) ?>';"
              >
              <div style="flex: 1; min-width: 0;">
                <div style="font-size: 13.5px; font-weight: 600; color: var(--color-text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                  <?= e($it['name']) ?>
                </div>
                <div style="font-size: 12px; color: var(--color-text-muted);">
                  <?= (int)$it['quantity'] ?> x <?= format_vnd($it['price']) ?>
                </div>
              </div>
              <div style="font-size: 13.5px; font-weight: 700; color: var(--color-primary-dark); white-space: nowrap;">
                <?= format_vnd($it['line_total']) ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-xs); font-size: 14px;">
          <span style="color: var(--color-text-muted);">Tạm tính tiền hàng:</span>
          <strong id="displaySubtotal"><?= format_vnd($cartDetails['subtotal']) ?></strong>
        </div>

        <!-- Khung áp dụng mã Voucher -->
        <div style="margin: var(--space-md) 0; padding: 12px; background: #FAF9F6; border: 1px dashed var(--color-border-subtle); border-radius: 4px;">
          <label style="display: block; font-size: 12px; font-weight: 600; color: var(--color-primary-dark); margin-bottom: 6px;">
            🎟️ Mã Giảm Giá / Voucher Ưu Đãi
          </label>
          <div style="display: flex; gap: 6px;">
            <input 
              type="text" 
              id="voucherInput" 
              name="voucher_code" 
              placeholder="Nhập mã ưu đãi..." 
              value="<?= e($old['voucher_code'] ?? '') ?>"
              style="flex: 1; height: 36px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px; text-transform: uppercase; font-family: monospace; font-weight: 700;"
            >
            <button 
              type="button" 
              id="applyVoucherBtn" 
              onclick="applyVoucher()"
              style="background: var(--color-primary); color: #FFF; border: none; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer;"
            >
              Áp Dụng
            </button>
          </div>
          <div id="voucherMessage" style="font-size: 12px; margin-top: 6px; display: none;"></div>
        </div>

        <div id="voucherDiscountRow" style="display: none; justify-content: space-between; margin-bottom: var(--space-xs); font-size: 14px; color: #389E0D;">
          <span>Giảm giá voucher:</span>
          <strong id="displayDiscount">-0 đ</strong>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-md); font-size: 14px;">
          <span style="color: var(--color-text-muted);">Phí vận chuyển:</span>
          <strong style="color: var(--color-accent-gold);">Miễn phí toàn quốc</strong>
        </div>

        <div style="height: 1px; background: var(--color-border-subtle); margin: var(--space-md) 0;"></div>

        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: var(--space-xl);">
          <span style="font-size: 1.125rem; font-weight: 600;">Tổng thanh toán:</span>
          <span id="displayTotalPrice" style="font-size: 1.625rem; font-weight: 700; color: var(--color-primary-dark);">
            <?= format_vnd($cartDetails['total_price']) ?>
          </span>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg" style="font-size: 15px; margin-bottom: var(--space-sm);">
          🔒 Xác Nhận Đặt Hàng
        </button>

        <a href="<?= base_url('cart') ?>" class="btn btn-outline btn-block" style="text-align: center; font-size: 13px;">
          &larr; Quay lại giỏ hàng
        </a>

        <div style="text-align: center; font-size: 11.5px; color: var(--color-text-muted); margin-top: var(--space-md); line-height: 1.5;">
          ✧ Thông tin giao dịch được bảo mật an toàn 100%<br>
          ✧ Đội ngũ chuyên viên <?= e(config('app.name', 'TranLoc SPA')) ?> sẽ liên hệ xác nhận đơn
        </div>
      </div>
    </div>
  </form>
</main>

<script>
  function toggleBankTransfer(show) {
    const el = document.getElementById('bankTransferNotice');
    if (el) {
      el.style.display = show ? 'block' : 'none';
    }
  }

  const baseSubtotal = <?= (float)$cartDetails['subtotal'] ?>;

  function applyVoucher() {
    const code = document.getElementById('voucherInput').value.trim();
    const msgEl = document.getElementById('voucherMessage');
    const discountRow = document.getElementById('voucherDiscountRow');
    const discountEl = document.getElementById('displayDiscount');
    const totalEl = document.getElementById('displayTotalPrice');

    if (!code) {
      msgEl.style.display = 'block';
      msgEl.style.color = '#CF1322';
      msgEl.innerText = 'Vui lòng nhập mã voucher.';
      return;
    }

    fetch('<?= base_url("api/vouchers/validate") ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({
        code: code,
        subtotal: baseSubtotal,
        order_type: 'product'
      })
    })
    .then(res => res.json())
    .then(data => {
      msgEl.style.display = 'block';
      if (data.success) {
        msgEl.style.color = '#274916';
        msgEl.innerText = '✓ ' + data.message + ' (Tiết kiệm ' + new Intl.NumberFormat('vi-VN').format(data.discount_amount) + ' đ)';
        discountRow.style.display = 'flex';
        discountEl.innerText = '-' + new Intl.NumberFormat('vi-VN').format(data.discount_amount) + ' đ';
        totalEl.innerText = new Intl.NumberFormat('vi-VN').format(data.final_total) + ' đ';
      } else {
        msgEl.style.color = '#CF1322';
        msgEl.innerText = '✕ ' + (data.message || 'Mã giảm giá không hợp lệ.');
        discountRow.style.display = 'none';
        discountEl.innerText = '-0 đ';
        totalEl.innerText = new Intl.NumberFormat('vi-VN').format(baseSubtotal) + ' đ';
      }
    })
    .catch(err => {
      console.error(err);
      msgEl.style.display = 'block';
      msgEl.style.color = '#CF1322';
      msgEl.innerText = 'Có lỗi xảy ra khi kiểm tra mã voucher.';
    });
  }

  document.addEventListener('DOMContentLoaded', function() {
    const inputVal = document.getElementById('voucherInput').value.trim();
    if (inputVal !== '') {
      applyVoucher();
    }
  });
</script>
