<!-- Page Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url() ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Tài khoản cá nhân</span>
    </nav>
    <h1 style="font-size: 2.25rem; margin-bottom: 0;">Trung Tâm Khách Hàng</h1>
  </div>
</div>

<div class="container section">
  <div class="account-layout">

    <!-- Left Sidebar -->
    <aside class="account-sidebar">
      <div class="account-profile-header">
        <div style="position: relative; display: inline-block;">
          <img src="<?= e(user_avatar_url($user['avatar'] ?? null, $user['role_code'] ?? 'customer')) ?>" alt="<?= e($user['full_name']) ?>" class="account-avatar">
        </div>
        <div style="margin-bottom: 8px;">
          <label for="profileAvatarInput" style="font-size: 12px; color: var(--color-primary); font-weight: 600; cursor: pointer; text-decoration: underline;">
            📷 Thay đổi ảnh đại diện
          </label>
        </div>
        <div class="account-name"><?= e($user['full_name']) ?></div>
        <span class="account-tier badge badge-<?= $user['tier'] ?? 'standard' ?>" style="text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em;">
          Hạng <?= e($user['tier'] ?? 'standard') ?>
        </span>
      </div>

      <nav class="account-nav">
        <a href="<?= base_url('account') ?>" class="account-nav-link active">
          <i data-lucide="user" style="width: 18px; height: 18px;"></i>
          <span>Hồ Sơ Cá Nhân</span>
        </a>
        <a href="<?= base_url('appointments') ?>" class="account-nav-link">
          <i data-lucide="calendar" style="width: 18px; height: 18px;"></i>
          <span>Lịch Hẹn Của Tôi</span>
        </a>
        <a href="<?= base_url('orders') ?>" class="account-nav-link">
          <i data-lucide="package" style="width: 18px; height: 18px;"></i>
          <span>Đơn Hàng Mỹ Phẩm</span>
        </a>
        <a href="<?= base_url('account/reviews') ?>" class="account-nav-link">
          <i data-lucide="star" style="width: 18px; height: 18px;"></i>
          <span>Đánh Giá Của Tôi</span>
        </a>
        <a href="<?= base_url('account/vouchers') ?>" class="account-nav-link">
          <i data-lucide="ticket" style="width: 18px; height: 18px;"></i>
          <span>Mã Ưu Đãi Của Tôi</span>
        </a>
        <a href="<?= base_url('account/notifications') ?>" class="account-nav-link">
          <i data-lucide="bell" style="width: 18px; height: 18px;"></i>
          <span>Thông Báo Của Tôi</span>
        </a>
      </nav>

      <!-- Logout Form via POST with CSRF -->
      <div style="padding: var(--space-md); border-top: 1px solid var(--color-border-subtle); margin-top: var(--space-md);">
        <form method="POST" action="<?= base_url('logout') ?>" onsubmit="return confirm('Quý khách có chắc chắn muốn đăng xuất tài khoản?');">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-outline btn-block btn-sm" style="color: #E63946; border-color: #FFCCC7;">
            <i data-lucide="log-out" style="width: 14px; height: 14px; vertical-align: middle;"></i> Đăng Xuất
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content Area -->
    <main class="account-main">
      <?php if ($flashSuccess = flash('success')): ?>
        <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 14px;">
          ✅ <?= e($flashSuccess) ?>
        </div>
      <?php endif; ?>
      <?php if ($flashDanger = (flash('danger') ?? flash('error'))): ?>
        <div style="background-color: #FFF1F0; border: 1px solid #FFA39E; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 14px;">
          ✕ <?= e($flashDanger) ?>
        </div>
      <?php endif; ?>
      <?php if ($flashWarning = flash('warning')): ?>
        <div style="background-color: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #874D00; font-size: 14px;">
          ⚠️ <?= e($flashWarning) ?>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header" style="border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-md); margin-bottom: var(--space-lg); display: flex; justify-content: space-between; align-items: center;">
          <div>
            <h2 style="font-size: 1.5rem; margin-bottom: 4px;">Thông Tin Tài Khoản</h2>
            <p class="form-helper" style="margin-bottom: 0;">Thông tin cá nhân và định danh thành viên tại <?= e(config('app.name', 'TranLoc SPA')) ?></p>
          </div>
          <span class="badge badge-<?= $user['status'] === 'active' ? 'confirmed' : 'cancelled' ?>">
            ● <?= $user['status'] === 'active' ? 'Đang hoạt động' : 'Tạm khóa' ?>
          </span>
        </div>

        <?php
          component('profile/avatar-editor', [
              'avatarUrl'       => user_avatar_url($user['avatar'] ?? null, $user['role_code'] ?? 'customer'),
              'hasCustomAvatar' => !empty($user['avatar']),
              'userName'        => $user['full_name'] ?? 'Thành viên',
              'uploadAction'    => base_url('account/avatar'),
              'removeAction'    => base_url('account/avatar/remove'),
              'linkedSelector'  => '.account-avatar',
          ]);
        ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-lg);">
          <div>
            <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Họ và tên</span>
            <strong style="font-size: 16px; color: var(--color-primary-dark);"><?= e($user['full_name']) ?></strong>
          </div>

          <div>
            <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Địa chỉ Email</span>
            <strong style="font-size: 16px; color: var(--color-primary-dark);"><?= e($user['email']) ?></strong>
          </div>

          <div>
            <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Số điện thoại</span>
            <strong style="font-size: 16px; color: var(--color-primary-dark);"><?= e($user['phone'] ?? 'Chưa cập nhật') ?></strong>
          </div>

          <div>
            <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Vai trò hệ thống</span>
            <span class="badge badge-confirmed" style="text-transform: uppercase;"><?= e($user['role_name'] ?? 'Khách hàng') ?></span>
          </div>

          <div>
            <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Ngày đăng ký thành viên</span>
            <span style="font-size: 14.5px;"><?= format_date($user['created_at'], 'd/m/Y H:i') ?></span>
          </div>

          <div>
            <span class="form-helper" style="display: block; font-size: 12px; text-transform: uppercase;">Đăng nhập gần nhất</span>
            <span style="font-size: 14.5px;"><?= !empty($user['last_login_at']) ? format_date($user['last_login_at'], 'd/m/Y H:i') : 'Lần đầu tiên' ?></span>
          </div>
        </div>

        <div style="margin-top: var(--space-xl); padding-top: var(--space-md); border-top: 1px solid var(--color-border-subtle); display: flex; gap: var(--space-md); flex-wrap: wrap;">
          <a href="<?= base_url('booking') ?>" class="btn btn-primary btn-sm">✧ Đặt Lịch Dịch Vụ Mới</a>
          <a href="<?= base_url('products') ?>" class="btn btn-secondary btn-sm">Mua Sắm Mỹ Phẩm</a>
        </div>
      </div>
    </main>

  </div>
</div>
