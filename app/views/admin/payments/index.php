<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
  <div>
    <h1 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-primary-dark); margin-bottom: 4px;">
      Quản Lý Thanh Toán & Đối Soát
    </h1>
    <p style="color: var(--color-text-muted); font-size: 13.5px; margin: 0;">
      Theo dõi toàn bộ dòng tiền, giao dịch COD và đối soát sao kê chuyển khoản ngân hàng (VietQR).
    </p>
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

<!-- BỘ LỌC TÌM KIẾM GIAO DỊCH -->
<div class="card" style="margin-bottom: var(--space-xl); padding: var(--space-lg); background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
  <form action="<?= base_url('admin/payments') ?>" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-md); align-items: flex-end;">
    
    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Tìm kiếm từ khóa</label>
      <input 
        type="text" 
        name="search" 
        class="form-control" 
        placeholder="Mã GD, Mã đơn, Tên, SĐT, Mã NH..." 
        value="<?= e($filters['search'] ?? '') ?>"
      >
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Phương thức thanh toán</label>
      <select name="payment_method" class="form-control">
        <option value="">-- Tất cả phương thức --</option>
        <option value="bank_transfer" <?= ($filters['payment_method'] ?? '') === 'bank_transfer' ? 'selected' : '' ?>>Chuyển khoản (VietQR)</option>
        <option value="COD" <?= ($filters['payment_method'] ?? '') === 'COD' ? 'selected' : '' ?>>Tiền mặt khi giao (COD)</option>
      </select>
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Trạng thái thanh toán</label>
      <select name="payment_status" class="form-control">
        <option value="">-- Tất cả trạng thái --</option>
        <option value="pending" <?= ($filters['payment_status'] ?? '') === 'pending' ? 'selected' : '' ?>>Chờ thanh toán (Pending)</option>
        <option value="completed" <?= ($filters['payment_status'] ?? '') === 'completed' ? 'selected' : '' ?>>Đã thanh toán (Completed)</option>
        <option value="failed" <?= ($filters['payment_status'] ?? '') === 'failed' ? 'selected' : '' ?>>Thất bại (Failed)</option>
        <option value="refunded" <?= ($filters['payment_status'] ?? '') === 'refunded' ? 'selected' : '' ?>>Đã hoàn tiền (Refunded)</option>
      </select>
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Từ ngày</label>
      <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from'] ?? '') ?>">
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Đến ngày</label>
      <input type="date" name="date_to" class="form-control" value="<?= e($filters['date_to'] ?? '') ?>">
    </div>

    <div style="display: flex; gap: var(--space-xs);">
      <button type="submit" class="btn btn-primary btn-sm" style="flex: 1;">
        <i data-lucide="filter" style="width: 14px; height: 14px; margin-right: 4px;"></i> Lọc
      </button>
      <a href="<?= base_url('admin/payments') ?>" class="btn btn-outline btn-sm" title="Đặt lại bộ lọc">
        <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
      </a>
    </div>

  </form>
</div>

