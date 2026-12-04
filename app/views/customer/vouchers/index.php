<!-- Page Header -->
<div style="background: linear-gradient(135deg, #2D3E35 0%, #1E2B25 100%); color: #FDFBF7; padding: 48px 0; text-align: center;">
  <div class="container">
    <span style="display: inline-block; font-size: 12px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--color-accent-gold, #D4AF37); margin-bottom: 8px; font-weight: 600;">
      ƯU ĐÃI ĐẶC QUYỀN
    </span>
    <h1 style="font-family: var(--font-heading); font-size: 2.4rem; color: #FDFBF7; margin: 0 0 12px 0;">
      Mã Giảm Giá & Voucher Khuyến Mãi
    </h1>
    <p style="color: rgba(253, 251, 247, 0.8); max-width: 600px; margin: 0 auto; font-size: 14.5px;">
      Khám phá các ưu đãi độc quyền dành cho dịch vụ chăm sóc sắc đẹp, thư giãn trị liệu và mỹ phẩm hữu cơ cao cấp tại <?= e(config('app.name', 'TranLoc SPA')) ?>.
    </p>
  </div>
</div>

<div class="container section" style="padding: 48px 20px;">

  <!-- Alert for Copy Toast -->
  <div id="copyToast" style="display: none; position: fixed; top: 24px; right: 24px; z-index: 9999; background: #274916; color: #FFF; padding: 12px 20px; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); font-size: 13.5px; align-items: center; gap: 8px;">
    <span>✓ Đã sao chép mã voucher vào bộ nhớ tạm!</span>
  </div>

  <?php if (empty($vouchers)): ?>
    <div style="text-align: center; padding: 60px 20px; background: #FFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
      <div style="font-size: 48px; margin-bottom: 12px;">🎟️</div>
      <h3 style="font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: 8px;">Hiện Chưa Có Mã Ưu Đãi Mới</h3>
      <p style="color: var(--color-text-muted); font-size: 14px; max-width: 450px; margin: 0 auto 20px auto;">
        <?= e(config('app.name', 'TranLoc SPA')) ?> đang chuẩn bị các chương trình tri ân hấp dẫn. Quý khách vui lòng quay lại sau hoặc đăng ký nhận bản tin!
      </p>
      <a href="<?= base_url('services') ?>" class="btn btn-primary" style="padding: 10px 24px; background: var(--color-primary); color: #FFF; text-decoration: none; border-radius: 4px; font-weight: 500;">
        Khám Phá Dịch Vụ Spa
      </a>
    </div>
  <?php else: ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
      <?php foreach ($vouchers as $v): ?>
        <?php
          $scopeText = match($v['applicable_to']) {
            'product' => 'Áp dụng: Sản phẩm',
            'service' => 'Áp dụng: Dịch vụ Spa',
            default   => 'Áp dụng: Toàn bộ SP & DV',
          };
          $scopeBg = match($v['applicable_to']) {
            'product' => '#F9F0FF',
            'service' => '#E6FFFB',
            default   => '#E6F7FF',
          };
          $scopeColor = match($v['applicable_to']) {
            'product' => '#722ED1',
            'service' => '#13C2C2',
            default   => '#096DD9',
          };
          $isPercent = $v['discount_type'] === 'percentage';
        ?>
        <div class="card voucher-card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04); display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s;">
          
          <!-- Top decorative header -->
          <div style="background: linear-gradient(135deg, #F9F7F2 0%, #F0ECE1 100%); padding: 18px 20px; border-bottom: 1px dashed #D9D2C5; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
              <span style="background: <?= $scopeBg ?>; color: <?= $scopeColor ?>; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 3px; letter-spacing: 0.03em;">
                <?= $scopeText ?>
              </span>
              <span style="font-size: 11.5px; color: var(--color-text-muted);">
                HSD: <?= date('d/m/Y', strtotime($v['end_date'])) ?>
              </span>
            </div>

            <div style="font-size: 1.8rem; font-weight: 800; color: var(--color-primary-dark); font-family: var(--font-heading);">
              <?php if ($isPercent): ?>
                GIẢM <?= (float)$v['discount_value'] ?>%
              <?php else: ?>
                GIẢM <?= number_format($v['discount_value'], 0, ',', '.') ?>đ
              <?php endif; ?>
            </div>

            <?php if ($isPercent && $v['max_discount_amount'] > 0): ?>
              <div style="font-size: 12px; color: var(--color-accent-gold, #D4AF37); font-weight: 600; margin-top: 2px;">
                Giảm tối đa <?= number_format($v['max_discount_amount'], 0, ',', '.') ?> đ
              </div>
            <?php endif; ?>
          </div>

          <!-- Body -->
          <div style="padding: 20px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <h3 style="font-size: 15px; font-weight: 700; color: var(--color-primary-dark); margin: 0 0 8px 0; line-height: 1.4;">
                <?= e($v['name']) ?>
              </h3>

              <div style="font-size: 12.5px; color: var(--color-text-muted); line-height: 1.6; margin-bottom: 16px;">
                <?php if ($v['min_order_value'] > 0): ?>
                  <div>• Đơn hàng tối thiểu: <strong><?= number_format($v['min_order_value'], 0, ',', '.') ?> đ</strong></div>
                <?php else: ?>
                  <div>• Không yêu cầu giá trị đơn tối thiểu</div>
                <?php endif; ?>
                <div>• Giới hạn: <?= (int)$v['per_user_limit'] ?> lần / tài khoản thành viên</div>
              </div>
            </div>

            <!-- Code & Copy Button -->
            <div>
              <div style="display: flex; gap: 8px; align-items: center; background: #FDFBF7; border: 1px dashed var(--color-secondary, #D4AF37); border-radius: 4px; padding: 6px 10px; margin-bottom: 12px;">
                <div style="flex: 1; font-family: monospace; font-size: 15px; font-weight: 700; color: var(--color-primary-dark); letter-spacing: 1px;">
                  <?= e($v['code']) ?>
                </div>
                <button type="button" onclick="copyVoucherCode('<?= e($v['code']) ?>', this)" style="background: var(--color-primary); color: #FFF; border: none; padding: 6px 12px; border-radius: 3px; font-size: 12px; font-weight: 600; cursor: pointer;">
                  Sao chép
                </button>
              </div>

              <div style="text-align: center;">
                <?php if ($v['applicable_to'] === 'service'): ?>
                  <a href="<?= base_url('booking') ?>" style="font-size: 12.5px; color: var(--color-primary); text-decoration: none; font-weight: 600;">
                    Đặt lịch làm đẹp ngay →
                  </a>
                <?php elseif ($v['applicable_to'] === 'product'): ?>
                  <a href="<?= base_url('products') ?>" style="font-size: 12.5px; color: var(--color-primary); text-decoration: none; font-weight: 600;">
                    Mua sắm mỹ phẩm ngay →
                  </a>
                <?php else: ?>
                  <a href="<?= base_url('products') ?>" style="font-size: 12.5px; color: var(--color-primary); text-decoration: none; font-weight: 600;">
                    Khám phá sản phẩm & dịch vụ →
                  </a>
                <?php endif; ?>
              </div>
            </div>

          </div>

        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<script>
function copyVoucherCode(code, btn) {
  navigator.clipboard.writeText(code).then(function() {
    const originalText = btn.innerText;
    btn.innerText = 'Đã chép! ✓';
    btn.style.background = '#274916';

    const toast = document.getElementById('copyToast');
    if (toast) {
      toast.style.display = 'flex';
      setTimeout(function() {
        toast.style.display = 'none';
      }, 3000);
    }

    setTimeout(function() {
      btn.innerText = originalText;
      btn.style.background = 'var(--color-primary)';
    }, 2000);
  }).catch(function(err) {
    console.error('Không thể sao chép: ', err);
  });
}
</script>
