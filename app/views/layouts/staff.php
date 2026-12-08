<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? ('Staff Portal — Bảng Điều Khiển Kỹ Thuật Viên | ' . config('app.name', 'TranLoc SPA'))) ?></title>

  <!-- Google Fonts: Be Vietnam Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

  <!-- Lucide Icons CDN -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- CSS Stylesheets -->
  <link rel="stylesheet" href="<?= asset_url('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/reset.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/components.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/staff.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/responsive.css') ?>">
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
<body class="staff-body">

  <!-- Staff Sidebar -->
  <aside id="staff-sidebar" class="staff-sidebar">
    <div class="staff-sidebar-brand">
      <span class="monogram">✧</span> TranLoc <span class="staff-sidebar-role">Staff</span>
    </div>

    <nav class="staff-sidebar-nav">
      <a href="<?= base_url('staff/dashboard') ?>" class="staff-nav-link <?= is_active_route('/staff/dashboard') ? 'active' : '' ?>">
        <i data-lucide="layout-dashboard" class="icon"></i>
        <span>Tổng Quan Ca Trực</span>
      </a>
      <a href="<?= base_url('staff/appointments') ?>" class="staff-nav-link <?= is_active_route('/staff/appointments') ? 'active' : '' ?>">
        <i data-lucide="calendar-check" class="icon"></i>
        <span>Lịch Hẹn Của Tôi</span>
      </a>
      <a href="<?= base_url('staff/schedule') ?>" class="staff-nav-link <?= is_active_route('/staff/schedule') ? 'active' : '' ?>">
        <i data-lucide="calendar" class="icon"></i>
        <span>Lịch Làm Việc</span>
      </a>
      <a href="<?= base_url('staff/profile') ?>" class="staff-nav-link <?= is_active_route('/staff/profile') ? 'active' : '' ?>">
        <i data-lucide="user-check" class="icon"></i>
        <span>Hồ Sơ Chuyên Viên</span>
      </a>
    </nav>

    <div class="staff-sidebar-footer">
      <div class="staff-user-card">
        <div class="staff-avatar" style="overflow: hidden; background: #E4E6EB;">
          <img src="<?= e(user_avatar_url(session_get('user_avatar'), 'staff')) ?>" alt="<?= e(session_get('user_name', 'Kỹ Thuật Viên')) ?>" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; display: block; background: #E4E6EB;">
        </div>
        <div class="staff-info">
          <div class="staff-name"><?= e(session_get('user_name', 'Kỹ Thuật Viên')) ?></div>
          <div class="staff-level">Chuyên viên Trị liệu</div>
        </div>
      </div>
      <form method="POST" action="<?= base_url('logout') ?>" style="margin-top: 8px;">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline btn-sm btn-block" style="color: #E63946;">
          <i data-lucide="log-out"></i> Đăng Xuất
        </button>
      </form>
    </div>
  </aside>

  <!-- Staff Content Wrapper -->
  <div class="staff-main-wrapper">
    <!-- Topbar -->
    <header class="staff-topbar">
      <div class="staff-topbar-left">
        <button id="staff-sidebar-toggle" class="staff-sidebar-toggle" aria-label="Đóng mở menu">
          <i data-lucide="menu"></i>
        </button>
        <h1 class="staff-topbar-title"><?= e($pageTitle ?? 'Bảng Điều Khiển KTV') ?></h1>
      </div>
      <div class="staff-topbar-right">
        <button type="button" class="theme-toggle-pill" data-theme-toggle aria-pressed="false" aria-label="Chuyển sang chế độ tối">
          <span data-theme-icon="moon" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
          </span>
          <span data-theme-icon="sun" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
          </span>
          <span class="theme-toggle-text">Chế độ tối</span>
        </button>
        <span class="staff-status-badge status-online">● Đang trong ca</span>
      </div>
    </header>

    <!-- Main Content -->
    <main class="staff-content">
      <?= $content ?>
    </main>
  </div>

  <!-- Scripts -->
  <script src="<?= asset_url('js/theme.js') ?>"></script>
  <script src="<?= asset_url('js/main.js') ?>"></script>
  <script>
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  </script>
</body>
</html>
