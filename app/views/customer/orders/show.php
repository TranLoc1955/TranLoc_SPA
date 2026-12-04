<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('account/orders') ?>">Đơn hàng của tôi</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">#<?= e($order['order_code']) ?></span>
    </nav>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm);">
      <h1 style="font-size: 2rem; margin-bottom: 0;">Đơn Hàng #<?= e($order['order_code']) ?></h1>
      <a href="<?= base_url('account/orders') ?>" class="btn btn-outline btn-sm">
        &larr; Quay lại danh sách
      </a>
    </div>
  </div>
</div>

<main class="container section">
  <!-- Flash Messages -->
  <?php if ($flashSuccess = flash('success')): ?>
    <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 14px;">
      ✅ <?= e($flashSuccess) ?>
    </div>
  <?php endif; ?>
  <?php if ($flashWarning = flash('warning')): ?>
    <div style="background-color: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #874D00; font-size: 14px;">
      ⚠️ <?= e($flashWarning) ?>
    </div>
  <?php endif; ?>

  <!-- Order Status Header Card -->
  <?php
    $st = $order['status'];
    $statusNames = [
        'pending'    => ['Chờ Xác Nhận', '#D46B08', '#FFFBE6', '#FFE58F', 'Đơn hàng đang chờ nhân viên kiểm tra tồn kho và xác nhận.'],
        'confirmed'  => ['Đã Xác Nhận', '#096DD9', '#E6F7FF', '#91D5FF', 'Đơn hàng đã được xác nhận và chuyển sang bộ phận đóng gói.'],
        'processing' => ['Đang Đóng Gói', '#2F54EB', '#F0F5FF', '#ADC6FF', 'Sản phẩm đang được kiểm tra chất lượng và niêm phong.'],
        'shipping'   => ['Đang Vận Chuyển', '#722ED1', '#F9F0FF', '#D3ADF7', 'Kiện hàng đang được nhân viên vận chuyển giao tới địa chỉ của bạn.'],
        'delivered'  => ['Đã Giao Thành Công', '#389E0D', '#F6FFED', '#B7EB8F', 'Kiện hàng đã được bàn giao thành công. Chúc quý khách trải nghiệm an yên.'],
        'cancelled'  => ['Đã Hủy Đơn', '#CF1322', '#FFF1F0', '#FFA39E', 'Đơn hàng đã bị hủy. ' . (!empty($order['cancelled_reason']) ? 'Lý do: ' . e($order['cancelled_reason']) : '')]
    ];
    $stInfo = $statusNames[$st] ?? ['Không xác định', '#595959', '#F5F5F5', '#D9D9D9', ''];
  ?>
  <div style="background: <?= $stInfo[2] ?>; border: 1px solid <?= $stInfo[3] ?>; border-radius: var(--radius-md); padding: var(--space-lg); margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-md);">
    <div>
      <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: <?= $stInfo[1] ?>; font-weight: 700;">
        TRẠNG THÁI HIỆN TẠI
      </div>
      <div style="font-size: 1.35rem; font-weight: 700; color: <?= $stInfo[1] ?>; margin: 2px 0 4px 0;">
        ● <?= $stInfo[0] ?>
      </div>
      <div style="font-size: 13.5px; color: var(--color-text-main);">
        <?= $stInfo[4] ?>
      </div>
      <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">
        Thời gian đặt hàng: <?= format_date($order['created_at'], 'H:i d/m/Y') ?>
      </div>
    </div>

    <!-- Nút Hủy Đơn Hàng (Nếu trạng thái pending) -->
    <?php if ($order['status'] === 'pending'): ?>
      <div>
        <form method="POST" action="<?= base_url('account/orders/cancel/' . $order['id']) ?>" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này? Toàn bộ số lượng sản phẩm sẽ được hoàn lại vào kho.');">
          <?= csrf_field() ?>
          <input type="hidden" name="cancelled_reason" value="Khách hàng hủy trên hệ thống">
          <button type="submit" class="btn btn-outline btn-sm" style="color: #CF1322; border-color: #FFA39E; background: #FFFFFF;">
            ✕ Hủy Đơn Hàng
          </button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-xl); align-items: start;">
    
    <!-- CỘT TRÁI: DANH SÁCH SẢN PHẨM SNAPSHOT -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-1);">
      <div style="padding: 16px 20px; border-bottom: 1px solid var(--color-border-subtle); background: #FCFCFC;">
        <h2 style="font-family: var(--font-serif); font-size: 1.25rem; margin: 0; color: var(--color-primary-dark);">
          Sản Phẩm Đã Mua (<?= count($items) ?>)
        </h2>
      </div>

      <table class="table" style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background-color: var(--color-bg-secondary); border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
            <th style="padding: 12px 16px;">Sản Phẩm</th>
            <th style="padding: 12px 16px; text-align: right;">Đơn Giá</th>
            <th style="padding: 12px 16px; text-align: center;">Số Lượng</th>
            <th style="padding: 12px 16px; text-align: right;">Thành Tiền</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 14px 16px;">
                <div style="display: flex; gap: 12px; align-items: center;">
                  <img 
                    src="<?= e(product_image_url($it['thumbnail'])) ?>" 
                    alt="<?= e($it['product_name']) ?>" 
                    style="width: 50px; height: 50px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle); background: #FAF9F6; flex-shrink: 0;"
                    onerror="this.src='<?= product_image_url(null) ?>';"
                  >
                  <div>
                    <strong style="color: var(--color-text-main); font-size: 14px;"><?= e($it['product_name']) ?></strong>
                    <div style="font-size: 12px; color: var(--color-text-muted); font-family: monospace;">
                      SKU: <?= e($it['product_sku']) ?>
                    </div>
                    <?php if ($order['status'] === 'delivered'): ?>
                      <div style="margin-top: 6px;">
                        <a href="<?= base_url('account/reviews?tab=pending') ?>" class="btn btn-outline btn-xs" style="font-size: 11px; padding: 3px 8px; color: var(--color-accent-gold); border-color: var(--color-accent-gold); border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                          ⭐ Viết đánh giá
                        </a>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </td>
              <td style="padding: 14px 16px; text-align: right; white-space: nowrap;">
                <?= format_vnd($it['unit_price']) ?>
              </td>
              <td style="padding: 14px 16px; text-align: center;">
                x <?= (int)$it['quantity'] ?>
              </td>
              <td style="padding: 14px 16px; text-align: right; font-weight: 700; color: var(--color-primary-dark); white-space: nowrap;">
                <?= format_vnd($it['subtotal']) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- Tóm tắt số tiền -->
      <div style="padding: 18px 20px; background: #FAF9F6; border-top: 1px solid var(--color-border-subtle);">
        <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 14px;">
          <span style="color: var(--color-text-muted);">Tiền hàng:</span>
          <strong><?= format_vnd($order['subtotal']) ?></strong>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 14px;">
          <span style="color: var(--color-text-muted);">Phí vận chuyển:</span>
          <strong style="color: var(--color-accent-gold);">Miễn phí vận chuyển</strong>
        </div>
        <div style="height: 1px; background: var(--color-border-subtle); margin: 10px 0;"></div>
        <div style="display: flex; justify-content: space-between; align-items: baseline; font-size: 15px;">
          <span style="font-weight: 700;">Tổng thanh toán:</span>
          <strong style="color: var(--color-primary-dark); font-size: 1.35rem;"><?= format_vnd($order['total_price']) ?></strong>
        </div>
      </div>
    </div>

    <!-- CỘT PHẢI: THÔNG TIN GIAO HÀNG & THANH TOÁN -->
    <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
      
      <!-- Thông tin nhận hàng -->
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-1);">
        <h3 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-sm); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
          Thông Tin Người Nhận
        </h3>
        <div style="font-size: 13.5px; line-height: 1.7;">
          <div>Người nhận: <strong><?= e($order['customer_name']) ?></strong></div>
          <div>Điện thoại: <strong><?= e($order['customer_phone']) ?></strong></div>
          <?php if (!empty($order['customer_email'])): ?>
            <div>Email: <?= e($order['customer_email']) ?></div>
          <?php endif; ?>
          <div>Địa chỉ: <?= e($order['shipping_address']) ?></div>
          <?php if (!empty($order['notes'])): ?>
            <div style="margin-top: 6px; color: var(--color-text-muted); font-style: italic;">
              Ghi chú: "<?= e($order['notes']) ?>"
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Thông tin thanh toán -->
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-1);">
        <h3 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-sm); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
          Phương Thức Thanh Toán
        </h3>
        <div style="font-size: 13.5px; line-height: 1.7;">
          <div>Hình thức: <strong><?= payment_method_label($order['payment_method']) ?></strong></div>
          <div style="margin-top: 4px; margin-bottom: 6px;">Trạng thái: 
            <?= payment_status_badge($payment['payment_status'] ?? $order['payment_status']) ?>
          </div>
          <?php if (!empty($payment)): ?>
            <div style="font-size: 12px; color: var(--color-text-muted); font-family: monospace;">
              Mã giao dịch: <strong><?= e($payment['payment_code']) ?></strong>
            </div>
            <?php if (!empty($payment['confirmed_at'])): ?>
              <div style="font-size: 12px; color: #2E7D32;">
                Xác nhận lúc: <?= date('d/m/Y H:i', strtotime($payment['confirmed_at'])) ?>
              </div>
            <?php endif; ?>
          <?php endif; ?>

          <div style="margin-top: var(--space-md); padding-top: var(--space-sm); border-top: 1px dashed var(--color-border-subtle);">
            <a href="<?= base_url('account/orders/' . $order['id'] . '/payment') ?>" class="btn btn-outline btn-sm" style="width: 100%; text-align: center;">
              💳 Chi Tiết & Hướng Dẫn Thanh Toán &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
