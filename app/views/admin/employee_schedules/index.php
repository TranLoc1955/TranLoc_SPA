<div class="page-header">
  <div class="page-header-text">
    <h1 class="page-title">Bảng Phân Ca Làm Việc Tuần Spa</h1>
    <p class="page-subtitle">Theo dõi ma trận phân ca hàng tuần cho kỹ thuật viên, điều chỉnh giờ làm việc và ngày nghỉ tuần.</p>
  </div>
  <div class="page-actions" style="display: flex; gap: 8px;">
    <a href="<?= base_url('admin/employee-time-off') ?>" class="btn btn-outline btn-sm">🏖️ Quản Lý Ngày Nghỉ</a>
    <button type="button" class="btn btn-primary btn-sm" onclick="openQuickShiftModal()">+ Đổi Ca Nhanh</button>
  </div>
</div>

<!-- Chú thích ca trực -->
<div class="admin-card" style="margin-bottom: 20px; padding: 14px 20px;">
  <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; font-size: 13px;">
    <div style="font-weight: 600; color: var(--color-primary-dark);">
      📅 Chu Kỳ Ca Tuần Chuẩn (Thứ Hai &rarr; Chủ Nhật)
    </div>
    <div style="display: flex; align-items: center; gap: 20px;">
      <div style="display: flex; align-items: center; gap: 6px;">
        <span style="width: 14px; height: 14px; background: #E6F7ED; border-left: 3px solid #10B981; border-radius: 2px; display: inline-block;"></span>
        <span>Đang trực ca làm việc</span>
      </div>
      <div style="display: flex; align-items: center; gap: 6px;">
        <span style="width: 14px; height: 14px; background: #F3F4F6; border-left: 3px solid #9CA3AF; border-radius: 2px; display: inline-block;"></span>
        <span>Nghỉ tuần (Day Off)</span>
      </div>
    </div>
  </div>
</div>

