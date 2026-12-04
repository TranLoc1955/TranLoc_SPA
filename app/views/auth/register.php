<div class="auth-wrapper">
  <div class="auth-card" style="max-width: 500px;">
    <div class="auth-header">
      <div class="auth-tagline">Luxury Wellness &amp; Beauty Care</div>
      <a href="<?= base_url('home') ?>" class="brand-logo" style="margin-bottom: var(--space-sm); display: inline-flex;">
        <span class="monogram">✧</span> <?= e(config('app.name', 'TranLoc SPA')) ?>
      </a>
      <h1 style="font-size: 1.75rem; margin-bottom: 4px;">Đăng Ký Thành Viên</h1>
      <p style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
        Gia nhập cộng đồng <?= e(config('app.name', 'TranLoc SPA')) ?> để nhận đặc quyền chăm sóc và ưu đãi riêng
      </p>
    </div>

    <!-- Thông báo lỗi chung nếu có -->
    <?php if (!empty($errors['general'])): ?>
      <div style="background-color: #FFF2F0; border: 1px solid #FFCCC7; border-left: 4px solid #FF4D4F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); font-size: 13.5px; color: #CF1322;">
        ⚠️ <?= e($errors['general']) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('register') ?>" id="customer-register-form">
      <?= csrf_field() ?>

      <div class="form-group">
        <label for="reg-name" class="form-label">Họ và tên <span class="required">*</span></label>
        <input type="text" name="full_name" id="reg-name" class="form-input <?= !empty($errors['full_name']) ? 'input-error' : '' ?>" placeholder="Ví dụ: Hoàng Yến" value="<?= e($old['full_name'] ?? '') ?>" required autofocus>
        <?php if (!empty($errors['full_name'])): ?>
          <span class="form-helper" style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['full_name']) ?></span>
        <?php endif; ?>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
        <div class="form-group">
          <label for="reg-phone" class="form-label">Số điện thoại <span class="required">*</span></label>
          <input type="tel" name="phone" id="reg-phone" class="form-input <?= !empty($errors['phone']) ? 'input-error' : '' ?>" placeholder="0912 345 678" value="<?= e($old['phone'] ?? '') ?>" required>
          <?php if (!empty($errors['phone'])): ?>
            <span class="form-helper" style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['phone']) ?></span>
          <?php endif; ?>
        </div>
        <div class="form-group">
          <label for="reg-email" class="form-label">Email <span class="required">*</span></label>
          <input type="email" name="email" id="reg-email" class="form-input <?= !empty($errors['email']) ? 'input-error' : '' ?>" placeholder="name@example.com" value="<?= e($old['email'] ?? '') ?>" required>
          <?php if (!empty($errors['email'])): ?>
            <span class="form-helper" style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['email']) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <div class="form-group">
        <label for="reg-password" class="form-label">Mật khẩu <span class="required">*</span></label>
        <div style="position: relative;">
          <input type="password" name="password" id="reg-password" class="form-input <?= !empty($errors['password']) ? 'input-error' : '' ?>" placeholder="Tối thiểu 6 ký tự" required style="padding-right: 44px;">
          <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('reg-password')" aria-label="Hiện mật khẩu" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 1.1rem; cursor: pointer; color: var(--color-text-muted);">
            👁️
          </button>
        </div>
        <?php if (!empty($errors['password'])): ?>
          <span class="form-helper" style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['password']) ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="reg-confirm-password" class="form-label">Xác nhận mật khẩu <span class="required">*</span></label>
        <div style="position: relative;">
          <input type="password" name="confirm_password" id="reg-confirm-password" class="form-input <?= !empty($errors['confirm_password']) ? 'input-error' : '' ?>" placeholder="Nhập lại mật khẩu" required style="padding-right: 44px;">
          <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('reg-confirm-password')" aria-label="Hiện mật khẩu" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 1.1rem; cursor: pointer; color: var(--color-text-muted);">
            👁️
          </button>
        </div>
        <?php if (!empty($errors['confirm_password'])): ?>
          <span class="form-helper" style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['confirm_password']) ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group" style="margin-top: var(--space-xs); margin-bottom: var(--space-lg);">
        <label class="form-checkbox" style="font-size: 13px; line-height: 1.5;">
          <input type="checkbox" name="terms" id="reg-terms" value="1" required checked>
          <span>Tôi đã đọc và đồng ý với <a href="<?= base_url('about') ?>" target="_blank" style="color: var(--color-primary-dark); text-decoration: underline;">Điều khoản dịch vụ</a> &amp; <a href="<?= base_url('about') ?>" target="_blank" style="color: var(--color-primary-dark); text-decoration: underline;">Chính sách bảo mật</a> của <?= e(config('app.name', 'TranLoc SPA')) ?>.</span>
        </label>
        <?php if (!empty($errors['terms'])): ?>
          <span class="form-helper" style="color: #CF1322; font-size: 12px; margin-top: 4px; display: block;"><?= e($errors['terms']) ?></span>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-bottom: var(--space-md);">
        Đăng Ký Tài Khoản
      </button>
    </form>

    <div style="text-align: center; font-size: 14px; margin-top: var(--space-md); padding-top: var(--space-md); border-top: 1px solid var(--color-border-subtle);">
      Đã có tài khoản thành viên? <a href="<?= base_url('login') ?>" style="font-weight: 600; color: var(--color-primary-dark); text-decoration: underline;">Đăng nhập ngay</a>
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
