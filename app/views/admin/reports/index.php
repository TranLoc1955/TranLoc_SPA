<?php
// app/views/admin/reports/index.php
$selectedRange = $rangeInfo['range'] ?? '14days';
$fromDate = $rangeInfo['from_date'] ?? date('Y-m-d', strtotime('-13 days'));
$toDate = $rangeInfo['to_date'] ?? date('Y-m-d');
$label = $rangeInfo['label'] ?? '14 ngày qua';

// Tìm max revenue trong chartData để tính chiều cao cột tương đối
$maxDailyRev = 1;
foreach ($chartData as $cd) {
    if ($cd['total'] > $maxDailyRev) {
        $maxDailyRev = $cd['total'];
    }
}
?>

<!-- Breadcrumb -->
<nav class="breadcrumb" style="margin-bottom: var(--space-md); font-size: 13px; color: var(--color-text-muted);">
  <a href="<?= base_url('admin/dashboard') ?>">Admin Portal</a> &gt;
  <span style="color: var(--color-primary-dark); font-weight: 600;">Báo Cáo Doanh Thu & Hiệu Suất</span>
</nav>

<!-- Page Header & Action Toolbar -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-xl); flex-wrap: wrap; gap: var(--space-md);">
  <div>
    <h1 style="font-family: var(--font-serif); font-size: 1.85rem; color: var(--color-primary-dark); margin-bottom: var(--space-xs);">
      Báo Cáo Doanh Thu & Hiệu Suất Chiến Lược
    </h1>
    <div style="font-size: 13.5px; color: var(--color-text-muted);">
      Kỳ phân tích: <strong style="color: var(--color-primary-dark); font-size: 14px;"><?= e($label) ?></strong>
      &bull; Doanh thu chỉ ghi nhận từ đơn hàng & lịch hẹn <strong style="color:#1E7E34;">Đã Thanh Toán</strong>.
    </div>
  </div>
  <div>
    <a href="<?= base_url('admin/reports/export?range=' . urlencode($selectedRange) . '&from_date=' . urlencode($fromDate) . '&to_date=' . urlencode($toDate)) ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; padding: 9px 16px;">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Xuất Báo Cáo CSV (Excel)
    </a>
  </div>
</div>

<!-- Date Filter Card -->
<div class="card" style="padding: var(--space-md) var(--space-lg); margin-bottom: var(--space-xl); border-radius: var(--radius-md);">
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-md);">
    
    <!-- Quick Presets -->
    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
      <span style="font-size: 13px; font-weight: 600; color: var(--color-text-muted); margin-right: 4px;">Kỳ nhanh:</span>
      <a href="<?= base_url('admin/reports?range=today') ?>" class="btn <?= $selectedRange === 'today' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 12.5px; padding: 5px 12px;">Hôm nay</a>
      <a href="<?= base_url('admin/reports?range=7days') ?>" class="btn <?= $selectedRange === '7days' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 12.5px; padding: 5px 12px;">7 ngày qua</a>
      <a href="<?= base_url('admin/reports?range=14days') ?>" class="btn <?= $selectedRange === '14days' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 12.5px; padding: 5px 12px;">14 ngày qua</a>
      <a href="<?= base_url('admin/reports?range=month') ?>" class="btn <?= $selectedRange === 'month' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 12.5px; padding: 5px 12px;">Tháng này</a>
      <a href="<?= base_url('admin/reports?range=last_month') ?>" class="btn <?= $selectedRange === 'last_month' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 12.5px; padding: 5px 12px;">Tháng trước</a>
    </div>

    <!-- Custom Range Form -->
    <form method="GET" action="<?= base_url('admin/reports') ?>" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
      <input type="hidden" name="range" value="custom">
      <span style="font-size: 13px; font-weight: 600; color: var(--color-text-muted);">Tùy chọn:</span>
      <input type="date" name="from_date" value="<?= e($fromDate) ?>" class="form-control" style="font-size: 12.5px; padding: 5px 8px; width: 140px;" required>
      <span style="font-size: 13px; color: var(--color-text-muted);">đến</span>
      <input type="date" name="to_date" value="<?= e($toDate) ?>" class="form-control" style="font-size: 12.5px; padding: 5px 8px; width: 140px;" required>
      <button type="submit" class="btn btn-outline" style="font-size: 12.5px; padding: 5px 14px;">Lọc</button>
    </form>

  </div>
