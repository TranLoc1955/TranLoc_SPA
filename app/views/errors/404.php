<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Không Tìm Thấy Trang | <?= e(config('app.name', 'TranLoc SPA')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset_url('css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset_url('css/reset.css') ?>">
    <link rel="stylesheet" href="<?= asset_url('css/components.css') ?>">
    <style>
        body {
            background-color: var(--color-cream, #FDFBF7);
            color: var(--color-charcoal, #2D312E);
            font-family: var(--font-body, 'Be Vietnam Pro', sans-serif);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            box-sizing: border-box;
            text-align: center;
        }
        .error-card {
            max-width: 540px;
            background: #FFFFFF;
            border: 1px solid var(--color-border, #E8E5DF);
            border-radius: 16px;
            padding: 48px 36px;
            box-shadow: 0 10px 30px rgba(45, 49, 46, 0.06);
        }
        .error-code {
            font-family: var(--font-heading, 'Be Vietnam Pro', sans-serif);
            font-size: 88px;
            line-height: 1;
            color: var(--color-gold, #C2A676);
            margin: 0 0 16px 0;
            font-weight: 600;
        }
        .error-title {
            font-family: var(--font-heading, 'Be Vietnam Pro', sans-serif);
            font-size: 28px;
            color: var(--color-charcoal, #2D312E);
            margin: 0 0 16px 0;
        }
        .error-desc {
            color: var(--color-slate, #737A74);
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 32px;
        }
    </style>
    <link rel="stylesheet" href="<?= asset_url('css/theme.css') ?>">
    <script>
        (function () {
            try {
                var t = window.localStorage.getItem('tranloc_theme');
                if (!t) t = window.localStorage.getItem('tranloc_auth_ambiance') === 'night' ? 'dark' : 'light';
                document.documentElement.dataset.theme = (t === 'dark') ? 'dark' : 'light';
            } catch (e) {}
        })();
    </script>
</head>
<body>
    <div class="error-card">
        <div class="error-code">404</div>
        <h1 class="error-title">Không Tìm Thấy Trang</h1>
        <p class="error-desc"><?= e($message ?? 'Trang bạn đang tìm kiếm không tồn tại, đã bị gỡ bỏ hoặc tạm thời không khả dụng tại ' . config('app.name', 'TranLoc SPA') . '.') ?></p>
        <a href="<?= base_url('/') ?>" class="btn btn-primary" style="display: inline-block;">
            Trở Về Trang Chủ
        </a>
    </div>
</body>
</html>
