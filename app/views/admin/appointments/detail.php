<?php
// app/views/admin/appointments/detail.php
$flashSuccess = flash('success');
$flashDanger = flash('danger');
$flashWarning = flash('warning');

$status = $appointment['status'] ?? 'pending';
$paymentStatus = $appointment['payment_status'] ?? 'unpaid';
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
  <a href="<?= base_url('admin/dashboard') ?>">Admin Portal</a> &gt;
  <a href="<?= base_url('admin/appointments') ?>">Quản lý lịch hẹn</a> &gt;
  <span style="color: var(--color-primary-dark); font-weight: 600;">Chi tiết ca #<?= e($appointment['appointment_code']) ?></span>
</nav>

<!-- Page Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-xl); flex-wrap: wrap; gap: var(--space-md);">
  <div>
    <h1 style="font-family: var(--font-serif); font-size: 1.85rem; color: var(--color-primary-dark); margin-bottom: var(--space-xs);">
      Lịch Hẹn #<?= e($appointment['appointment_code']) ?>
    </h1>
    <div style="font-size: 13.5px; color: var(--color-text-muted);">
      Khởi tạo lúc: <?= date('d/m/Y H:i', strtotime($appointment['created_at'])) ?>
      &bull; Ngày hẹn: <strong style="color: var(--color-text-main);"><?= date('d/m/Y', strtotime($appointment['appointment_date'])) ?></strong>
      &bull; Khung giờ: <strong style="color: var(--color-text-main);"><?= e(format_time_hi($appointment['start_time'])) ?> – <?= e(format_time_hi($appointment['end_time'])) ?></strong>
    </div>
  </div>
  <div style="display: flex; gap: var(--space-sm); align-items: center;">
    <?= appointment_status_badge($status) ?>
    <a href="<?= base_url('admin/appointments') ?>" class="btn btn-outline" style="font-size: 13px; padding: 7px 14px;">
      ← Quay lại danh sách
    </a>
  </div>
</div>

