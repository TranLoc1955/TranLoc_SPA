<?php
// app/views/staff/appointments/detail.php
$flashSuccess = flash('success');
$flashDanger = flash('danger');
$flashWarning = flash('warning');

$status = $appointment['status'] ?? 'pending';
$aptDate = $appointment['appointment_date'] ?? '';
$startTime = $appointment['start_time'] ?? '';
$aptTimestamp = strtotime("{$aptDate} {$startTime}");
$now = time();
$isPast30Min = ($aptTimestamp !== false && $now >= ($aptTimestamp + 1800));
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

<!-- Breadcrumb -->
<nav class="breadcrumb" style="margin-bottom: var(--space-md); font-size: 13px; color: var(--color-text-muted);">
  <a href="<?= base_url('staff/dashboard') ?>">Staff Portal</a> &gt;
  <a href="<?= base_url('staff/appointments') ?>">Lịch hẹn</a> &gt;
  <span style="color: var(--color-primary-dark); font-weight: 600;">Chi tiết ca #<?= e($appointment['appointment_code']) ?></span>
</nav>

<!-- Header Card -->
<div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl); border-radius: var(--radius-md);">
  
  <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-md); margin-bottom: var(--space-lg); flex-wrap: wrap; gap: var(--space-sm);">
    <div>
      <span style="font-size: 13.5px; color: var(--color-text-muted);">Mã lịch hẹn:</span>
      <strong style="font-family: monospace; font-size: 1.45rem; color: var(--color-primary-dark); margin-left: 6px;">
        <?= e($appointment['appointment_code']) ?>
      </strong>
      <span style="margin-left: 14px; font-size: 13.5px; color: var(--color-text-muted);">
        Ngày: <strong style="color: var(--color-primary-dark);"><?= date('d/m/Y', strtotime($appointment['appointment_date'])) ?></strong> 
        &bull; Giờ: <strong style="color: var(--color-primary-dark);"><?= e(format_time_hi($appointment['start_time'])) ?> – <?= e(format_time_hi($appointment['end_time'])) ?></strong>
      </span>
    </div>
    <div>
      <?= appointment_status_badge($status) ?>
    </div>
  </div>

  <!-- Customer & Room Info -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-xl); margin-bottom: var(--space-xl);">
    <div>
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-xs);">
        Thông Tin Khách Hàng
      </h3>
      <div style="font-size: 14.5px; line-height: 1.8;">
        <div>Tên khách: <strong style="font-size: 1.1rem; color: var(--color-primary-dark);"><?= e($appointment['customer_name'] ?? 'Chưa rõ') ?></strong></div>
        <div>Điện thoại: <strong><?= e($appointment['customer_phone'] ?? 'Chưa rõ') ?></strong></div>
        <div>Email: <span><?= e($appointment['customer_email'] ?? 'Chưa rõ') ?></strong></div>
      </div>
    </div>

    <div>
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-xs);">
        Địa Điểm & Phòng Trị Liệu
      </h3>
      <div style="font-size: 14.5px; line-height: 1.8;">
        <div>Phòng phục vụ: <strong style="color: var(--color-primary);"><?= e($appointment['room'] ?? 'Phòng Chuyên Sâu VIP 02') ?></strong></div>
        <div>Khu vực: <strong>Tầng 2 — Không gian Trị liệu Thân thể</strong></div>
        <div style="font-size: 12.5px; color: var(--color-text-muted); margin-top: 2px;">
          ✧ Phòng đã được chuẩn bị khăn bông ấm và tinh dầu xông sả chanh.
        </div>
      </div>
    </div>
  </div>

  <!-- Health Notes Box (Private to Assigned Staff & Admin) -->
  <?php 
  $healthNote = trim((string) ($appointment['health_notes'] ?? ''));
  if (!empty($healthNote)): 
  ?>
    <div style="background-color: rgba(196, 164, 112, 0.12); border-left: 4px solid var(--color-accent-gold); padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: var(--space-xl);">
      <div style="font-weight: 700; color: #8C703D; font-size: 13.5px; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
        <span>⚠️ Ghi chú thể trạng riêng của khách hàng (Bảo mật nội bộ):</span>
      </div>
      <div style="font-size: 14.5px; font-weight: 500; color: var(--color-primary-dark); font-style: italic;">
        "<?= e($healthNote) ?>"
      </div>
    </div>
  <?php endif; ?>

  <!-- Services Breakdown -->
  <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md);">
    Dịch Vụ Cần Thực Hiện
  </h3>

  <div class="table-container" style="overflow-x: auto; margin-bottom: var(--space-md);">
    <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
      <thead>
        <tr style="border-bottom: 1px solid var(--color-border-subtle); background: var(--color-bg-secondary); text-align: left;">
          <th style="padding: 10px 12px;">Dịch Vụ</th>
          <th style="padding: 10px 12px;">Thời Lượng</th>
          <th style="padding: 10px 12px; text-align: right;">Đơn Giá (Snapshot)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($services)): ?>
          <tr>
            <td colspan="3" style="padding: 12px; text-align: center; color: var(--color-text-muted);">
              Thông tin dịch vụ đang được cập nhật.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($services as $srv): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 12px;">
                <div style="font-weight: 600; color: var(--color-primary-dark);">
                  <?= e($srv['service_name'] ?? 'Liệu trình Spa') ?>
                </div>
              </td>
              <td style="padding: 12px;">
                <?= (int) ($srv['duration_minutes'] ?? 60) ?> phút
              </td>
              <td style="padding: 12px; text-align: right; font-weight: 600;">
                <?= format_vnd($srv['price'] ?? 0) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div style="display: flex; justify-content: space-between; align-items: baseline; padding: var(--space-md) 0; border-top: 1px solid var(--color-border-subtle); margin-bottom: var(--space-xl); flex-wrap: wrap; gap: var(--space-md);">
    <div>
      <span style="font-size: 13px; color: var(--color-text-muted);">Thời lượng thực tế:</span>
      <strong style="margin-left: 4px;"><?= (int) ($appointment['total_duration'] ?? 60) ?> phút (+<?= (int) ($appointment['buffer_minutes'] ?? 15) ?> phút buffer chuẩn bị)</strong>
    </div>
    <div>
      <span style="font-size: 13px; color: var(--color-text-muted);">Tổng thanh toán dịch vụ:</span>
      <strong style="font-size: 1.35rem; color: var(--color-primary-dark); margin-left: 6px;">
        <?= format_vnd($appointment['total_price'] ?? 0) ?>
      </strong>
    </div>
  </div>

  <!-- Staff Permitted Actions Box -->
  <div style="background-color: var(--color-bg-primary); padding: var(--space-xl); border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle);">
    <div style="font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--color-primary-dark); margin-bottom: var(--space-xs);">
      Thao Tác Cập Nhật Trạng Thái (Staff Workflow Permissions)
    </div>
    <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: var(--space-lg); line-height: 1.6;">
      Theo quy định SRS & RBAC, Kỹ thuật viên phụ trách có quyền cập nhật tiến độ ca phục vụ: 
      <strong>Bắt đầu phục vụ</strong> &rarr; <strong>Hoàn thành</strong>. Thao tác đánh dấu <em>Khách vắng mặt (No-show)</em> chỉ được phép sau giờ hẹn tối thiểu 30 phút. Quyền xác nhận ban đầu và hủy lịch thuộc thẩm quyền của Lễ tân & Quản trị viên.
    </div>

    <div style="display: flex; gap: var(--space-md); align-items: center; flex-wrap: wrap;">
      
      <?php if ($status === 'confirmed'): ?>
        <!-- Nút Bắt đầu phục vụ -->
        <form method="POST" action="<?= base_url('staff/appointments/' . $appointment['id'] . '/start') ?>" onsubmit="return confirm('Xác nhận bắt đầu phục vụ khách hàng cho ca này?');">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-primary">
            <i data-lucide="play" style="width: 16px; height: 16px; vertical-align: middle;"></i> Bắt Đầu Phục Vụ
          </button>
        </form>

        <!-- Nút Đánh dấu No-show (chỉ khi >= 30 phút sau giờ bắt đầu) -->
        <?php if ($isPast30Min): ?>
          <form method="POST" action="<?= base_url('staff/appointments/' . $appointment['id'] . '/no-show') ?>" onsubmit="return confirm('Xác nhận đánh dấu khách hàng vắng mặt (No-show)?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline" style="color: #CF1322; border-color: #FFA39E;">
              <i data-lucide="user-x" style="width: 16px; height: 16px; vertical-align: middle;"></i> Khách Vắng Mặt (No-show)
            </button>
          </form>
        <?php else: ?>
          <span style="font-size: 12.5px; color: var(--color-text-muted); padding: 8px 12px; background: var(--color-bg-secondary); border-radius: var(--radius-sm);">
            ⏳ Nút No-show sẽ khả dụng sau <?= date('H:i', $aptTimestamp + 1800) ?> (ít nhất 30 phút sau giờ hẹn)
          </span>
        <?php endif; ?>

      <?php elseif ($status === 'in_progress'): ?>
        <!-- Nút Hoàn thành ca phục vụ -->
        <form method="POST" action="<?= base_url('staff/appointments/' . $appointment['id'] . '/complete') ?>" onsubmit="return confirm('Xác nhận đã hoàn thành ca phục vụ liệu trình?');">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-primary" style="background-color: #1E7E34; border-color: #1E7E34;">
            <i data-lucide="check-circle" style="width: 16px; height: 16px; vertical-align: middle;"></i> Hoàn Thành Ca Phục Vụ
          </button>
        </form>

      <?php elseif ($status === 'completed'): ?>
        <div style="display: flex; align-items: center; gap: 8px; color: #1E7E34; font-weight: 600; font-size: 14px;">
          <i data-lucide="check-check" style="width: 20px; height: 20px;"></i>
          Ca phục vụ đã hoàn tất thành công. Cảm ơn sự tận tâm của bạn!
        </div>

      <?php elseif ($status === 'no_show'): ?>
        <div style="display: flex; align-items: center; gap: 8px; color: var(--color-text-muted); font-size: 14px;">
          <i data-lucide="user-x" style="width: 20px; height: 20px;"></i>
          Khách hàng đã được ghi nhận vắng mặt (No-show). Ca phục vụ đã đóng.
        </div>

      <?php elseif ($status === 'cancelled'): ?>
        <div style="display: flex; align-items: center; gap: 8px; color: #CF1322; font-size: 14px;">
          <i data-lucide="x-circle" style="width: 20px; height: 20px;"></i>
          Lịch hẹn này đã bị hủy. <?= !empty($appointment['cancelled_reason']) ? 'Lý do: ' . e($appointment['cancelled_reason']) : '' ?>
        </div>

      <?php elseif ($status === 'pending'): ?>
        <div style="font-size: 13.5px; color: #D48806;">
          ⏳ Lịch hẹn đang ở trạng thái Chờ xác nhận (pending). Quản trị viên/Lễ tân sẽ xác nhận trước khi ca trực bắt đầu.
        </div>
      <?php endif; ?>

    </div>
  </div>

  <!-- Back Link -->
  <div style="margin-top: var(--space-xl); padding-top: var(--space-md); border-top: 1px solid var(--color-border-subtle);">
    <a href="<?= base_url('staff/appointments') ?>" class="btn btn-secondary btn-sm">
      &larr; Quay lại danh sách lịch hẹn
    </a>
  </div>

</div>
