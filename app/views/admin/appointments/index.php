<?php
// app/views/admin/appointments/index.php
$flashSuccess = flash('success');
$flashDanger = flash('danger');
$flashWarning = flash('warning');

$currentView = $viewMode ?? 'table';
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

<!-- Page Header -->
<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: var(--space-md);">
  <div>
    <h1 class="page-title" style="font-family: var(--font-serif); font-size: 1.85rem; color: var(--color-primary-dark); margin-bottom: 4px;">
      Quản Lý Lịch Hẹn & Điều Phối Kỹ Thuật Viên
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin: 0;">
      Phê duyệt lịch hẹn, điều phối thay đổi chuyên viên khi bận việc và đánh dấu khách vắng mặt (Quyền độc quyền Admin).
    </p>
  </div>
  
  <div style="display: flex; gap: 4px; background: #EFEFEF; padding: 4px; border-radius: var(--radius-sm);">
    <?php
      $tableUrlParams = array_merge($filters, ['view' => 'table']);
      $calUrlParams = array_merge($filters, ['view' => 'calendar']);
    ?>
    <a href="<?= base_url('admin/appointments?' . http_build_query($tableUrlParams)) ?>" class="btn btn-sm <?= $currentView === 'table' ? 'btn-primary' : 'btn-secondary' ?>" style="padding: 6px 14px;">
      📋 Dạng Bảng
    </a>
    <a href="<?= base_url('admin/appointments?' . http_build_query($calUrlParams)) ?>" class="btn btn-sm <?= $currentView === 'calendar' ? 'btn-primary' : 'btn-secondary' ?>" style="padding: 6px 14px;">
      📅 Lịch Biểu Ngày
    </a>
  </div>
</div>

