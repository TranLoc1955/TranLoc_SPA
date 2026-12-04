<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary, #F4F6F3); padding: var(--space-md, 16px) 0;">
  <div class="container">
    <nav class="breadcrumb" style="display: flex; gap: 8px; font-size: 13.5px; margin-bottom: 8px;">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('account') ?>">Tài khoản</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active" style="color: var(--color-primary-dark); font-weight: 600;">Lịch hẹn Spa</span>
    </nav>
    <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 12px;">
      <h1 style="font-family: var(--font-serif); font-size: 2.25rem; margin-bottom: 0; color: var(--color-primary-dark);">
        Lịch Hẹn Trị Liệu & Thư Giãn
      </h1>
      <a href="<?= base_url('booking') ?>" class="btn btn-primary btn-sm">
        + Đặt Lịch Hẹn Mới
      </a>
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

  <div class="account-layout" style="display: grid; grid-template-columns: 260px 1fr; gap: var(--space-xl, 24px); align-items: start;">

    <!-- Account Left Sidebar Menu -->
    <aside class="account-sidebar" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-1);">
      <div style="text-align: center; padding-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); margin-bottom: var(--space-md);">
        <?php component('customer/sidebar-avatar'); ?>
        <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 15px;">
          <?= e(session_get('user_name')) ?>
        </div>
        <span style="font-size: 11.5px; color: var(--color-accent-gold); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
          Khách Hàng Thành Viên
        </span>
      </div>

      <nav style="display: flex; flex-direction: column; gap: 4px;">
        <a href="<?= base_url('account') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          👤 Hồ Sơ Cá Nhân
        </a>
        <a href="<?= base_url('account/orders') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          📦 Đơn Hàng Của Tôi
        </a>
        <a href="<?= base_url('account/appointments') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; font-weight: 700; background: #F4F6F3; color: var(--color-primary-dark); border-radius: var(--radius-sm);">
          📅 Lịch Hẹn Spa
        </a>
        <a href="<?= base_url('cart') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          🛍️ Giỏ Hàng (<?= cart_count() ?>)
        </a>
      </nav>
    </aside>

    <!-- Right Content -->
    <div>
      
      <!-- Status Filter Tabs -->
      <div style="display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap;">
        <?php
          $curStatus = $filters['status'] ?? '';
          $statuses = [
            ''            => 'Tất Cả Lịch',
            'pending'     => 'Chờ Xác Nhận',
            'confirmed'   => 'Đã Xác Nhận',
            'in_progress' => 'Đang Phục Vụ',
            'completed'   => 'Đã Hoàn Tất',
            'cancelled'   => 'Đã Hủy'
          ];
        ?>
        <?php foreach ($statuses as $stKey => $stLabel): ?>
          <a href="<?= base_url('account/appointments' . ($stKey !== '' ? '?status=' . $stKey : '')) ?>" 
             class="pill-btn <?= ($curStatus === $stKey) ? 'active' : '' ?>"
             style="padding: 6px 14px; font-size: 13px; text-decoration: none; border-radius: 20px; <?= ($curStatus === $stKey) ? 'background: var(--color-primary-dark); color: #FFF;' : 'background: #F4F6F3; color: var(--color-primary-dark);' ?>">
            <?= $stLabel ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Policy Note Alert -->
      <div style="background-color: var(--color-bg-secondary); border-left: 3px solid var(--color-primary); padding: 10px 16px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 13.5px; color: var(--color-text-muted);">
        ✧ <strong>Chính sách dời/hủy lịch:</strong> Quý khách có thể hủy lịch hẹn trực tuyến miễn phí trước ít nhất <strong>02 giờ</strong> so với khung giờ bắt đầu liệu trình để Spa chủ động sắp xếp chuyên viên.
      </div>

      <!-- Appointments List / Empty State -->
      <?php if (empty($appointments)): ?>
        <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 48px; text-align: center;">
          <div style="font-size: 2.5rem; color: var(--color-accent-gold); margin-bottom: 12px;">✧</div>
          <h3 style="font-family: var(--font-serif); font-size: 1.4rem; margin-bottom: 6px;">Chưa có lịch hẹn nào</h3>
          <p style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 20px;">
            Quý khách chưa có lịch hẹn trị liệu nào trong mục này. Hãy trải nghiệm liệu trình thảo mộc tại <?= e(config('app.name', 'TranLoc SPA')) ?> ngay hôm nay!
          </p>
          <a href="<?= base_url('booking') ?>" class="btn btn-primary">
            Đặt Lịch Hẹn Ngay
          </a>
        </div>
      <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 16px;">
          <?php foreach ($appointments as $app): ?>
            <div class="card" style="background: #FFFFFF; border: 1.5px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-1);">
              
              <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 12px; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                <div>
                  <span style="font-size: 12px; color: var(--color-text-muted);">Mã lịch hẹn:</span>
                  <strong style="font-family: monospace; font-size: 1.1rem; color: var(--color-primary-dark); margin-left: 4px;">
                    <?= e($app['appointment_code']) ?>
                  </strong>
                </div>
                <div>
                  <?= appointment_status_badge($app['status']) ?>
                </div>
              </div>

              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 14px; margin-bottom: 12px;">
                <div>
                  <span style="color: var(--color-text-muted);">Ngày hẹn:</span>
                  <strong style="color: var(--color-primary-dark); margin-left: 4px;">
                    <?= format_date($app['appointment_date']) ?>
                  </strong>
                </div>
                <div>
                  <span style="color: var(--color-text-muted);">Khung giờ:</span>
                  <strong style="color: var(--color-primary-dark); margin-left: 4px;">
                    <?= format_time_hi($app['start_time']) ?> – <?= format_time_hi($app['end_time']) ?>
                  </strong>
                </div>
                <div>
                  <span style="color: var(--color-text-muted);">Chuyên viên:</span>
                  <strong style="color: var(--color-primary-dark); margin-left: 4px;">
                    <?= e($app['employee_name'] ?? 'Chuyên viên Spa') ?>
                  </strong>
                </div>
                <div>
                  <span style="color: var(--color-text-muted);">Tổng thời gian:</span>
                  <span style="margin-left: 4px;"><?= (int)$app['total_duration'] ?> phút</span>
                </div>
              </div>

              <div style="border-top: 1px dashed var(--color-border-subtle); padding-top: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                  <span style="font-size: 13px; color: var(--color-text-muted);">Tổng thanh toán:</span>
                  <strong style="font-size: 1.15rem; color: var(--color-primary-dark); margin-left: 6px;">
                    <?= format_vnd($app['total_price']) ?>
                  </strong>
                </div>

                <div style="display: flex; gap: 8px;">
                  <a href="<?= base_url('account/appointments/' . $app['id']) ?>" class="btn btn-secondary btn-sm">
                    Xem Chi Tiết & Hủy Lịch →
                  </a>
                </div>
              </div>

            </div>
          <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
          <div style="display: flex; justify-content: center; gap: 8px; margin-top: 24px;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <a href="<?= base_url('account/appointments?page=' . $i . (!empty($curStatus) ? '&status=' . $curStatus : '')) ?>" 
                 class="btn btn-sm <?= ($currentPage === $i) ? 'btn-primary' : 'btn-secondary' ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>

      <?php endif; ?>

    </div>

  </div>

</main>
