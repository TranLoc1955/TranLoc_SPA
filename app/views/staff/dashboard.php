<?php
// app/views/staff/dashboard.php
$flashSuccess = flash('success');
$flashDanger = flash('danger');
$flashWarning = flash('warning');
$flashInfo = flash('info');
?>

<?php if ($flashSuccess): ?>
  <div class="alert alert-success" style="margin-bottom: var(--space-lg); background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F; padding:12px 16px; border-radius:var(--radius-sm); font-size:14px;">
    ✔ <?= e($flashSuccess) ?>
  </div>
<?php endif; ?>

<?php if ($flashDanger): ?>
  <div class="alert alert-danger" style="margin-bottom: var(--space-lg); background:#FFF1F0; color:#CF1322; border:1px solid #FFA39E; padding:12px 16px; border-radius:var(--radius-sm); font-size:14px;">
    ✕ <?= e($flashDanger) ?>
  </div>
<?php endif; ?>

<?php if ($flashWarning): ?>
  <div class="alert alert-warning" style="margin-bottom: var(--space-lg); background:#FFFBE6; color:#D48806; border:1px solid #FFE58F; padding:12px 16px; border-radius:var(--radius-sm); font-size:14px;">
    ⚠️ <?= e($flashWarning) ?>
  </div>
<?php endif; ?>

<!-- Shift Info Banner -->
<div class="shift-banner" style="background: linear-gradient(135deg, rgba(88, 104, 84, 0.08) 0%, rgba(196, 164, 112, 0.12) 100%); border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg) var(--space-xl); margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-md);">
  <div>
    <div class="shift-title" style="font-family: var(--font-serif); font-size: 1.45rem; color: var(--color-primary-dark); font-weight: 600; margin-bottom: 4px;">
      Chào ca trực, <?= e($employee['full_name'] ?? session_get('user_name', 'Chuyên viên')) ?>! Chúc bạn một ngày trị liệu an lành.
    </div>
    <div style="font-size: 13.5px; color: var(--color-text-muted);">
      Hôm nay: <strong><?= date('d/m/Y') ?></strong> &bull; Mã nhân viên: <strong><?= e($employee['employee_code'] ?? 'STF-001') ?></strong> &bull; Chức vụ: <strong><?= e($employee['title'] ?? 'Chuyên viên Trị liệu') ?></strong>
    </div>
  </div>
  <div style="display: flex; gap: var(--space-sm);">
    <a href="<?= base_url('staff/schedule') ?>" class="btn btn-secondary btn-sm">Xem Lịch Tuần Này</a>
    <a href="<?= base_url('staff/appointments') ?>" class="btn btn-primary btn-sm">Xem Toàn Bộ Lịch Hẹn</a>
  </div>
</div>

<!-- KPI Cards -->
<div class="staff-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: var(--space-lg); margin-bottom: var(--space-xl);">
  
  <div class="card" style="padding: var(--space-lg); display: flex; align-items: center; gap: var(--space-md); border-left: 4px solid var(--color-primary);">
    <div style="width: 48px; height: 48px; border-radius: var(--radius-full); background: rgba(52, 67, 54, 0.1); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
      <i data-lucide="calendar" style="width: 24px; height: 24px;"></i>
    </div>
    <div>
      <div style="font-size: 1.85rem; font-weight: 700; color: var(--color-primary-dark); line-height: 1.1;">
        <?= (int) ($stats['today_total'] ?? 0) ?>
      </div>
      <div style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">Tổng lịch hôm nay</div>
    </div>
  </div>

  <div class="card" style="padding: var(--space-lg); display: flex; align-items: center; gap: var(--space-md); border-left: 4px solid var(--color-accent-gold);">
    <div style="width: 48px; height: 48px; border-radius: var(--radius-full); background: rgba(196, 164, 112, 0.15); color: #8C703D; display: flex; align-items: center; justify-content: center;">
      <i data-lucide="clock" style="width: 24px; height: 24px;"></i>
    </div>
    <div>
      <div style="font-size: 1.85rem; font-weight: 700; color: #8C703D; line-height: 1.1;">
        <?= (int) ($stats['today_pending'] ?? 0) ?>
      </div>
      <div style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">Lịch sắp tới / Chờ phục vụ</div>
    </div>
  </div>

  <div class="card" style="padding: var(--space-lg); display: flex; align-items: center; gap: var(--space-md); border-left: 4px solid #1E7E34;">
    <div style="width: 48px; height: 48px; border-radius: var(--radius-full); background: rgba(30, 126, 52, 0.12); color: #1E7E34; display: flex; align-items: center; justify-content: center;">
      <i data-lucide="check-circle-2" style="width: 24px; height: 24px;"></i>
    </div>
    <div>
      <div style="font-size: 1.85rem; font-weight: 700; color: #1E7E34; line-height: 1.1;">
        <?= (int) ($stats['today_completed'] ?? 0) ?>
      </div>
      <div style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">Đã hoàn thành hôm nay</div>
    </div>
  </div>

  <div class="card" style="padding: var(--space-lg); display: flex; align-items: center; gap: var(--space-md); border-left: 4px solid var(--color-primary-dark);">
    <div style="width: 48px; height: 48px; border-radius: var(--radius-full); background: rgba(52, 67, 54, 0.08); color: var(--color-primary-dark); display: flex; align-items: center; justify-content: center;">
      <i data-lucide="list-checks" style="width: 24px; height: 24px;"></i>
    </div>
    <div>
      <div style="font-size: 1.85rem; font-weight: 700; color: var(--color-primary-dark); line-height: 1.1;">
        <?= (int) ($stats['total_assigned'] ?? 0) ?>
      </div>
      <div style="font-size: 13px; color: var(--color-text-muted); margin-top: 2px;">Tổng ca được phân công</div>
    </div>
  </div>

