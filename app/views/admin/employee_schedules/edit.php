<?php
$errors = session_get('form_errors', []);
session_remove('form_errors');
?>

<div class="page-header">
  <div class="page-header-text">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
      <a href="<?= base_url('admin/employees/' . $employee['id']) ?>" style="color: #6B7280; text-decoration: none; font-size: 13px;">&larr; Quay lại hồ sơ nhân viên</a>
    </div>
    <h1 class="page-title">Thiết Lập Lịch Ca Tuần: <?= e($employee['full_name']) ?></h1>
    <p class="page-subtitle">Cấu hình chi tiết khung giờ làm việc và ngày nghỉ cố định 7 ngày trong tuần cho kỹ thuật viên.</p>
  </div>
  <div class="page-actions">
    <a href="<?= base_url('admin/employee-schedules') ?>" class="btn btn-outline btn-sm">Xem Bảng Ma Trận Tuần</a>
  </div>
</div>

<form method="POST" action="<?= base_url('admin/employees/' . $employee['id'] . '/schedules/update') ?>" class="admin-card" style="max-width: 800px; margin: 0 auto; padding: 28px;">
  <?= csrf_field() ?>

  <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #E8E5DF;">
    <img src="<?= e(employee_avatar_url($employee['avatar'])) ?>" alt="<?= e($employee['full_name']) ?>" style="width: 52px; height: 52px; border-radius: 50%; object-fit: cover;">
    <div>
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; margin: 0; color: var(--color-charcoal, #2D312E);">
        <?= e($employee['full_name']) ?>
      </h3>
      <span style="font-size: 12px; color: #6B7280;"><?= e($employee['employee_code']) ?> &bull; <?= e($employee['title']) ?></span>
    </div>
  </div>

  <table class="admin-table" style="margin-bottom: 24px;">
    <thead>
      <tr>
        <th style="width: 140px;">Thứ trong tuần</th>
        <th style="width: 130px; text-align: center;">Trạng Thái</th>
        <th>Giờ Bắt Đầu</th>
        <th>Giờ Kết Thúc</th>
      </tr>
    </thead>
    <tbody>
      <?php for ($d = 1; $d <= 7; $d++): ?>
        <?php 
          $sch = $daysSchedule[$d] ?? null;
          $isWorking = $sch ? (bool) $sch['is_working'] : ($d !== 7);
          $startTime = $sch ? substr($sch['start_time'], 0, 5) : '08:30';
          $endTime = $sch ? substr($sch['end_time'], 0, 5) : '17:30';
        ?>
        <tr>
          <td style="font-weight: 600; color: var(--color-charcoal, #2D312E);">
            <?= day_of_week_label($d) ?>
          </td>
          <td style="text-align: center;">
            <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 13px;">
              <input type="checkbox" name="days[<?= $d ?>][is_working]" value="1" id="is_working_<?= $d ?>" <?= $isWorking ? 'checked' : '' ?> onchange="toggleDayRow(<?= $d ?>, this.checked)">
              <span>Làm việc</span>
            </label>
          </td>
          <td>
            <input type="time" name="days[<?= $d ?>][start_time]" id="start_time_<?= $d ?>" class="form-input" value="<?= e($startTime) ?>" style="max-width: 150px; <?= !$isWorking ? 'background:#F3F4F6; color:#9CA3AF;' : '' ?>" <?= !$isWorking ? 'readonly' : '' ?>>
          </td>
          <td>
            <input type="time" name="days[<?= $d ?>][end_time]" id="end_time_<?= $d ?>" class="form-input" value="<?= e($endTime) ?>" style="max-width: 150px; <?= !$isWorking ? 'background:#F3F4F6; color:#9CA3AF;' : '' ?>" <?= !$isWorking ? 'readonly' : '' ?>>
            <?php if (isset($errors["day_{$d}"])): ?>
              <div style="color: #DC2626; font-size: 11px; margin-top: 4px;"><?= e($errors["day_{$d}"]) ?></div>
            <?php endif; ?>
          </td>
        </tr>
      <?php endfor; ?>
    </tbody>
  </table>

  <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #E8E5DF; padding-top: 20px;">
    <a href="<?= base_url('admin/employees/' . $employee['id']) ?>" class="btn btn-outline">Hủy Bỏ</a>
    <button type="submit" class="btn btn-primary">Lưu Lịch Ca Tuần</button>
  </div>
</form>

<script>
function toggleDayRow(day, isChecked) {
  const startInput = document.getElementById('start_time_' + day);
  const endInput = document.getElementById('end_time_' + day);
  if (isChecked) {
    startInput.readOnly = false;
    startInput.style.background = '#FFFFFF';
    startInput.style.color = 'inherit';
    endInput.readOnly = false;
    endInput.style.background = '#FFFFFF';
    endInput.style.color = 'inherit';
  } else {
    startInput.readOnly = true;
    startInput.style.background = '#F3F4F6';
    startInput.style.color = '#9CA3AF';
    endInput.readOnly = true;
    endInput.style.background = '#F3F4F6';
    endInput.style.color = '#9CA3AF';
  }
}
</script>
