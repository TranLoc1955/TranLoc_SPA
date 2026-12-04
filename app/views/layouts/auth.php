<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= base_url() ?>">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title><?= e($pageTitle ?? ('Đăng Nhập — ' . config('app.name', 'TranLoc SPA'))) ?></title>

  <!-- Google Fonts: Playfair Display, Cormorant Garamond & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Lucide Icons CDN -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Design System CSS -->
  <link rel="stylesheet" href="<?= asset_url('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/reset.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/components.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/customer.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/responsive.css') ?>">
</head>
<body class="auth-page-body">

  <main class="auth-page-shell">
    <!-- Flash Messages -->
    <?php if ($flashSuccess = flash('success')): ?>
      <div class="auth-flash auth-flash-success" role="status">
        <span>🌿</span>
        <span><?= e($flashSuccess) ?></span>
      </div>
    <?php endif; ?>
    <?php if ($flashWarning = flash('warning')): ?>
      <div class="auth-flash auth-flash-warning" role="alert">
        <span>⚠️</span>
        <span><?= e($flashWarning) ?></span>
      </div>
    <?php endif; ?>

    <?= $content ?>

    <footer class="auth-mini-footer">
      <span>© <?= date('Y') ?> <?= e(config('app.name', 'TranLoc SPA')) ?> &middot; <?= e(config('app.company_name', 'CONG TY TNHH CNPM SPA')) ?></span>
    </footer>
  </main>

  <script>
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  </script>
</body>
</html>
