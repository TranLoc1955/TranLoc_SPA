<?php
// app/views/staff/schedule/index.php
$flashSuccess = flash('success');
$flashDanger = flash('danger');

$dayNames = [
    1 => 'Thứ Hai',
    2 => 'Thứ Ba',
    3 => 'Thứ Tư',
    4 => 'Thứ Năm',
    5 => 'Thứ Sáu',
    6 => 'Thứ Bảy',
    7 => 'Chủ Nhật'
];
?>

<?php if ($flashSuccess): ?>
  <div class="alert alert-success" style="margin-bottom: var(--space-lg); background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F; padding:12px 16px; border-radius:var(--radius-sm); font-size:14px;">
    ✔ <?= e($flashSuccess) ?>
  </div>
<?php endif; ?>

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
  <div>
    <h1 style="font-family: var(--font-serif); font-size: 1.85rem; color: var(--color-primary-dark); margin-bottom: 2px;">
      Lịch Làm Việc & Ca Trực Cá Nhân
    </h1>
    <p style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Tuần từ <strong><?= date('d/m/Y', strtotime($startDate)) ?></strong> đến <strong><?= date('d/m/Y', strtotime($endDate)) ?></strong> &bull; Chuyên viên: <strong><?= e($employee['full_name'] ?? 'KTV') ?></strong>
    </p>
  </div>

  <div style="display: flex; gap: var(--space-xs); align-items: center;">
    <a href="<?= base_url('staff/schedule?week_offset=' . ($weekOffset - 1)) ?>" class="btn btn-secondary btn-sm">
      &larr; Tuần Trước
    </a>
    <a href="<?= base_url('staff/schedule?week_offset=0') ?>" class="btn <?= $weekOffset === 0 ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
      Tuần Này
    </a>
    <a href="<?= base_url('staff/schedule?week_offset=' . ($weekOffset + 1)) ?>" class="btn btn-secondary btn-sm">
      Tuần Sau &rarr;
    </a>
  </div>
</div>

<!-- Policies Alert -->
<div style="background-color: var(--color-surface, #FAF9F6); border-left: 4px solid var(--color-primary); padding: 14px var(--space-lg); border-radius: var(--radius-sm); margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm); box-shadow: var(--shadow-1);">
  <div style="font-size: 13.5px; color: var(--color-text-main);">
    ✧ <strong>Quy định ca trực:</strong> Chuyên viên có mặt trước 15 phút đầu ca để kiểm tra đồng phục, chuẩn bị phòng trị liệu và nguyên liệu thảo mộc.
  </div>
  <div style="font-size: 12.5px; color: var(--color-text-muted);">
    Lịch làm việc do Quản lý phê duyệt (Chỉ đọc)
  </div>
</div>

