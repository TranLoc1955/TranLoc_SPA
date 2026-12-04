<div class="page-header">
  <div class="page-header-text">
    <h1 class="page-title">Quản Lý Ngày Nghỉ Phép Kỹ Thuật Viên</h1>
    <p class="page-subtitle">Theo dõi lịch nghỉ phép, phê duyệt đơn nghỉ và kiểm tra cảnh báo xung đột với các lịch hẹn đã xác nhận.</p>
  </div>
  <div class="page-actions" style="display: flex; gap: 8px;">
    <a href="<?= base_url('admin/employee-schedules') ?>" class="btn btn-outline btn-sm">🕒 Xem Bảng Phân Ca</a>
    <a href="<?= base_url('admin/employee-time-off/create') ?>" class="btn btn-primary btn-sm">+ Đăng Ký Ngày Nghỉ</a>
  </div>
</div>

<div class="admin-card">
  <!-- Toolbar Bộ lọc -->
  <form method="GET" action="<?= base_url('admin/employee-time-off') ?>" class="table-toolbar" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between;">
    <div class="toolbar-filters" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
      <!-- Lọc theo KTV -->
      <select name="employee_id" class="admin-select" onchange="this.form.submit()">
        <option value="">-- Tất cả nhân viên --</option>
        <?php foreach ($employees as $emp): ?>
          <option value="<?= $emp['id'] ?>" <?= ($filters['employee_id'] ?? '') == $emp['id'] ? 'selected' : '' ?>>
            <?= e($emp['full_name']) ?> (<?= e($emp['employee_code']) ?>)
          </option>
        <?php endforeach; ?>
      </select>

      <!-- Lọc theo Trạng thái -->
      <select name="status" class="admin-select" onchange="this.form.submit()">
        <option value="">-- Tất cả trạng thái --</option>
        <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Đã duyệt</option>
        <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
        <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Đã từ chối / Hủy</option>
      </select>

      <!-- Lọc từ ngày -->
      <div style="display: flex; align-items: center; gap: 6px; font-size: 13px;">
        <span style="color: #6B7280;">Từ:</span>
        <input type="date" name="from_date" class="form-input" style="padding: 6px 10px; font-size: 13px;" value="<?= e($filters['from_date'] ?? '') ?>" onchange="this.form.submit()">
      </div>

      <!-- Lọc đến ngày -->
      <div style="display: flex; align-items: center; gap: 6px; font-size: 13px;">
        <span style="color: #6B7280;">Đến:</span>
        <input type="date" name="to_date" class="form-input" style="padding: 6px 10px; font-size: 13px;" value="<?= e($filters['to_date'] ?? '') ?>" onchange="this.form.submit()">
      </div>

      <?php if (!empty($filters['employee_id']) || !empty($filters['status']) || !empty($filters['from_date']) || !empty($filters['to_date'])): ?>
        <a href="<?= base_url('admin/employee-time-off') ?>" class="btn btn-outline btn-sm" title="Đặt lại bộ lọc">✕ Xóa lọc</a>
      <?php endif; ?>
    </div>
  </form>

  <!-- Bảng Ngày nghỉ phép -->
  <div class="admin-table-container">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Kỹ Thuật Viên</th>
          <th>Ngày Bắt Đầu</th>
          <th>Ngày Kết Thúc</th>
          <th>Thời Lượng</th>
          <th>Lý Do Nghỉ</th>
          <th style="text-align: center;">Trạng Thái</th>
          <th>Người Duyệt</th>
          <th>Ngày Tạo</th>
          <th style="text-align: center;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($timeOffList)): ?>
          <tr>
            <td colspan="9" style="text-align: center; padding: 48px; color: #6B7280;">
              <div style="font-size: 36px; margin-bottom: 8px;">🏖️</div>
              <p style="font-size: 15px; margin: 0;">Không có đơn nghỉ phép nào trong hệ thống.</p>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($timeOffList as $to): ?>
            <?php 
              $d1 = new \DateTime($to['start_date']);
              $d2 = new \DateTime($to['end_date']);
              $diffDays = $d1->diff($d2)->days + 1;
            ?>
            <tr>
              <td>
                <div style="display: flex; align-items: center; gap: 8px;">
                  <img src="<?= e(employee_avatar_url($to['employee_avatar'])) ?>" alt="<?= e($to['employee_name']) ?>" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                  <div>
                    <a href="<?= base_url('admin/employees/' . $to['employee_id']) ?>" style="font-weight: 600; color: var(--color-charcoal, #2D312E); text-decoration: none;">
                      <?= e($to['employee_name']) ?>
                    </a>
                    <div style="font-size: 11px; color: #6B7280;"><?= e($to['employee_code']) ?></div>
                  </div>
                </div>
              </td>
              <td><strong><?= format_date($to['start_date']) ?></strong></td>
              <td><strong><?= format_date($to['end_date']) ?></strong></td>
              <td>
                <span class="badge" style="background: #F3F4F6; color: #374151;"><?= $diffDays ?> ngày</span>
              </td>
              <td style="max-width: 220px; font-size: 13px; color: #4B5563;">
                <?= e($to['reason'] ?? 'Không có lý do') ?>
              </td>
              <td style="text-align: center;">
                <?= time_off_status_badge($to['status']) ?>
              </td>
              <td style="font-size: 12.5px; color: #4B5563;">
                <?= e($to['approver_name'] ?? 'Chưa duyệt') ?>
              </td>
              <td style="font-size: 12px; color: #6B7280;">
                <?= format_date($to['created_at']) ?>
              </td>
              <td style="text-align: center;">
                <div style="display: inline-flex; gap: 6px; align-items: center;">
                  <!-- Chỉnh sửa -->
                  <a href="<?= base_url('admin/employee-time-off/' . $to['id'] . '/edit') ?>" class="btn-icon" title="Chỉnh sửa ngày nghỉ" style="padding: 4px; text-decoration: none; color: #2563EB;">
                    ✏️
                  </a>

                  <!-- Hủy bỏ -->
                  <?php if ($to['status'] !== 'rejected'): ?>
                    <form method="POST" action="<?= base_url('admin/employee-time-off/' . $to['id'] . '/cancel') ?>" style="display: inline;" onsubmit="return confirm('Quý khách có chắc chắn muốn hủy bỏ ngày nghỉ này?');">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn-icon" title="Hủy bỏ ngày nghỉ" style="border: none; background: transparent; cursor: pointer; padding: 4px; color: #DC2626;">
                        ✕
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
