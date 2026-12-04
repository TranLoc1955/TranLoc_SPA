<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('account') ?>">Tài khoản</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Lịch sử đơn hàng</span>
    </nav>
    <h1 style="font-size: 2.25rem; margin-bottom: 0;">Lịch Sử Đơn Hàng Của Bạn</h1>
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

  <div class="account-layout" style="display: grid; grid-template-columns: 260px 1fr; gap: var(--space-xl); align-items: start;">
    
    <!-- Account Left Sidebar Menu -->
    <aside class="account-sidebar" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-1);">
      <div style="text-align: center; padding-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); margin-bottom: var(--space-md);">
        <?php component('customer/sidebar-avatar'); ?>
        <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 15px;">
          <?= e(session_get('user_name')) ?>
        </div>
        <span style="font-size: 11.5px; color: var(--color-accent-gold); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
          Khách Hàng Thành Viên
        </span>
      </div>

      <nav style="display: flex; flex-direction: column; gap: 4px;">
        <a href="<?= base_url('account/orders') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; font-weight: 700; background: #F4F6F3; color: var(--color-primary-dark); border-radius: var(--radius-sm);">
          📦 Đơn Hàng Của Tôi
        </a>
        <a href="<?= base_url('appointments') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          📅 Lịch Hẹn Dịch Vụ
        </a>
        <a href="<?= base_url('account/reviews') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          ⭐ Đánh Giá Của Tôi
        </a>
        <a href="<?= base_url('cart') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          🛍️ Giỏ Hàng (<?= cart_count() ?>)
        </a>
      </nav>
    </aside>

    <!-- Content: Orders Table / Empty State -->
    <div>
      <?php if (empty($orders)): ?>
        <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-3xl); text-align: center;">
          <div style="font-size: 2.5rem; margin-bottom: var(--space-sm);">📦</div>
          <h2 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: var(--space-xs);">Quý khách chưa có đơn hàng nào</h2>
          <p style="color: var(--color-text-muted); font-size: 14px; max-width: 440px; margin: 0 auto var(--space-lg);">
            Hãy ghé thăm danh mục mỹ phẩm hữu cơ và tinh dầu trị liệu để chọn lựa những món quà chăm sóc sức khỏe tuyệt vời nhất.
          </p>
          <a href="<?= base_url('products') ?>" class="btn btn-primary">
            Khám Phá Sản Phẩm Ngay
          </a>
        </div>
      <?php else: ?>
        <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-1);">
          <div style="padding: 16px 20px; border-bottom: 1px solid var(--color-border-subtle); display: flex; justify-content: space-between; align-items: center; background: #FCFCFC;">
            <strong style="color: var(--color-primary-dark); font-size: 1.1rem; font-family: var(--font-serif);">
              Tất Cả Đơn Hàng (<?= (int)$totalItems ?>)
            </strong>
          </div>

          <div class="table-container" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse;">
              <thead>
                <tr style="background-color: var(--color-bg-secondary); border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
                  <th style="padding: 12px 16px;">Mã Đơn</th>
                  <th style="padding: 12px 16px;">Ngày Đặt</th>
                  <th style="padding: 12px 16px;">Người Nhận</th>
                  <th style="padding: 12px 16px; text-align: right;">Tổng Tiền</th>
                  <th style="padding: 12px 16px; text-align: center;">Trạng Thái</th>
                  <th style="padding: 12px 16px; text-align: center;">Thanh Toán</th>
                  <th style="padding: 12px 16px; text-align: right;">Thao Tác</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($orders as $ord): ?>
                  <tr style="border-bottom: 1px solid var(--color-border-subtle);">
                    <td style="padding: 14px 16px; font-family: monospace; font-weight: 700; color: var(--color-primary-dark);">
                      <?= e($ord['order_code']) ?>
                    </td>
                    <td style="padding: 14px 16px; font-size: 13px; color: var(--color-text-muted);">
                      <?= format_date($ord['created_at'], 'd/m/Y H:i') ?>
                    </td>
                    <td style="padding: 14px 16px; font-size: 13.5px;">
                      <div><?= e($ord['customer_name']) ?></div>
                      <div style="font-size: 12px; color: var(--color-text-muted);"><?= e($ord['customer_phone']) ?></div>
                    </td>
                    <td style="padding: 14px 16px; text-align: right; white-space: nowrap;">
                      <strong style="color: var(--color-primary-dark); font-size: 14.5px;">
                        <?= format_vnd($ord['total_price']) ?>
                      </strong>
                    </td>
                    <td style="padding: 14px 16px; text-align: center;">
                      <?php
                        $st = $ord['status'];
                        $badgeClass = match($st) {
                            'pending'    => 'background: #FFFBE6; color: #D46B08; border: 1px solid #FFE58F;',
                            'confirmed'  => 'background: #E6F7FF; color: #096DD9; border: 1px solid #91D5FF;',
                            'processing' => 'background: #F0F5FF; color: #2F54EB; border: 1px solid #ADC6FF;',
                            'shipping'   => 'background: #F9F0FF; color: #722ED1; border: 1px solid #D3ADF7;',
                            'delivered'  => 'background: #F6FFED; color: #389E0D; border: 1px solid #B7EB8F;',
                            'cancelled'  => 'background: #FFF1F0; color: #CF1322; border: 1px solid #FFA39E;',
                            default      => 'background: #F5F5F5; color: #595959;'
                        };
                        $statusNames = [
                            'pending'    => 'Chờ xác nhận',
                            'confirmed'  => 'Đã xác nhận',
                            'processing' => 'Đang đóng gói',
                            'shipping'   => 'Đang vận chuyển',
                            'delivered'  => 'Đã giao hàng',
                            'cancelled'  => 'Đã hủy'
                        ];
                      ?>
                      <span style="display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 11.5px; font-weight: 600; <?= $badgeClass ?>">
                        <?= $statusNames[$st] ?? $st ?>
                      </span>
                    </td>
                    <td style="padding: 14px 16px; text-align: center; font-size: 12px;">
                      <?php if ($ord['payment_status'] === 'paid'): ?>
                        <span style="color: #389E0D; font-weight: 600;">✓ Đã thanh toán</span>
                      <?php elseif ($ord['payment_status'] === 'refunded'): ?>
                        <span style="color: #722ED1; font-weight: 600;">↩ Đã hoàn tiền</span>
                      <?php else: ?>
                        <span style="color: #D46B08; font-weight: 500;">Chưa thanh toán</span>
                      <?php endif; ?>
                    </td>
                    <td style="padding: 14px 16px; text-align: right;">
                      <a href="<?= base_url('account/orders/' . $ord['id']) ?>" class="btn btn-outline btn-sm" style="padding: 4px 10px;">
                        Chi Tiết
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <!-- Phân trang -->
          <?php if ($totalPages > 1): ?>
            <div style="padding: 14px 20px; border-top: 1px solid var(--color-border-subtle); display: flex; justify-content: center; gap: 6px;">
              <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="<?= base_url('account/orders?page=' . $p) ?>" class="btn <?= $p === $currentPage ? 'btn-primary' : 'btn-outline' ?> btn-sm" style="min-width: 32px; text-align: center; padding: 4px 10px;">
                  <?= $p ?>
                </a>
              <?php endfor; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>
