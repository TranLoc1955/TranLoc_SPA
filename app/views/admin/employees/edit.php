<?php
$old = session_get('old_input', []);
$errors = session_get('form_errors', []);
session_remove('old_input');
session_remove('form_errors');

$fullName = $old['full_name'] ?? $employee['full_name'];
$employeeCode = $old['employee_code'] ?? $employee['employee_code'];
$email = $old['email'] ?? $employee['email'];
$phone = $old['phone'] ?? $employee['phone'];
$address = $old['address'] ?? $employee['address'];
$title = $old['title'] ?? $employee['title'];
$experienceYears = $old['experience_years'] ?? $employee['experience_years'];
$bio = $old['bio'] ?? $employee['bio'];
$status = $old['status'] ?? $employee['status'];
$selectedServices = $old['service_ids'] ?? $assignedServiceIds;
?>

<div class="page-header">
  <div class="page-header-text">
    <h1 class="page-title">Chỉnh Sửa Hồ Sơ: <?= e($employee['full_name']) ?></h1>
    <p class="page-subtitle">Cập nhật thông tin định danh, chức vụ, kinh nghiệm và chuyên môn trị liệu của KTV.</p>
  </div>
  <div class="page-actions" style="display: flex; gap: 8px;">
    <a href="<?= base_url('admin/employees/' . $employee['id']) ?>" class="btn btn-outline btn-sm">👁️ Xem Chi Tiết</a>
    <a href="<?= base_url('admin/employees') ?>" class="btn btn-outline btn-sm">&larr; Danh Sách</a>
  </div>
</div>

<form method="POST" action="<?= base_url('admin/employees/' . $employee['id']) ?>" enctype="multipart/form-data" class="admin-card" style="max-width: 900px; margin: 0 auto; padding: 28px;">
  <?= csrf_field() ?>

  <!-- Nhóm 1: Thông tin tài khoản & cơ bản -->
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 0 0 16px 0; padding-bottom: 8px; border-bottom: 1px solid #E8E5DF;">
    1. Thông Tin Cá Nhân & Tài Khoản Staff
  </h3>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Họ và tên nhân viên <span class="req" style="color: #DC2626;">*</span></label>
      <input type="text" name="full_name" class="form-input <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" value="<?= e($fullName) ?>" required>
      <?php if (isset($errors['full_name'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['full_name']) ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Mã nhân viên (Employee Code)</label>
      <input type="text" name="employee_code" class="form-input <?= isset($errors['employee_code']) ? 'is-invalid' : '' ?>" value="<?= e($employeeCode) ?>">
      <?php if (isset($errors['employee_code'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['employee_code']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Email đăng nhập <span class="req" style="color: #DC2626;">*</span></label>
      <input type="email" name="email" class="form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($email) ?>" required>
      <?php if (isset($errors['email'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['email']) ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Số điện thoại</label>
      <input type="tel" name="phone" class="form-input <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($phone ?? '') ?>">
      <?php if (isset($errors['phone'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['phone']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Đổi mật khẩu mới (Nếu muốn cấp lại)</label>
      <input type="password" name="password" class="form-input" placeholder="Để trống nếu không muốn đổi mật khẩu">
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Địa chỉ</label>
      <input type="text" name="address" class="form-input" value="<?= e($address ?? '') ?>">
    </div>
  </div>

  <!-- Nhóm 2: Hồ sơ chuyên môn Spa -->
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 28px 0 16px 0; padding-bottom: 8px; border-bottom: 1px solid #E8E5DF;">
    2. Hồ Sơ Chuyên Môn & Năng Lực Trị Liệu
  </h3>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Chức vụ / Tiêu đề chuyên môn <span class="req" style="color: #DC2626;">*</span></label>
      <input type="text" name="title" class="form-input <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= e($title) ?>" required>
      <?php if (isset($errors['title'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['title']) ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Số năm kinh nghiệm</label>
      <input type="number" name="experience_years" min="0" max="50" class="form-input" value="<?= (int) $experienceYears ?>">
    </div>
  </div>

  <div class="form-group" style="margin-bottom: 20px;">
    <label class="form-label" style="font-weight: 600;">Tiểu sử & giới thiệu thế mạnh nghề nghiệp (Bio)</label>
    <textarea name="bio" rows="3" class="form-input"><?= e($bio ?? '') ?></textarea>
  </div>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Ảnh đại diện chân dung</label>
      <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 8px;">
        <img src="<?= e(employee_avatar_url($employee['avatar'])) ?>" alt="Preview" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 1px solid #E8E5DF;">
        <input type="file" name="avatar_file" accept="image/jpeg,image/png,image/webp" class="form-input" style="padding: 6px; flex: 1;">
      </div>
      <input type="text" name="avatar" class="form-input" placeholder="Hoặc URL ảnh trực tiếp" value="<?= e($employee['avatar'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Trạng thái làm việc</label>
      <select name="status" class="admin-select" style="width: 100%;">
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Đang làm việc (Sẵn sàng nhận lịch)</option>
        <option value="on_leave" <?= $status === 'on_leave' ? 'selected' : '' ?>>Đang nghỉ phép (Tạm ngưng nhận lịch)</option>
        <option value="resigned" <?= $status === 'resigned' ? 'selected' : '' ?>>Đã thôi việc (Khóa tài khoản Staff)</option>
      </select>
    </div>
  </div>

  <!-- Nhóm 3: Phân công dịch vụ chuyên môn -->
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 28px 0 16px 0; padding-bottom: 8px; border-bottom: 1px solid #E8E5DF;">
    3. Phân Công Dịch Vụ Đảm Nhận (Chuyên Môn)
  </h3>

  <div style="background: #FAF9F6; border: 1px solid #E8E5DF; border-radius: 8px; padding: 16px; margin-bottom: 24px; max-height: 280px; overflow-y: auto;">
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px;">
      <?php foreach ($allServices as $srv): ?>
        <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 13px; cursor: pointer; padding: 6px 8px; background: #FFFFFF; border: 1px solid #E8E5DF; border-radius: 6px;">
          <input type="checkbox" name="service_ids[]" value="<?= $srv['id'] ?>" style="margin-top: 3px;" <?= in_array($srv['id'], $selectedServices) ? 'checked' : '' ?>>
          <div>
            <strong style="color: var(--color-charcoal, #2D312E); display: block;"><?= e($srv['name']) ?></strong>
            <span style="font-size: 11px; color: #6B7280;"><?= format_duration($srv['duration_minutes']) ?> &bull; <?= format_vnd($srv['price']) ?></span>
          </div>
        </label>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Action Buttons -->
  <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; border-top: 1px solid #E8E5DF; padding-top: 20px;">
    <a href="<?= base_url('admin/employees/' . $employee['id']) ?>" class="btn btn-outline">Hủy Bỏ</a>
    <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
  </div>
</form>