</div>

<!-- 1. KPI Summary Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: var(--space-md); margin-bottom: var(--space-xl);">
  
  <!-- Tổng doanh thu -->
  <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md); border-left: 4px solid var(--color-primary);">
    <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
      Tổng Doanh Thu Kỳ Lọc
    </div>
    <div style="font-size: 1.85rem; font-weight: 700; color: var(--color-primary-dark); font-family: var(--font-serif); margin-bottom: 4px;">
      <?= format_currency((float) $summary['total_revenue']) ?>
    </div>
    <div style="font-size: 12.5px; color: var(--color-text-muted);">
      Từ <?= (int) $summary['order_count'] ?> đơn hàng & <?= (int) $summary['paid_appointment_count'] ?> ca Spa đã thanh toán
    </div>
  </div>

  <!-- Doanh thu sản phẩm -->
  <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md); border-left: 4px solid var(--color-accent, #D4AF37);">
    <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
      Doanh Thu Sản Phẩm
    </div>
    <div style="font-size: 1.85rem; font-weight: 700; color: #B38600; font-family: var(--font-serif); margin-bottom: 4px;">
      <?= format_currency((float) $summary['product_revenue']) ?>
    </div>
    <div style="font-size: 12.5px; color: var(--color-text-muted);">
      Tỷ trọng: <strong style="color: #B38600;"><?= $summary['product_percent'] ?>%</strong> &bull; <?= (int) $summary['order_count'] ?> đơn hàng
    </div>
  </div>

  <!-- Doanh thu dịch vụ -->
  <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md); border-left: 4px solid #2E7D32;">
    <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
      Doanh Thu Dịch Vụ Spa
    </div>
    <div style="font-size: 1.85rem; font-weight: 700; color: #1B5E20; font-family: var(--font-serif); margin-bottom: 4px;">
      <?= format_currency((float) $summary['service_revenue']) ?>
    </div>
    <div style="font-size: 12.5px; color: var(--color-text-muted);">
      Tỷ trọng: <strong style="color: #1B5E20;"><?= $summary['service_percent'] ?>%</strong> &bull; <?= (int) $summary['paid_appointment_count'] ?> lịch hẹn
    </div>
  </div>

  <!-- Tổng số lịch hẹn & Tỷ lệ hoàn thành -->
  <?php 
    $totalAppts = (int) ($statusDistribution['total'] ?? 0);
    $completedAppts = (int) ($statusDistribution['completed'] ?? 0);
    $completionRate = $totalAppts > 0 ? round(($completedAppts / $totalAppts) * 100, 1) : 0.0;
  ?>
  <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md); border-left: 4px solid #1E88E5;">
    <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
      Tổng Lịch Hẹn Đặt Trong Kỳ
    </div>
    <div style="font-size: 1.85rem; font-weight: 700; color: #1565C0; font-family: var(--font-serif); margin-bottom: 4px;">
      <?= $totalAppts ?> ca
    </div>
    <div style="font-size: 12.5px; color: var(--color-text-muted);">
      Hoàn thành: <strong><?= $completedAppts ?></strong> ca (Tỷ lệ: <strong style="color:#1565C0;"><?= $completionRate ?>%</strong>)
    </div>
  </div>

</div>

