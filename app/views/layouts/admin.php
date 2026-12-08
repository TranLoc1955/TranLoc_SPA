<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? ('Admin Portal — Quản Trị Hệ Thống | ' . config('app.name', 'TranLoc SPA'))) ?></title>
  
  <!-- Google Fonts: Be Vietnam Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
  
  <!-- Foundation & Admin Stylesheets -->
  <link rel="stylesheet" href="<?= asset_url('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/reset.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/components.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/admin.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/theme.css') ?>">
  <script>
    (function () {
      try {
        var t = window.localStorage.getItem('tranloc_theme');
        if (!t) {
          t = window.localStorage.getItem('tranloc_auth_ambiance') === 'night' ? 'dark' : 'light';
        }
        t = (t === 'dark') ? 'dark' : 'light';
        document.documentElement.dataset.theme = t;
        document.documentElement.style.colorScheme = t;
      } catch (e) {}
    })();
  </script>
</head>
<body class="admin-layout">

  <!-- ADMIN SIDEBAR -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
      <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-brand" title="<?= e(config('app.name', 'TranLoc SPA')) ?>">
        <span class="sidebar-brand-mark" aria-hidden="true">✧</span>
        <span class="sidebar-brand-text">TranLoc</span>
        <span class="sidebar-brand-badge">ADMIN</span>
      </a>
      <button type="button" class="sidebar-toggle-btn" title="Thu gọn menu" aria-label="Thu gọn hoặc mở rộng menu">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
    </div>

    <div class="sidebar-menu">
      <div class="sidebar-group">
        <div class="sidebar-group-title">Tổng quan</div>
        <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link <?= is_active_route('/admin/dashboard') ? 'active' : '' ?>" title="Dashboard Vận Hành">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">📊</span>
            <span class="sidebar-link-text">Dashboard Vận Hành</span>
          </div>
        </a>
        <a href="<?= base_url('admin/reports') ?>" class="sidebar-link <?= is_active_route('/admin/reports') ? 'active' : '' ?>" title="Báo Cáo Doanh Thu">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">📈</span>
            <span class="sidebar-link-text">Báo Cáo Doanh Thu</span>
          </div>
        </a>
      </div>

      <div class="sidebar-group">
        <div class="sidebar-group-title">Nghiệp vụ Spa</div>
        <a href="<?= base_url('admin/appointments') ?>" class="sidebar-link <?= is_active_route('/admin/appointments') ? 'active' : '' ?>" title="Lịch Hẹn Dịch Vụ">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">📅</span>
            <span class="sidebar-link-text">Lịch Hẹn Dịch Vụ</span>
          </div>
        </a>
        <a href="<?= base_url('admin/orders') ?>" class="sidebar-link <?= is_active_route('/admin/orders') ? 'active' : '' ?>" title="Đơn Hàng Mỹ Phẩm">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">📦</span>
            <span class="sidebar-link-text">Đơn Hàng Mỹ Phẩm</span>
          </div>
        </a>
        <a href="<?= base_url('admin/payments') ?>" class="sidebar-link <?= is_active_route('/admin/payments') ? 'active' : '' ?>" title="Thanh Toán &amp; Đối Soát">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">💳</span>
            <span class="sidebar-link-text">Thanh Toán & Đối Soát</span>
          </div>
        </a>
        <a href="<?= base_url('admin/reviews') ?>" class="sidebar-link <?= is_active_route('/admin/reviews') ? 'active' : '' ?>" title="Đánh Giá &amp; Kiểm Duyệt">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">⭐</span>
            <span class="sidebar-link-text">Đánh Giá & Kiểm Duyệt</span>
          </div>
        </a>
      </div>

      <div class="sidebar-group">
        <div class="sidebar-group-title">Danh mục & Nhân sự</div>
        <a href="<?= base_url('admin/services') ?>" class="sidebar-link <?= is_active_route('/admin/services') ? 'active' : '' ?>" title="Dịch Vụ Spa">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">💆‍♀️</span>
            <span class="sidebar-link-text">Dịch Vụ Spa</span>
          </div>
        </a>
        <a href="<?= base_url('admin/service-categories') ?>" class="sidebar-link <?= is_active_route('/admin/service-categories') ? 'active' : '' ?>" title="Danh Mục Dịch Vụ">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">🗂️</span>
            <span class="sidebar-link-text">Danh Mục Dịch Vụ</span>
          </div>
        </a>
        <a href="<?= base_url('admin/products') ?>" class="sidebar-link <?= is_active_route('/admin/products') ? 'active' : '' ?>" title="Sản Phẩm &amp; Kho">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">🧴</span>
            <span class="sidebar-link-text">Sản Phẩm & Kho</span>
          </div>
        </a>
        <a href="<?= base_url('admin/categories') ?>" class="sidebar-link <?= is_active_route('/admin/categories') ? 'active' : '' ?>" title="Danh Mục Sản Phẩm">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">📁</span>
            <span class="sidebar-link-text">Danh Mục Sản Phẩm</span>
          </div>
        </a>
      </div>

      <div class="sidebar-group">
        <div class="sidebar-group-title">Quản lý nhân sự</div>
        <a href="<?= base_url('admin/employees') ?>" class="sidebar-link <?= (is_active_route('/admin/employees') || is_active_route('/admin/staff')) ? 'active' : '' ?>" title="Đội Ngũ Kỹ Thuật Viên">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">👩‍⚕️</span>
            <span class="sidebar-link-text">Đội Ngũ Kỹ Thuật Viên</span>
          </div>
        </a>
        <a href="<?= base_url('admin/employee-schedules') ?>" class="sidebar-link <?= is_active_route('/admin/employee-schedules') ? 'active' : '' ?>" title="Phân Ca Làm Việc">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">🕒</span>
            <span class="sidebar-link-text">Phân Ca Làm Việc</span>
          </div>
        </a>
        <a href="<?= base_url('admin/employee-time-off') ?>" class="sidebar-link <?= is_active_route('/admin/employee-time-off') ? 'active' : '' ?>" title="Quản Lý Ngày Nghỉ">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">🏖️</span>
            <span class="sidebar-link-text">Quản Lý Ngày Nghỉ</span>
          </div>
        </a>
      </div>

      <div class="sidebar-group">
        <div class="sidebar-group-title">Hệ thống</div>
        <a href="<?= base_url('admin/vouchers') ?>" class="sidebar-link <?= is_active_route('/admin/vouchers') ? 'active' : '' ?>" title="Mã Giảm Giá">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">🏷️</span>
            <span class="sidebar-link-text">Mã Giảm Giá</span>
          </div>
        </a>
        <a href="<?= base_url('admin/chatbot') ?>" class="sidebar-link <?= is_active_route('/admin/chatbot') ? 'active' : '' ?>" title="AI Gemini Chatbot">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">🤖</span>
            <span class="sidebar-link-text">AI Gemini Chatbot</span>
          </div>
        </a>
      </div>
    </div>

    <div class="sidebar-footer">
      <a href="<?= base_url('admin/profile') ?>" class="sidebar-link <?= is_active_route('/admin/profile') ? 'active' : '' ?>" title="Hồ sơ quản trị">
        <div class="sidebar-link-content">
          <span class="sidebar-link-icon">👤</span>
          <span class="sidebar-link-text">Hồ sơ quản trị</span>
        </div>
      </a>
      <form method="POST" action="<?= base_url('logout') ?>" style="margin: 0; padding: 0;">
        <?= csrf_field() ?>
        <button type="submit" class="sidebar-link sidebar-logout-btn" title="Đăng xuất">
          <div class="sidebar-link-content">
            <span class="sidebar-link-icon">🚪</span>
            <span class="sidebar-link-text">Đăng xuất</span>
          </div>
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN WRAPPER -->
  <div class="admin-main">
    <!-- Topbar Header -->
    <header class="admin-topbar">
      <div class="topbar-left">
        <button type="button" class="mobile-menu-toggle" aria-label="Mở menu quản trị">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h1 class="topbar-page-title"><?= e($pageTitle ?? 'Admin Dashboard') ?></h1>
      </div>
      <div class="topbar-right">
        <button type="button" class="theme-toggle-pill" data-theme-toggle aria-pressed="false" aria-label="Chuyển sang chế độ tối">
          <span data-theme-icon="moon" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
          </span>
          <span data-theme-icon="sun" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
          </span>
          <span class="theme-toggle-text">Chế độ tối</span>
        </button>
        <a href="<?= base_url('admin/profile') ?>" class="topbar-user" title="Hồ sơ cá nhân & Thay đổi ảnh đại diện" style="text-decoration: none; color: inherit;">
          <img src="<?= e(user_avatar_url(session_get('user_avatar'), 'admin')) ?>" alt="<?= e(session_get('user_name', 'Quản Trị Viên')) ?>" class="admin-topbar-avatar" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 1.5px solid <?= !empty(session_get('user_avatar')) ? 'var(--color-accent-gold, #C4A470)' : '#D0D5DD' ?>; background: #E4E6EB;">
          <div class="user-info">
            <span class="user-name"><?= e(session_get('user_name', 'Quản Trị Viên')) ?></span>
            <span class="user-role">Quản trị viên</span>
          </div>
        </a>
      </div>
    </header>

    <!-- Content Slot -->
    <main class="admin-content">
      <?= $content ?>
    </main>
  </div>

  <!-- Scripts -->
  <script src="<?= asset_url('js/theme.js') ?>"></script>
  <script src="<?= asset_url('js/admin.js') ?>"></script>
</body>
</html>
