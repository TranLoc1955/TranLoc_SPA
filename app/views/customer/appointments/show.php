<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary, #F4F6F3); padding: var(--space-md, 16px) 0;">
  <div class="container">
    <nav class="breadcrumb" style="display: flex; gap: 8px; font-size: 13.5px; margin-bottom: 8px;">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('account/appointments') ?>">Lịch hẹn Spa</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active" style="color: var(--color-primary-dark); font-weight: 600;">#<?= e($appointment['appointment_code']) ?></span>
    </nav>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
      <h1 style="font-family: var(--font-serif); font-size: 2rem; margin-bottom: 0; color: var(--color-primary-dark);">
        Chi Tiết Lịch Hẹn #<?= e($appointment['appointment_code']) ?>
      </h1>
      <div>
        <?= appointment_status_badge($appointment['status']) ?>
      </div>
    </div>
  </div>
</div>

<main class="container section" style="padding-top: var(--space-xl, 32px); padding-bottom: var(--space-3xl, 64px);">

  <!-- Flash Messages -->
  <?php if ($flashSuccess = flash('success')): ?>
    <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 14px;">
      ✅ <?= e($flashSuccess) ?>
    </div>
  <?php endif; ?>
  <?php if ($flashWarning = flash('warning')): ?>
    <div style="background-color: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #874D00; font-size: 14px;">
      ⚠️ <?= e($flashWarning) ?>
    </div>
  <?php endif; ?>

  <div style="display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start;">

    <!-- Left Column: Details -->
    <div style="display: flex; flex-direction: column; gap: 20px;">

      <!-- Time & Specialist Card -->
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-1);">
        <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--color-border-subtle);">
          1. Thông Tin Liệu Trình & Chuyên Viên
        </h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 14.5px; margin-bottom: 20px;">
          <div>
            <div style="color: var(--color-text-muted); font-size: 13px;">Ngày hẹn:</div>
            <strong style="color: var(--color-primary-dark); font-size: 1.05rem;">
              <?= format_date($appointment['appointment_date']) ?>
            </strong>
          </div>
          <div>
            <div style="color: var(--color-text-muted); font-size: 13px;">Khung giờ phục vụ:</div>
            <strong style="color: var(--color-primary-dark); font-size: 1.05rem;">
              <?= format_time_hi($appointment['start_time']) ?> – <?= format_time_hi($appointment['end_time']) ?>
            </strong>
          </div>
          <div>
            <div style="color: var(--color-text-muted); font-size: 13px;">Thời lượng thuần dịch vụ:</div>
            <span><?= (int)$appointment['total_duration'] ?> phút</span>
          </div>
          <div>
            <div style="color: var(--color-text-muted); font-size: 13px;">Thời gian đệm chuẩn bị phòng:</div>
            <span style="color: var(--color-primary); font-weight: 600;">+15 phút (Buffer Time)</span>
          </div>
        </div>

        <div style="border-top: 1px dashed var(--color-border-subtle); padding-top: 16px; display: flex; align-items: center; gap: 16px;">
          <img src="<?= e(employee_avatar_url($employee['avatar'] ?? null)) ?>" 
               alt="<?= e($employee['full_name'] ?? 'Kỹ thuật viên') ?>" 
               style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-accent-gold);">
          <div>
            <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase;">Kỹ thuật viên đảm nhiệm:</div>
            <h4 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 2px 0;">
              <?= e($employee['full_name'] ?? 'Chuyên viên Spa') ?>
            </h4>
            <div style="font-size: 13px; color: var(--color-primary); font-weight: 600;">
              <?= e($employee['role_title'] ?? 'Chuyên viên Spa') ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Services Snapshot Card -->
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-1);">
        <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--color-border-subtle);">
          2. Dịch Vụ Đã Đặt (Snapshot thời điểm đặt chỗ)
        </h3>

        <div class="table-container" style="overflow-x: auto;">
          <table class="table" style="width: 100%; border-collapse: collapse;">
            <thead>
              <tr style="border-bottom: 1px solid var(--color-border-subtle); text-align: left; font-size: 13px; color: var(--color-text-muted);">
                <th style="padding: 10px 8px;">STT</th>
                <th style="padding: 10px 8px;">Tên liệu trình</th>
                <th style="padding: 10px 8px;">Thời lượng</th>
                <th style="padding: 10px 8px; text-align: right;">Đơn giá đóng băng</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($services as $idx => $srv): ?>
                <tr style="border-bottom: 1px solid var(--color-border-subtle); font-size: 14px;">
                  <td style="padding: 12px 8px; color: var(--color-text-muted);"><?= $idx + 1 ?></td>
                  <td style="padding: 12px 8px;">
                    <strong><?= e($srv['service_name']) ?></strong>
                  </td>
                  <td style="padding: 12px 8px;"><?= (int)$srv['duration_minutes'] ?> phút</td>
                  <td style="padding: 12px 8px; text-align: right; font-weight: 700; color: var(--color-primary-dark);">
                    <?= format_vnd($srv['price']) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--color-border-subtle); display: flex; justify-content: space-between; align-items: baseline;">
          <span style="font-weight: 600; font-size: 15px;">Tổng thanh toán tại quầy:</span>
          <span style="font-size: 1.4rem; font-weight: 700; color: var(--color-primary-dark);">
            <?= format_vnd($appointment['total_price']) ?>
          </span>
        </div>

        <?php if ($appointment['status'] === 'completed'): ?>
          <div style="margin-top: 16px; padding: 16px; background: #FAF9F6; border: 1px dashed var(--color-accent-gold); border-radius: var(--radius-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
              <strong style="color: var(--color-primary-dark); font-size: 14.5px;">✨ Chia sẻ cảm nhận của bạn về buổi trị liệu</strong>
              <div style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">Đánh giá của Quý khách giúp <?= e(config('app.name', 'TranLoc SPA')) ?> không ngừng hoàn thiện chất lượng dịch vụ.</div>
            </div>
            <a href="<?= base_url('account/reviews?tab=pending') ?>" class="btn btn-primary btn-sm" style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-weight: 600; text-decoration: none; padding: 8px 16px; border-radius: 4px;">
              ⭐ Gửi Đánh Giá Ngay
            </a>
          </div>
        <?php endif; ?>
      </div>

      <!-- Cancellation Reason Card (If Cancelled) -->
      <?php if ($appointment['status'] === 'cancelled'): ?>
        <div class="card" style="background: #FFF1F0; border: 1px solid #FFA39E; border-radius: var(--radius-md); padding: 20px;">
          <h4 style="color: #CF1322; font-size: 1rem; margin-bottom: 6px;">❌ Lịch hẹn này đã bị hủy</h4>
          <div style="font-size: 13.5px; color: #555;">
            <strong>Lý do hủy:</strong> <?= nl2br(e($appointment['cancelled_reason'] ?? $appointment['cancellation_reason'] ?? 'Khách hàng yêu cầu hủy')) ?>
          </div>
          <?php if (!empty($appointment['cancelled_at'])): ?>
            <div style="font-size: 12.5px; color: #888; margin-top: 4px;">
              Thời điểm hủy: <?= format_date($appointment['cancelled_at'], 'H:i - d/m/Y') ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </div>

    <!-- Right Column: Customer Info & Cancellation Actions -->
    <div style="display: flex; flex-direction: column; gap: 20px;">

      <!-- Customer Contact Card -->
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-1);">
        <h3 style="font-family: var(--font-serif); font-size: 1.15rem; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid var(--color-border-subtle);">
          Thông Tin Người Đặt
        </h3>
        <div style="display: flex; flex-direction: column; gap: 8px; font-size: 14px;">
          <div>Họ và tên: <strong style="color: var(--color-primary-dark);"><?= e($appointment['customer_name']) ?></strong></div>
          <div>Số điện thoại: <strong><?= e($appointment['customer_phone']) ?></strong></div>
          <div>Email: <span><?= e($appointment['customer_email']) ?></span></div>
          <?php if (!empty($appointment['customer_note'])): ?>
            <div style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed var(--color-border-subtle); font-size: 13px;">
              <span style="color: var(--color-text-muted);">Ghi chú bổ sung:</span>
              <div style="font-style: italic; color: #555; margin-top: 2px;"><?= nl2br(e($appointment['customer_note'])) ?></div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Online Cancellation Management Card -->
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-1);">
        <h3 style="font-family: var(--font-serif); font-size: 1.15rem; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid var(--color-border-subtle);">
          Quản Lý Lịch Hẹn
        </h3>

        <?php if ($canCancel): ?>
          <div style="font-size: 13.5px; color: var(--color-text-muted); margin-bottom: 16px; line-height: 1.5;">
            ✧ Quý khách có thể hủy lịch trực tuyến miễn phí (còn <strong><?= $hoursRemaining ?> giờ</strong> trước buổi hẹn).
          </div>

          <form action="<?= base_url('account/appointments/' . $appointment['id'] . '/cancel') ?>" method="POST" onsubmit="return confirm('Quý khách có chắc chắn muốn hủy lịch hẹn này không? Hành động này không thể hoàn tác.');">
            <?= csrf_field() ?>
            <div class="form-group" style="margin-bottom: 12px;">
              <label for="cancellation_reason" class="form-label" style="font-size: 13px;">Lý do hủy lịch (Tùy chọn):</label>
              <textarea name="cancellation_reason" id="cancellation_reason" class="form-textarea" rows="2" placeholder="Ví dụ: Bận việc đột xuất, đổi kế hoạch..."></textarea>
            </div>
            <button type="submit" class="btn btn-secondary btn-block" style="color: var(--color-danger); border-color: var(--color-danger); width: 100%;">
              ✕ Hủy Lịch Hẹn Này
            </button>
          </form>

        <?php elseif (in_array($appointment['status'], ['pending', 'confirmed'], true) && !$canCancel): ?>
          <div style="background: #FFFBE6; border: 1px solid #FFE58F; border-radius: var(--radius-sm); padding: 12px; font-size: 13px; color: #874D00; line-height: 1.5;">
            ⚠️ <strong>Quy định hủy lịch:</strong> Lịch hẹn còn dưới <strong>02 giờ</strong> nên tính năng hủy trực tuyến đã tạm khóa để đảm bảo khâu tiếp đón chu đáo. Quý khách vui lòng gọi Hotline <strong><?= e(config('app.hotline', '0778591167')) ?></strong> để được hỗ trợ dời lịch.
          </div>
        <?php else: ?>
          <div style="font-size: 13.5px; color: var(--color-text-muted); line-height: 1.5;">
            Lịch hẹn đang ở trạng thái <strong><?= appointment_status_badge($appointment['status']) ?></strong> nên không thể thao tác hủy.
          </div>
        <?php endif; ?>

        <div style="border-top: 1px solid var(--color-border-subtle); margin-top: 16px; padding-top: 16px; display: flex; flex-direction: column; gap: 8px;">
          <button type="button" class="btn btn-secondary btn-sm" onclick="window.print()">
            🖨️ In Phiếu Hẹn
          </button>
          <a href="<?= base_url('account/appointments') ?>" class="btn btn-text btn-sm" style="text-align: center;">
            &larr; Trở Về Danh Sách Lịch Hẹn
          </a>
        </div>
      </div>

    </div>

  </div>

</main>