<!-- BẢNG DANH SÁCH GIAO DỊCH -->
<div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm);">
  <div style="overflow-x: auto;">
    <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
      <thead>
        <tr style="background: #FAF9F6; border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
          <th style="padding: 12px 16px;">Mã Giao Dịch</th>
          <th style="padding: 12px 16px;">Mã Đơn Hàng</th>
          <th style="padding: 12px 16px;">Khách Hàng</th>
          <th style="padding: 12px 16px;">Phương Thức</th>
          <th style="padding: 12px 16px; text-align: right;">Số Tiền</th>
          <th style="padding: 12px 16px; text-align: center;">Trạng Thái</th>
          <th style="padding: 12px 16px;">Mã Đối Soát NH</th>
          <th style="padding: 12px 16px;">Ngày Tạo</th>
          <th style="padding: 12px 16px; text-align: center;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($payments)): ?>
          <?php foreach ($payments as $pay): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              
              <!-- Mã Giao dịch -->
              <td style="padding: 12px 16px; font-weight: 600; font-family: monospace;">
                <a href="<?= base_url('admin/payments/' . $pay['id']) ?>" style="color: var(--color-primary-dark); text-decoration: underline;">
                  <?= e($pay['payment_code']) ?>
                </a>
              </td>

              <!-- Mã Đơn hàng -->
              <td style="padding: 12px 16px;">
                <a href="<?= base_url('admin/orders/' . $pay['order_id']) ?>" style="color: var(--color-accent-gold); font-family: monospace; font-weight: 600;">
                  <?= e($pay['order_code']) ?>
                </a>
              </td>

              <!-- Khách hàng -->
              <td style="padding: 12px 16px;">
                <div style="font-weight: 600;"><?= e($pay['customer_name']) ?></div>
                <div style="font-size: 12px; color: var(--color-text-muted);"><?= e($pay['customer_phone']) ?></div>
              </td>

              <!-- Phương thức -->
              <td style="padding: 12px 16px;">
                <span style="display: inline-flex; align-items: center; gap: 4px; font-weight: 500;">
                  <?= $pay['payment_method'] === 'bank_transfer' ? '📲 VietQR' : '💵 COD' ?>
                </span>
              </td>

              <!-- Số tiền -->
              <td style="padding: 12px 16px; text-align: right; font-weight: 700; color: #CF1322;">
                <?= format_vnd($pay['amount']) ?>
              </td>

              <!-- Trạng thái -->
              <td style="padding: 12px 16px; text-align: center;">
                <?= payment_status_badge($pay['payment_status']) ?>
              </td>

              <!-- Mã đối soát NH -->
              <td style="padding: 12px 16px; font-size: 12.5px;">
                <?php if (!empty($pay['bank_reference'])): ?>
                  <span style="background: #F0F5FF; color: #1D39C4; border: 1px solid #ADC6FF; padding: 2px 6px; border-radius: 4px; font-family: monospace;">
                    <?= e($pay['bank_reference']) ?>
                  </span>
                <?php else: ?>
                  <span style="color: #999;">—</span>
                <?php endif; ?>
              </td>

              <!-- Ngày tạo -->
              <td style="padding: 12px 16px; font-size: 12.5px; color: var(--color-text-muted);">
                <?= date('d/m/Y H:i', strtotime($pay['created_at'])) ?>
              </td>

              <!-- Thao tác -->
              <td style="padding: 12px 16px; text-align: center;">
                <div style="display: flex; gap: 6px; justify-content: center;">
                  <a href="<?= base_url('admin/payments/' . $pay['id']) ?>" class="btn btn-outline btn-sm" title="Xem chi tiết giao dịch">
                    Xem
                  </a>
                  <?php if ($pay['payment_status'] === 'pending'): ?>
                    <form action="<?= base_url('admin/payments/confirm/' . $pay['id']) ?>" method="POST" onsubmit="return confirm('Xác nhận đã nhận đủ <?= format_vnd($pay['amount']) ?> cho đơn hàng <?= e($pay['order_code']) ?>?');">
                      <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                      <button type="submit" class="btn btn-primary btn-sm" title="Duyệt đã nhận tiền">
                        Duyệt
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>

            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" style="padding: 40px; text-align: center; color: var(--color-text-muted);">
              Không tìm thấy giao dịch thanh toán nào phù hợp với bộ lọc.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- PHÂN TRANG -->
  <?php if ($totalPages > 1): ?>
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; border-top: 1px solid var(--color-border-subtle); flex-wrap: wrap; gap: var(--space-sm);">
      <div style="font-size: 13px; color: var(--color-text-muted);">
        Hiển thị trang <?= $page ?> / <?= $totalPages ?> (Tổng cộng <?= $total ?> giao dịch)
      </div>

      <div style="display: flex; gap: 4px;">
        <?php
          $queryParams = $_GET;
          for ($p = 1; $p <= $totalPages; $p++):
            $queryParams['page'] = $p;
            $pageUrl = base_url('admin/payments') . '?' . http_build_query($queryParams);
        ?>
          <a href="<?= $pageUrl ?>" class="btn btn-sm <?= $p === $page ? 'btn-primary' : 'btn-outline' ?>" style="min-width: 32px; text-align: center;">
            <?= $p ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