<!-- 2. Biểu đồ Phân Bổ Doanh Thu Hàng Ngày (Pure CSS) -->
<div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl); border-radius: var(--radius-md);">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-lg); flex-wrap: wrap; gap: var(--space-sm);">
    <div>
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: 4px;">
        Biến Động Doanh Thu Theo Ngày (Dịch Vụ & Sản Phẩm)
      </h3>
      <div style="font-size: 12.5px; color: var(--color-text-muted);">
        Biểu đồ cột chồng thể hiện tỷ trọng doanh số đóng góp từ Dịch vụ Spa và Bán lẻ Mỹ phẩm
      </div>
    </div>
    <div style="display: flex; gap: 16px; font-size: 12.5px;">
      <span style="display: flex; align-items: center; gap: 6px;">
        <span style="width: 12px; height: 12px; background: var(--color-primary); border-radius: 2px;"></span>
        Dịch vụ Spa
      </span>
      <span style="display: flex; align-items: center; gap: 6px;">
        <span style="width: 12px; height: 12px; background: var(--color-accent, #D4AF37); border-radius: 2px;"></span>
        Sản phẩm bán lẻ
      </span>
    </div>
  </div>

  <?php if (!empty($chartData)): ?>
    <div style="overflow-x: auto; padding-bottom: 10px;">
      <div style="display: flex; align-items: flex-end; gap: 12px; min-width: <?= max(600, count($chartData) * 45) ?>px; height: 220px; border-bottom: 1px solid var(--color-border-subtle); padding: 0 10px;">
        <?php foreach ($chartData as $bar): 
          $tot = $bar['total'];
          $pRev = $bar['productRevenue'];
          $sRev = $bar['serviceRevenue'];
          $totalHeight = $maxDailyRev > 0 ? max(4, round(($tot / $maxDailyRev) * 170)) : 4;
          $sHeight = $tot > 0 ? round(($sRev / $tot) * $totalHeight) : 0;
          $pHeight = $tot > 0 ? ($totalHeight - $sHeight) : 0;
        ?>
          <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; position: relative;" title="<?= date('d/m/Y', strtotime($bar['date'])) ?>: <?= format_currency($tot) ?> (DV: <?= format_currency($sRev) ?>, SP: <?= format_currency($pRev) ?>)">
            
            <?php if ($tot > 0): ?>
              <div style="font-size: 10.5px; font-weight: 600; color: var(--color-text-muted); margin-bottom: 4px; white-space: nowrap;">
                <?= number_format($tot / 1000, 0, ',', '.') ?>k
              </div>
            <?php endif; ?>

            <div style="width: 80%; max-width: 32px; display: flex; flex-direction: column; border-radius: 4px 4px 0 0; overflow: hidden; min-height: 4px;">
              <!-- Cột Sản phẩm trên -->
              <?php if ($pHeight > 0): ?>
                <div style="height: <?= $pHeight ?>px; background: var(--color-accent, #D4AF37);"></div>
              <?php endif; ?>
              <!-- Cột Dịch vụ dưới -->
              <?php if ($sHeight > 0): ?>
                <div style="height: <?= $sHeight ?>px; background: var(--color-primary);"></div>
              <?php endif; ?>
              <?php if ($tot == 0): ?>
                <div style="height: 4px; background: #E0E0E0;"></div>
              <?php endif; ?>
            </div>

            <div style="font-size: 11px; color: var(--color-text-muted); margin-top: 8px; text-align: center; white-space: nowrap;">
              <?= e($bar['formatted_date']) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php else: ?>
    <div style="text-align: center; padding: 40px; color: var(--color-text-muted);">
      Không có dữ liệu phát sinh trong kỳ lọc đã chọn.
    </div>
  <?php endif; ?>
</div>

