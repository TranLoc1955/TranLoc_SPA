<?php
$old = session_get('old_input', []);
$errors = session_get('form_errors', []);
session_remove('old_input');
session_remove('form_errors');

$startDate = $old['start_date'] ?? $timeOff['start_date'];
$endDate = $old['end_date'] ?? $timeOff['end_date'];
$reason = $old['reason'] ?? $timeOff['reason'];
$status = $old['status'] ?? $timeOff['status'];
?>

<div class="page-header">
  <div class="page-header-text">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
      <a href="<?= base_url('admin/employee-time-off') ?>" style="color: #6B7280; text-decoration: none; font-size: 13px;">&larr; Quay lại danh sách ngày nghỉ</a>
    </div>
    <h1 class="page-title">Chỉnh Sửa Ngày Nghỉ: <?= e($timeOff['employee_name']) ?></h1>
    <p class="page-subtitle">Cập nhật khoảng thời gian nghỉ phép hoặc trạng thái phê duyệt.</p>
  </div>
</div>

<form method="POST" action="<?= base_url('admin/employee-time-off/' . $timeOff['id']) ?>" class="admin-card" style="max-width: 680px; margin: 0 auto; padding: 28px;">
  <?= csrf_field() ?>

  <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #E8E5DF;">
    <img src="<?= e(employee_avatar_url($timeOff['employee_avatar'])) ?>" alt="<?= e($timeOff['employee_name']) ?>" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover;">
    <div>
      <h3 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0; color: var(--color-charcoal, #2D312E);">
        <?= e($timeOff['employee_name']) ?>
      </h3>
      <span style="font-size: 12px; color: #6B7280;"><?= e($timeOff['employee_code']) ?> &bull; <?= e($timeOff['employee_title']) ?></span>
    </div>
  </div>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Ngày bắt đầu nghỉ <span class="req" style="color: #DC2626;">*</span></label>
      <input type="date" name="start_date" class="form-input <?= isset($errors['start_date']) ? 'is-invalid' : '' ?>" value="<?= e($startDate) ?>" required>
      <?php if (isset($errors['start_date'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['start_date']) ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Ngày kết thúc nghỉ <span class="req" style="color: #DC2626;">*</span></label>
      <input type="date" name="end_date" class="form-input <?= isset($errors['end_date']) ? 'is-invalid' : '' ?>" value="<?= e($endDate) ?>" required>
      <?php if (isset($errors['end_date'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['end_date']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="form-group" style="margin-bottom: 20px;">
    <label class="form-label" style="font-weight: 600;">Lý do nghỉ phép</label>
    <textarea name="reason" rows="3" class="form-input"><?= e($reason ?? '') ?></textarea>
  </div>

  <div class="form-group" style="margin-bottom: 20px;">
    <label class="form-label" style="font-weight: 600;">Trạng thái phê duyệt</label>
    <select name="status" class="admin-select" style="width: 100%;">
      <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Đã duyệt (Approved)</option>
      <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Chờ duyệt (Pending)</option>
      <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Từ chối / Hủy (Rejected)</option>
    </select>
  </div>

  <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #E8E5DF; padding-top: 20px;">
    <a href="<?= base_url('admin/employee-time-off') ?>" class="btn btn-outline">Hủy Bỏ</a>
    <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
  </div>
</form>
