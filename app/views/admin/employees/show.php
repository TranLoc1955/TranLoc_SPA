<div class="page-header">
  <div class="page-header-text">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
      <a href="<?= base_url('admin/employees') ?>" style="color: #6B7280; text-decoration: none; font-size: 13px;">&larr; Quay lại danh sách nhân viên</a>
    </div>
    <h1 class="page-title">Hồ Sơ Nhân Sự: <?= e($employee['full_name']) ?></h1>
    <p class="page-subtitle">Xem thông tin chi tiết, năng lực chuyên môn, lịch làm việc tuần và lịch sử nghỉ phép.</p>
  </div>
  <div class="page-actions" style="display: flex; gap: 8px;">
    <a href="<?= base_url('admin/employees/' . $employee['id'] . '/services') ?>" class="btn btn-outline btn-sm">💆‍♀️ Phân Công Dịch Vụ</a>
    <a href="<?= base_url('admin/employees/' . $employee['id'] . '/schedules') ?>" class="btn btn-outline btn-sm">🕒 Đổi Ca Làm Việc</a>
    <a href="<?= base_url('admin/employee-time-off/create?employee_id=' . $employee['id']) ?>" class="btn btn-outline btn-sm">🏖️ Đăng Ký Nghỉ Phép</a>
    <a href="<?= base_url('admin/employees/' . $employee['id'] . '/edit') ?>" class="btn btn-primary btn-sm">✏️ Chỉnh Sửa Hồ Sơ</a>
  </div>
</div>

<!-- Thẻ Tóm tắt Nhân viên -->
<div class="admin-card" style="margin-bottom: 24px; padding: 24px;">
  <div style="display: flex; flex-wrap: wrap; gap: 24px; align-items: center;">
    <img src="<?= e(employee_avatar_url($employee['avatar'])) ?>" alt="<?= e($employee['full_name']) ?>" 
         style="width: 96px; height: 96px; border-radius: 50%; object-fit: cover; border: 3px solid #E8E5DF; box-shadow: 0 4px 12px rgba(0,0,0,0.06);">

    <div style="flex: 1; min-width: 260px;">
      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
        <h2 style="font-family: var(--font-serif); font-size: 1.6rem; margin: 0; color: var(--color-charcoal, #2D312E);">
          <?= e($employee['full_name']) ?>
        </h2>
        <span class="code-badge" style="background: #F3F4F6; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; color: #4B5563;">
          <?= e($employee['employee_code']) ?>
        </span>
        <?= employee_status_badge($employee['status']) ?>
      </div>

      <div style="font-size: 14px; color: #4A6B5D; font-weight: 600; margin-bottom: 8px;">
        <?= e($employee['title']) ?> &bull; <?= (int) $employee['experience_years'] ?> năm kinh nghiệm
      </div>

      <div style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 13px; color: #6B7280;">
        <div>📞 <?= e($employee['phone'] ?? 'Chưa có SĐT') ?></div>
        <div>✉️ <?= e($employee['email']) ?></div>
        <div>📍 <?= e($employee['address'] ?? 'Chưa cập nhật') ?></div>
        <div>⭐ <?= number_format((float) $employee['rating'], 1) ?>/5.0 (<?= (int) $employee['review_count'] ?> đánh giá)</div>
        <div>📅 Đã phục vụ: <strong><?= (int) ($employee['appointments_count'] ?? 0) ?></strong> cuộc hẹn</div>
      </div>
    </div>
  </div>

  <?php if (!empty($employee['bio'])): ?>
    <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #E8E5DF; font-size: 13.5px; color: #4B5563; line-height: 1.6;">
      <strong>Tiểu sử & Phong cách trị liệu:</strong> <?= nl2br(e($employee['bio'])) ?>
    </div>
  <?php endif; ?>
</div>