<!-- Layout 2 Cột -->
<div class="admin-detail-grid">
  
  <!-- CỘT TRÁI (NỘI DUNG CHÍNH) -->
  <div style="display: flex; flex-direction: column; gap: var(--space-xl); min-width: 0;">
    
    <!-- 1. Thẻ Thông tin Lịch hẹn & Phòng Trị Liệu -->
    <div class="card" style="padding: var(--space-xl); border-radius: var(--radius-md);">
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px;">
        Thông Tin Thời Gian & Địa Điểm Trị Liệu
      </h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-md); font-size: 14px;">
        <div>
          <span style="color: var(--color-text-muted); font-size: 12.5px;">Ngày phục vụ:</span>
          <div style="font-weight: 600; font-size: 15px; color: var(--color-primary-dark);">
            <?= date('d/m/Y', strtotime($appointment['appointment_date'])) ?>
          </div>
        </div>
        <div>
          <span style="color: var(--color-text-muted); font-size: 12.5px;">Khung giờ phục vụ:</span>
          <div style="font-weight: 600; font-size: 15px; color: var(--color-primary-dark);">
            <?= e(format_time_hi($appointment['start_time'])) ?> – <?= e(format_time_hi($appointment['end_time'])) ?>
          </div>
        </div>
        <div>
          <span style="color: var(--color-text-muted); font-size: 12.5px;">Tổng thời lượng:</span>
          <div style="font-weight: 600; font-size: 15px;">
            <?= (int) $appointment['total_duration'] ?> phút
            <?php if (!empty($appointment['buffer_minutes'])): ?>
              <span style="font-size: 12px; color: var(--color-text-muted);">(+ <?= (int)$appointment['buffer_minutes'] ?>p chuẩn bị phòng)</span>
            <?php endif; ?>
          </div>
        </div>
        <div>
          <span style="color: var(--color-text-muted); font-size: 12.5px;">Phòng trị liệu:</span>
          <div style="font-weight: 600; font-size: 15px; color: var(--color-primary);">
            <?= e($appointment['room'] ?? 'Phòng Chuyên Sâu VIP 01') ?>
          </div>
        </div>
        <div>
          <span style="color: var(--color-text-muted); font-size: 12.5px;">Phương thức thanh toán:</span>
          <div style="font-weight: 600; font-size: 14px;">
            <?= strtoupper(e($appointment['payment_method'] ?? 'COD')) ?>
          </div>
        </div>
        <div>
          <span style="color: var(--color-text-muted); font-size: 12.5px;">Trạng thái thanh toán:</span>
          <div>
            <?php if ($paymentStatus === 'paid'): ?>
              <span style="background: #E6F7ED; color: #1E7E34; font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 4px; display: inline-block;">Đã thanh toán</span>
            <?php elseif ($paymentStatus === 'refunded'): ?>
              <span style="background: #FFF1F0; color: #CF1322; font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 4px; display: inline-block;">Đã hoàn tiền</span>
            <?php else: ?>
              <span style="background: #FFFBE6; color: #D48806; font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 4px; display: inline-block;">Chưa thanh toán</span>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. Thẻ Danh Sách Dịch Vụ Snapshot -->
    <div class="card" style="padding: var(--space-xl); border-radius: var(--radius-md);">
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px;">
        Danh Sách Dịch Vụ Đã Đặt (Snapshot)
      </h3>
      <div class="table-container" style="overflow-x: auto;">
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <thead>
          <tr style="border-bottom: 2px solid var(--color-border-subtle); text-align: left; background: var(--color-bg-alt);">
            <th style="padding: 10px 12px;">#</th>
            <th style="padding: 10px 12px;">Tên Dịch Vụ</th>
            <th style="padding: 10px 12px; text-align: center;">Thời Lượng</th>
            <th style="padding: 10px 12px; text-align: right;">Đơn Giá Snapshot</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($appointment['services'])): ?>
            <?php foreach ($appointment['services'] as $idx => $svc): ?>
              <tr style="border-bottom: 1px solid var(--color-border-subtle);">
                <td style="padding: 10px 12px; color: var(--color-text-muted);"><?= $idx + 1 ?></td>
                <td style="padding: 10px 12px; font-weight: 600; color: var(--color-primary-dark);">
                  <?= e($svc['service_name'] ?? 'Dịch vụ Spa') ?>
                </td>
                <td style="padding: 10px 12px; text-align: center; color: var(--color-text-muted);">
                  <?= (int) ($svc['duration_minutes'] ?? 60) ?> phút
                </td>
                <td style="padding: 10px 12px; text-align: right; font-weight: 600; color: var(--color-primary);">
                  <?= format_currency((float) ($svc['price'] ?? 0)) ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" style="text-align: center; padding: 16px; color: var(--color-text-muted);">
                Chưa có dữ liệu dịch vụ liên kết cho ca hẹn này.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
        <tfoot>
          <tr style="border-top: 2px solid var(--color-border-subtle); background: var(--color-bg);">
            <td colspan="2" style="padding: 12px; font-weight: 600;">Tổng Cộng:</td>
            <td style="padding: 12px; text-align: center; font-weight: 600;"><?= (int) $appointment['total_duration'] ?> phút</td>
            <td style="padding: 12px; text-align: right; font-weight: 700; font-size: 1.15rem; color: var(--color-primary-dark);">
              <?= format_currency((float) $appointment['total_price']) ?>
            </td>
          </tr>
        </tfoot>
      </table>
      </div>
    </div>

    <!-- 3. Thẻ Ghi Chú & Tình Trạng Sức Khỏe -->
    <div class="card" style="padding: var(--space-xl); border-radius: var(--radius-md);">
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px;">
        Ghi Chú Sức Khỏe & Nội Bộ
      </h3>
      <div style="display: flex; flex-direction: column; gap: var(--space-md);">
        <div>
          <h4 style="font-size: 13.5px; color: var(--color-text-muted); margin-bottom: 4px;">
            Yêu cầu từ khách hàng & Tình trạng cơ địa (Health Notes):
          </h4>
          <div style="padding: 12px 16px; background: var(--color-bg-alt); border-radius: var(--radius-sm); font-size: 14px; line-height: 1.6; border-left: 3px solid var(--color-primary);">
            <?= !empty($appointment['health_notes']) ? nl2br(e($appointment['health_notes'])) : '<em style="color: var(--color-text-muted);">Khách hàng không để lại ghi chú đặc biệt.</em>' ?>
          </div>
        </div>

        <div>
          <h4 style="font-size: 13.5px; color: var(--color-text-muted); margin-bottom: 4px;">
            Ghi chú nội bộ của KTV / Admin (Staff Notes):
          </h4>
          <div style="padding: 12px 16px; background: var(--color-bg-alt); border-radius: var(--radius-sm); font-size: 14px; line-height: 1.6; border-left: 3px solid var(--color-secondary, #C8A97E);">
            <?= !empty($appointment['staff_notes']) ? nl2br(e($appointment['staff_notes'])) : '<em style="color: var(--color-text-muted);">Chưa có ghi chú nội bộ từ chuyên viên.</em>' ?>
          </div>
        </div>

        <?php if ($status === 'cancelled'): ?>
          <div style="margin-top: var(--space-sm);">
            <h4 style="font-size: 13.5px; color: #CF1322; margin-bottom: 4px;">
              Thông tin hủy lịch hẹn:
            </h4>
            <div style="padding: 12px 16px; background: #FFF1F0; border-radius: var(--radius-sm); font-size: 14px; line-height: 1.6; border-left: 3px solid #CF1322; color: #CF1322;">
              <strong>Lý do:</strong> <?= e($appointment['cancelled_reason'] ?? 'Không nêu lý do') ?><br>
              <strong>Thời điểm hủy:</strong> <?= !empty($appointment['cancelled_at']) ? date('d/m/Y H:i', strtotime($appointment['cancelled_at'])) : 'Không xác định' ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- CỘT PHẢI (THÔNG TIN LIÊN HỆ, ĐIỀU PHỐI & THAO TÁC) -->
  <div style="display: flex; flex-direction: column; gap: var(--space-xl);">
    
    <!-- 1. Thẻ Khách Hàng -->
    <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md);">
      <h3 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 6px;">
        Thông Tin Khách Hàng
      </h3>
      <div style="font-size: 14px; line-height: 1.8;">
        <div>Họ và tên: <strong style="font-size: 1.05rem; color: var(--color-primary-dark);"><?= e($appointment['customer_name'] ?? 'Khách vãng lai') ?></strong></div>
        <div>Số điện thoại: <strong><a href="tel:<?= e($appointment['customer_phone']) ?>" style="color: var(--color-primary);"><?= e($appointment['customer_phone'] ?? 'Chưa rõ') ?></a></strong></div>
        <div>Email: <span style="color: var(--color-text-muted);"><?= e($appointment['customer_email'] ?? 'Chưa rõ') ?></span></div>
        <div>Loại tài khoản: 
          <?php if (!empty($appointment['user_id'])): ?>
            <span style="font-size: 12px; background: #E6F7ED; color: #1E7E34; padding: 2px 6px; border-radius: 4px;">Thành viên đã đăng ký</span>
          <?php else: ?>
            <span style="font-size: 12px; background: #F0F2F5; color: #555; padding: 2px 6px; border-radius: 4px;">Khách vãng lai</span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- 2. Thẻ Chuyên Viên Phụ Trách -->
    <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md);">
      <h3 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 6px;">
        Chuyên Viên Phụ Trách
      </h3>
      <?php if (!empty($appointment['employee_name'])): ?>
        <div style="display: flex; gap: var(--space-md); align-items: center; margin-bottom: var(--space-sm);">
          <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--color-primary-light); color: var(--color-primary-dark); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.2rem;">
            <?= mb_strtoupper(mb_substr($appointment['employee_name'], 0, 1)) ?>
          </div>
          <div>
            <div style="font-weight: 600; font-size: 15px; color: var(--color-primary-dark);">
              <?= e($appointment['employee_name']) ?>
            </div>
            <div style="font-size: 12.5px; color: var(--color-text-muted);">
              Mã: <code style="background:var(--color-bg-alt); padding:2px 4px;"><?= e($appointment['employee_code'] ?? 'KTV') ?></code>
              &bull; <?= e($appointment['employee_title'] ?? 'Kỹ thuật viên') ?>
            </div>
          </div>
        </div>
        <div style="font-size: 13.5px; color: var(--color-text-muted); line-height: 1.6;">
          <div>Điện thoại: <strong><?= e($appointment['employee_phone'] ?? 'Chưa rõ') ?></strong></div>
        </div>
      <?php else: ?>
        <div style="color: #CF1322; font-size: 13.5px; padding: 8px 0;">
          ⚠️ Chưa chỉ định chuyên viên kỹ thuật.
        </div>
      <?php endif; ?>
    </div>

    <!-- 3. Thao Tác Trạng Thái (Action Center) -->
    <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md); background: #FAF9F6; border: 1px solid var(--color-border-subtle);">
      <h3 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 6px;">
        Thao Tác Quản Trị
      </h3>

      <div style="display: flex; flex-direction: column; gap: var(--space-sm);">
        
        <?php if ($status === 'pending'): ?>
          <!-- Pending: Confirm or Cancel -->
          <form method="POST" action="<?= base_url('admin/appointments/' . $appointment['id'] . '/confirm') ?>" onsubmit="return confirm('Xác nhận đặt lịch này?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
              ✔ Xác Nhận Lịch Hẹn
            </button>
          </form>

          <button type="button" class="btn btn-outline" style="width: 100%; justify-content: center; color: #CF1322; border-color: #CF1322;" onclick="document.getElementById('cancel-form-box').style.display='block';">
            ✕ Hủy Lịch Hẹn
          </button>

        <?php elseif ($status === 'confirmed'): ?>
          <!-- Confirmed: Start, No-show, Cancel -->
          <form method="POST" action="<?= base_url('admin/appointments/' . $appointment['id'] . '/update-status') ?>" onsubmit="return confirm('Bắt đầu ca phục vụ này?');">
            <?= csrf_field() ?>
            <input type="hidden" name="status" value="in_progress">
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: #2E7D32; border-color: #2E7D32;">
              ▶ Bắt Đầu Dịch Vụ
            </button>
          </form>

          <!-- No-show button -->
          <form method="POST" action="<?= base_url('admin/appointments/' . $appointment['id'] . '/no-show') ?>" onsubmit="return confirm('Bạn có chắc chắn muốn ghi nhận khách vắng mặt (No-show)?\nLưu ý: Chỉ áp dụng khi đã quá 30 phút so với giờ hẹn.');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center;" <?= !$isPast30Min ? 'title="Chỉ khả dụng sau khi quá giờ hẹn 30 phút"' : '' ?>>
              ⏳ Khách Vắng Mặt (No-Show)
            </button>
          </form>
          <?php if (!$isPast30Min): ?>
            <div style="font-size: 11.5px; color: var(--color-text-muted); text-align: center;">
              (Quy định: nút No-show chỉ hợp lệ sau <?= date('H:i', $aptTimestamp + 1800) ?>)
            </div>
          <?php endif; ?>

          <button type="button" class="btn btn-outline" style="width: 100%; justify-content: center; color: #CF1322; border-color: #CF1322;" onclick="document.getElementById('cancel-form-box').style.display='block';">
            ✕ Hủy Lịch Hẹn
          </button>

        <?php elseif ($status === 'in_progress'): ?>
          <!-- In Progress: Complete only -->
          <form method="POST" action="<?= base_url('admin/appointments/' . $appointment['id'] . '/update-status') ?>" onsubmit="return confirm('Xác nhận hoàn thành ca trị liệu này?');">
            <?= csrf_field() ?>
            <input type="hidden" name="status" value="completed">
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: #1B5E20; border-color: #1B5E20;">
              ✔ Hoàn Thành Lịch Hẹn
            </button>
          </form>

        <?php else: ?>
          <!-- Terminal states: completed, cancelled, no_show -->
          <div style="padding: 12px; background: var(--color-bg-alt); border-radius: var(--radius-sm); font-size: 13.5px; text-align: center; color: var(--color-text-muted);">
            Lịch hẹn đã ở trạng thái kết thúc (<strong><?= e($status) ?></strong>). Không thể thay đổi trạng thái nữa.
          </div>
        <?php endif; ?>

        <!-- Hộp hủy lịch hẹn (Ẩn/Hiện) -->
        <div id="cancel-form-box" style="display: none; margin-top: var(--space-sm); padding: var(--space-md); background: #FFF1F0; border-radius: var(--radius-sm); border: 1px solid #FFA39E;">
          <form method="POST" action="<?= base_url('admin/appointments/' . $appointment['id'] . '/cancel') ?>" onsubmit="return confirm('Bạn có chắc chắn muốn hủy lịch hẹn này?');">
            <?= csrf_field() ?>
            <label style="font-size: 13px; font-weight: 600; color: #CF1322; display: block; margin-bottom: 4px;">
              Lý do hủy lịch:
            </label>
            <textarea name="cancelled_reason" rows="2" class="form-control" style="width: 100%; font-size: 13px; margin-bottom: 8px;" placeholder="Nhập lý do hủy từ phía khách hoặc Spa..." required></textarea>
            <div style="display: flex; gap: 8px;">
              <button type="submit" class="btn btn-danger" style="flex: 1; font-size: 12.5px; padding: 6px;">
                Xác nhận Hủy
              </button>
              <button type="button" class="btn btn-outline" style="font-size: 12.5px; padding: 6px;" onclick="document.getElementById('cancel-form-box').style.display='none';">
                Đóng
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>

    <!-- 4. Thẻ Điều Phối Chuyên Viên (Reassign Therapist) -->
    <?php if (in_array($status, ['pending', 'confirmed'], true)): ?>
      <div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md);">
        <h3 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 6px;">
          Điều Phối / Chuyển Giao KTV
        </h3>
        <p style="font-size: 12.5px; color: var(--color-text-muted); margin-bottom: var(--space-md);">
          Hệ thống sẽ kiểm tra chuyên môn dịch vụ, lịch trực ngày <?= date('d/m', strtotime($appointment['appointment_date'])) ?> và xung đột khung giờ trước khi hoàn tất.
        </p>

        <form method="POST" action="<?= base_url('admin/appointments/' . $appointment['id'] . '/reassign') ?>" onsubmit="return confirm('Xác nhận điều phối ca hẹn sang chuyên viên mới?');">
          <?= csrf_field() ?>
          <div style="margin-bottom: var(--space-md);">
            <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 4px;">
              Chọn Kỹ Thuật Viên Mới:
            </label>
            <select name="new_employee_id" class="form-control" style="width: 100%; font-size: 13.5px;" required>
              <option value="">-- Chọn kỹ thuật viên --</option>
              <?php foreach ($employees as $emp): ?>
                <option value="<?= $emp['id'] ?>" <?= ($emp['id'] == $appointment['employee_id']) ? 'disabled' : '' ?>>
                  <?= e($emp['full_name']) ?> (<?= e($emp['employee_code'] ?? 'KTV' . $emp['id']) ?> - <?= e($emp['title'] ?? 'KTV') ?>)
                  <?= ($emp['id'] == $appointment['employee_id']) ? ' [Hiện tại]' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center; font-size: 13.5px;">
            ⇄ Xác Nhận Điều Phối KTV
          </button>
        </form>
      </div>
    <?php endif; ?>

  </div>

</div>
