<?php
// app/views/admin/dashboard.php
$flashSuccess = flash('success');
$flashDanger = flash('danger');
$flashWarning = flash('warning');

$rev = $stats['revenue'] ?? [];
$revToday = $rev['today'] ?? ['total' => 0, 'product' => 0, 'service' => 0];
$revWeek = $rev['week'] ?? ['total' => 0, 'product' => 0, 'service' => 0];
$revMonth = $rev['month'] ?? ['total' => 0, 'product' => 0, 'service' => 0];

$orders = $stats['orders'] ?? [];
$appts = $stats['appointments'] ?? [];
$products = $stats['products'] ?? [];
$employees = $stats['employees'] ?? [];
$recentAppts = $stats['recent_activity']['upcoming_appointments'] ?? [];
$recentOrders = $stats['recent_activity']['recent_orders'] ?? [];
$chart14 = $stats['chart_14days'] ?? [];
?>

<?php if ($flashSuccess): ?>
  <div class="alert alert-success" style="margin-bottom: var(--space-lg); background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F; padding:12px 16px; border-radius:var(--radius-sm); font-size:14px;">
    ✔ <?= e($flashSuccess) ?>
  </div>
<?php endif; ?>

<?php if ($flashDanger): ?>
  <div class="alert alert-danger" style="margin-bottom: var(--space-lg); background:#FFF1F0; color:#CF1322; border:1px solid #FFA39E; padding:12px 16px; border-radius:var(--radius-sm); font-size:14px;">
    ✕ <?= e($flashDanger) ?>
  </div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <h1 class="page-title" style="font-family: var(--font-serif); font-size: 1.85rem; color: var(--color-primary-dark); margin-bottom: 4px;">
      Trung Tâm Chỉ Huy Vận Hành
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin: 0;">
      Theo dõi hoạt động kinh doanh, lịch hẹn khách hàng và các tác vụ khẩn cấp trong ngày (<strong><?= date('d/m/Y') ?></strong>).
    </p>
  </div>
  <div class="page-actions" style="display: flex; gap: var(--space-sm);">
    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline btn-sm">🔄 Làm mới</a>
    <a href="<?= base_url('admin/reports') ?>" class="btn btn-primary btn-sm">📊 Báo Cáo Chiến Lược</a>
  </div>
</div>