</div>

<!-- FOCAL NEXT CLIENT CARD (Highest Priority) -->
<div style="margin-bottom: var(--space-xl);">
  <?php if (!empty($focalAppointment)): ?>
    <div class="card" style="padding: var(--space-xl); border: 2px solid var(--color-accent-gold); background: linear-gradient(180deg, #FFFFFF 0%, #FDFBF7 100%); box-shadow: var(--shadow-2); border-radius: var(--radius-md);">
      
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-md); margin-bottom: var(--space-lg);">
        <div style="display: flex; align-items: center; gap: var(--space-sm);">
          <span style="display: inline-block; width: 10px; height: 10px; border-radius: var(--radius-full); background-color: var(--color-accent-gold); animation: pulse 2s infinite;"></span>
          <span style="font-size: 12.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #8C703D;">
            ✧ CA PHỤC VỤ TIÊU ĐIỂM TIẾP THEO TRONG NGÀY
          </span>
        </div>
        <div>
          <?= appointment_status_badge($focalAppointment['status']) ?>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: var(--space-xl); align-items: start; margin-bottom: var(--space-lg);">
        <div>
          <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 2px;">Khung giờ & Phòng phục vụ</div>
          <div style="font-family: var(--font-serif); font-size: 1.6rem; color: var(--color-primary-dark); font-weight: 700; margin-bottom: 4px;">
            <?= e(format_time_hi($focalAppointment['start_time'])) ?> – <?= e(format_time_hi($focalAppointment['end_time'])) ?>
          </div>
          <div style="font-size: 14px; color: var(--color-primary); font-weight: 600;">
            📍 <?= e($focalAppointment['room'] ?? 'Phòng Chuyên Sâu VIP 02') ?>
          </div>
        </div>

        <div>
          <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 2px;">Thông tin khách hàng</div>
          <div style="font-size: 1.15rem; font-weight: 700; color: var(--color-primary-dark); margin-bottom: 2px;">
            <?= e($focalAppointment['customer_name'] ?? 'Khách hàng') ?>
          </div>
          <div style="font-size: 13.5px; color: var(--color-text-muted);">
            📞 <?= e($focalAppointment['customer_phone'] ?? 'Chưa cập nhật') ?> &bull; Mã: <strong style="font-family: monospace;"><?= e($focalAppointment['appointment_code']) ?></strong>
          </div>
        </div>

        <div>
          <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 2px;">Liệu trình thực hiện</div>
          <div style="font-size: 14.5px; font-weight: 600; color: var(--color-primary-dark); line-height: 1.4;">
            <?= e($focalAppointment['services_summary'] ?? 'Dịch vụ Spa') ?>
          </div>
          <div style="font-size: 12.5px; color: var(--color-text-muted); margin-top: 4px;">
            Thời lượng: <?= (int) ($focalAppointment['total_duration'] ?? 60) ?> phút (+<?= (int) ($focalAppointment['buffer_minutes'] ?? 15) ?>p chuẩn bị)
          </div>
        </div>
      </div>

      <?php 
      $privateNote = trim((string) ($focalAppointment['health_notes'] ?? ''));
      if (!empty($privateNote)): 
      ?>
        <div style="background-color: rgba(196, 164, 112, 0.12); border-left: 3px solid var(--color-accent-gold); padding: 10px 14px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); font-size: 13.5px;">
          <strong style="color: #8C703D;">⚠️ Ghi chú thể trạng riêng của khách:</strong> <?= e($privateNote) ?>
        </div>
      <?php endif; ?>

      <div style="display: flex; justify-content: flex-end; gap: var(--space-sm); align-items: center; border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-md);">
        <a href="<?= base_url('staff/appointments/detail/' . $focalAppointment['id']) ?>" class="btn btn-primary btn-sm">
          Mở Chi Tiết & Cập Nhật Ca Này &rarr;
        </a>
      </div>

    </div>
  <?php else: ?>
    <div class="card" style="padding: var(--space-xl); text-align: center; background: #FAF9F6; border: 1px dashed var(--color-border-subtle); border-radius: var(--radius-md);">
      <div style="font-size: 2rem; margin-bottom: var(--space-xs); color: var(--color-accent-gold);">✧</div>
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: 4px;">
        Không có ca phục vụ tiếp theo cần xử lý hôm nay
      </h3>
      <p style="font-size: 13.5px; color: var(--color-text-muted); margin-bottom: 0;">
        Các ca phục vụ trong ngày đã hoàn thành hoặc bạn không có lịch hẹn mới. Hãy chuẩn bị phòng và thảo dược cho các ca kế tiếp.
      </p>
    </div>
  <?php endif; ?>