<!-- Main Filter Bar -->
<div class="card" style="padding: var(--space-md) var(--space-lg); margin-bottom: var(--space-xl); background: #FFFFFF; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
  <form method="GET" action="<?= base_url('admin/appointments') ?>" style="display: flex; gap: var(--space-md); flex-wrap: wrap; align-items: center; justify-content: space-between;">
    <input type="hidden" name="view" value="<?= e($currentView) ?>">

    <div style="flex: 1; min-width: 220px;">
      <input type="text" name="search" class="form-input" placeholder="Tìm mã lịch hẹn, tên khách, SĐT..." value="<?= e($filters['search'] ?? '') ?>" style="width: 100%;">
    </div>

    <div style="width: 160px;">
      <select name="date" class="form-select" style="width: 100%;">
        <option value="all" <?= ($filters['date'] ?? '') === 'all' ? 'selected' : '' ?>>Tất cả ngày</option>
        <option value="today" <?= ($filters['date'] ?? '') === 'today' ? 'selected' : '' ?>>Hôm nay (<?= date('d/m') ?>)</option>
        <option value="tomorrow" <?= ($filters['date'] ?? '') === 'tomorrow' ? 'selected' : '' ?>>Ngày mai</option>
      </select>
    </div>

    <div style="width: 170px;">
      <select name="status" class="form-select" style="width: 100%;">
        <option value="all" <?= ($filters['status'] ?? '') === 'all' ? 'selected' : '' ?>>Tất cả trạng thái</option>
        <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Chờ duyệt (Pending)</option>
        <option value="confirmed" <?= ($filters['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
        <option value="in_progress" <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>Đang phục vụ</option>
        <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Đã hoàn tất</option>
        <option value="no_show" <?= ($filters['status'] ?? '') === 'no_show' ? 'selected' : '' ?>>Vắng mặt (No-show)</option>
        <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
      </select>
    </div>

    <div style="width: 190px;">
      <select name="employee_id" class="form-select" style="width: 100%;">
        <option value="">Tất cả chuyên viên</option>
        <?php foreach ($employees as $emp): ?>
          <option value="<?= (int) $emp['id'] ?>" <?= ((string) ($filters['employee_id'] ?? '') === (string) $emp['id']) ? 'selected' : '' ?>>
            <?= e($emp['full_name']) ?> (<?= e($emp['employee_code']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="width: 180px;">
      <select name="service_id" class="form-select" style="width: 100%;">
        <option value="">Tất cả dịch vụ</option>
        <?php foreach ($services as $srv): ?>
          <option value="<?= (int) $srv['id'] ?>" <?= ((string) ($filters['service_id'] ?? '') === (string) $srv['id']) ? 'selected' : '' ?>>
            <?= e($srv['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="display: flex; gap: var(--space-xs);">
      <button type="submit" class="btn btn-primary btn-sm">Lọc</button>
      <a href="<?= base_url('admin/appointments?view=' . $currentView) ?>" class="btn btn-secondary btn-sm">Đặt Lại</a>
    </div>
  </form>
</div>

<?php if ($currentView === 'table'): ?>
  <!-- TABLE VIEW -->
  <div class="card" style="padding: var(--space-lg); background: #FFFFFF; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
    <div class="table-container" style="overflow-x: auto;">
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
          <tr style="border-bottom: 2px solid var(--color-border-subtle); background: var(--color-bg-secondary); text-align: left;">
            <th style="padding: 12px 10px;">Mã Hẹn</th>
            <th style="padding: 12px 10px;">Khách Hàng</th>
            <th style="padding: 12px 10px;">Liệu Trình</th>
            <th style="padding: 12px 10px;">KTV Phụ Trách</th>
            <th style="padding: 12px 10px;">Ngày & Giờ</th>
            <th style="padding: 12px 10px;">Giá Tiền</th>
            <th style="padding: 12px 10px;">Trạng Thái</th>
            <th style="padding: 9px 8px; text-align: right;">Thao Tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($appointments)): ?>
            <tr>
              <td colspan="8" style="padding: var(--space-2xl); text-align: center; color: var(--color-text-muted);">
                <div style="font-size: 2rem; margin-bottom: 6px;">📋</div>
                <div style="font-size: 15px; font-weight: 600; color: var(--color-primary-dark); margin-bottom: 2px;">
                  Không tìm thấy lịch hẹn nào phù hợp
                </div>
                <div style="font-size: 13px;">
                  Vui lòng thử thay đổi điều kiện lọc hoặc từ khóa tìm kiếm.
                </div>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($appointments as $apt): ?>
              <tr style="border-bottom: 1px solid var(--color-border-subtle);">
                <td style="padding: 9px 8px; font-family: monospace; font-weight: 700; white-space: nowrap;">
                  <a href="<?= base_url('admin/appointments/detail/' . $apt['id']) ?>" style="color: var(--color-primary-dark); text-decoration: underline;">
                    <?= e($apt['appointment_code']) ?>
                  </a>
                </td>
                <td style="padding: 9px 8px;">
                  <div style="font-weight: 600; white-space: nowrap;"><?= e($apt['customer_name'] ?? 'Khách') ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= e($apt['customer_phone'] ?? '') ?></div>
                </td>
                <td style="padding: 9px 8px; max-width: 175px;">
                  <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 500;" title="<?= e($apt['services_summary'] ?? '') ?>">
                    <?= e($apt['services_summary'] ?? 'Dịch vụ Spa') ?>
                  </div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted); white-space: nowrap;">
                    Phòng: <strong><?= e($apt['room'] ?? 'Phòng 01') ?></strong> &bull; <?= (int) ($apt['total_duration'] ?? 60) ?> phút
                  </div>
                </td>
                <td style="padding: 9px 8px; max-width: 170px;">
                  <div style="font-weight: 600; color: var(--color-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= e($apt['employee_name'] ?? 'Chưa phân công') ?>"><?= e($apt['employee_name'] ?? 'Chưa phân công') ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= e($apt['employee_code'] ?? '') ?></div>
                </td>
                <td style="padding: 9px 8px; white-space: nowrap;">
                  <div style="font-weight: 600; color: var(--color-primary-dark);"><?= date('d/m/Y', strtotime($apt['appointment_date'])) ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= e(format_time_hi($apt['start_time'])) ?> – <?= e(format_time_hi($apt['end_time'])) ?></div>
                </td>
                <td style="padding: 9px 8px; font-weight: 600; white-space: nowrap;">
                  <?= format_vnd($apt['total_price'] ?? 0) ?>
                </td>
                <td style="padding: 12px 10px;">
                  <?= appointment_status_badge($apt['status']) ?>
                </td>
                <td style="padding: 12px 10px; text-align: right; white-space: nowrap;">
                  <a href="<?= base_url('admin/appointments/detail/' . $apt['id']) ?>" class="btn btn-secondary btn-sm" style="padding: 4px 10px; font-size: 12px;">
                    Chi Tiết &rarr;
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
          Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong> (Tổng số <?= $totalCount ?> lịch hẹn)
        </div>
        <div style="display: flex; gap: 4px;">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php
              $pParams = array_merge($filters, ['view' => 'table', 'page' => $i]);
              $pUrl = base_url('admin/appointments?' . http_build_query($pParams));
            ?>
            <a href="<?= $pUrl ?>" class="btn btn-sm <?= $i === $currentPage ? 'btn-primary' : 'btn-secondary' ?>" style="padding: 4px 10px; min-width: 32px; text-align: center;">
              <?= $i ?>
            </a>
          <?php endfor; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

<?php else: ?>
  <!-- CALENDAR TIMELINE MATRIX VIEW -->
  <div class="card" style="padding: var(--space-xl); background: #FFFFFF; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-lg); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-xs); flex-wrap: wrap; gap: var(--space-sm);">
      <div style="font-weight: 700; font-size: 1.15rem; color: var(--color-primary-dark);">
        Sơ Đồ Phân Phối Ca Trị Liệu Trong Ngày: 
        <span style="color: var(--color-accent-gold);"><?= date('d/m/Y', strtotime($calendarData['date'])) ?></span>
      </div>
      <div style="font-size: 13px; color: var(--color-text-muted);">
        Hiển thị <?= count($calendarData['appointments']) ?> lịch hẹn trên <?= count($calendarData['employees']) ?> kỹ thuật viên
      </div>
    </div>

    <div class="table-container" style="overflow-x: auto;">
      <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
        <thead>
          <tr style="border-bottom: 2px solid var(--color-border-subtle); background: var(--color-bg-secondary); text-align: left;">
            <th style="width: 200px; padding: 12px 10px;">Chuyên Viên</th>
            <th style="padding: 12px 10px;">08:30 – 11:30 (Sáng)</th>
            <th style="padding: 12px 10px;">11:30 – 14:30 (Trưa)</th>
            <th style="padding: 12px 10px;">14:30 – 17:30 (Chiều)</th>
            <th style="padding: 12px 10px;">17:30 – 20:30 (Tối)</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($calendarData['employees'])): ?>
            <tr>
              <td colspan="5" style="padding: var(--space-xl); text-align: center; color: var(--color-text-muted);">
                Không có dữ liệu chuyên viên kỹ thuật viên.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($calendarData['employees'] as $emp): ?>
              <?php
                $empApts = $calendarData['appointmentsByEmployee'][$emp['id']] ?? [];
              ?>
              <tr style="border-bottom: 1px solid var(--color-border-subtle);">
                <td style="padding: 14px 10px; vertical-align: top; background: var(--color-bg-primary);">
                  <div style="font-weight: 700; color: var(--color-primary-dark);"><?= e($emp['full_name']) ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);"><?= e($emp['employee_code']) ?> &bull; <?= e($emp['title']) ?></div>
                </td>

                <!-- Morning 08:30 - 11:30 -->
                <td style="padding: 10px; vertical-align: top; width: 22%;">
                  <?php foreach ($empApts as $apt): ?>
                    <?php if ($apt['start_time'] >= '08:30:00' && $apt['start_time'] < '11:30:00'): ?>
                      <a href="<?= base_url('admin/appointments/detail/' . $apt['id']) ?>" style="display: block; padding: 6px 8px; margin-bottom: 6px; background: var(--color-bg-secondary); border-radius: var(--radius-sm); border-left: 3px solid var(--color-primary); text-decoration: none; color: inherit;">
                        <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 12px;">
                          <?= e(format_time_hi($apt['start_time'])) ?> &bull; <?= e($apt['customer_name']) ?>
                        </div>
                        <div style="font-size: 11px; color: var(--color-text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                          <?= e($apt['services_summary'] ?? 'Spa') ?>
                        </div>
                      </a>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </td>

                <!-- Noon 11:30 - 14:30 -->
                <td style="padding: 10px; vertical-align: top; width: 22%;">
                  <?php foreach ($empApts as $apt): ?>
                    <?php if ($apt['start_time'] >= '11:30:00' && $apt['start_time'] < '14:30:00'): ?>
                      <a href="<?= base_url('admin/appointments/detail/' . $apt['id']) ?>" style="display: block; padding: 6px 8px; margin-bottom: 6px; background: var(--color-bg-secondary); border-radius: var(--radius-sm); border-left: 3px solid var(--color-accent-gold); text-decoration: none; color: inherit;">
                        <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 12px;">
                          <?= e(format_time_hi($apt['start_time'])) ?> &bull; <?= e($apt['customer_name']) ?>
                        </div>
                        <div style="font-size: 11px; color: var(--color-text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                          <?= e($apt['services_summary'] ?? 'Spa') ?>
                        </div>
                      </a>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </td>

                <!-- Afternoon 14:30 - 17:30 -->
                <td style="padding: 10px; vertical-align: top; width: 22%;">
                  <?php foreach ($empApts as $apt): ?>
                    <?php if ($apt['start_time'] >= '14:30:00' && $apt['start_time'] < '17:30:00'): ?>
                      <a href="<?= base_url('admin/appointments/detail/' . $apt['id']) ?>" style="display: block; padding: 6px 8px; margin-bottom: 6px; background: var(--color-bg-secondary); border-radius: var(--radius-sm); border-left: 3px solid #1E7E34; text-decoration: none; color: inherit;">
                        <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 12px;">
                          <?= e(format_time_hi($apt['start_time'])) ?> &bull; <?= e($apt['customer_name']) ?>
                        </div>
                        <div style="font-size: 11px; color: var(--color-text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                          <?= e($apt['services_summary'] ?? 'Spa') ?>
                        </div>
                      </a>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </td>

                <!-- Evening 17:30 - 20:30 -->
                <td style="padding: 10px; vertical-align: top; width: 22%;">
                  <?php foreach ($empApts as $apt): ?>
                    <?php if ($apt['start_time'] >= '17:30:00'): ?>
                      <a href="<?= base_url('admin/appointments/detail/' . $apt['id']) ?>" style="display: block; padding: 6px 8px; margin-bottom: 6px; background: var(--color-bg-secondary); border-radius: var(--radius-sm); border-left: 3px solid #0958D9; text-decoration: none; color: inherit;">
                        <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 12px;">
                          <?= e(format_time_hi($apt['start_time'])) ?> &bull; <?= e($apt['customer_name']) ?>
                        </div>
                        <div style="font-size: 11px; color: var(--color-text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                          <?= e($apt['services_summary'] ?? 'Spa') ?>
                        </div>
                      </a>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>
