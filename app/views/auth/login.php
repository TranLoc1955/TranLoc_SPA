<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-tagline">Luxury Wellness &amp; Beauty Care</div>
      <a href="<?= base_url('home') ?>" class="brand-logo" style="margin-bottom: var(--space-sm); display: inline-flex;">
        <span class="monogram">✧</span> <?= e(config('app.name', 'TranLoc SPA')) ?>
      </a>
      <h1 style="font-size: 1.75rem; margin-bottom: 4px;">Đăng Nhập Hệ Thống</h1>
      <p style="color: var(--color-text-muted); font-size: 13.5px; margin-bottom: 0;">
        Chào mừng bạn trở lại với <?= e(config('app.name', 'TranLoc SPA')) ?>
      </p>
    </div>

    <!-- Thông báo lỗi chung nếu có -->
    <?php if (!empty($errors['general'])): ?>
      <div style="background-color: #FFF2F0; border: 1px solid #FFCCC7; border-left: 4px solid #FF4D4F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); font-size: 13.5px; color: #CF1322;">
        ⚠️ <?= e($errors['general']) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('login') ?>" id="customer-login-form">
      <?= csrf_field() ?>

      <div class="form-group">
        <label for="login-email" class="form-label">Email tài khoản <span class="required">*</span></label>
        <input type="email" name="email" id="login-email" class="form-input <?= !empty($errors['email']) ? 'input-error' : '' ?>" placeholder="Nhập địa chỉ email của bạn" value="<?= e($old['email'] ?? '') ?>" required autofocus>
        <?php if (!empty($errors['email'])): ?>
          <span class="form-helper" style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['email']) ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <label for="login-password" class="form-label">Mật khẩu <span class="required">*</span></label>
          <a href="javascript:void(0)" onclick="alert('Tính năng khôi phục mật khẩu tự động qua Email OTP đang được bảo trì. Quý khách vui lòng liên hệ quầy lễ tân hoặc hotline <?= e(config('app.hotline', '0778591167')) ?> để được hỗ trợ cấp lại mật khẩu.')" style="font-size: 12.5px; color: var(--color-text-muted); text-decoration: underline;">Quên mật khẩu?</a>
        </div>
        <div style="position: relative;">
          <input type="password" name="password" id="login-password" class="form-input <?= !empty($errors['password']) ? 'input-error' : '' ?>" placeholder="Nhập mật khẩu của bạn" required style="padding-right: 44px;">
          <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('login-password')" aria-label="Hiện mật khẩu" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 1.1rem; cursor: pointer; color: var(--color-text-muted);">
            👁️
          </button>
        </div>
        <?php if (!empty($errors['password'])): ?>
          <span class="form-helper" style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['password']) ?></span>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top: var(--space-md); margin-bottom: var(--space-md);">
        Đăng Nhập
      </button>
    </form>

    <div style="text-align: center; font-size: 14px; margin-top: var(--space-md); padding-top: var(--space-md); border-top: 1px solid var(--color-border-subtle);">
      Chưa có tài khoản tại <?= e(config('app.name', 'TranLoc SPA')) ?>? <a href="<?= base_url('register') ?>" style="font-weight: 600; color: var(--color-primary-dark); text-decoration: underline;">Đăng ký ngay</a>
    </div>

    <div style="text-align: center; margin-top: var(--space-md);">
      <a href="<?= base_url('home') ?>" class="btn btn-text" style="font-size: 12.5px; color: var(--color-text-muted);">
        Khám phá trang chủ với tư cách khách &rarr;
      </a>
    </div>
  </div>
</div>

<script>
  function togglePasswordVisibility(fieldId) {
    const input = document.getElementById(fieldId);
    if (input) {
      input.type = input.type === 'password' ? 'text' : 'password';
    }
  }
</script>
