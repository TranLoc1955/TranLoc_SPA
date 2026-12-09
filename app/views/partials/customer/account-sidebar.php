<?php
// app/views/partials/customer/account-sidebar.php
$activeSection = $active ?? 'profile';
$sidebarUserId = (int) session_get('user_id', 0);
$sidebarName = (string) ($user['full_name'] ?? session_get('user_name', 'Khách hàng'));
$sidebarAvatar = $user['avatar'] ?? session_get('user_avatar');
$sidebarRole = (string) ($user['role_code'] ?? session_get('user_role', 'customer'));
$sidebarTierLabel = !empty($user['tier'])
  ? 'Hạng ' . (string) $user['tier']
  : 'Khách Hàng Thành Viên';

if (isset($unreadCount)) {
  $sidebarUnreadCount = (int) $unreadCount;
} elseif ($sidebarUserId > 0 && class_exists(\App\Models\Notification::class)) {
  $sidebarNotifModel = new \App\Models\Notification();
  $sidebarUnreadCount = (int) $sidebarNotifModel->getUnreadCount($sidebarUserId);
} else {
  $sidebarUnreadCount = 0;
}

$navItems = [
  [
    'key'   => 'profile',
    'url'   => base_url('account'),
    'icon'  => 'user',
    'label' => 'Hồ Sơ Cá Nhân',
  ],
  [
    'key'   => 'appointments',
    'url'   => base_url('account/appointments'),
    'icon'  => 'calendar',
    'label' => 'Lịch Hẹn Của Tôi',
  ],
  [
    'key'   => 'orders',
    'url'   => base_url('account/orders'),
    'icon'  => 'package',
    'label' => 'Đơn Hàng Mỹ Phẩm',
  ],
  [
    'key'   => 'reviews',
    'url'   => base_url('account/reviews'),
    'icon'  => 'star',
    'label' => 'Đánh Giá Của Tôi',
  ],
  [
    'key'   => 'vouchers',
    'url'   => base_url('account/vouchers'),
    'icon'  => 'ticket',
    'label' => 'Mã Ưu Đãi Của Tôi',
  ],
  [
    'key'   => 'notifications',
    'url'   => base_url('account/notifications'),
    'icon'  => 'bell',
    'label' => 'Thông Báo Của Tôi',
    'badge' => $sidebarUnreadCount,
  ],
];
?>
<aside class="account-sidebar" aria-label="Menu tài khoản cá nhân">
  <div class="account-profile-header">
    <img
      src="<?= e(user_avatar_url($sidebarAvatar, $sidebarRole)) ?>"
      alt="<?= e($sidebarName) ?>"
      class="account-avatar"
    >
    <div class="account-name"><?= e($sidebarName) ?></div>
    <span class="account-tier"><?= e($sidebarTierLabel) ?></span>
  </div>

  <nav class="account-nav" aria-label="Điều hướng tài khoản">
    <?php foreach ($navItems as $item): ?>
      <?php $isActive = ($activeSection === $item['key']); ?>
      <a
        href="<?= $item['url'] ?>"
        class="account-nav-link <?= $isActive ? 'active' : '' ?>"
        <?= $isActive ? 'aria-current="page"' : '' ?>
      >
        <i data-lucide="<?= e($item['icon']) ?>"></i>
        <span><?= e($item['label']) ?></span>
        <?php if (!empty($item['badge']) && (int) $item['badge'] > 0): ?>
          <span class="account-nav-badge"><?= (int) $item['badge'] ?></span>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="account-sidebar-footer">
    <form method="POST" action="<?= base_url('logout') ?>" onsubmit="return confirm('Quý khách có chắc chắn muốn đăng xuất tài khoản?');">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-outline btn-block btn-sm account-logout-btn">
        <i data-lucide="log-out"></i>
        <span>Đăng Xuất</span>
      </button>
    </form>
  </div>
</aside>
