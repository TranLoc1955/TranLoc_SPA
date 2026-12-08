<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= base_url() ?>">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title><?= e($pageTitle ?? ('Đăng Nhập — ' . config('app.name', 'TranLoc SPA'))) ?></title>

  <!-- Google Fonts: Be Vietnam Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

  <!-- Lucide Icons CDN -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Design System CSS -->
  <link rel="stylesheet" href="<?= asset_url('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/reset.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/components.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/customer.css') ?>">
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
<body class="auth-page-body">
  <script>
    (function () {
      if (document.documentElement.dataset.theme === 'dark') {
        document.body.dataset.authAmbiance = 'night';
      }
    })();
  </script>

  <!-- Layered Interactive 3D Zen Sanctuary Scene -->
  <div class="auth-zen-scene" id="authZenScene" aria-hidden="true">
    <canvas class="auth-zen-canvas" id="authZenCanvas"></canvas>
    <div class="auth-zen-paper-grain"></div>

    <div class="auth-zen-stage">
      <!-- Architectural Sanctuary Halo Arch -->
      <div class="auth-zen-arch">
        <div class="auth-zen-arch-outer"></div>
        <div class="auth-zen-arch-inner"></div>
        <div class="auth-zen-arch-crest">✧</div>
        <div class="auth-zen-orbit">
          <span class="auth-zen-orbit-bead auth-zen-orbit-bead--a"></span>
          <span class="auth-zen-orbit-bead auth-zen-orbit-bead--b"></span>
        </div>
      </div>

      <!-- Subtle Tilted Pond Plane -->
      <div class="auth-zen-water-plane">
        <span class="auth-zen-ripple" style="--ripple-index: 0;"></span>
        <span class="auth-zen-ripple" style="--ripple-index: 1;"></span>
        <span class="auth-zen-ripple" style="--ripple-index: 2;"></span>
      </div>

      <div class="auth-zen-botanicals">
        <!-- Top-Left Eucalyptus Branch + Detached Cast Shadow -->
        <div class="auth-zen-branch-shadow">
          <svg viewBox="0 0 280 340" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 -10C48 56 76 112 134 188C166 230 184 268 194 304" stroke="#2D3C31" stroke-width="5" stroke-linecap="round"/>
            <path d="M58 58C96 42 134 52 146 84C116 102 74 92 58 58Z" fill="#2D3C31"/>
            <path d="M44 92C14 114 10 152 38 172C66 154 72 114 44 92Z" fill="#2D3C31"/>
            <path d="M98 118C144 104 182 118 190 152C154 168 112 154 98 118Z" fill="#2D3C31"/>
            <path d="M84 152C48 176 44 218 76 238C108 218 114 176 84 152Z" fill="#2D3C31"/>
            <path d="M144 192C186 184 220 202 222 234C186 244 150 226 144 192Z" fill="#2D3C31"/>
            <path d="M138 228C110 250 112 288 142 302C168 282 168 246 138 228Z" fill="#2D3C31"/>
            <path d="M190 278C214 294 218 322 198 334C178 322 174 294 190 278Z" fill="#2D3C31"/>
          </svg>
        </div>

        <div class="auth-zen-branch">
          <svg class="auth-zen-branch-svg" viewBox="0 0 280 340" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 -10C48 56 76 112 134 188C166 230 184 268 194 304" stroke="url(#zenStemGrad)" stroke-width="3.2" stroke-linecap="round"/>
            <path d="M58 58C96 42 134 52 146 84C116 102 74 92 58 58Z" fill="url(#zenEucaGradA)"/>
            <path d="M62 60C90 66 116 74 140 82" stroke="rgba(253,251,247,0.5)" stroke-width="1.2" stroke-linecap="round"/>
            <path d="M44 92C14 114 10 152 38 172C66 154 72 114 44 92Z" fill="url(#zenEucaGradB)"/>
            <path d="M43 97C42 124 40 146 38 166" stroke="rgba(253,251,247,0.45)" stroke-width="1.1" stroke-linecap="round"/>
            <path d="M98 118C144 104 182 118 190 152C154 168 112 154 98 118Z" fill="url(#zenEucaGradA)"/>
            <path d="M104 122C132 130 160 139 182 148" stroke="rgba(253,251,247,0.48)" stroke-width="1.2" stroke-linecap="round"/>
            <path d="M84 152C48 176 44 218 76 238C108 218 114 176 84 152Z" fill="url(#zenEucaGradB)"/>
            <path d="M84 158C82 184 80 208 77 230" stroke="rgba(253,251,247,0.42)" stroke-width="1.1" stroke-linecap="round"/>
            <path d="M144 192C186 184 220 202 222 234C186 244 150 226 144 192Z" fill="url(#zenGoldSprigGrad)"/>
            <path d="M150 198C176 208 198 218 216 230" stroke="rgba(253,251,247,0.52)" stroke-width="1.1" stroke-linecap="round"/>
            <path d="M138 228C110 250 112 288 142 302C168 282 168 246 138 228Z" fill="url(#zenEucaGradA)"/>
            <path d="M190 278C214 294 218 322 198 334C178 322 174 294 190 278Z" fill="url(#zenGoldSprigGrad)"/>
            <defs>
              <linearGradient id="zenStemGrad" x1="20" y1="0" x2="195" y2="300" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#4A6552" stop-opacity="0.78"/>
                <stop offset="100%" stop-color="#8B7752" stop-opacity="0.55"/>
              </linearGradient>
              <linearGradient id="zenEucaGradA" x1="58" y1="58" x2="188" y2="160" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#8EB096" stop-opacity="0.78"/>
                <stop offset="100%" stop-color="#4E6D56" stop-opacity="0.56"/>
              </linearGradient>
              <linearGradient id="zenEucaGradB" x1="24" y1="95" x2="105" y2="236" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#A6C2AC" stop-opacity="0.74"/>
                <stop offset="100%" stop-color="#587A61" stop-opacity="0.48"/>
              </linearGradient>
              <linearGradient id="zenGoldSprigGrad" x1="145" y1="190" x2="220" y2="328" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#DFC495" stop-opacity="0.76"/>
                <stop offset="100%" stop-color="#9A7E4F" stop-opacity="0.48"/>
              </linearGradient>
            </defs>
          </svg>
        </div>

        <!-- Bottom-Right Zen Stacked Pebbles & Lotus Sculpture -->
        <div class="auth-zen-sculpture">
          <svg class="auth-zen-sculpture-svg" viewBox="0 0 280 260" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Water Reflection Ring -->
            <ellipse cx="144" cy="214" rx="112" ry="26" stroke="url(#zenRingGold)" stroke-width="1.2" opacity="0.75"/>
            <ellipse cx="144" cy="214" rx="84" ry="18" stroke="rgba(106,141,115,0.4)" stroke-width="1"/>
            <!-- Soft Pebble Cast Shadow -->
            <ellipse cx="148" cy="212" rx="68" ry="14" fill="rgba(42, 54, 45, 0.22)"/>

            <!-- Bottom Large Zen River Stone -->
            <path d="M78 194C78 171 107 156 144 156C181 156 210 171 210 194C210 210 183 218 144 218C105 218 78 210 78 194Z" fill="url(#zenStoneBase)"/>
            <ellipse cx="128" cy="172" rx="34" ry="9" fill="rgba(255, 250, 240, 0.16)"/>

            <!-- Middle Smooth Pebble -->
            <path d="M98 152C98 134 119 122 145 122C171 122 192 134 192 152C192 164 172 170 145 170C118 170 98 164 98 152Z" fill="url(#zenStoneMid)"/>
            <ellipse cx="133" cy="134" rx="24" ry="6.5" fill="rgba(255, 250, 240, 0.18)"/>

            <!-- Top Balance Pebble -->
            <path d="M119 116C119 103 130 95 145 95C160 95 171 103 171 116C171 124 160 128 145 128C130 128 119 124 119 116Z" fill="url(#zenStoneTop)"/>

            <!-- Lotus Flower Perched Beside Stones -->
            <g transform="translate(56, 138)">
              <path d="M44 58C26 52 14 36 16 20C30 26 42 40 44 58Z" fill="url(#zenLotusSide)" stroke="rgba(196,164,112,0.45)" stroke-width="0.9"/>
              <path d="M44 58C62 52 74 36 72 20C58 26 46 40 44 58Z" fill="url(#zenLotusSide)" stroke="rgba(196,164,112,0.45)" stroke-width="0.9"/>
              <path d="M44 58C31 44 28 24 36 10C44 22 48 40 44 58Z" fill="url(#zenLotusMid)" stroke="rgba(196,164,112,0.5)" stroke-width="0.9"/>
              <path d="M44 58C57 44 60 24 52 10C44 22 40 40 44 58Z" fill="url(#zenLotusMid)" stroke="rgba(196,164,112,0.5)" stroke-width="0.9"/>
              <path d="M44 58C34 40 34 18 44 4C54 18 54 40 44 58Z" fill="url(#zenLotusCore)" stroke="rgba(223,195,143,0.72)" stroke-width="1"/>
            </g>

            <defs>
              <linearGradient id="zenRingGold" x1="32" y1="214" x2="256" y2="214" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#C4A470" stop-opacity="0.1"/>
                <stop offset="50%" stop-color="#C4A470" stop-opacity="0.65"/>
                <stop offset="100%" stop-color="#C4A470" stop-opacity="0.1"/>
              </linearGradient>
              <linearGradient id="zenStoneBase" x1="88" y1="158" x2="196" y2="216" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#6C7D70"/>
                <stop offset="52%" stop-color="#4A5A4E"/>
                <stop offset="100%" stop-color="#313E34"/>
              </linearGradient>
              <linearGradient id="zenStoneMid" x1="104" y1="124" x2="184" y2="168" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#87998B"/>
                <stop offset="55%" stop-color="#5B6E60"/>
                <stop offset="100%" stop-color="#3D4B40"/>
              </linearGradient>
              <linearGradient id="zenStoneTop" x1="122" y1="96" x2="168" y2="128" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#D7BE92"/>
                <stop offset="100%" stop-color="#8C734B"/>
              </linearGradient>
              <linearGradient id="zenLotusSide" x1="44" y1="18" x2="44" y2="58" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FBF6EC" stop-opacity="0.92"/>
                <stop offset="100%" stop-color="#D5B98A" stop-opacity="0.65"/>
              </linearGradient>
              <linearGradient id="zenLotusMid" x1="44" y1="10" x2="44" y2="58" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FFFDF8" stop-opacity="0.96"/>
                <stop offset="100%" stop-color="#DFC493" stop-opacity="0.72"/>
              </linearGradient>
              <linearGradient id="zenLotusCore" x1="44" y1="4" x2="44" y2="58" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FFFDF7"/>
                <stop offset="100%" stop-color="#C4A470" stop-opacity="0.82"/>
              </linearGradient>
            </defs>
          </svg>
        </div>

        <!-- Floating Minimalist Petals -->
        <div class="auth-zen-leaf auth-zen-leaf--petal-top">
          <svg class="auth-zen-leaf-svg" viewBox="0 0 120 140" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M60 10C92 34 108 72 98 102C88 128 60 132 60 132C60 132 32 128 22 102C12 72 28 34 60 10Z" fill="url(#zenPetalGradFloat)" stroke="rgba(196, 164, 112, 0.36)" stroke-width="1"/>
            <path d="M60 18C60 56 60 96 60 126M60 58C72 50 82 44 88 38M60 82C48 74 38 66 32 60" stroke="rgba(255, 252, 245, 0.45)" stroke-width="1.1" stroke-linecap="round"/>
            <defs>
              <linearGradient id="zenPetalGradFloat" x1="42" y1="10" x2="78" y2="132" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FBF4E7" stop-opacity="0.88"/>
                <stop offset="55%" stop-color="#E8D2AC" stop-opacity="0.68"/>
                <stop offset="100%" stop-color="#C4A470" stop-opacity="0.34"/>
              </linearGradient>
            </defs>
          </svg>
        </div>

        <div class="auth-zen-leaf auth-zen-leaf--petal-bottom">
          <svg class="auth-zen-leaf-svg" viewBox="0 0 120 140" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M60 12C94 40 104 78 90 106C78 128 60 130 60 130C60 130 42 128 30 106C16 78 26 40 60 12Z" fill="url(#zenSagePetalGradFloat)" stroke="rgba(106, 141, 115, 0.32)" stroke-width="1"/>
            <path d="M60 20C60 58 60 94 60 124M60 64C72 56 80 50 86 44M60 86C48 78 40 72 34 66" stroke="rgba(253, 251, 247, 0.45)" stroke-width="1.1" stroke-linecap="round"/>
            <defs>
              <linearGradient id="zenSagePetalGradFloat" x1="30" y1="18" x2="90" y2="128" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#BFD5C5" stop-opacity="0.72"/>
                <stop offset="55%" stop-color="#8DAE94" stop-opacity="0.48"/>
                <stop offset="100%" stop-color="#5C7E65" stop-opacity="0.26"/>
              </linearGradient>
            </defs>
          </svg>
        </div>
      </div>
    </div>
  </div>

  <!-- Editorial Perimeter Frame & Sanctuary Ambiance Switcher -->
  <div class="auth-editorial-rail" aria-hidden="true">
    <span class="auth-editorial-rail-line"></span>
    <span>THÂN &bull; TÂM &bull; TRÍ &middot; TRANLOC SPA</span>
  </div>

  <div class="auth-top-bar">
    <div class="auth-editorial-meta" aria-hidden="true">
      <span class="auth-editorial-dot"></span>
      <span>ĐÀ NẴNG</span>
    </div>

    <button type="button" class="auth-ambiance-toggle" id="authAmbianceToggle" data-theme-toggle aria-pressed="false" aria-label="Chuyển sang không gian Thiền Đêm">
      <span class="auth-icon-moon" data-theme-icon="moon"><i data-lucide="moon" style="width: 14px; height: 14px;"></i></span>
      <span class="auth-icon-sun" data-theme-icon="sun"><i data-lucide="sun" style="width: 14px; height: 14px;"></i></span>
      <span class="auth-ambiance-label">Trà Sáng</span>
    </button>
  </div>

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
  <script src="<?= asset_url('js/theme.js') ?>"></script>
  <script src="<?= asset_url('js/auth-zen.js') ?>"></script>
</body>
</html>
