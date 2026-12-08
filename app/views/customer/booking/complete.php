<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary, #F4F6F3); padding: var(--space-md, 16px) 0;">
  <div class="container">
    <nav class="breadcrumb" style="display: flex; gap: 8px; font-size: 13.5px; margin-bottom: 8px;">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('booking') ?>">Đặt lịch</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active" style="color: var(--color-primary-dark); font-weight: 600;">Hoàn tất</span>
    </nav>
    <h1 style="font-family: var(--font-serif); font-size: 2rem; margin-bottom: 0; color: var(--color-primary-dark);">
      Xác Nhận Đặt Chỗ Thành Công
    </h1>
  </div>
</div>

<main class="container section" style="padding-top: var(--space-2xl, 40px); padding-bottom: var(--space-3xl, 64px); text-align: center;">

  <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(74, 107, 93, 0.12); color: var(--color-primary-dark); display: inline-flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 16px; border: 2px solid var(--color-accent-gold);">
    ✧
  </div>

  <div>
    <span class="badge" style="background-color: rgba(212, 175, 55, 0.2); color: #8C703D; font-weight: 700; margin-bottom: 12px; display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px;">
      TRẠNG THÁI: <?= mb_strtoupper(appointment_status_badge($appointment['status'])) ?>
    </span>
  </div>

  <h2 style="font-family: var(--font-serif); font-size: 2.25rem; margin-bottom: 8px; color: var(--color-primary-dark);">
    Đặt Lịch Hẹn Thành Công!
  </h2>
  <p style="color: var(--color-text-muted); max-width: 560px; margin: 0 auto 32px; font-size: 15px; line-height: 1.6;">
    Cảm ơn quý khách <strong style="color: var(--color-primary-dark);"><?= e($appointment['customer_name']) ?></strong> đã tin tưởng lựa chọn dịch vụ của <?= e(config('app.name', 'TranLoc SPA')) ?>. Chúng tôi đã gửi email xác nhận và sẽ chủ động liên hệ trước 30 phút.
  </p>

  <!-- Receipt Card -->
  <div class="card" style="max-width: 600px; margin: 0 auto 32px; text-align: left; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-1);">
    
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 16px; margin-bottom: 16px;">
      <span style="color: var(--color-text-muted); font-size: 14px;">Mã lịch hẹn:</span>
      <strong style="font-family: monospace; font-size: 1.35rem; color: var(--color-primary-dark); letter-spacing: 1px;">
        <?= e($appointment['appointment_code']) ?>
      </strong>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 14px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--color-border-subtle);">
      <div>Ngày hẹn: <strong style="color: var(--color-primary-dark);"><?= format_date($appointment['appointment_date']) ?></strong></div>
      <div>Khung giờ: <strong style="color: var(--color-primary-dark);"><?= format_time_hi($appointment['start_time']) ?> – <?= format_time_hi($appointment['end_time']) ?></strong></div>
      <div>Thời lượng phục vụ: <span><?= (int)$appointment['total_duration'] ?> phút (+15p đệm)</span></div>
      <div>Chuyên viên: <strong style="color: var(--color-primary-dark);"><?= e($employee['full_name'] ?? 'Chuyên viên Spa') ?></strong></div>
      <div>Số điện thoại: <span><?= e($appointment['customer_phone']) ?></span></div>
      <div>Email: <span><?= e($appointment['customer_email']) ?></span></div>
    </div>

    <!-- Services list -->
    <div style="margin-bottom: 16px;">
      <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 8px; color: var(--color-text-muted); text-transform: uppercase;">
        Liệu trình thực hiện (<?= count($services) ?>):
      </div>
      <div style="display: flex; flex-direction: column; gap: 8px;">
        <?php foreach ($services as $srv): ?>
          <div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px; background: var(--color-bg-secondary); padding: 8px 12px; border-radius: var(--radius-sm);">
            <div>
              <strong><?= e($srv['service_name']) ?></strong>
              <div style="font-size: 12px; color: var(--color-text-muted);">⏱ <?= (int)$srv['duration_minutes'] ?> phút</div>
            </div>
            <div style="font-weight: 700; color: var(--color-primary-dark);">
              <?= format_vnd($srv['price']) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php $displayNote = $appointment['health_notes'] ?? $appointment['customer_note'] ?? ''; ?>
    <?php if (!empty($displayNote)): ?>
      <div style="margin-bottom: 16px; font-size: 13.5px; background: #FFF9E6; border: 1px solid #FFE58F; padding: 10px 14px; border-radius: var(--radius-sm);">
        <strong style="color: #874D00;">Ghi chú của quý khách:</strong>
        <div style="color: #555; font-style: italic; margin-top: 2px;"><?= nl2br(e($displayNote)) ?></div>
      </div>
    <?php endif; ?>

    <div style="border-top: 1px dashed var(--color-border-subtle); margin: 16px 0;"></div>

    <div style="display: flex; justify-content: space-between; align-items: baseline; font-size: 1.25rem; font-weight: 700; color: var(--color-primary-dark);">
      <span>Tổng thanh toán tại quầy:</span>
      <span style="color: var(--color-accent-gold); font-size: 1.4rem;"><?= format_vnd($appointment['total_price']) ?></span>
    </div>

    <div style="margin-top: 16px; padding: 12px 16px; background-color: var(--color-bg-secondary); border-radius: var(--radius-sm); font-size: 13px; color: var(--color-text-muted); line-height: 1.5;">
      ✧ <strong>Chính sách tiếp đón:</strong> Quý khách vui lòng có mặt trước 10 phút tại <strong><?= e(config('app.address', '150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng')) ?></strong> để thưởng thức trà hoa cúc thảo mộc và chuẩn bị phòng trị liệu chu đáo nhất.
    </div>

  </div>

  <!-- Complete Actions -->
  <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
    <a href="<?= base_url('account/appointments') ?>" class="btn btn-primary btn-lg">
      Xem Lịch Hẹn Của Tôi
    </a>
    <button type="button" class="btn btn-secondary btn-lg" onclick="window.print()">
      In Phiếu Hẹn
    </button>
    <a href="<?= base_url('/') ?>" class="btn btn-text btn-lg">
      Về Trang Chủ
    </a>
  </div>

</main>
