<?php
$old = session_get('old_input', []);
$errors = session_get('form_errors', []);
session_remove('old_input');
session_remove('form_errors');

$currentEmpId = (int) ($old['employee_id'] ?? $selectedEmpId);
?>

<div class="page-header">
  <div class="page-header-text">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
      <a href="<?= base_url('admin/employee-time-off') ?>" style="color: #6B7280; text-decoration: none; font-size: 13px;">&larr; Quay lại danh sách ngày nghỉ</a>
    </div>
    <h1 class="page-title">Đăng Ký Ngày Nghỉ Phép Mới</h1>
    <p class="page-subtitle">Thiết lập thời gian nghỉ phép / nghỉ ốm cho nhân viên kỹ thuật.</p>
  </div>
</div>

<form method="POST" action="<?= base_url('admin/employee-time-off') ?>" class="admin-card" style="max-width: 680px; margin: 0 auto; padding: 28px;">
  <?= csrf_field() ?>

  <div class="form-group" style="margin-bottom: 20px;">
    <label class="form-label" style="font-weight: 600;">Chọn Kỹ thuật viên <span class="req" style="color: #DC2626;">*</span></label>
    <select name="employee_id" class="admin-select <?= isset($errors['employee_id']) ? 'is-invalid' : '' ?>" style="width: 100%;" required>
      <option value="">-- Chọn nhân viên cần đăng ký nghỉ --</option>
      <?php foreach ($employees as $emp): ?>
        <option value="<?= $emp['id'] ?>" <?= $currentEmpId === (int)$emp['id'] ? 'selected' : '' ?>>
          <?= e($emp['full_name']) ?> (<?= e($emp['employee_code']) ?> &bull; <?= e($emp['title']) ?>)
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors['employee_id'])): ?>
      <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['employee_id']) ?></div>
    <?php endif; ?>
  </div>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Ngày bắt đầu nghỉ <span class="req" style="color: #DC2626;">*</span></label>
      <input type="date" name="start_date" class="form-input <?= isset($errors['start_date']) ? 'is-invalid' : '' ?>" value="<?= e($old['start_date'] ?? date('Y-m-d')) ?>" required>
      <?php if (isset($errors['start_date'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['start_date']) ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Ngày kết thúc nghỉ <span class="req" style="color: #DC2626;">*</span></label>
      <input type="date" name="end_date" class="form-input <?= isset($errors['end_date']) ? 'is-invalid' : '' ?>" value="<?= e($old['end_date'] ?? date('Y-m-d')) ?>" required>
      <?php if (isset($errors['end_date'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['end_date']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="form-group" style="margin-bottom: 20px;">
    <label class="form-label" style="font-weight: 600;">Lý do nghỉ phép</label>
    <textarea name="reason" rows="3" class="form-input" placeholder="Ví dụ: Nghỉ phép gia đình, Khám sức khỏe định kỳ, Việc đột xuất..."><?= e($old['reason'] ?? '') ?></textarea>
  </div>

  <div class="form-group" style="margin-bottom: 20px;">
    <label class="form-label" style="font-weight: 600;">Trạng thái phê duyệt</label>
    <select name="status" class="admin-select" style="width: 100%;">
      <option value="approved" <?= ($old['status'] ?? 'approved') === 'approved' ? 'selected' : '' ?>>Đã duyệt (Approved - Ngưng nhận lịch)</option>
      <option value="pending" <?= ($old['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Chờ duyệt (Pending)</option>
    </select>
  </div>

  <div style="background: #FEF3C7; border: 1px solid #FCD34D; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #92400E; margin-bottom: 24px; line-height: 1.5;">
    ℹ️ <strong>Lưu ý nghiệp vụ:</strong> Hệ thống sẽ tự động quét xem nhân viên có lịch hẹn nào của khách hàng đã xác nhận trong khoảng thời gian này hay không. Nếu có, hệ thống sẽ phát tín hiệu cảnh báo để Admin chủ động điều phối KTV thay thế.
  </div>

  <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #E8E5DF; padding-top: 20px;">
    <a href="<?= base_url('admin/employee-time-off') ?>" class="btn btn-outline">Hủy Bỏ</a>
    <button type="submit" class="btn btn-primary">Lưu Ngày Nghỉ</button>
  </div>
</form>
