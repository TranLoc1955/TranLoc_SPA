<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= base_url() ?>">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title><?= e($pageTitle ?? (config('app.name', 'TranLoc SPA') . ' — Nơi Thân - Tâm - Trí Tìm Về Miền Tĩnh Lặng')) ?></title>

  <!-- Google Fonts: Be Vietnam Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

  <!-- Lucide Icons CDN -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Design System CSS (Tải qua asset_url) -->
  <link rel="stylesheet" href="<?= asset_url('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/reset.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/components.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/customer.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/responsive.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/chatbot.css') ?>">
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
<body>

  <!-- Toast Container -->
  <div class="toast-container" id="toast-container"></div>

  <!-- Header Component -->
  <?php component('customer.header'); ?>

  <!-- Mobile Drawer Component -->
  <?php component('customer.drawer'); ?>

  <!-- Flash Messages (nếu có từ Controller) -->
  <?php if ($flashSuccess = flash('success')): ?>
    <div style="background-color: var(--color-sage-bg, #F4F6F3); border-bottom: 1px solid var(--color-sage, #8A9A86); padding: 12px 24px; text-align: center; color: var(--color-sage-dark, #586854); font-size: 14px;">
      🌿 <?= e($flashSuccess) ?>
    </div>
  <?php endif; ?>
  <?php if ($flashWarning = flash('warning')): ?>
    <div style="background-color: #FFF9E6; border-bottom: 1px solid #FFE58F; padding: 12px 24px; text-align: center; color: #874D00; font-size: 14px;">
      ⚠️ <?= e($flashWarning) ?>
    </div>
  <?php endif; ?>

  <!-- Main Content Body -->
  <main>
    <?= $content ?>
  </main>

  <!-- Footer Component -->
  <?php component('customer.footer'); ?>

  <!-- Chatbot AI Component (Prompt 17) -->
  <?php component('customer.chatbot-widget'); ?>

  <!-- Scripts -->
  <script src="<?= asset_url('js/demo-data.js') ?>"></script>
  <script src="<?= asset_url('js/main.js') ?>"></script>
  <script src="<?= asset_url('js/components.js') ?>"></script>
  <script src="<?= asset_url('js/customer.js') ?>"></script>
  <script src="<?= asset_url('js/chatbot.js') ?>"></script>
  <script src="<?= asset_url('js/theme.js') ?>"></script>
  <script>
    // Kích hoạt render icon Lucide
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  </script>
</body>
</html>
