<?php
// app/views/partials/customer/drawer.php
?>
<!-- Mobile Drawer Menu -->
<div class="mobile-drawer-backdrop"></div>
<aside class="mobile-drawer">
  <div class="drawer-header">
    <span class="brand-logo"><span class="monogram">✧</span> <?= e(config('app.name', 'TranLoc SPA')) ?></span>
    <button class="drawer-close-btn action-btn" aria-label="Đóng menu">
      <i data-lucide="x"></i>
    </button>
  </div>
  <nav class="drawer-nav">
    <a href="<?= base_url('home') ?>" class="drawer-link">Trang Chủ</a>
    <a href="<?= base_url('services') ?>" class="drawer-link">Dịch Vụ Spa</a>
    <a href="<?= base_url('booking') ?>" class="drawer-link" style="color: var(--color-primary-dark, #586854); font-weight: 700;">✧ Đặt Lịch Hẹn</a>
    <a href="<?= base_url('products') ?>" class="drawer-link">Cửa Hàng Mỹ Phẩm</a>
    <a href="<?= base_url('vouchers') ?>" class="drawer-link" style="color: var(--color-accent-gold, #D4AF37); font-weight: 600;">🎟️ Mã Giảm Giá & Ưu Đãi</a>
    <a href="<?= base_url('about') ?>" class="drawer-link">Giới Thiệu Spa</a>
    <a href="<?= base_url('cart') ?>" class="drawer-link">Giỏ Hàng Mua Sắm</a>
    <a href="<?= base_url('orders') ?>" class="drawer-link">Đơn Hàng Của Tôi</a>
    <a href="<?= base_url('appointments') ?>" class="drawer-link">Lịch Hẹn Của Tôi</a>
    <a href="<?= base_url('account/notifications') ?>" class="drawer-link">🔔 Thông Báo Của Tôi</a>
    <a href="<?= base_url('account') ?>" class="drawer-link">Hồ Sơ Cá Nhân</a>
  </nav>
  <div class="drawer-footer">
    <button type="button" class="theme-toggle-pill theme-toggle-pill--full" data-theme-toggle data-theme-prefix="Giao diện" aria-pressed="false" style="margin-bottom: var(--space-sm);">
      <span data-theme-icon="moon" aria-hidden="true">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
      </span>
      <span data-theme-icon="sun" aria-hidden="true">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
      </span>
      <span class="theme-toggle-text">Giao diện: Chế độ tối</span>
    </button>
    <?php if (is_logged_in()): ?>
      <div style="margin-bottom: var(--space-xs); font-size: 13px; color: var(--color-primary-dark); font-weight: 600;">
        ✧ <?= e(session_get('user_name')) ?> (<?= e(strtoupper(session_get('user_role', 'customer'))) ?>)
      </div>
      <form method="POST" action="<?= base_url('logout') ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline btn-block" style="color: #E63946;">Đăng Xuất</button>
      </form>
    <?php else: ?>
      <a href="<?= base_url('login') ?>" class="btn btn-primary btn-block">Đăng Nhập Khách Hàng</a>
      <a href="<?= base_url('register') ?>" class="btn btn-secondary btn-block" style="margin-top: 8px;">Đăng Ký Thành Viên</a>
    <?php endif; ?>
  </div>
</aside>
