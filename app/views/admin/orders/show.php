<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <div style="margin-bottom: 4px;">
      <a href="<?= base_url('admin/orders') ?>" style="color: var(--color-text-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
        ← Quay lại danh sách đơn hàng
      </a>
    </div>
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px;">
      Chi Tiết Đơn Hàng #<?= e($order['order_code']) ?>
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Thời gian đặt hàng: <strong><?= format_date($order['created_at'], 'H:i:s d/m/Y') ?></strong> &bull;
      Khách hàng: <strong><?= e($order['customer_name']) ?></strong> (<?= e($order['customer_phone']) ?>)
    </p>
  </div>
</div>

<!-- Flash Messages -->
<?php if ($flashSuccess = flash('success')): ?>
  <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 13.5px;">
    ✅ <?= e($flashSuccess) ?>
  </div>
<?php endif; ?>
<?php if ($flashWarning = flash('warning')): ?>
  <div style="background-color: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #874D00; font-size: 13.5px;">
    ⚠️ <?= e($flashWarning) ?>
  </div>
<?php endif; ?>

<!-- Quick Status Management Bar -->
<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-lg); margin-bottom: var(--space-xl);">
  <form method="POST" action="<?= base_url('admin/orders/update-status/' . $order['id']) ?>" style="display: flex; flex-wrap: wrap; gap: var(--space-md); align-items: flex-end;">
    <?= csrf_field() ?>

    <div style="flex: 1.5; min-width: 200px;">
      <label for="order_status" class="form-label">Cập nhật tiến trình đơn hàng</label>
      <select id="order_status" name="status" class="form-select" onchange="checkCancelWarning(this.value)">
        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>1. Chờ xác nhận (Pending)</option>
        <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>2. Đã xác nhận (Confirmed)</option>
        <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>3. Đang đóng gói (Processing)</option>
        <option value="shipping" <?= $order['status'] === 'shipping' ? 'selected' : '' ?>>4. Đang vận chuyển (Shipping)</option>
        <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>5. Đã giao thành công (Delivered)</option>
        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>6. Hủy đơn hàng (Cancelled)</option>
      </select>
    </div>

    <div style="flex: 1.2; min-width: 170px;">
      <label for="payment_status" class="form-label">Trạng thái thanh toán</label>
      <select id="payment_status" name="payment_status" class="form-select">
        <option value="unpaid" <?= $order['payment_status'] === 'unpaid' ? 'selected' : '' ?>>○ Chưa thu tiền (Unpaid)</option>
        <option value="paid" <?= $order['payment_status'] === 'paid' ? 'selected' : '' ?>>● Đã thu tiền (Paid)</option>
        <option value="refunded" <?= $order['payment_status'] === 'refunded' ? 'selected' : '' ?>>↩ Đã hoàn tiền (Refunded)</option>
      </select>
    </div>

    <div style="flex: 2; min-width: 240px;">
      <label for="admin_notes" class="form-label">Ghi chú quản trị / Lý do nếu hủy</label>
      <input type="text" id="admin_notes" name="notes" class="form-input" placeholder="Nhập lý do hoặc mã vận đơn..." value="<?= e($order['cancelled_reason'] ?? '') ?>">
    </div>

    <div>
      <button type="submit" class="btn btn-primary" style="height: 48px; padding: 0 20px;">
        💾 Lưu Cập Nhật
      </button>
    </div>
  </form>

  <div id="cancelWarningAlert" style="display: none; margin-top: var(--space-md); padding: 12px 16px; background: #FFF1F0; border: 1px solid #FFA39E; border-radius: var(--radius-sm); color: #CF1322; font-size: 13px;">
    ⚠️ <strong>Lưu ý quan trọng:</strong> Chuyển đơn hàng sang trạng thái <strong>HỦY ĐƠN (Cancelled)</strong> sẽ kích hoạt tự động hoàn trả số lượng toàn bộ các mặt hàng trong đơn về lại kho hàng <?= e(config('app.name', 'TranLoc SPA')) ?>.
  </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-xl); align-items: start;">
  
  <!-- CỘT TRÁI: DANH SÁCH MẶT HÀNG SNAPSHOT -->
  <div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); overflow: hidden;">
    <div style="padding: 16px 20px; border-bottom: 1px solid var(--color-border-subtle); background: #FCFCFC; display: flex; justify-content: space-between; align-items: center;">
      <h2 style="font-size: 1.15rem; font-family: var(--font-serif); margin: 0; color: var(--color-primary-dark);">
        Danh Sách Mặt Hàng (<?= count($items) ?> món)
      </h2>
      <span style="font-size: 12.5px; color: var(--color-text-muted);">
        Snapshot giá thời điểm đặt: <?= format_date($order['created_at'], 'd/m/Y') ?>
      </span>
    </div>

    <table class="admin-table" style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="background-color: var(--color-bg-secondary); border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
          <th style="padding: 12px 16px; width: 60px;">Hình</th>
          <th style="padding: 12px 16px;">Sản Phẩm & SKU</th>
          <th style="padding: 12px 16px; text-align: right;">Đơn Giá</th>
          <th style="padding: 12px 16px; text-align: center;">SL</th>
          <th style="padding: 12px 16px; text-align: right;">Thành Tiền</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr style="border-bottom: 1px solid var(--color-border-subtle);">
            <td style="padding: 12px 16px; text-align: center;">
              <img 
                src="<?= e(product_image_url($it['thumbnail'])) ?>" 
                alt="<?= e($it['product_name']) ?>" 
                style="width: 44px; height: 44px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle); background: #FAF9F6;"
                onerror="this.src='<?= product_image_url(null) ?>';"
              >
            </td>
            <td style="padding: 12px 16px;">
              <strong style="color: var(--color-primary-dark); font-size: 14px;"><?= e($it['product_name']) ?></strong>
              <div style="font-size: 12px; color: var(--color-text-muted); font-family: monospace;">
                SKU: <?= e($it['product_sku']) ?>
              </div>
            </td>
            <td style="padding: 12px 16px; text-align: right; white-space: nowrap;">
              <?= format_vnd($it['unit_price']) ?>
            </td>
            <td style="padding: 12px 16px; text-align: center; font-weight: 600;">
              <?= (int)$it['quantity'] ?>
            </td>
            <td style="padding: 12px 16px; text-align: right; font-weight: 700; color: var(--color-primary-dark); white-space: nowrap;">
              <?= format_vnd($it['subtotal']) ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div style="padding: 18px 20px; background: #FAF9F6; border-top: 1px solid var(--color-border-subtle);">
      <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 14px;">
        <span style="color: var(--color-text-muted);">Tổng tiền hàng:</span>
        <strong><?= format_vnd($order['subtotal']) ?></strong>
      </div>
      <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 14px;">
        <span style="color: var(--color-text-muted);">Phí vận chuyển:</span>
        <strong style="color: var(--color-accent-gold);">Miễn phí vận chuyển</strong>
      </div>
      <div style="height: 1px; background: var(--color-border-subtle); margin: 10px 0;"></div>
      <div style="display: flex; justify-content: space-between; align-items: baseline; font-size: 15px;">
        <span style="font-weight: 700;">Tổng giá trị đơn hàng:</span>
        <strong style="color: var(--color-primary-dark); font-size: 1.35rem;"><?= format_vnd($order['total_price']) ?></strong>
      </div>
    </div>
  </div>

  <!-- CỘT PHẢI: KHÁCH HÀNG, ĐỊA CHỈ & GIAO DỊCH -->
  <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
    
    <!-- Thông tin người nhận -->
    <div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-lg);">
      <h3 style="font-size: 1.1rem; color: var(--color-primary-dark); margin-bottom: var(--space-sm); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
        Thông Tin Nhận Hàng
      </h3>
      <div style="font-size: 13.5px; line-height: 1.7;">
        <div>Người nhận: <strong><?= e($order['customer_name']) ?></strong></div>
        <div>Số điện thoại: <strong><?= e($order['customer_phone']) ?></strong></div>
        <?php if (!empty($order['customer_email'])): ?>
          <div>Email: <a href="mailto:<?= e($order['customer_email']) ?>"><?= e($order['customer_email']) ?></a></div>
        <?php endif; ?>
        <div>Địa chỉ: <?= e($order['shipping_address']) ?></div>
        <?php if (!empty($order['notes'])): ?>
          <div style="margin-top: 6px; color: var(--color-text-muted); font-style: italic;">
            Ghi chú từ khách: "<?= e($order['notes']) ?>"
          </div>
        <?php endif; ?>
        <?php if (!empty($order['cancelled_at'])): ?>
          <div style="margin-top: 8px; padding: 6px 10px; background: #FFF1F0; border-radius: 4px; color: #CF1322; font-size: 12px;">
            Đã hủy lúc: <?= format_date($order['cancelled_at'], 'H:i:s d/m/Y') ?><br>
            Lý do: <?= e($order['cancelled_reason'] ?? 'Không có') ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Thông tin thanh toán & Đối soát -->
    <div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-lg);">
      <h3 style="font-size: 1.1rem; color: var(--color-primary-dark); margin-bottom: var(--space-sm); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
        Thanh Toán & Giao Dịch
      </h3>
      <div style="font-size: 13.5px; line-height: 1.7;">
        <div>Phương thức: <strong><?= payment_method_label($order['payment_method']) ?></strong></div>
        <div style="margin-top: 4px; margin-bottom: 6px;">Trạng thái: 
          <?= payment_status_badge($payment['payment_status'] ?? $order['payment_status']) ?>
        </div>
        <?php if (!empty($payment)): ?>
          <div style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed var(--color-border-subtle); font-size: 12.5px; color: var(--color-text-muted); line-height: 1.8;">
            <div>Mã giao dịch: <strong style="font-family: monospace; color: var(--color-text-main);"><?= e($payment['payment_code']) ?></strong></div>
            <div>Số tiền giao dịch: <strong><?= format_vnd($payment['amount']) ?></strong></div>
            <?php if (!empty($payment['confirmed_by_name'])): ?>
              <div>Xác nhận bởi: <strong><?= e($payment['confirmed_by_name']) ?></strong></div>
            <?php endif; ?>
            <?php if (!empty($payment['confirmed_at'])): ?>
              <div>Thời gian duyệt: <?= format_date($payment['confirmed_at'], 'H:i d/m/Y') ?></div>
            <?php endif; ?>
            <div style="margin-top: 10px;">
              <a href="<?= base_url('admin/payments/' . $payment['id']) ?>" class="btn btn-outline btn-sm" style="width: 100%; text-align: center;">
                💳 Mở Trang Đối Soát Thanh Toán &rarr;
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
  function checkCancelWarning(val) {
    const alertBox = document.getElementById('cancelWarningAlert');
    if (alertBox) {
      alertBox.style.display = (val === 'cancelled') ? 'block' : 'none';
    }
  }
</script>