<!-- 3. Hai Bảng Top 5 Bán Chạy (Sản Phẩm & Dịch Vụ) -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-xl); margin-bottom: var(--space-xl); align-items: start;">
  
  <!-- Bảng Top 5 Sản Phẩm -->
  <div class="card" style="padding: var(--space-xl); border-radius: var(--radius-md);">
    <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px; display: flex; justify-content: space-between;">
      <span>Top 5 Sản Phẩm Bán Chạy</span>
      <span style="font-size: 12px; font-weight: normal; color: var(--color-text-muted);">Theo số lượng</span>
    </h3>

    <?php if (!empty($topProducts)): ?>
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
          <tr style="border-bottom: 1px solid var(--color-border-subtle); text-align: left; background: var(--color-bg-alt);">
            <th style="padding: 8px 10px;">#</th>
            <th style="padding: 8px 10px;">Tên Sản Phẩm</th>
            <th style="padding: 8px 10px; text-align: center;">Đã Bán</th>
            <th style="padding: 8px 10px; text-align: right;">Doanh Thu</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($topProducts as $i => $p): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 8px 10px; color: var(--color-text-muted);"><?= $i + 1 ?></td>
              <td style="padding: 8px 10px;">
                <div style="font-weight: 600; color: var(--color-primary-dark);"><?= e($p['product_name']) ?></div>
                <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= e($p['category_name'] ?? 'Mỹ phẩm') ?></div>
              </td>
              <td style="padding: 8px 10px; text-align: center; font-weight: 600;">
                <span style="background: #FFF7E6; color: #D48806; padding: 2px 8px; border-radius: 12px; font-size: 12px;">
                  <?= (int) $p['total_sold'] ?>
                </span>
              </td>
              <td style="padding: 8px 10px; text-align: right; font-weight: 600; color: #B38600;">
                <?= format_currency((float) $p['total_revenue']) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div style="text-align: center; padding: 30px 10px; color: var(--color-text-muted); font-size: 13.5px;">
        Chưa có sản phẩm nào được thanh toán trong kỳ lọc này.
      </div>
    <?php endif; ?>
  </div>

  <!-- Bảng Top 5 Dịch Vụ Spa -->
  <div class="card" style="padding: var(--space-xl); border-radius: var(--radius-md);">
    <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px; display: flex; justify-content: space-between;">
      <span>Top 5 Dịch Vụ Spa Được Đặt Nhiều</span>
      <span style="font-size: 12px; font-weight: normal; color: var(--color-text-muted);">Theo lượt đặt</span>
    </h3>

    <?php if (!empty($topServices)): ?>
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
          <tr style="border-bottom: 1px solid var(--color-border-subtle); text-align: left; background: var(--color-bg-alt);">
            <th style="padding: 8px 10px;">#</th>
            <th style="padding: 8px 10px;">Tên Dịch Vụ</th>
            <th style="padding: 8px 10px; text-align: center;">Lượt Đặt</th>
            <th style="padding: 8px 10px; text-align: right;">Doanh Thu</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($topServices as $i => $s): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 8px 10px; color: var(--color-text-muted);"><?= $i + 1 ?></td>
              <td style="padding: 8px 10px;">
                <div style="font-weight: 600; color: var(--color-primary-dark);"><?= e($s['service_name']) ?></div>
                <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= (int) $s['duration_minutes'] ?> phút &bull; <?= (int)$s['completed_count'] ?> hoàn thành</div>
              </td>
              <td style="padding: 8px 10px; text-align: center; font-weight: 600;">
                <span style="background: #E6F7ED; color: #1E7E34; padding: 2px 8px; border-radius: 12px; font-size: 12px;">
                  <?= (int) $s['booking_count'] ?> ca
                </span>
              </td>
              <td style="padding: 8px 10px; text-align: right; font-weight: 600; color: var(--color-primary);">
                <?= format_currency((float) $s['total_revenue']) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div style="text-align: center; padding: 30px 10px; color: var(--color-text-muted); font-size: 13.5px;">
        Chưa có dịch vụ nào được đặt trong kỳ lọc này.
      </div>
    <?php endif; ?>
  </div>

</div>

