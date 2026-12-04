<?php
// app/views/staff/profile/index.php
$flashSuccess = flash('success');
$flashDanger = flash('danger');
$flashWarning = flash('warning');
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

<?php if ($flashWarning): ?>
  <div class="alert alert-warning" style="margin-bottom: var(--space-lg); background:#FFFBE6; color:#D48806; border:1px solid #FFE58F; padding:12px 16px; border-radius:var(--radius-sm); font-size:14px;">
    ⚠️ <?= e($flashWarning) ?>
  </div>
<?php endif; ?>

<div style="max-width: 880px; margin: 0 auto;">
  
  <!-- Profile Overview Card -->
  <div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl); border-radius: var(--radius-md);">
    <div style="display: flex; gap: var(--space-xl); align-items: center; flex-wrap: wrap;">
      
      <div style="position: relative;">
        <img id="staffOverviewAvatar" src="<?= e(employee_avatar_url($user['avatar'] ?? null)) ?>" alt="<?= e($user['full_name'] ?? 'KTV') ?>" style="width: 100px; height: 100px; border-radius: var(--radius-full); object-fit: cover; border: 3px solid var(--color-accent-gold); box-shadow: var(--shadow-2);">
      </div>

      <div style="flex: 1; min-width: 240px;">
        <div style="display: flex; align-items: center; gap: var(--space-sm); flex-wrap: wrap;">
          <h2 style="font-family: var(--font-serif); font-size: 1.65rem; color: var(--color-primary-dark); margin: 0;">
            <?= e($user['full_name'] ?? 'Kỹ thuật viên') ?>
          </h2>
          <span class="badge" style="background-color: rgba(52, 67, 54, 0.1); color: var(--color-primary-dark); font-weight: 700;">
            <?= e($employee['title'] ?? 'KỸ THUẬT VIÊN CẤP CAO') ?>
          </span>
        </div>
        <div style="color: var(--color-text-muted); font-size: 14px; margin-top: 6px;">
          Mã nhân viên: <strong><?= e($employee['employee_code'] ?? 'STF-001') ?></strong> 
          &bull; <?= (int) ($employee['experience_years'] ?? 3) ?> năm kinh nghiệm tại <?= e(config('app.name', 'TranLoc SPA')) ?> 
          &bull; Đánh giá: <strong style="color: var(--color-accent-gold);">★★★★★ (<?= number_format((float) ($employee['rating'] ?? 5.0), 1) ?> / <?= (int) ($employee['review_count'] ?? 0) ?> lượt)</strong>
        </div>
      </div>

    </div>

    <!-- Avatar Editor -->
    <div style="margin-top: var(--space-lg); padding-top: var(--space-md); border-top: 1px solid var(--color-border-subtle);">
      <?php
        component('profile/avatar-editor', [
            'avatarUrl'       => employee_avatar_url($user['avatar'] ?? null),
            'hasCustomAvatar' => !empty($user['avatar']),
            'userName'        => $user['full_name'] ?? 'Kỹ thuật viên',
            'uploadAction'    => base_url('staff/profile/avatar'),
            'removeAction'    => base_url('staff/profile/avatar/remove'),
            'linkedSelector'  => '#staffOverviewAvatar',
        ]);
      ?>
    </div>

    <!-- Specialties Breakdown -->
    <div style="margin-top: var(--space-md); padding-top: var(--space-md); border-top: 1px solid var(--color-border-subtle);">
      <div style="font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--color-text-muted); margin-bottom: var(--space-xs);">
        Chuyên môn & Dịch vụ được phân công phụ trách (Quản lý chỉ định):
      </div>
      <div style="display: flex; gap: var(--space-xs); flex-wrap: wrap;">
        <?php if (empty($assignedServices)): ?>
          <span style="font-size: 13px; color: var(--color-text-muted); font-style: italic;">
            Chưa có dịch vụ chuyên môn nào được phân công.
          </span>
        <?php else: ?>
          <?php foreach ($assignedServices as $srv): ?>
            <span class="badge badge-confirmed" style="font-size: 12.5px; padding: 4px 10px;">
              ✦ <?= e($srv['name']) ?>
            </span>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Personal Info Form Card -->
  <div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl); border-radius: var(--radius-md);">
    <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
      Thông Tin Cá Nhân
    </h3>

    <form method="POST" action="<?= base_url('staff/profile/update') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: var(--space-md); margin-bottom: var(--space-md);">
        <div class="form-group">
          <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Họ và tên (Chỉ đọc)</label>
          <input type="text" class="form-input" value="<?= e($user['full_name'] ?? '') ?>" readonly style="background-color: var(--color-bg-secondary); width: 100%;">
        </div>
        <div class="form-group">
          <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Vai trò hệ thống</label>
          <input type="text" class="form-input" value="Staff / Kỹ Thuật Viên Trị Liệu" readonly style="background-color: var(--color-bg-secondary); width: 100%;">
        </div>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: var(--space-md); margin-bottom: var(--space-md);">
        <div class="form-group">
          <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Email nội bộ (Chỉ đọc)</label>
          <input type="email" class="form-input" value="<?= e($user['email'] ?? '') ?>" readonly style="background-color: var(--color-bg-secondary); width: 100%;">
        </div>
        <div class="form-group">
          <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Số điện thoại liên hệ *</label>
          <input type="tel" name="phone" class="form-input" value="<?= e($user['phone'] ?? '') ?>" placeholder="0903 123 456" required style="width: 100%;">
        </div>
      </div>

      <div class="form-group" style="margin-bottom: var(--space-lg);">
        <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Tiểu sử nghề nghiệp & Giới thiệu</label>
        <textarea name="bio" class="form-textarea" rows="4" placeholder="Giới thiệu về kinh nghiệm, phong cách trị liệu của bạn..." style="width: 100%;"><?= e($employee['bio'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">
        Lưu Thông Tin
      </button>
    </form>
  </div>

  <!-- Change Password Card -->
  <div class="card" style="padding: var(--space-xl); border-radius: var(--radius-md);">
    <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
      Bảo Mật & Đổi Mật Khẩu Đăng Nhập
    </h3>

    <form method="POST" action="<?= base_url('staff/profile/change-password') ?>" style="max-width: 520px;">
      <?= csrf_field() ?>

      <div class="form-group" style="margin-bottom: var(--space-md);">
        <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Mật khẩu hiện tại *</label>
        <input type="password" name="current_password" class="form-input" placeholder="Nhập mật khẩu hiện tại" required style="width: 100%;">
      </div>

      <div class="form-group" style="margin-bottom: var(--space-md);">
        <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Mật khẩu mới *</label>
        <input type="password" name="new_password" class="form-input" placeholder="Tối thiểu 6 ký tự" required style="width: 100%;">
      </div>

      <div class="form-group" style="margin-bottom: var(--space-lg);">
        <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Xác nhận mật khẩu mới *</label>
        <input type="password" name="confirm_password" class="form-input" placeholder="Nhập lại mật khẩu mới" required style="width: 100%;">
      </div>

      <button type="submit" class="btn btn-secondary">
        Cập Nhật Mật Khẩu
      </button>
    </form>
  </div>

</div>