<!-- Bảng Ma Trận Lịch Tuần (Weekly Shift Matrix) -->
<div class="admin-card" style="padding: 0; overflow: hidden;">
  <div class="admin-table-container">
    <table class="admin-table" style="margin: 0; text-align: center;">
      <thead>
        <tr>
          <th style="width: 220px; text-align: left; padding-left: 20px;">Kỹ Thuật Viên</th>
          <th style="min-width: 110px;">Thứ Hai</th>
          <th style="min-width: 110px;">Thứ Ba</th>
          <th style="min-width: 110px;">Thứ Tư</th>
          <th style="min-width: 110px;">Thứ Năm</th>
          <th style="min-width: 110px;">Thứ Sáu</th>
          <th style="min-width: 110px;">Thứ Bảy</th>
          <th style="min-width: 110px;">Chủ Nhật</th>
          <th style="width: 80px;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($matrix)): ?>
          <tr>
            <td colspan="9" style="text-align: center; padding: 40px; color: #6B7280;">
              Chưa có dữ liệu nhân viên hoạt động.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($matrix as $row): ?>
            <?php $emp = $row['employee']; ?>
            <tr>
              <!-- Cột thông tin KTV -->
              <td style="text-align: left; padding: 12px 20px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                  <img src="<?= e(employee_avatar_url($emp['avatar'])) ?>" alt="<?= e($emp['full_name']) ?>" 
                       style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 1px solid #E8E5DF;">
                  <div>
                    <a href="<?= base_url('admin/employees/' . $emp['id']) ?>" style="font-weight: 600; font-size: 13.5px; color: var(--color-charcoal, #2D312E); text-decoration: none; display: block;">
                      <?= e($emp['full_name']) ?>
                    </a>
                    <span style="font-size: 11px; color: #6B7280;"><?= e($emp['employee_code']) ?> &bull; <?= e($emp['title']) ?></span>
                  </div>
                </div>
              </td>

              <!-- 7 Ngày trong tuần -->
              <?php for ($d = 1; $d <= 7; $d++): ?>
                <?php $daySch = $row['schedules'][$d]; ?>
                <td style="padding: 10px 6px;">
                  <?php if ($daySch['is_working']): ?>
                    <div style="background: #E6F7ED; color: #166534; border: 1px solid #BBF7D0; border-radius: 6px; padding: 6px 4px; font-size: 12px; font-weight: 600; line-height: 1.3;">
                      <div><?= format_time_hi($daySch['start_time']) ?></div>
                      <div style="font-weight: normal; font-size: 10px; color: #15803D;">đến</div>
                      <div><?= format_time_hi($daySch['end_time']) ?></div>
                    </div>
                  <?php else: ?>
                    <div style="background: #F3F4F6; color: #6B7280; border: 1px solid #E5E7EB; border-radius: 6px; padding: 10px 4px; font-size: 11.5px;">
                      Nghỉ tuần
                    </div>
                  <?php endif; ?>

                  <button type="button" 
                          onclick="quickEditShift(<?= $emp['id'] ?>, '<?= e($emp['full_name']) ?>', <?= $d ?>, '<?= day_of_week_label($d) ?>', <?= $daySch['is_working'] ? 'true' : 'false' ?>, '<?= substr($daySch['start_time'], 0, 5) ?>', '<?= substr($daySch['end_time'], 0, 5) ?>')" 
                          style="border: none; background: transparent; color: #4A6B5D; font-size: 11px; text-decoration: underline; cursor: pointer; margin-top: 4px; padding: 0;">
                    Đổi ca
                  </button>
                </td>
              <?php endfor; ?>

              <!-- Thao tác cấu hình đầy đủ -->
              <td>
                <a href="<?= base_url('admin/employees/' . $emp['id'] . '/schedules') ?>" class="btn-icon" title="Cấu hình lịch 7 ngày" style="text-decoration: none; font-size: 14px; padding: 6px;">
                  ⚙️
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Đổi Ca Nhanh -->
<div id="quickShiftModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
  <div style="background: #FFFFFF; border-radius: 12px; width: 100%; max-width: 480px; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid #E8E5DF;">
      <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin: 0; color: var(--color-primary-dark);">
        Cập Nhật Ca Trực Nhanh
      </h3>
      <button type="button" onclick="closeQuickShiftModal()" style="border: none; background: transparent; font-size: 20px; cursor: pointer; color: #9CA3AF;">&times;</button>
    </div>

    <form method="POST" action="<?= base_url('admin/employee-schedules/quick-update') ?>">
      <?= csrf_field() ?>

      <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" style="font-weight: 600;">Kỹ thuật viên:</label>
        <select name="employee_id" id="modalEmpSelect" class="admin-select" style="width: 100%;" required>
          <?php foreach ($employees as $e): ?>
            <option value="<?= $e['id'] ?>"><?= e($e['full_name']) ?> (<?= e($e['employee_code']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" style="font-weight: 600;">Thứ trong tuần:</label>
        <select name="day_of_week" id="modalDaySelect" class="admin-select" style="width: 100%;" required>
          <?php for ($d = 1; $d <= 7; $d++): ?>
            <option value="<?= $d ?>"><?= day_of_week_label($d) ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" style="font-weight: 600;">Phân loại ca trực:</label>
        <select name="shift_type" id="modalShiftSelect" class="admin-select" style="width: 100%;" onchange="toggleCustomHours(this.value)">
          <option value="morning">Ca Sáng (08:30 - 14:30)</option>
          <option value="afternoon">Ca Chiều (14:30 - 20:30)</option>
          <option value="full_early">Cả Ngày Sớm (08:30 - 17:30)</option>
          <option value="full_late">Cả Ngày Muộn (11:30 - 20:30)</option>
          <option value="custom">Tự chọn khung giờ...</option>
          <option value="off">Nghỉ tuần (Day Off)</option>
        </select>
      </div>

      <div id="customHoursGroup" style="display: none; margin-bottom: 14px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
          <div>
            <label class="form-label" style="font-size: 12px;">Giờ bắt đầu:</label>
            <input type="time" name="start_time" id="modalStartTime" class="form-input" value="08:30">
          </div>
          <div>
            <label class="form-label" style="font-size: 12px;">Giờ kết thúc:</label>
            <input type="time" name="end_time" id="modalEndTime" class="form-input" value="17:30">
          </div>
        </div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; padding-top: 14px; border-top: 1px solid #E8E5DF;">
        <button type="button" class="btn btn-outline btn-sm" onclick="closeQuickShiftModal()">Hủy</button>
        <button type="submit" class="btn btn-primary btn-sm">Lưu Ca Trực</button>
      </div>
    </form>
  </div>
</div>

<script>
function openQuickShiftModal() {
  const modal = document.getElementById('quickShiftModal');
  modal.style.display = 'flex';
}

function closeQuickShiftModal() {
  document.getElementById('quickShiftModal').style.display = 'none';
}

function quickEditShift(empId, empName, dayOfWeek, dayName, isWorking, startTime, endTime) {
  document.getElementById('modalEmpSelect').value = empId;
  document.getElementById('modalDaySelect').value = dayOfWeek;
  
  if (!isWorking) {
    document.getElementById('modalShiftSelect').value = 'off';
    toggleCustomHours('off');
  } else {
    // Check if matches preset
    const shiftStr = startTime + '-' + endTime;
    if (shiftStr === '08:30-14:30') {
      document.getElementById('modalShiftSelect').value = 'morning';
      toggleCustomHours('morning');
    } else if (shiftStr === '14:30-20:30') {
      document.getElementById('modalShiftSelect').value = 'afternoon';
      toggleCustomHours('afternoon');
    } else if (shiftStr === '08:30-17:30') {
      document.getElementById('modalShiftSelect').value = 'full_early';
      toggleCustomHours('full_early');
    } else if (shiftStr === '11:30-20:30') {
      document.getElementById('modalShiftSelect').value = 'full_late';
      toggleCustomHours('full_late');
    } else {
      document.getElementById('modalShiftSelect').value = 'custom';
      document.getElementById('modalStartTime').value = startTime;
      document.getElementById('modalEndTime').value = endTime;
      toggleCustomHours('custom');
    }
  }

  openQuickShiftModal();
}

function toggleCustomHours(val) {
  const group = document.getElementById('customHoursGroup');
  group.style.display = (val === 'custom') ? 'block' : 'none';
}
</script>
