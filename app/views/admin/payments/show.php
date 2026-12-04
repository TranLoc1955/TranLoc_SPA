<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
  <div>
    <!-- Breadcrumb -->
    <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 6px;">
      <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a> / 
      <a href="<?= base_url('admin/payments') ?>">Quản lý thanh toán</a> / 
      <span style="color: var(--color-primary-dark); font-weight: 600;">#<?= e($payment['payment_code']) ?></span>
    </div>
    <h1 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-primary-dark); margin: 0;">
      Chi Tiết Giao Dịch #<?= e($payment['payment_code']) ?>
    </h1>
  </div>

  <div style="display: flex; gap: var(--space-xs); align-items: center;">
    <?= payment_status_badge($payment['payment_status']) ?>
    <a href="<?= base_url('admin/payments') ?>" class="btn btn-outline btn-sm">
      &larr; Quay lại danh sách
    </a>
  </div>
</div>

<!-- Flash Messages -->
<?php if ($success = flash_get('success')): ?>
  <div class="alert alert-success" style="margin-bottom: var(--space-lg); display: flex; align-items: center; gap: 8px;">
    <i data-lucide="check-circle" style="color: #2E7D32;"></i>
    <span><?= e($success) ?></span>
  </div>
<?php endif; ?>

<?php if ($error = flash_get('error')): ?>
  <div class="alert alert-danger" style="margin-bottom: var(--space-lg); display: flex; align-items: center; gap: 8px;">
    <i data-lucide="alert-circle" style="color: #CF1322;"></i>
    <span><?= e($error) ?></span>
  </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-xl); align-items: flex-start;">
  
  <!-- CỘT TRÁI: THÔNG TIN CHI TIẾT & ĐƠN HÀNG -->
  <div style="display: flex; flex-direction: column; gap: var(--space-xl);">

    <!-- Card 1: Thông tin thanh toán -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-sm);">
      <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
        💳 Thông Tin Giao Dịch
      </h3>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); font-size: 13.5px; line-height: 1.8;">
        <div>
          <span style="color: var(--color-text-muted);">Mã thanh toán:</span><br>
          <strong style="font-family: monospace; font-size: 14.5px;"><?= e($payment['payment_code']) ?></strong>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Phương thức:</span><br>
          <strong style="color: var(--color-primary-dark);">
            <?= $payment['payment_method'] === 'bank_transfer' ? '📲 Chuyển khoản VietQR' : '💵 Thu tiền mặt khi giao hàng (COD)' ?>
          </strong>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Số tiền giao dịch:</span><br>
          <strong style="font-size: 1.4rem; color: #CF1322; font-family: var(--font-heading);">
            <?= format_vnd($payment['amount']) ?>
          </strong>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Trạng thái hiện tại:</span><br>
          <div><?= payment_status_badge($payment['payment_status']) ?></div>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Mã tham chiếu đối soát NH:</span><br>
          <?php if (!empty($payment['bank_reference'])): ?>
            <code style="background: #F0F5FF; color: #1D39C4; padding: 2px 8px; border-radius: 4px; font-weight: 700;">
              <?= e($payment['bank_reference']) ?>
            </code>
          <?php else: ?>
            <span style="color: #999;">Chưa có</span>
          <?php endif; ?>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Thời gian tạo giao dịch:</span><br>
          <span><?= date('d/m/Y H:i:s', strtotime($payment['created_at'])) ?></span>
        </div>

        <?php if (!empty($payment['confirmed_by_name'])): ?>
          <div>
            <span style="color: var(--color-text-muted);">Người xác nhận:</span><br>
            <strong><?= e($payment['confirmed_by_name']) ?></strong> (<?= e($payment['confirmed_by_email'] ?? '') ?>)
          </div>
          <div>
            <span style="color: var(--color-text-muted);">Thời gian xác nhận:</span><br>
            <strong style="color: #2E7D32;"><?= date('d/m/Y H:i:s', strtotime($payment['confirmed_at'])) ?></strong>
          </div>
        <?php endif; ?>
      </div>

      <!-- Ảnh bằng chứng chuyển khoản nếu có -->
      <?php if (!empty($payment['proof_image'])): ?>
        <div style="margin-top: var(--space-lg); padding-top: var(--space-md); border-top: 1px dashed var(--color-border-subtle);">
          <span style="font-size: 13px; color: var(--color-text-muted); display: block; margin-bottom: 8px;">
            📸 Ảnh chụp biên lai do khách hàng cung cấp:
          </span>
          <a href="<?= e(product_image_url($payment['proof_image'])) ?>" target="_blank" title="Bấm để mở ảnh gốc">
            <img 
              src="<?= e(product_image_url($payment['proof_image'])) ?>" 
              alt="Biên lai chuyển khoản" 
              style="max-width: 280px; max-height: 220px; border-radius: 6px; border: 1px solid var(--color-border-subtle); display: block; box-shadow: var(--shadow-sm);"
            >
          </a>
        </div>
      <?php endif; ?>

      <!-- Nhật ký ghi chú -->
      <?php if (!empty($payment['notes'])): ?>
        <div style="margin-top: var(--space-lg); padding-top: var(--space-md); border-top: 1px dashed var(--color-border-subtle);">
          <span style="font-size: 13px; color: var(--color-text-muted); display: block; margin-bottom: 4px;">
            📝 Nhật ký ghi chú giao dịch:
          </span>
          <pre style="background: #FAFAFA; border: 1px solid var(--color-border-subtle); border-radius: 4px; padding: 10px 14px; font-size: 12.5px; color: #444; white-space: pre-wrap; font-family: inherit; line-height: 1.6; margin: 0;"><?= e($payment['notes']) ?></pre>
        </div>
      <?php endif; ?>
    </div>

    <!-- Card 2: Thông tin đơn hàng liên kết -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-sm);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
        <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-primary-dark); margin: 0;">
          📦 Đơn Hàng Liên Kết #<?= e($payment['order_code']) ?>
        </h3>
        <a href="<?= base_url('admin/orders/' . $payment['order_id']) ?>" class="btn btn-outline btn-sm">
          Mở Đơn Hàng &rarr;
        </a>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); font-size: 13.5px; line-height: 1.7;">
        <div>
          <span style="color: var(--color-text-muted);">Khách hàng nhận hàng:</span><br>
          <strong><?= e($payment['customer_name']) ?></strong>
        </div>
        <div>
          <span style="color: var(--color-text-muted);">Số điện thoại:</span><br>
          <strong><?= e($payment['customer_phone']) ?></strong>
        </div>
        <div>
          <span style="color: var(--color-text-muted);">Email người nhận:</span><br>
          <span><?= e($payment['customer_email'] ?: 'Không cung cấp') ?></span>
        </div>
        <div>
          <span style="color: var(--color-text-muted);">Trạng thái xử lý đơn hàng:</span><br>
          <span class="badge badge-<?= e($payment['order_status']) ?>"><?= ucfirst(e($payment['order_status'])) ?></span>
        </div>
        <div style="grid-column: span 2;">
          <span style="color: var(--color-text-muted);">Địa chỉ giao hàng:</span><br>
          <span><?= e($payment['shipping_address']) ?></span>
        </div>
      </div>
    </div>

  </div>

  <!-- CỘT PHẢI: KHUNG THAO TÁC DUYỆT THANH TOÁN (ACTION CARD) -->
  <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
    
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-sm);">
      <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
        ⚡ Thao Tác Nghiệp Vụ
      </h3>

      <!-- 1. KHI GIAO DỊCH ĐANG CHỜ THANH TOÁN (PENDING) -->
      <?php if ($payment['payment_status'] === 'pending'): ?>
        
        <?php if ($payment['order_status'] === 'cancelled'): ?>
          <div style="background: #FFF1F0; border: 1px solid #FFA39E; border-radius: 4px; padding: 12px; font-size: 13px; color: #CF1322; margin-bottom: var(--space-md);">
            ⚠️ <strong>Đơn hàng đã bị hủy:</strong> Không thể duyệt thanh toán cho đơn hàng đã hủy.
          </div>
        <?php else: ?>
          
          <!-- Form Xác nhận thanh toán -->
          <form action="<?= base_url('admin/payments/confirm/' . $payment['id']) ?>" method="POST" style="margin-bottom: var(--space-xl);">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="confirm_amount" value="<?= (float)$payment['amount'] ?>">

            <div style="background: #F6FFED; border: 1px solid #B7EB8F; border-radius: 6px; padding: 12px; font-size: 13px; color: #1E7E34; margin-bottom: var(--space-md);">
              ✔ <strong>Xác nhận nhận tiền:</strong><br>
              Số tiền: <strong style="font-size: 15px;"><?= format_vnd($payment['amount']) ?></strong><br>
              <span style="font-size: 12px; color: #555;">Đảm bảo đã kiểm tra sao kê ngân hàng hoặc shipper đã nộp tiền trước khi bấm xác nhận.</span>
            </div>

            <div class="form-group" style="margin-bottom: var(--space-md);">
              <label class="form-label" for="admin_note" style="font-size: 12.5px;">Ghi chú đối soát của kế toán (tùy chọn)</label>
              <textarea 
                name="admin_note" 
                id="admin_note" 
                rows="2" 
                class="form-control" 
                placeholder="Ví dụ: Đã khớp sao kê VCB lúc 14:20..."
              ></textarea>
            </div>

            <button 
              type="submit" 
              class="btn btn-primary" 
              style="width: 100%; justify-content: center;"
              onclick="return confirm('Bạn có chắc chắn muốn xác nhận đã nhận đủ <?= format_vnd($payment['amount']) ?> cho đơn hàng này?');"
            >
              <i data-lucide="check" style="width: 16px; height: 16px; margin-right: 6px;"></i>
              Xác Nhận Đã Nhận Đủ Tiền
            </button>
          </form>

          <!-- Form Đánh dấu thất bại / Hủy -->
          <form action="<?= base_url('admin/payments/cancel/' . $payment['id']) ?>" method="POST" style="padding-top: var(--space-md); border-top: 1px dashed var(--color-border-subtle);">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="target_status" value="failed">

            <div class="form-group" style="margin-bottom: var(--space-md);">
              <label class="form-label" for="cancel_reason" style="font-size: 12.5px; color: #CF1322;">
                Đánh dấu Thất Bại (Nếu không nhận được tiền)
              </label>
              <input 
                type="text" 
                name="reason" 
                id="cancel_reason" 
                class="form-control" 
                placeholder="Lý do: Khách không chuyển tiền sau 24h, sai STK..." 
                required
              >
            </div>

            <button 
              type="submit" 
              class="btn btn-outline" 
              style="width: 100%; justify-content: center; color: #CF1322; border-color: #FFA39E;"
              onclick="return confirm('Đánh dấu giao dịch này là Thất bại (Failed)?');"
            >
              ✖ Đánh Dấu Thất Bại
            </button>
          </form>

        <?php endif; ?>

      <!-- 2. KHI GIAO DỊCH ĐÃ THANH TOÁN THÀNH CÔNG (COMPLETED) -->
      <?php elseif ($payment['payment_status'] === 'completed'): ?>

        <div style="background: #F6FFED; border: 1px solid #B7EB8F; border-radius: 6px; padding: 14px; font-size: 13px; color: #2E7D32; margin-bottom: var(--space-lg);">
          <div style="display: flex; align-items: center; gap: 6px; font-weight: 700; margin-bottom: 4px;">
            <i data-lucide="check-circle" style="width: 16px; height: 16px;"></i>
            Giao Dịch Đã Xác Nhận
          </div>
          Xác nhận bởi: <strong><?= e($payment['confirmed_by_name'] ?? 'Hệ thống') ?></strong><br>
          Thời gian: <?= date('d/m/Y H:i:s', strtotime($payment['confirmed_at'])) ?>
        </div>

        <!-- Form Hoàn tiền -->
        <form action="<?= base_url('admin/payments/cancel/' . $payment['id']) ?>" method="POST" style="padding-top: var(--space-md); border-top: 1px dashed var(--color-border-subtle);">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="target_status" value="refunded">

          <div class="form-group" style="margin-bottom: var(--space-md);">
            <label class="form-label" for="refund_reason" style="font-size: 12.5px; color: #1D39C4;">
              Ghi nhận Hoàn Tiền (Refund)
            </label>
            <input 
              type="text" 
              name="reason" 
              id="refund_reason" 
              class="form-control" 
              placeholder="Lý do hoàn tiền: Đổi trả hàng, khách yêu cầu hủy..." 
              required
            >
          </div>

          <button 
            type="submit" 
            class="btn btn-outline" 
            style="width: 100%; justify-content: center; color: #1D39C4; border-color: #ADC6FF;"
            onclick="return confirm('Bạn có chắc chắn muốn ghi nhận hoàn tiền cho giao dịch này?');"
          >
            ↩ Ghi Nhận Hoàn Tiền
          </button>
        </form>

      <!-- 3. KHI GIAO DỊCH THẤT BẠI HOẶC ĐÃ HOÀN TIỀN -->
      <?php else: ?>

        <div style="background: #FAFAFA; border: 1px solid var(--color-border-subtle); border-radius: 6px; padding: 14px; text-align: center; font-size: 13px; color: var(--color-text-muted);">
          Giao dịch này đang ở trạng thái kết thúc (<strong><?= strtoupper($payment['payment_status']) ?></strong>). Không thể thực hiện thêm thao tác xác nhận.
        </div>

      <?php endif; ?>

    </div>

    <!-- Thông tin cấu hình thanh toán nhanh -->
    <div class="card" style="background: #FAF9F6; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-md); font-size: 12.5px; line-height: 1.6;">
      <div style="font-weight: 600; color: var(--color-primary-dark); margin-bottom: 4px;">
        ℹ️ Tài Khoản Thụ Hưởng Spa
      </div>
      <div>Ngân hàng: <?= e($bankConfig['bank_name']) ?></div>
      <div>Số tài khoản: <code style="font-weight: 700;"><?= e($bankConfig['account_number']) ?></code></div>
      <div>Chủ tài khoản: <?= e($bankConfig['account_holder']) ?></div>
      <div>Cú pháp chuẩn: <code style="color: #CF1322;"><?= e($transferSyntax) ?></code></div>
    </div>

  </div>

</div>