<!-- Lưới 2 Cột: Dịch vụ đảm nhận & Lịch làm việc tuần -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">

  <!-- Cột 1: Dịch vụ đảm nhận -->
  <div class="admin-card" style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E8E5DF;">
      <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin: 0; color: var(--color-primary-dark);">
        💆‍♀️ Dịch Vụ Đảm Nhận (<?= count($assignedServices) ?>)
      </h3>
      <a href="<?= base_url('admin/employees/' . $employee['id'] . '/services') ?>" class="btn btn-outline btn-sm" style="font-size: 12px;">+ Phân Công Thêm</a>
    </div>

    <?php if (empty($assignedServices)): ?>
      <div style="text-align: center; padding: 32px; color: #6B7280; font-size: 13px;">
        Chưa có dịch vụ nào được phân công cho nhân viên này.
      </div>
    <?php else: ?>
      <div style="display: flex; flex-direction: column; gap: 10px; max-height: 380px; overflow-y: auto;">
        <?php foreach ($assignedServices as $srv): ?>
          <div style="display: flex; align-items: center; gap: 12px; padding: 10px; background: #FAF9F6; border: 1px solid #E8E5DF; border-radius: 8px;">
            <img src="<?= e(service_image_url($srv['thumbnail'])) ?>" alt="<?= e($srv['name']) ?>" style="width: 44px; height: 44px; border-radius: 6px; object-fit: cover;">
            <div style="flex: 1; min-width: 0;">
              <a href="<?= base_url('admin/services/' . $srv['id']) ?>" style="font-weight: 600; font-size: 13.5px; color: var(--color-charcoal, #2D312E); text-decoration: none; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                <?= e($srv['name']) ?>
              </a>
              <div style="font-size: 11.5px; color: #6B7280;">
                <span class="badge" style="font-size: 10px;"><?= e($srv['category_name']) ?></span>
                &bull; <?= format_duration($srv['duration_minutes']) ?> &bull; <?= format_vnd($srv['price']) ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Cột 2: Lịch ca làm việc tuần -->
  <div class="admin-card" style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E8E5DF;">
      <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin: 0; color: var(--color-primary-dark);">
        🕒 Lịch Ca Làm Việc Tuần
      </h3>
      <a href="<?= base_url('admin/employees/' . $employee['id'] . '/schedules') ?>" class="btn btn-outline btn-sm" style="font-size: 12px;">✏️ Chỉnh Sửa Ca</a>
    </div>

    <?php if (empty($schedules)): ?>
      <div style="text-align: center; padding: 32px; color: #6B7280; font-size: 13px;">
        Chưa thiết lập lịch ca làm việc.
      </div>
    <?php else: ?>
      <table style="width: 100%; font-size: 13px; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #E8E5DF; text-align: left; color: #6B7280;">
            <th style="padding: 8px 4px;">Thứ</th>
            <th style="padding: 8px 4px;">Trạng Thái</th>
            <th style="padding: 8px 4px;">Thời Gian Trực</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($schedules as $sch): ?>
            <tr style="border-bottom: 1px solid #F3F4F6;">
              <td style="padding: 10px 4px; font-weight: 600; color: var(--color-charcoal, #2D312E);">
                <?= day_of_week_label((int)$sch['day_of_week']) ?>
              </td>
              <td style="padding: 10px 4px;">
                <?php if ($sch['is_working']): ?>
                  <span style="color: #16A34A; font-weight: 600; font-size: 12px;">● Làm việc</span>
                <?php else: ?>
                  <span style="color: #9CA3AF; font-size: 12px;">✕ Nghỉ tuần</span>
                <?php endif; ?>
              </td>
              <td style="padding: 10px 4px; color: #4B5563;">
                <?= $sch['is_working'] ? (format_time_hi($sch['start_time']) . ' &rarr; ' . format_time_hi($sch['end_time'])) : '--:--' ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

</div>

<!-- Thẻ Lịch sử Ngày nghỉ phép -->
<div class="admin-card" style="padding: 20px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E8E5DF;">
    <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin: 0; color: var(--color-primary-dark);">
      🏖️ Lịch Sử Đăng Ký Nghỉ Phép
    </h3>
    <a href="<?= base_url('admin/employee-time-off/create?employee_id=' . $employee['id']) ?>" class="btn btn-outline btn-sm" style="font-size: 12px;">+ Tạo Đơn Nghỉ</a>
  </div>

  <?php if (empty($timeOffList)): ?>
    <div style="text-align: center; padding: 24px; color: #6B7280; font-size: 13px;">
      Nhân viên chưa có đơn nghỉ phép nào.
    </div>
  <?php else: ?>
    <div class="admin-table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Ngày Bắt Đầu</th>
            <th>Ngày Kết Thúc</th>
            <th>Lý Do Nghỉ</th>
            <th>Trạng Thái</th>
            <th>Người Duyệt</th>
            <th>Ngày Tạo</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($timeOffList as $to): ?>
            <tr>
              <td><?= format_date($to['start_date']) ?></td>
              <td><?= format_date($to['end_date']) ?></td>
              <td style="max-width: 250px;"><?= e($to['reason'] ?? 'Không có lý do') ?></td>
              <td><?= time_off_status_badge($to['status']) ?></td>
              <td><?= e($to['approver_name'] ?? 'Chưa duyệt') ?></td>
              <td style="font-size: 12px; color: #6B7280;"><?= format_date($to['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
