<?php
// app/views/partials/customer/footer.php
$spaName      = config('app.name', 'TranLoc SPA');
$companyName  = config('app.company_name', 'CONG TY TNHH CNPM SPA');
$spaEmail     = config('app.email', 'tranlocqb05@gmail.com');
$spaHotline   = config('app.hotline', '0778591167');
$spaAddress   = config('app.address', '150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng');
$openingHours = config('app.opening_hours', '08:00 - 20:30');
?>
<!-- Site Footer -->
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a href="<?= base_url('home') ?>" class="brand-logo" style="margin-bottom: var(--space-sm); display: inline-block;">
        <span class="monogram">✧</span> <?= e($spaName) ?>
      </a>
      <p>Không gian chăm sóc sức khỏe và phục hồi năng lượng cao cấp dành riêng cho bạn. Tinh tế, an yên và thuần khiết thảo dược tự nhiên.</p>
      <p style="font-size: 12px; color: var(--color-text-light); margin-top: 8px; margin-bottom: 0;">
        Đơn vị chủ quản: <strong><?= e($companyName) ?></strong>
      </p>
    </div>
    <div>
      <h4 class="footer-title">Dịch Vụ Nổi Bật</h4>
      <div class="footer-links">
        <a href="<?= base_url('services') ?>" class="footer-link">Massage trị liệu đá nóng</a>
        <a href="<?= base_url('services') ?>" class="footer-link">Chăm sóc da mặt hoa sen</a>
        <a href="<?= base_url('services') ?>" class="footer-link">Massage cổ vai gáy chuyên sâu</a>
        <a href="<?= base_url('services') ?>" class="footer-link">Gội đầu dưỡng sinh thảo mộc</a>
      </div>
    </div>
    <div>
      <h4 class="footer-title">Về <?= e($spaName) ?></h4>
      <div class="footer-links">
        <a href="<?= base_url('about') ?>" class="footer-link">Câu chuyện thương hiệu</a>
        <a href="<?= base_url('about#team') ?>" class="footer-link">Đội ngũ chuyên viên</a>
        <a href="<?= base_url('appointments') ?>" class="footer-link">Chính sách hủy lịch hẹn</a>
        <a href="<?= base_url('profile') ?>" class="footer-link">Tài khoản cá nhân</a>
      </div>
    </div>
    <div>
      <h4 class="footer-title">Thông Tin Liên Hệ</h4>
      <div class="footer-links">
        <span class="footer-link"><i data-lucide="clock" style="display:inline; width:14px; height:14px;"></i> Giờ mở cửa: <?= e($openingHours) ?> (T2 - CN)</span>
        <span class="footer-link"><i data-lucide="phone" style="display:inline; width:14px; height:14px;"></i> Hotline: <?= e($spaHotline) ?></span>
        <span class="footer-link"><i data-lucide="mail" style="display:inline; width:14px; height:14px;"></i> Email: <?= e($spaEmail) ?></span>
        <span class="footer-link"><i data-lucide="map-pin" style="display:inline; width:14px; height:14px;"></i> Địa chỉ: <?= e($spaAddress) ?></span>
      </div>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>© <?= date('Y') ?> <?= e($spaName) ?> (<?= e($companyName) ?>). Mọi quyền được bảo lưu.</span>
    <span>Kiến trúc PHP MVC thuần · MySQL PDO · Luxury Wellness &amp; Minimalist</span>
  </div>
</footer>
