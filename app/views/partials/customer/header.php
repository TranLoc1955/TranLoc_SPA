<?php
// app/views/partials/customer/header.php
?>
<!-- Top Notice Bar -->
<aside class="top-notice-bar">
  ✨ <strong><?= e(config('app.name', 'TranLoc SPA')) ?></strong> &middot; <?= e(config('app.address', '150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng')) ?> &middot; Hotline: <?= e(config('app.hotline', '0778591167')) ?> &middot; Giờ mở cửa: <?= e(config('app.opening_hours', '08:00 - 20:30')) ?>
</aside>

<!-- Main Customer Header -->
<header class="site-header">
  <div class="container header-container">
    <button class="hamburger-btn" aria-label="Mở menu di động">
      <i data-lucide="menu"></i>
    </button>

    <a href="<?= base_url('home') ?>" class="brand-logo">
      <span class="monogram">✧</span> <?= e(config('app.name', 'TranLoc SPA')) ?>
    </a>

    <nav class="main-nav" aria-label="Điều hướng chính">
      <a href="<?= base_url('home') ?>" class="nav-link <?= is_active_route('/home') ?>">Trang Chủ</a>
      <a href="<?= base_url('services') ?>" class="nav-link <?= is_active_route('/services') ?>">Dịch Vụ Spa</a>
      <a href="<?= base_url('products') ?>" class="nav-link <?= is_active_route('/products') ?>">Sản Phẩm</a>
      <a href="<?= base_url('vouchers') ?>" class="nav-link <?= is_active_route('/vouchers') ?>">Ưu Đãi</a>
      <a href="<?= base_url('about') ?>" class="nav-link <?= is_active_route('/about') ?>">Về Chúng Tôi</a>
    </nav>

    <div class="header-actions">
      <button type="button" class="action-btn theme-toggle-icon-btn" data-theme-toggle aria-pressed="false" aria-label="Chuyển sang chế độ tối" title="Chuyển chế độ Sáng / Tối">
        <span data-theme-icon="moon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
        </span>
        <span data-theme-icon="sun" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
        </span>
      </button>
      <a href="<?= base_url('products') ?>" class="action-btn" aria-label="Tìm kiếm sản phẩm">
        <i data-lucide="search"></i>
      </a>
      <?php $headerCartCount = cart_count(); ?>
      <a href="<?= base_url('cart') ?>" class="action-btn" aria-label="Giỏ hàng">
        <i data-lucide="shopping-bag"></i>
        <span id="headerCartBadge" class="cart-badge" style="display: <?= $headerCartCount > 0 ? 'grid' : 'none' ?>;"><?= (int)$headerCartCount ?></span>
      </a>
      <?php if (is_logged_in()): ?>
        <?php
          $notifModel = new \App\Models\Notification();
          $headerUnreadCount = $notifModel->getUnreadCount((int)session_get('user_id'));
        ?>
        <!-- Notification Bell with Dropdown -->
        <div class="notification-dropdown-wrapper" style="position: relative; display: inline-block;">
          <a href="<?= base_url('account/notifications') ?>" class="action-btn" id="notifBellBtn" aria-label="Thông báo" title="Thông báo của bạn" style="position: relative;">
            <i data-lucide="bell"></i>
            <span id="notifBadge" class="notif-badge" style="display: <?= $headerUnreadCount > 0 ? 'inline-flex' : 'none' ?>;"><?= (int)$headerUnreadCount ?></span>
          </a>
        </div>

        <a href="<?= base_url('account') ?>" class="action-btn" aria-label="Tài khoản cá nhân" title="<?= e(session_get('user_name')) ?> (Tài khoản của tôi)">
          <img src="<?= e(user_avatar_url(session_get('user_avatar'), session_get('user_role', 'customer'))) ?>" alt="<?= e(session_get('user_name')) ?>" style="width: 26px; height: 26px; border-radius: 50%; object-fit: cover; border: 1.5px solid <?= !empty(session_get('user_avatar')) ? 'var(--color-accent-gold, #C4A470)' : '#D0D5DD' ?>; display: block; background: #E4E6EB;">
        </a>
      <?php else: ?>
        <a href="<?= base_url('login') ?>" class="action-btn" aria-label="Đăng nhập" title="Đăng nhập tài khoản">
          <i data-lucide="user"></i>
        </a>
      <?php endif; ?>
      <a href="<?= base_url('booking') ?>" class="btn btn-primary btn-sm hide-on-mobile">
        Đặt Lịch Hẹn
      </a>
    </div>
  </div>
</header>
