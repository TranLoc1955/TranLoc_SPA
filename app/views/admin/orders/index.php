<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px;">Quản Lý Đơn Hàng & Duyệt Thanh Toán</h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Theo dõi tiến trình xử lý đơn hàng mỹ phẩm, tinh dầu hữu cơ và đối soát trạng thái giao dịch <?= e(config('app.name', 'TranLoc SPA')) ?>.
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

<!-- Filter & Search Toolbar -->
<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-md) var(--space-lg); margin-bottom: var(--space-lg);">
  <form method="GET" action="<?= base_url('admin/orders') ?>" style="display: flex; flex-wrap: wrap; gap: var(--space-md); align-items: flex-end;">
    <div style="flex: 2; min-width: 220px;">
      <label for="filter-search" style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: var(--color-text-muted); margin-bottom: 4px;">
        Tìm kiếm mã đơn hoặc khách hàng
      </label>
      <input 
        type="text" 
        id="filter-search" 
        name="search" 
        class="form-input" 
        style="height: 40px;" 
        placeholder="Nhập mã đơn, tên hoặc số điện thoại..." 
        value="<?= e($filters['search'] ?? '') ?>"
      >
    </div>

    <div style="flex: 1.2; min-width: 160px;">
      <label for="filter-status" style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: var(--color-text-muted); margin-bottom: 4px;">
        Trạng thái đơn hàng
      </label>
      <select id="filter-status" name="status" class="form-select" style="height: 40px;">
        <option value="">-- Tất cả trạng thái --</option>
        <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Chờ xác nhận</option>
        <option value="confirmed" <?= ($filters['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
        <option value="processing" <?= ($filters['status'] ?? '') === 'processing' ? 'selected' : '' ?>>Đang đóng gói</option>
        <option value="shipping" <?= ($filters['status'] ?? '') === 'shipping' ? 'selected' : '' ?>>Đang vận chuyển</option>
        <option value="delivered" <?= ($filters['status'] ?? '') === 'delivered' ? 'selected' : '' ?>>Đã giao hàng</option>
        <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
      </select>
    </div>

    <div style="flex: 1; min-width: 140px;">
      <label for="filter-pay-status" style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: var(--color-text-muted); margin-bottom: 4px;">
        Thanh toán
      </label>
      <select id="filter-pay-status" name="payment_status" class="form-select" style="height: 40px;">
        <option value="">-- Tất cả --</option>
        <option value="unpaid" <?= ($filters['payment_status'] ?? '') === 'unpaid' ? 'selected' : '' ?>>Chưa thanh toán</option>
        <option value="paid" <?= ($filters['payment_status'] ?? '') === 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
        <option value="refunded" <?= ($filters['payment_status'] ?? '') === 'refunded' ? 'selected' : '' ?>>Đã hoàn tiền</option>
      </select>
    </div>

    <div style="flex: 1; min-width: 140px;">
      <label for="filter-method" style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: var(--color-text-muted); margin-bottom: 4px;">
        Phương thức
      </label>
      <select id="filter-method" name="payment_method" class="form-select" style="height: 40px;">
        <option value="">-- Tất cả --</option>
        <option value="COD" <?= ($filters['payment_method'] ?? '') === 'COD' ? 'selected' : '' ?>>Tiền mặt (COD)</option>
        <option value="bank_transfer" <?= ($filters['payment_method'] ?? '') === 'bank_transfer' ? 'selected' : '' ?>>Chuyển khoản (VietQR)</option>
      </select>
    </div>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary btn-sm" style="height: 40px; padding: 0 16px;">
        🔍 Lọc
      </button>
      <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['payment_status']) || !empty($filters['payment_method'])): ?>
        <a href="<?= base_url('admin/orders') ?>" class="btn btn-outline btn-sm" style="height: 40px; line-height: 38px; padding: 0 12px;" title="Xóa bộ lọc">
          ✖ Đặt lại
        </a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- Orders Table -->
