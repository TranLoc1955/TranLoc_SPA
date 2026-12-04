<?php
$flashSuccess = flash('success');
$flashDanger = flash('danger') ?? flash('error');
?>

<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px;">Hồ Sơ Quản Trị Viên</h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Quản lý ảnh đại diện, thông tin tài khoản và bảo mật mật khẩu hệ thống <?= e(config('app.name', 'TranLoc SPA')) ?>.
    </p>
  </div>
</div>

<?php if ($flashSuccess): ?>
  <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 14px;">
    ✔ <?= e($flashSuccess) ?>
  </div>
<?php endif; ?>

<?php if ($flashDanger): ?>
  <div style="background-color: #FFF1F0; border: 1px solid #FFA39E; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 14px;">
    ✕ <?= e($flashDanger) ?>
  </div>
<?php endif; ?>

<div style="max-width: 820px;">
  <div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl); border-radius: var(--radius-md); background: #FFF; border: 1px solid var(--color-border-subtle);">
    <?php
      component('profile/avatar-editor', [
          'avatarUrl'       => user_avatar_url($user['avatar'] ?? null, 'admin'),
          'hasCustomAvatar' => !empty($user['avatar']),
          'userName'        => $user['full_name'] ?? 'Quản trị viên',
          'uploadAction'    => base_url('admin/profile/avatar'),
          'removeAction'    => base_url('admin/profile/avatar/remove'),
          'linkedSelector'  => '.admin-topbar-avatar',
      ]);
    ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-lg);">
      <div>
        <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Họ và tên</span>
        <strong style="font-size: 15.5px; color: var(--color-primary-dark);"><?= e($user['full_name'] ?? '') ?></strong>
      </div>
      <div>
        <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Email đăng nhập</span>
        <strong style="font-size: 15.5px; color: var(--color-primary-dark);"><?= e($user['email'] ?? '') ?></strong>
      </div>
      <div>
        <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Vai trò</span>
        <span class="badge badge-confirmed" style="text-transform: uppercase;"><?= e($user['role_name'] ?? 'Quản trị viên') ?></span>
      </div>
    </div>
  </div>

  <div class="card" style="padding: var(--space-xl); border-radius: var(--radius-md); background: #FFF; border: 1px solid var(--color-border-subtle);">
    <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
      Đổi Mật Khẩu Quản Trị
    </h3>
    <form method="POST" action="<?= base_url('admin/profile/change-password') ?>" style="max-width: 480px;">
      <?= csrf_field() ?>
      <div class="form-group" style="margin-bottom: var(--space-md);">
        <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Mật khẩu hiện tại *</label>
        <input type="password" name="current_password" class="form-input" required style="width: 100%;">
      </div>
      <div class="form-group" style="margin-bottom: var(--space-md);">
        <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Mật khẩu mới *</label>
        <input type="password" name="new_password" class="form-input" placeholder="Tối thiểu 6 ký tự" required style="width: 100%;">
      </div>
      <div class="form-group" style="margin-bottom: var(--space-lg);">
        <label class="form-label" style="display: block; font-size: 13.5px; margin-bottom: 4px;">Xác nhận mật khẩu mới *</label>
        <input type="password" name="confirm_password" class="form-input" required style="width: 100%;">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Cập Nhật Mật Khẩu</button>
    </form>
  </div>
</div>