<!-- 4. Phân Bố Trạng Thái Lịch Hẹn -->
<div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl); border-radius: var(--radius-md);">
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px;">
    Cơ Cấu Trạng Thái Lịch Hẹn Trong Kỳ Lọc
  </h3>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: var(--space-md); text-align: center;">
    
    <div style="padding: var(--space-md); background: #FFFBE6; border-radius: var(--radius-sm); border: 1px solid #FFE58F;">
      <div style="font-size: 12px; color: #D48806; font-weight: 600; margin-bottom: 4px;">CHỜ XÁC NHẬN</div>
      <div style="font-size: 1.6rem; font-weight: 700; color: #D48806;"><?= (int) $statusDistribution['pending'] ?></div>
      <div style="font-size: 11px; color: var(--color-text-muted);">
        <?= $totalAppts > 0 ? round(($statusDistribution['pending'] / $totalAppts) * 100, 1) : 0 ?>%
      </div>
    </div>

    <div style="padding: var(--space-md); background: #E6F7FF; border-radius: var(--radius-sm); border: 1px solid #91D5FF;">
      <div style="font-size: 12px; color: #096DD9; font-weight: 600; margin-bottom: 4px;">ĐÃ XÁC NHẬN</div>
      <div style="font-size: 1.6rem; font-weight: 700; color: #096DD9;"><?= (int) $statusDistribution['confirmed'] ?></div>
      <div style="font-size: 11px; color: var(--color-text-muted);">
        <?= $totalAppts > 0 ? round(($statusDistribution['confirmed'] / $totalAppts) * 100, 1) : 0 ?>%
      </div>
    </div>

    <div style="padding: var(--space-md); background: #F6FFED; border-radius: var(--radius-sm); border: 1px solid #B7EB8F;">
      <div style="font-size: 12px; color: #389E0D; font-weight: 600; margin-bottom: 4px;">ĐANG THỰC HIỆN</div>
      <div style="font-size: 1.6rem; font-weight: 700; color: #389E0D;"><?= (int) $statusDistribution['in_progress'] ?></div>
      <div style="font-size: 11px; color: var(--color-text-muted);">
        <?= $totalAppts > 0 ? round(($statusDistribution['in_progress'] / $totalAppts) * 100, 1) : 0 ?>%
      </div>
    </div>

    <div style="padding: var(--space-md); background: #E6F7ED; border-radius: var(--radius-sm); border: 1px solid #B7EB8F;">
      <div style="font-size: 12px; color: #1E7E34; font-weight: 600; margin-bottom: 4px;">ĐÃ HOÀN THÀNH</div>
      <div style="font-size: 1.6rem; font-weight: 700; color: #1E7E34;"><?= (int) $statusDistribution['completed'] ?></div>
      <div style="font-size: 11px; color: var(--color-text-muted);">
        <?= $totalAppts > 0 ? round(($statusDistribution['completed'] / $totalAppts) * 100, 1) : 0 ?>%
      </div>
    </div>

    <div style="padding: var(--space-md); background: #FFF1F0; border-radius: var(--radius-sm); border: 1px solid #FFA39E;">
      <div style="font-size: 12px; color: #CF1322; font-weight: 600; margin-bottom: 4px;">ĐÃ HỦY CA</div>
      <div style="font-size: 1.6rem; font-weight: 700; color: #CF1322;"><?= (int) $statusDistribution['cancelled'] ?></div>
      <div style="font-size: 11px; color: var(--color-text-muted);">
        <?= $totalAppts > 0 ? round(($statusDistribution['cancelled'] / $totalAppts) * 100, 1) : 0 ?>%
      </div>
    </div>

    <div style="padding: var(--space-md); background: #F5F5F5; border-radius: var(--radius-sm); border: 1px solid #D9D9D9;">
      <div style="font-size: 12px; color: #595959; font-weight: 600; margin-bottom: 4px;">VẮNG MẶT (NO-SHOW)</div>
      <div style="font-size: 1.6rem; font-weight: 700; color: #595959;"><?= (int) $statusDistribution['no_show'] ?></div>
      <div style="font-size: 11px; color: var(--color-text-muted);">
        <?= $totalAppts > 0 ? round(($statusDistribution['no_show'] / $totalAppts) * 100, 1) : 0 ?>%
      </div>
    </div>

  </div>
