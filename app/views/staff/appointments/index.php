<?php
// app/views/staff/appointments/index.php
$flashSuccess = flash('success');
$flashDanger = flash('danger');
$flashWarning = flash('warning');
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

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
  <div>
    <h1 style="font-family: var(--font-serif); font-size: 1.85rem; color: var(--color-primary-dark); margin-bottom: 2px;">
      Danh Sách Lịch Hẹn Được Phân Công
    </h1>
    <p style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Chuyên viên: <strong><?= e($employee['full_name'] ?? 'Kỹ thuật viên') ?></strong> (<?= e($employee['employee_code'] ?? 'STF-001') ?>) &bull; Tổng số lịch hẹn: <strong><?= (int) $totalCount ?></strong>
    </p>
  </div>
  <div style="font-size: 12.5px; background: rgba(52, 67, 54, 0.08); padding: 8px 14px; border-radius: var(--radius-sm); color: var(--color-primary-dark);">
    ✧ <em>Phân quyền KTV:</em> Chỉ hiển thị lịch hẹn của chính bạn &bull; Cập nhật tiến độ: Bắt đầu &rarr; Hoàn thành
  </div>
</div>

<!-- Filter & Search Toolbar -->
<div class="card" style="padding: var(--space-md); margin-bottom: var(--space-xl); border-radius: var(--radius-md);">
  <form method="GET" action="<?= base_url('staff/appointments') ?>" style="display: flex; gap: var(--space-md); flex-wrap: wrap; align-items: center; justify-content: space-between;">
    
    <!-- Search box -->
    <div style="flex: 1; min-width: 240px;">
      <input type="text" name="search" class="form-input" placeholder="Tìm theo mã lịch hẹn, tên khách, số điện thoại..." value="<?= e($filters['search'] ?? '') ?>" style="width: 100%;">
    </div>

    <!-- Date filter -->
    <div style="width: 170px;">
      <select name="date" class="form-select" style="width: 100%;">
        <option value="all" <?= ($filters['date'] ?? '') === 'all' ? 'selected' : '' ?>>Tất cả ngày</option>
        <option value="today" <?= ($filters['date'] ?? '') === 'today' ? 'selected' : '' ?>>Hôm nay (<?= date('d/m') ?>)</option>
        <option value="upcoming" <?= ($filters['date'] ?? '') === 'upcoming' ? 'selected' : '' ?>>Các ngày sắp tới</option>
        <option value="past" <?= ($filters['date'] ?? '') === 'past' ? 'selected' : '' ?>>Lịch sử đã qua</option>
      </select>
    </div>

    <!-- Status filter -->
    <div style="width: 180px;">
      <select name="status" class="form-select" style="width: 100%;">
        <option value="all" <?= ($filters['status'] ?? '') === 'all' ? 'selected' : '' ?>>Tất cả trạng thái</option>
        <option value="confirmed" <?= ($filters['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
        <option value="in_progress" <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>Đang trị liệu</option>
        <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
        <option value="no_show" <?= ($filters['status'] ?? '') === 'no_show' ? 'selected' : '' ?>>Khách vắng mặt</option>
        <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
      </select>
    </div>

    <!-- Buttons -->
    <div style="display: flex; gap: var(--space-xs);">
      <button type="submit" class="btn btn-primary btn-sm">Lọc</button>
      <a href="<?= base_url('staff/appointments') ?>" class="btn btn-secondary btn-sm">Đặt Lại</a>
    </div>

  </form>
</div>

<!-- Appointments Table Card -->
<div class="card" style="padding: var(--space-lg); border-radius: var(--radius-md);">
  <div class="table-container" style="overflow-x: auto;">
    <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
      <thead>
        <tr style="border-bottom: 2px solid var(--color-border-subtle); text-align: left; background: var(--color-bg-secondary);">
          <th style="padding: 12px 10px;">Mã Hẹn</th>
          <th style="padding: 12px 10px;">Ngày & Giờ Phục Vụ</th>
          <th style="padding: 12px 10px;">Khách Hàng</th>
          <th style="padding: 12px 10px;">Phòng & Liệu Trình</th>
          <th style="padding: 12px 10px;">Trạng Thái</th>
          <th style="padding: 12px 10px; text-align: right;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($appointments)): ?>
          <tr>
            <td colspan="6" style="padding: var(--space-2xl); text-align: center; color: var(--color-text-muted);">
              <div style="font-size: 2rem; margin-bottom: 8px;">📋</div>
              <div style="font-size: 15px; font-weight: 600; color: var(--color-primary-dark); margin-bottom: 4px;">
                Không tìm thấy lịch hẹn nào phù hợp
              </div>
              <div style="font-size: 13px;">
                Thử thay đổi bộ lọc tìm kiếm hoặc từ khóa tra cứu.
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($appointments as $apt): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 14px 10px; font-family: monospace; font-weight: 700;">
                <a href="<?= base_url('staff/appointments/detail/' . $apt['id']) ?>" style="color: var(--color-primary-dark); text-decoration: underline;">
                  <?= e($apt['appointment_code']) ?>
                </a>
              </td>
              <td style="padding: 14px 10px;">
                <div style="font-weight: 600; color: var(--color-primary-dark);">
                  <?= date('d/m/Y', strtotime($apt['appointment_date'])) ?>
                </div>
                <div style="font-size: 12.5px; color: var(--color-text-muted);">
                  <?= e(format_time_hi($apt['start_time'])) ?> – <?= e(format_time_hi($apt['end_time'])) ?>
                </div>
              </td>
              <td style="padding: 14px 10px;">
                <div style="font-weight: 600;"><?= e($apt['customer_name'] ?? 'Khách hàng') ?></div>
                <div style="font-size: 12px; color: var(--color-text-muted);"><?= e($apt['customer_phone'] ?? '') ?></div>
              </td>
              <td style="padding: 14px 10px; max-width: 240px;">
                <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 500;" title="<?= e($apt['services_summary'] ?? '') ?>">
                  <?= e($apt['services_summary'] ?? 'Dịch vụ Spa') ?>
                </div>
                <div style="font-size: 12px; color: var(--color-text-muted);">
                  Phòng: <strong><?= e($apt['room'] ?? 'Phòng 01') ?></strong> &bull; <?= (int) ($apt['total_duration'] ?? 60) ?> phút
                </div>
              </td>
              <td style="padding: 14px 10px;">
                <?= appointment_status_badge($apt['status']) ?>
              </td>
              <td style="padding: 14px 10px; text-align: right;">
                <a href="<?= base_url('staff/appointments/detail/' . $apt['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 6px 12px; font-size: 12.5px;">
                  Xem Ca &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: var(--space-lg); padding-top: var(--space-md); border-top: 1px solid var(--color-border-subtle); flex-wrap: wrap; gap: var(--space-sm);">
      <div style="font-size: 13px; color: var(--color-text-muted);">
        Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Tổng cộng <?= $totalCount ?> lịch hẹn)
      </div>
      <div style="display: flex; gap: 4px;">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <?php
            $query = array_merge($filters, ['page' => $i]);
            $url = base_url('staff/appointments?' . http_build_query($query));
          ?>
          <a href="<?= $url ?>" class="btn btn-sm <?= $i === $currentPage ? 'btn-primary' : 'btn-secondary' ?>" style="padding: 4px 10px; min-width: 32px; text-align: center;">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>

</div>
