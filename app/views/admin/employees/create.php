<?php
$old = session_get('old_input', []);
$errors = session_get('form_errors', []);
session_remove('old_input');
session_remove('form_errors');
?>

<div class="page-header">
  <div class="page-header-text">
    <h1 class="page-title">Thêm Nhân Viên Kỹ Thuật Mới</h1>
    <p class="page-subtitle">Khởi tạo hồ sơ chuyên môn, cấp tài khoản đăng nhập Staff và phân bổ chuyên môn dịch vụ.</p>
  </div>
  <div class="page-actions">
    <a href="<?= base_url('admin/employees') ?>" class="btn btn-outline btn-sm">&larr; Quay Lại Danh Sách</a>
  </div>
</div>

<form method="POST" action="<?= base_url('admin/employees') ?>" enctype="multipart/form-data" class="admin-card" style="max-width: 900px; margin: 0 auto; padding: 28px;">
  <?= csrf_field() ?>

  <!-- Nhóm 1: Thông tin tài khoản & cơ bản -->
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 0 0 16px 0; padding-bottom: 8px; border-bottom: 1px solid #E8E5DF;">
    1. Thông Tin Cá Nhân & Tài Khoản Staff
  </h3>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Họ và tên nhân viên <span class="req" style="color: #DC2626;">*</span></label>
      <input type="text" name="full_name" class="form-input <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" value="<?= e($old['full_name'] ?? '') ?>" placeholder="Ví dụ: Nguyễn Mai Phương" required>
      <?php if (isset($errors['full_name'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['full_name']) ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Mã nhân viên (Employee Code)</label>
      <input type="text" name="employee_code" class="form-input <?= isset($errors['employee_code']) ? 'is-invalid' : '' ?>" value="<?= e($old['employee_code'] ?? '') ?>" placeholder="Để trống để hệ thống tự sinh mã (EMP-XXX)">
      <small style="color: #6B7280; font-size: 11px;">Mã định danh duy nhất (ví dụ: EMP-007).</small>
      <?php if (isset($errors['employee_code'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['employee_code']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Email đăng nhập <span class="req" style="color: #DC2626;">*</span></label>
      <input type="email" name="email" class="form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($old['email'] ?? '') ?>" placeholder="nhanvien@tranlocspa.vn" required>
      <?php if (isset($errors['email'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['email']) ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Số điện thoại liên hệ</label>
      <input type="tel" name="phone" class="form-input <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($old['phone'] ?? '') ?>" placeholder="0903 123 456">
      <?php if (isset($errors['phone'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['phone']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Mật khẩu ban đầu</label>
      <input type="text" name="password" class="form-input" value="<?= e($old['password'] ?? 'Staff@2026') ?>" placeholder="Staff@2026">
      <small style="color: #6B7280; font-size: 11px;">Mặc định: Staff@2026 (Nhân viên có thể đổi sau khi đăng nhập).</small>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Địa chỉ cư trú</label>
      <input type="text" name="address" class="form-input" value="<?= e($old['address'] ?? '') ?>" placeholder="Quận 1, TP. Hồ Chí Minh">
    </div>
  </div>

  <!-- Nhóm 2: Hồ sơ chuyên môn Spa -->
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 28px 0 16px 0; padding-bottom: 8px; border-bottom: 1px solid #E8E5DF;">
    2. Hồ Sơ Chuyên Môn & Năng Lực Trị Liệu
  </h3>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Chức vụ / Tiêu đề chuyên môn <span class="req" style="color: #DC2626;">*</span></label>
      <input type="text" name="title" class="form-input <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= e($old['title'] ?? '') ?>" placeholder="Ví dụ: Chuyên Viên Trị Liệu Cấp Cao" required>
      <?php if (isset($errors['title'])): ?>
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;"><?= e($errors['title']) ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Số năm kinh nghiệm</label>
      <input type="number" name="experience_years" min="0" max="50" class="form-input" value="<?= e($old['experience_years'] ?? '2') ?>">
    </div>
  </div>

  <div class="form-group" style="margin-bottom: 20px;">
    <label class="form-label" style="font-weight: 600;">Giới thiệu tiểu sử & thế mạnh nghề nghiệp (Bio)</label>
    <textarea name="bio" rows="3" class="form-input" placeholder="Mô tả phong cách trị liệu, kinh nghiệm bấm huyệt hoặc thế mạnh đặc biệt..."><?= e($old['bio'] ?? '') ?></textarea>
  </div>

  <div class="form-grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Ảnh đại diện chân dung</label>
      <input type="file" name="avatar_file" accept="image/jpeg,image/png,image/webp" class="form-input" style="padding: 6px;">
      <small style="color: #6B7280; font-size: 11px;">Chấp nhận ảnh JPG, PNG, WEBP &le; 5MB.</small>
      <input type="text" name="avatar" class="form-input" style="margin-top: 8px;" placeholder="Hoặc dán URL ảnh trực tiếp (https://...)" value="<?= e($old['avatar'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label class="form-label" style="font-weight: 600;">Trạng thái ban đầu</label>
      <select name="status" class="admin-select" style="width: 100%;">
        <option value="active" <?= ($old['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Đang làm việc (Sẵn sàng nhận lịch)</option>
        <option value="on_leave" <?= ($old['status'] ?? '') === 'on_leave' ? 'selected' : '' ?>>Đang nghỉ phép (Tạm ngưng nhận lịch)</option>
      </select>
    </div>
  </div>

  <!-- Nhóm 3: Phân công dịch vụ chuyên môn ban đầu -->
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 28px 0 16px 0; padding-bottom: 8px; border-bottom: 1px solid #E8E5DF;">
    3. Phân Công Dịch Vụ Đảm Nhận (Chuyên Môn)
  </h3>
  <p style="font-size: 13px; color: #6B7280; margin: 0 0 16px 0;">
    Chọn những dịch vụ mà nhân viên này có đủ kỹ năng và chứng chỉ thực hiện (Khách hàng có thể chọn nhân viên này khi đặt lịch các dịch vụ đã chọn):
  </p>

  <div style="background: #FAF9F6; border: 1px solid #E8E5DF; border-radius: 8px; padding: 16px; margin-bottom: 24px; max-height: 280px; overflow-y: auto;">
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px;">
      <?php foreach ($allServices as $srv): ?>
        <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 13px; cursor: pointer; padding: 6px 8px; background: #FFFFFF; border: 1px solid #E8E5DF; border-radius: 6px;">
          <input type="checkbox" name="service_ids[]" value="<?= $srv['id'] ?>" style="margin-top: 3px;" <?= in_array($srv['id'], $old['service_ids'] ?? []) ? 'checked' : '' ?>>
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
    <a href="<?= base_url('admin/employees') ?>" class="btn btn-outline">Hủy Bỏ</a>
    <button type="submit" class="btn btn-primary">Lưu Hồ Sơ Nhân Viên</button>
  </div>
</form>