</div>

<!-- 5. Báo Cáo Hiệu Suất Kỹ Thuật Viên (Employee Performance) -->
<div class="card" style="padding: var(--space-xl); border-radius: var(--radius-md);">
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
    <span>Hiệu Suất Phục Vụ Của Chuyên Viên Kỹ Thuật (KTV)</span>
    <span style="font-size: 12.5px; font-weight: normal; color: var(--color-text-muted);">Sắp xếp theo số ca hoàn thành</span>
  </h3>

  <?php if (!empty($employeePerformance)): ?>
    <div style="overflow-x: auto;">
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <thead>
          <tr style="border-bottom: 2px solid var(--color-border-subtle); text-align: left; background: var(--color-bg-alt);">
            <th style="padding: 10px 12px;">Chuyên Viên</th>
            <th style="padding: 10px 12px; text-align: center;">Được Phân Công</th>
            <th style="padding: 10px 12px; text-align: center;">Hoàn Thành</th>
            <th style="padding: 10px 12px; text-align: center;">Tỷ Lệ Hoàn Thành</th>
            <th style="padding: 10px 12px; text-align: center;">Hủy / Vắng Mặt</th>
            <th style="padding: 10px 12px; text-align: right;">Doanh Thu Đóng Góp</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($employeePerformance as $emp): 
            $rate = (float) ($emp['completion_rate'] ?? 0);
            $rateColor = $rate >= 80 ? '#1E7E34' : ($rate >= 50 ? '#D48806' : '#CF1322');
          ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 10px 12px;">
                <div style="display: flex; gap: 10px; align-items: center;">
                  <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--color-primary-light); color: var(--color-primary-dark); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">
                    <?= mb_strtoupper(mb_substr($emp['employee_name'], 0, 1)) ?>
                  </div>
                  <div>
                    <div style="font-weight: 600; color: var(--color-primary-dark);"><?= e($emp['employee_name']) ?></div>
                    <div style="font-size: 12px; color: var(--color-text-muted);">
                      <?= e($emp['employee_code']) ?> &bull; <?= e($emp['title']) ?>
                      <?php if (!empty($emp['rating'])): ?>
                        &bull; ⭐ <?= number_format((float)$emp['rating'], 1) ?>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </td>
              <td style="padding: 10px 12px; text-align: center; font-weight: 600;">
                <?= (int) $emp['total_assigned'] ?>
              </td>
              <td style="padding: 10px 12px; text-align: center; font-weight: 600; color: #1E7E34;">
                <?= (int) $emp['completed_count'] ?>
              </td>
              <td style="padding: 10px 12px; text-align: center;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                  <span style="font-weight: 700; font-size: 13px; color: <?= $rateColor ?>;"><?= $rate ?>%</span>
                  <div style="width: 60px; height: 6px; background: #E0E0E0; border-radius: 3px; overflow: hidden;">
                    <div style="width: <?= min(100, $rate) ?>%; height: 100%; background: <?= $rateColor ?>;"></div>
                  </div>
                </div>
              </td>
              <td style="padding: 10px 12px; text-align: center; font-size: 12.5px; color: var(--color-text-muted);">
                <span title="Hủy ca"><?= (int)$emp['cancelled_count'] ?> hủy</span> / 
                <span title="Khách vắng mặt"><?= (int)$emp['no_show_count'] ?> vắng</span>
              </td>
              <td style="padding: 10px 12px; text-align: right; font-weight: 700; color: var(--color-primary);">
                <?= format_currency((float) $emp['total_revenue']) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="text-align: center; padding: 30px; color: var(--color-text-muted);">
      Chưa có nhân viên hoạt động nào trong hệ thống.
    </div>
  <?php endif; ?>
</div>