</div>

<!-- Two-Column Section: Today's Schedule Table & Upcoming Appointments -->
<div style="display: grid; grid-template-columns: 2fr 1.15fr; gap: var(--space-xl); align-items: start;">
  
  <!-- Left: Today's Schedule Table -->
  <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 0;">
        Lịch Phục Vụ Hôm Nay (<?= date('d/m') ?>)
      </h3>
      <a href="<?= base_url('staff/appointments?date=today') ?>" class="btn btn-text btn-sm">Xem tất cả &rarr;</a>
    </div>

    <div class="table-container" style="overflow-x: auto;">
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
          <tr style="border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
            <th style="padding: 10px 8px;">Mã Hẹn</th>
            <th style="padding: 10px 8px;">Khung Giờ</th>
            <th style="padding: 10px 8px;">Khách Hàng</th>
            <th style="padding: 10px 8px;">Liệu Trình</th>
            <th style="padding: 10px 8px;">Trạng Thái</th>
            <th style="padding: 10px 8px; text-align: right;">Thao Tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($todayAppointments)): ?>
            <tr>
              <td colspan="6" style="padding: var(--space-xl); text-align: center; color: var(--color-text-muted);">
                Không có lịch hẹn nào được phân công cho bạn trong ngày hôm nay.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($todayAppointments as $apt): ?>
              <tr style="border-bottom: 1px solid var(--color-border-subtle);">
                <td style="padding: 12px 8px; font-family: monospace; font-weight: 600;">
                  <a href="<?= base_url('staff/appointments/detail/' . $apt['id']) ?>" style="color: var(--color-primary-dark); text-decoration: underline;">
                    <?= e($apt['appointment_code']) ?>
                  </a>
                </td>
                <td style="padding: 12px 8px; font-weight: 600; color: var(--color-primary-dark);">
                  <?= e(format_time_hi($apt['start_time'])) ?> – <?= e(format_time_hi($apt['end_time'])) ?>
                </td>
                <td style="padding: 12px 8px;">
                  <div style="font-weight: 600;"><?= e($apt['customer_name'] ?? 'Khách hàng') ?></div>
                  <div style="font-size: 12px; color: var(--color-text-muted);"><?= e($apt['customer_phone'] ?? '') ?></div>
                </td>
                <td style="padding: 12px 8px; max-width: 200px;">
                  <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= e($apt['services_summary'] ?? '') ?>">
                    <?= e($apt['services_summary'] ?? 'Dịch vụ Spa') ?>
                  </div>
                  <div style="font-size: 12px; color: var(--color-text-muted);">
                    Phòng: <?= e($apt['room'] ?? 'Phòng 01') ?>
                  </div>
                </td>
                <td style="padding: 12px 8px;">
                  <?= appointment_status_badge($apt['status']) ?>
                </td>
                <td style="padding: 12px 8px; text-align: right;">
                  <a href="<?= base_url('staff/appointments/detail/' . $apt['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 4px 10px; font-size: 12px;">
                    Chi Tiết
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right: Upcoming Appointments -->
  <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin: 0;">
        Lịch Hẹn Sắp Tới
      </h3>
      <span class="badge" style="background-color: var(--color-bg-secondary); color: var(--color-text-muted); font-size: 12px;">
        Các ngày tới
      </span>
    </div>

    <div style="display: flex; flex-direction: column; gap: var(--space-sm);">
      <?php if (empty($upcomingAppointments)): ?>
        <div style="padding: var(--space-lg); text-align: center; color: var(--color-text-muted); font-size: 13.5px;">
          Chưa có lịch hẹn mới trong các ngày sắp tới.
        </div>
      <?php else: ?>
        <?php foreach ($upcomingAppointments as $apt): ?>
          <a href="<?= base_url('staff/appointments/detail/' . $apt['id']) ?>" style="display: block; padding: 12px; background: var(--color-bg-secondary); border-radius: var(--radius-sm); text-decoration: none; color: inherit; transition: background 0.2s;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
              <span style="font-weight: 700; font-size: 13.5px; color: var(--color-primary-dark);">
                <?= date('d/m/Y', strtotime($apt['appointment_date'])) ?> &bull; <?= e(format_time_hi($apt['start_time'])) ?>
              </span>
              <?= appointment_status_badge($apt['status']) ?>
            </div>
            <div style="font-size: 13px; color: var(--color-text-muted);">
              Khách: <strong><?= e($apt['customer_name'] ?? 'Khách hàng') ?></strong>
            </div>
            <div style="font-size: 12.5px; color: var(--color-text-muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
              <?= e($apt['services_summary'] ?? 'Dịch vụ Spa') ?>
            </div>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div style="margin-top: var(--space-lg); text-align: center;">
      <a href="<?= base_url('staff/schedule') ?>" class="btn btn-secondary btn-sm btn-block">Mở Lịch Tuần Chi Tiết</a>
    </div>
  </div>

</div>