<!-- WEEKLY SCHEDULE GRID -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-md); margin-bottom: var(--space-2xl);">
  <?php for ($d = 1; $d <= 7; $d++): ?>
    <?php
      $dayTimestamp = $mondayTimestamp + (($d - 1) * 86400);
      $currentDateStr = date('Y-m-d', $dayTimestamp);
      $isToday = ($currentDateStr === date('Y-m-d'));
      $dayShift = $scheduleByDay[$d] ?? null;
      $isWorking = !empty($dayShift) && (int) $dayShift['is_working'] === 1;

      // Kiểm tra xem ngày này có nằm trong ngày nghỉ phép đã duyệt không
      $onApprovedLeave = false;
      foreach ($timeOffs as $to) {
          if ($to['status'] === 'approved' && $currentDateStr >= $to['start_date'] && $currentDateStr <= $to['end_date']) {
              $onApprovedLeave = true;
              break;
          }
      }

      $dayApts = $appointmentsByDate[$currentDateStr] ?? [];
    ?>
    <div class="card" style="padding: var(--space-md); border-radius: var(--radius-md); <?= $isToday ? 'border: 2px solid var(--color-accent-gold); background: #FFFCF7;' : '' ?> display: flex; flex-direction: column; min-height: 220px;">
      
      <!-- Day Header -->
      <div style="border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px; margin-bottom: 10px;">
        <div style="display: flex; justify-content: space-between; align-items: baseline;">
          <strong style="font-size: 14.5px; color: var(--color-primary-dark);"><?= $dayNames[$d] ?></strong>
          <span style="font-size: 12px; color: <?= $isToday ? 'var(--color-accent-gold); font-weight:700;' : 'var(--color-text-muted);' ?>">
            <?= date('d/m', $dayTimestamp) ?> <?= $isToday ? '✦' : '' ?>
          </span>
        </div>

        <!-- Shift badge -->
        <div style="margin-top: 6px;">
          <?php if ($onApprovedLeave): ?>
            <span class="badge" style="background:#FFF1F0; color:#CF1322; border:1px solid #FFA39E; font-size: 11px;">
              🏖️ Nghỉ phép
            </span>
          <?php elseif ($isWorking): ?>
            <span class="badge" style="background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F; font-size: 11px;">
              ● <?= e(format_time_hi($dayShift['start_time'])) ?> – <?= e(format_time_hi($dayShift['end_time'])) ?>
            </span>
          <?php else: ?>
            <span class="badge" style="background:var(--color-bg-secondary); color:var(--color-text-muted); font-size: 11px;">
              ✕ Nghỉ định kỳ
            </span>
          <?php endif; ?>
        </div>
      </div>

      <!-- Appointments list on this day -->
      <div style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
        <?php if (empty($dayApts)): ?>
          <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 8px; font-style: italic;">
            Không có lịch hẹn
          </div>
        <?php else: ?>
          <?php foreach ($dayApts as $apt): ?>
            <a href="<?= base_url('staff/appointments/detail/' . $apt['id']) ?>" style="display: block; padding: 6px 8px; background: var(--color-bg-secondary); border-radius: var(--radius-sm); font-size: 11.5px; text-decoration: none; color: inherit; border-left: 3px solid var(--color-primary);">
              <div style="font-weight: 700; color: var(--color-primary-dark);">
                <?= e(format_time_hi($apt['start_time'])) ?> &bull; <?= e($apt['customer_name'] ?? 'Khách') ?>
              </div>
              <div style="color: var(--color-text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                <?= e($apt['services_summary'] ?? 'Spa') ?>
              </div>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>
  <?php endfor; ?>
</div>

<!-- Approved Time Off Records Section -->
<div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md);">
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-xs);">
    Lịch Nghỉ Phép Của Tôi
  </h3>

  <div class="table-container" style="overflow-x: auto;">
    <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
      <thead>
        <tr style="border-bottom: 1px solid var(--color-border-subtle); background: var(--color-bg-secondary); text-align: left;">
          <th style="padding: 10px 12px;">Khoảng Thời Gian</th>
          <th style="padding: 10px 12px;">Lý Do Nghỉ</th>
          <th style="padding: 10px 12px;">Trạng Thái</th>
          <th style="padding: 10px 12px;">Người Phê Duyệt</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($timeOffs)): ?>
          <tr>
            <td colspan="4" style="padding: var(--space-lg); text-align: center; color: var(--color-text-muted);">
              Bạn chưa có đơn nghỉ phép nào được ghi nhận.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($timeOffs as $to): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 12px; font-weight: 600; color: var(--color-primary-dark);">
                <?= date('d/m/Y', strtotime($to['start_date'])) ?> &rarr; <?= date('d/m/Y', strtotime($to['end_date'])) ?>
              </td>
              <td style="padding: 12px; color: var(--color-text-main);">
                <?= e($to['reason'] ?? 'Nghỉ phép cá nhân') ?>
              </td>
              <td style="padding: 12px;">
                <?= time_off_status_badge($to['status']) ?>
              </td>
              <td style="padding: 12px; color: var(--color-text-muted);">
                <?= e($to['approver_name'] ?? 'Quản lý vận hành') ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