<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); overflow: hidden;">
  <div class="admin-table-container">
    <table class="admin-table" style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="background-color: var(--color-bg-secondary); border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
          <th style="padding: 14px 16px;">Mã Đơn Hàng</th>
          <th style="padding: 14px 16px;">Khách Hàng</th>
          <th style="padding: 14px 16px;">Ngày Đặt</th>
          <th style="padding: 14px 16px; text-align: right;">Tổng Tiền</th>
          <th style="padding: 14px 16px; text-align: center;">Hình Thức</th>
          <th style="padding: 14px 16px; text-align: center;">Trạng Thái Đơn</th>
          <th style="padding: 14px 16px; text-align: center;">Thanh Toán</th>
          <th style="padding: 14px 16px; text-align: right; width: 100px;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr>
            <td colspan="8" style="text-align: center; padding: 48px 16px; color: var(--color-text-muted);">
              Không tìm thấy đơn hàng nào phù hợp với bộ lọc hiện tại.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($orders as $ord): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <!-- Mã đơn hàng -->
              <td style="padding: 14px 16px; font-family: monospace; font-size: 13.5px; font-weight: 700; color: var(--color-primary-dark);">
                <?= e($ord['order_code']) ?>
              </td>

              <!-- Khách hàng -->
              <td style="padding: 14px 16px;">
                <strong style="color: var(--color-text-main); font-size: 14px;"><?= e($ord['customer_name']) ?></strong>
                <div style="font-size: 12px; color: var(--color-text-muted);"><?= e($ord['customer_phone']) ?></div>
              </td>

              <!-- Ngày đặt -->
              <td style="padding: 14px 16px; font-size: 13px; color: var(--color-text-muted); white-space: nowrap;">
                <?= format_date($ord['created_at'], 'H:i d/m/Y') ?>
              </td>

              <!-- Tổng tiền -->
              <td style="padding: 14px 16px; text-align: right; white-space: nowrap;">
                <strong style="color: var(--color-primary-dark); font-size: 14.5px;">
                  <?= format_vnd($ord['total_price']) ?>
                </strong>
              </td>

              <!-- Phương thức -->
              <td style="padding: 14px 16px; text-align: center; font-size: 12.5px;">
                <span class="badge" style="background: #F0F2F0; color: var(--color-text-main);">
                  <?= $ord['payment_method'] === 'bank_transfer' ? 'VietQR' : 'COD' ?>
                </span>
              </td>

              <!-- Trạng thái đơn -->
              <td style="padding: 14px 16px; text-align: center;">
                <?php
                  $st = $ord['status'];
                  $badgeStyle = match($st) {
                      'pending'    => 'background: #FFFBE6; color: #D46B08; border: 1px solid #FFE58F;',
                      'confirmed'  => 'background: #E6F7FF; color: #096DD9; border: 1px solid #91D5FF;',
                      'processing' => 'background: #F0F5FF; color: #2F54EB; border: 1px solid #ADC6FF;',
                      'shipping'   => 'background: #F9F0FF; color: #722ED1; border: 1px solid #D3ADF7;',
                      'delivered'  => 'background: #F6FFED; color: #389E0D; border: 1px solid #B7EB8F;',
                      'cancelled'  => 'background: #FFF1F0; color: #CF1322; border: 1px solid #FFA39E;',
                      default      => 'background: #F5F5F5; color: #595959;'
                  };
                  $stLabels = [
                      'pending'    => 'Chờ xác nhận',
                      'confirmed'  => 'Đã xác nhận',
                      'processing' => 'Đang đóng gói',
                      'shipping'   => 'Đang giao hàng',
                      'delivered'  => 'Đã hoàn tất',
                      'cancelled'  => 'Đã hủy'
                  ];
                ?>
                <span style="display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 11.5px; font-weight: 600; <?= $badgeStyle ?>">
                  <?= $stLabels[$st] ?? $st ?>
                </span>
              </td>

              <!-- Trạng thái thanh toán -->
              <td style="padding: 14px 16px; text-align: center; font-size: 12px;">
                <?php if ($ord['payment_status'] === 'paid'): ?>
                  <span style="color: #389E0D; font-weight: 600;">● Đã thu tiền</span>
                <?php elseif ($ord['payment_status'] === 'refunded'): ?>
                  <span style="color: #722ED1; font-weight: 600;">● Đã hoàn tiền</span>
                <?php else: ?>
                  <span style="color: #D46B08; font-weight: 500;">○ Chưa thu tiền</span>
                <?php endif; ?>
              </td>

              <!-- Thao tác -->
              <td style="padding: 14px 16px; text-align: right;">
                <a href="<?= base_url('admin/orders/' . $ord['id']) ?>" class="btn btn-outline btn-sm" style="padding: 4px 10px;" title="Xem chi tiết & Cập nhật đơn">
                  Chi Tiết &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Phân trang -->
  <?php if ($totalPages > 1): ?>
    <div style="padding: 16px 20px; border-top: 1px solid var(--color-border-subtle); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-md); font-size: 13.5px; background: #FCFCFC;">
      <div style="color: var(--color-text-muted);">
        Hiển thị <strong><?= count($orders) ?></strong> trên tổng số <strong><?= (int)$totalItems ?></strong> đơn hàng
      </div>
      <div style="display: flex; gap: 4px; align-items: center;">
        <?php
          $queryParams = $_GET;
          $buildPageUrl = function($pageNum) use ($queryParams) {
              $queryParams['page'] = $pageNum;
              return base_url('admin/orders') . '?' . http_build_query($queryParams);
          };
        ?>

        <?php if ($currentPage > 1): ?>
          <a href="<?= e($buildPageUrl($currentPage - 1)) ?>" class="btn btn-outline btn-sm" style="padding: 4px 10px;">
            « Trước
          </a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <?php if ($i === $currentPage): ?>
            <span class="btn btn-primary btn-sm" style="padding: 4px 10px; min-width: 32px; text-align: center; pointer-events: none;">
              <?= $i ?>
            </span>
          <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
            <a href="<?= e($buildPageUrl($i)) ?>" class="btn btn-outline btn-sm" style="padding: 4px 10px; min-width: 32px; text-align: center;">
              <?= $i ?>
            </a>
          <?php elseif (abs($i - $currentPage) == 3): ?>
            <span style="padding: 0 4px; color: var(--color-text-muted);">...</span>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
          <a href="<?= e($buildPageUrl($currentPage + 1)) ?>" class="btn btn-outline btn-sm" style="padding: 4px 10px;">
            Sau »
          </a>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