<!-- 4 KPI Cards -->
<div class="stat-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: var(--space-lg); margin-bottom: var(--space-2xl);">
  
  <!-- KPI 1: Doanh thu hôm nay (Tách Dịch vụ & Sản phẩm) -->
  <div class="stat-card" style="background: #FFFFFF; border-radius: var(--radius-md); padding: var(--space-lg); border-left: 4px solid var(--color-accent-gold); box-shadow: var(--shadow-sm);">
    <div class="stat-header" style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
      <span class="stat-title" style="font-size: 13px; font-weight: 600; color: var(--color-text-muted);">Doanh Thu Hôm Nay</span>
      <span class="stat-icon" style="font-size: 1.25rem;">💰</span>
    </div>
    <div class="stat-value" style="font-family: var(--font-serif); font-size: 1.85rem; font-weight: 700; color: var(--color-primary-dark); margin: 4px 0 10px;">
      <?= format_vnd($revToday['total']) ?>
    </div>
    <div style="font-size: 12.5px; border-top: 1px solid var(--color-border-subtle); padding-top: 8px; display: flex; flex-direction: column; gap: 4px;">
      <div style="display: flex; justify-content: space-between;">
        <span style="color: var(--color-text-muted);">Dịch vụ Spa:</span>
        <strong style="color: var(--color-primary);"><?= format_vnd($revToday['service']) ?></strong>
      </div>
      <div style="display: flex; justify-content: space-between;">
        <span style="color: var(--color-text-muted);">Mỹ phẩm & Kho:</span>
        <strong style="color: #8C703D;"><?= format_vnd($revToday['product']) ?></strong>
      </div>
    </div>
  </div>

  <!-- KPI 2: Lịch hẹn chờ duyệt -->
  <div class="stat-card" style="background: #FFFFFF; border-radius: var(--radius-md); padding: var(--space-lg); border-left: 4px solid #D4A373; box-shadow: var(--shadow-sm);">
    <div class="stat-header" style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
      <span class="stat-title" style="font-size: 13px; font-weight: 600; color: var(--color-text-muted);">Lịch Hẹn Chờ Duyệt (Pending)</span>
      <span class="stat-icon" style="font-size: 1.25rem;">📅</span>
    </div>
    <div class="stat-value" style="font-family: var(--font-serif); font-size: 1.85rem; font-weight: 700; color: #8C703D; margin: 4px 0 10px;">
      <?= (int) ($appts['pending'] ?? 0) ?> <span style="font-size: 14px; font-weight: normal; color: var(--color-text-muted);">ca</span>
    </div>
    <p style="font-size: 12px; color: var(--color-text-muted); margin: 0 0 8px;">
      Tổng số ca trực hôm nay: <strong><?= (int) ($appts['today_total'] ?? 0) ?></strong> ca (<?= (int) ($appts['in_progress'] ?? 0) ?> đang phục vụ).
    </p>
    <div style="border-top: 1px solid var(--color-border-subtle); padding-top: 6px;">
      <a href="<?= base_url('admin/appointments?status=pending') ?>" style="color: #8C703D; font-weight: 600; font-size: 12.5px; text-decoration: none;">Xem danh sách chờ duyệt &rarr;</a>
    </div>
  </div>

  <!-- KPI 3: Đơn hàng chờ xử lý -->
  <div class="stat-card" style="background: #FFFFFF; border-radius: var(--radius-md); padding: var(--space-lg); border-left: 4px solid #4A90E2; box-shadow: var(--shadow-sm);">
    <div class="stat-header" style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
      <span class="stat-title" style="font-size: 13px; font-weight: 600; color: var(--color-text-muted);">Đơn Hàng Chờ Xử Lý</span>
      <span class="stat-icon" style="font-size: 1.25rem;">📦</span>
    </div>
    <div class="stat-value" style="font-family: var(--font-serif); font-size: 1.85rem; font-weight: 700; color: #0958D9; margin: 4px 0 10px;">
      <?= (int) ($orders['pending'] ?? 0) ?> <span style="font-size: 14px; font-weight: normal; color: var(--color-text-muted);">đơn</span>
    </div>
    <p style="font-size: 12px; color: var(--color-text-muted); margin: 0 0 8px;">
      Đang giao: <strong><?= (int) ($orders['processing'] ?? 0) ?></strong> &bull; Đã giao: <strong><?= (int) ($orders['delivered'] ?? 0) ?></strong> đơn.
    </p>
    <div style="border-top: 1px solid var(--color-border-subtle); padding-top: 6px;">
      <a href="<?= base_url('admin/orders') ?>" style="color: #0958D9; font-weight: 600; font-size: 12.5px; text-decoration: none;">Xử lý đơn hàng ngay &rarr;</a>
    </div>
  </div>

  <!-- KPI 4: Cảnh báo tồn kho thấp (<= 5) -->
  <div class="stat-card" style="background: #FFFFFF; border-radius: var(--radius-md); padding: var(--space-lg); border-left: 4px solid #CF1322; box-shadow: var(--shadow-sm);">
    <div class="stat-header" style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
      <span class="stat-title" style="font-size: 13px; font-weight: 600; color: var(--color-text-muted);">Cảnh Báo Tồn Kho (≤ 5)</span>
      <span class="stat-icon" style="font-size: 1.25rem;">⚠️</span>
    </div>
    <div class="stat-value" style="font-family: var(--font-serif); font-size: 1.85rem; font-weight: 700; color: #CF1322; margin: 4px 0 10px;">
      <?= (int) ($products['low_stock'] ?? 0) ?> <span style="font-size: 14px; font-weight: normal; color: var(--color-text-muted);">sản phẩm</span>
    </div>
    <p style="font-size: 12px; color: var(--color-text-muted); margin: 0 0 8px;">
      Đã hết hàng: <strong><?= (int) ($products['out_of_stock'] ?? 0) ?></strong> &bull; Tổng sản phẩm: <strong><?= (int) ($products['active'] ?? 0) ?></strong> món.
    </p>
    <div style="border-top: 1px solid var(--color-border-subtle); padding-top: 6px;">
      <a href="<?= base_url('admin/products') ?>" style="color: #CF1322; font-weight: 600; font-size: 12.5px; text-decoration: none;">Kiểm tra kho &rarr;</a>
    </div>
  </div>

</div>

<!-- 14-Day Revenue Overview Chart (Pure CSS Bar Chart) -->
<div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-2xl); border-radius: var(--radius-md); background: #FFFFFF; box-shadow: var(--shadow-sm);">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-lg); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-xs); flex-wrap: wrap; gap: var(--space-sm);">
    <div>
      <h2 style="font-family: var(--font-serif); font-size: 1.35rem; color: var(--color-primary-dark); margin: 0 0 4px;">
        Biểu Đồ Doanh Thu 14 Ngày Gần Nhất
      </h2>
      <p style="font-size: 12.5px; color: var(--color-text-muted); margin: 0;">
        Phân định doanh thu từ <strong>Dịch vụ Spa</strong> và <strong>Mỹ phẩm bán lẻ</strong> (Chỉ tính dữ liệu đã thanh toán).
      </p>
    </div>
    <div style="display: flex; gap: var(--space-md); font-size: 12.5px;">
      <div style="display: flex; align-items: center; gap: 6px;">
        <span style="width: 12px; height: 12px; background: var(--color-primary, #4A6B5D); border-radius: 2px;"></span>
        <span>Dịch Vụ Spa</span>
      </div>
      <div style="display: flex; align-items: center; gap: 6px;">
        <span style="width: 12px; height: 12px; background: var(--color-accent-gold, #C4A470); border-radius: 2px;"></span>
        <span>Mỹ Phẩm Bán Lẻ</span>
      </div>
    </div>
  </div>

  <!-- Pure CSS Bar Chart -->
  <?php
    $maxRev = 1000000;
    foreach ($chart14 as $item) {
        if ($item['total'] > $maxRev) {
            $maxRev = $item['total'];
        }
    }
  ?>
  <div style="display: flex; align-items: flex-end; justify-content: space-between; gap: 8px; height: 200px; padding: 20px 0 10px; border-bottom: 1px solid var(--color-border-subtle); overflow-x: auto;">
    <?php foreach ($chart14 as $item): ?>
      <?php
        $sHeight = $maxRev > 0 ? max(4, round(($item['serviceRevenue'] / $maxRev) * 140)) : 4;
        $pHeight = $maxRev > 0 ? max(4, round(($item['productRevenue'] / $maxRev) * 140)) : 4;
      ?>
      <div style="flex: 1; min-width: 42px; display: flex; flex-direction: column; align-items: center; gap: 2px; position: relative;" title="<?= e($item['date']) ?>: Dịch vụ <?= format_vnd($item['serviceRevenue']) ?> | Sản phẩm <?= format_vnd($item['productRevenue']) ?> | Tổng <?= format_vnd($item['total']) ?>">
        <div style="display: flex; gap: 2px; align-items: flex-end; height: 150px;">
          <!-- Service Bar -->
          <div style="width: 14px; height: <?= $sHeight ?>px; background-color: var(--color-primary, #4A6B5D); border-radius: 2px 2px 0 0;" title="Dịch vụ: <?= format_vnd($item['serviceRevenue']) ?>"></div>
          <!-- Product Bar -->
          <div style="width: 14px; height: <?= $pHeight ?>px; background-color: var(--color-accent-gold, #C4A470); border-radius: 2px 2px 0 0;" title="Sản phẩm: <?= format_vnd($item['productRevenue']) ?>"></div>
        </div>
        <span style="font-size: 11px; color: var(--color-text-muted); margin-top: 6px; white-space: nowrap;">
          <?= e($item['formatted_date']) ?>
        </span>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- 2 Grids: Upcoming Appointments & Recent Orders -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)); gap: var(--space-xl); margin-bottom: var(--space-2xl);">
  
  <!-- 5 Upcoming Appointments -->
  <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md); background: #FFFFFF; box-shadow: var(--shadow-sm);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-xs);">
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 0;">
        5 Lịch Hẹn Sắp Tới
      </h3>
      <a href="<?= base_url('admin/appointments') ?>" class="btn btn-outline btn-sm">Xem Tất Cả &rarr;</a>
    </div>

    <div class="table-container" style="overflow-x: auto;">
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
        <thead>
          <tr style="border-bottom: 1px solid var(--color-border-subtle); text-align: left; background: var(--color-bg-secondary);">
            <th style="padding: 10px 8px;">Mã Hẹn</th>
            <th style="padding: 10px 8px;">Khách Hàng</th>
            <th style="padding: 10px 8px;">Thời Gian</th>
            <th style="padding: 10px 8px;">Trạng Thái</th>
            <th style="padding: 10px 8px; text-align: right;">Thao Tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentAppts)): ?>
            <tr>
              <td colspan="5" style="padding: var(--space-lg); text-align: center; color: var(--color-text-muted);">
                Chưa có lịch hẹn nào sắp tới trong hệ thống.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentAppts as $apt): ?>
              <tr style="border-bottom: 1px solid var(--color-border-subtle);">
                <td style="padding: 10px 8px; font-family: monospace; font-weight: 700;">
                  <a href="<?= base_url('admin/appointments/detail/' . $apt['id']) ?>" style="color: var(--color-primary-dark);">
                    <?= e($apt['appointment_code']) ?>
                  </a>
                </td>
                <td style="padding: 10px 8px;">
                  <div style="font-weight: 600;"><?= e($apt['customer_name'] ?? 'Khách') ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= e($apt['customer_phone'] ?? '') ?></div>
                </td>
                <td style="padding: 10px 8px;">
                  <div><?= date('d/m/Y', strtotime($apt['appointment_date'])) ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= e(format_time_hi($apt['start_time'])) ?></div>
                </td>
                <td style="padding: 10px 8px;">
                  <?= appointment_status_badge($apt['status']) ?>
                </td>
                <td style="padding: 10px 8px; text-align: right;">
                  <a href="<?= base_url('admin/appointments/detail/' . $apt['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 3px 8px; font-size: 11.5px;">
                    Chi Tiết
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- 5 Recent Orders -->
  <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md); background: #FFFFFF; box-shadow: var(--shadow-sm);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-xs);">
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 0;">
        5 Đơn Hàng Mới Nhất
      </h3>
      <a href="<?= base_url('admin/orders') ?>" class="btn btn-outline btn-sm">Xem Tất Cả &rarr;</a>
    </div>

    <div class="table-container" style="overflow-x: auto;">
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
        <thead>
          <tr style="border-bottom: 1px solid var(--color-border-subtle); text-align: left; background: var(--color-bg-secondary);">
            <th style="padding: 10px 8px;">Mã Đơn</th>
            <th style="padding: 10px 8px;">Khách Hàng</th>
            <th style="padding: 10px 8px;">Tổng Tiền</th>
            <th style="padding: 10px 8px;">Thanh Toán</th>
            <th style="padding: 10px 8px; text-align: right;">Thao Tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentOrders)): ?>
            <tr>
              <td colspan="5" style="padding: var(--space-lg); text-align: center; color: var(--color-text-muted);">
                Chưa có đơn hàng nào trong hệ thống.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentOrders as $ord): ?>
              <tr style="border-bottom: 1px solid var(--color-border-subtle);">
                <td style="padding: 10px 8px; font-family: monospace; font-weight: 700;">
                  <a href="<?= base_url('admin/orders/' . $ord['id']) ?>" style="color: var(--color-primary-dark);">
                    <?= e($ord['order_code']) ?>
                  </a>
                </td>
                <td style="padding: 10px 8px;">
                  <div style="font-weight: 600;"><?= e($ord['customer_name'] ?? 'Khách') ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= e($ord['customer_phone'] ?? '') ?></div>
                </td>
                <td style="padding: 10px 8px; font-weight: 600;">
                  <?= format_vnd($ord['total_price'] ?? 0) ?>
                </td>
                <td style="padding: 10px 8px;">
                  <?= payment_status_badge($ord['payment_status']) ?>
                </td>
                <td style="padding: 10px 8px; text-align: right;">
                  <a href="<?= base_url('admin/orders/' . $ord['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 3px 8px; font-size: 11.5px;">
                    Chi Tiết
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
