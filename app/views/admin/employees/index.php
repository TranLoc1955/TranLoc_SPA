<div class="page-header">
  <div class="page-header-text">
    <h1 class="page-title">Đội Ngũ Nhân Sự & Kỹ Thuật Viên</h1>
    <p class="page-subtitle">Quản lý hồ sơ chuyên môn, phân công dịch vụ và theo dõi trạng thái làm việc của đội ngũ KTV Spa.</p>
  </div>
  <div class="page-actions" style="display: flex; gap: 8px;">
    <a href="<?= base_url('admin/employee-schedules') ?>" class="btn btn-outline btn-sm">🕒 Xem Bảng Phân Ca</a>
    <a href="<?= base_url('admin/employee-time-off') ?>" class="btn btn-outline btn-sm">🏖️ Quản Lý Ngày Nghỉ</a>
    <a href="<?= base_url('admin/employees/create') ?>" class="btn btn-primary btn-sm">+ Thêm Nhân Viên Mới</a>
  </div>
</div>

<div class="admin-card">
  <!-- Toolbar Tìm kiếm & Bộ lọc -->
  <form method="GET" action="<?= base_url('admin/employees') ?>" class="table-toolbar" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between;">
    <div class="toolbar-search" style="flex: 1; min-width: 260px; max-width: 400px; position: relative;">
      <span class="toolbar-search-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9CA3AF;">🔍</span>
      <input type="text" name="search" class="form-input" style="padding-left: 36px;" placeholder="Tìm tên nhân viên, mã KTV, SĐT, chức vụ..." value="<?= e($filters['search'] ?? '') ?>">
    </div>

    <div class="toolbar-filters" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
      <select name="status" class="admin-select" onchange="this.form.submit()">
        <option value="">-- Tất cả trạng thái --</option>
        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Đang làm việc</option>
        <option value="on_leave" <?= ($filters['status'] ?? '') === 'on_leave' ? 'selected' : '' ?>>Đang nghỉ phép</option>
        <option value="resigned" <?= ($filters['status'] ?? '') === 'resigned' ? 'selected' : '' ?>>Đã thôi việc</option>
      </select>

      <select name="service_id" class="admin-select" onchange="this.form.submit()">
        <option value="">-- Lọc theo chuyên môn --</option>
        <?php foreach ($services as $srv): ?>
          <option value="<?= $srv['id'] ?>" <?= ($filters['service_id'] ?? '') == $srv['id'] ? 'selected' : '' ?>>
            <?= e($srv['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <select name="sort" class="admin-select" onchange="this.form.submit()">
        <option value="id-asc" <?= ($filters['sort'] ?? '') === 'id-asc' ? 'selected' : '' ?>>Thứ tự: ID tăng dần</option>
        <option value="id-desc" <?= ($filters['sort'] ?? '') === 'id-desc' ? 'selected' : '' ?>>Mới nhất trước</option>
        <option value="name-asc" <?= ($filters['sort'] ?? '') === 'name-asc' ? 'selected' : '' ?>>Tên: A &rarr; Z</option>
        <option value="rating-desc" <?= ($filters['sort'] ?? '') === 'rating-desc' ? 'selected' : '' ?>>Đánh giá cao nhất</option>
        <option value="exp-desc" <?= ($filters['sort'] ?? '') === 'exp-desc' ? 'selected' : '' ?>>Kinh nghiệm nhiều nhất</option>
      </select>

      <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['service_id'])): ?>
        <a href="<?= base_url('admin/employees') ?>" class="btn btn-outline btn-sm" title="Đặt lại bộ lọc">✕ Xóa lọc</a>
      <?php endif; ?>
    </div>
  </form>

  <!-- Bảng Nhân viên -->
  <div class="admin-table-container">
    <table class="admin-table">
      <thead>
        <tr>
          <th style="width: 50px;">Ảnh</th>
          <th style="width: 100px;">Mã KTV</th>
          <th>Họ & Tên</th>
          <th>Chức Vụ</th>
          <th>Liên Hệ</th>
          <th style="width: 90px; text-align: center;">Kinh Nghiệm</th>
          <th style="width: 90px; text-align: center;">Dịch Vụ</th>
          <th style="width: 110px; text-align: center;">Đánh Giá</th>
          <th style="width: 120px; text-align: center;">Trạng Thái</th>
          <th style="width: 140px; text-align: center;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($employees)): ?>
          <tr>
            <td colspan="10" style="text-align: center; padding: 48px; color: var(--color-slate, #737A74);">
              <div style="font-size: 36px; margin-bottom: 8px;">👩‍⚕️</div>
              <p style="font-size: 15px; margin: 0;">Không tìm thấy nhân viên nào phù hợp với bộ lọc.</p>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($employees as $emp): ?>
            <tr>
              <td>
                <img src="<?= e(employee_avatar_url($emp['avatar'])) ?>" 
                     alt="<?= e($emp['full_name']) ?>" 
                     style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #E8E5DF;">
              </td>
              <td>
                <span class="code-badge" style="background: #F3F4F6; padding: 3px 6px; border-radius: 4px; font-size: 12px; font-weight: 600; color: #4B5563;">
                  <?= e($emp['employee_code']) ?>
                </span>
              </td>
              <td>
                <a href="<?= base_url('admin/employees/' . $emp['id']) ?>" style="font-weight: 600; color: var(--color-charcoal, #2D312E); text-decoration: none;">
                  <?= e($emp['full_name']) ?>
                </a>
              </td>
              <td>
                <span style="font-size: 13px; color: #4A6B5D; font-weight: 500;">
                  <?= e($emp['title']) ?>
                </span>
              </td>
              <td style="font-size: 12px; line-height: 1.4;">
                <div>📞 <?= e($emp['phone'] ?? 'Chưa cập nhật') ?></div>
                <div style="color: #6B7280;">✉️ <?= e($emp['email']) ?></div>
              </td>
              <td style="text-align: center; font-size: 13px;">
                <strong><?= (int) $emp['experience_years'] ?></strong> năm
              </td>
              <td style="text-align: center;">
                <a href="<?= base_url('admin/employees/' . $emp['id'] . '/services') ?>" class="badge badge-secondary" style="text-decoration: none; background: #EEF2FF; color: #4338CA; border: 1px solid #C7D2FE; padding: 3px 8px; border-radius: 12px; font-size: 12px;" title="Xem và phân công dịch vụ">
                  <?= (int) ($emp['assigned_services_count'] ?? 0) ?> dịch vụ
                </a>
              </td>
              <td style="text-align: center; font-size: 13px;">
                <span style="color: #D97706; font-weight: 600;">★ <?= number_format((float) $emp['rating'], 1) ?></span>
                <span style="font-size: 11px; color: #9CA3AF;">(<?= (int) $emp['review_count'] ?>)</span>
              </td>
              <td style="text-align: center;">
                <?= employee_status_badge($emp['status']) ?>
              </td>
              <td style="text-align: center;">
                <div style="display: inline-flex; gap: 4px; align-items: center;">
                  <!-- Xem chi tiết -->
                  <a href="<?= base_url('admin/employees/' . $emp['id']) ?>" class="btn-icon" title="Xem hồ sơ chi tiết" style="padding: 5px; border-radius: 4px; text-decoration: none; color: #4A6B5D;">
                    👁️
                  </a>

                  <!-- Chỉnh sửa -->
                  <a href="<?= base_url('admin/employees/' . $emp['id'] . '/edit') ?>" class="btn-icon" title="Chỉnh sửa thông tin" style="padding: 5px; border-radius: 4px; text-decoration: none; color: #2563EB;">
                    ✏️
                  </a>

                  <!-- Bật/Tắt trạng thái làm việc -->
                  <?php if ($emp['status'] !== 'resigned'): ?>
                    <form method="POST" action="<?= base_url('admin/employees/' . $emp['id'] . '/toggle-status') ?>" style="display: inline;" onsubmit="return confirm('Quý khách có chắc chắn muốn đổi trạng thái của nhân viên [<?= e($emp['full_name']) ?>]?');">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn-icon" title="Bật/Tắt trạng thái làm việc / nghỉ phép" style="border: none; background: transparent; cursor: pointer; padding: 5px;">
                        <?= $emp['status'] === 'active' ? '⏸️' : '▶️' ?>
                      </button>
                    </form>
                  <?php endif; ?>

                  <!-- Xóa nhân viên -->
                  <form method="POST" action="<?= base_url('admin/employees/' . $emp['id'] . '/delete') ?>" style="display: inline;" onsubmit="return confirm('Quý khách có chắc chắn muốn xóa nhân viên [<?= e($emp['full_name']) ?>]? Nếu nhân viên đã có lịch sử cuộc hẹn, hệ thống sẽ tự động chuyển sang trạng thái Đã thôi việc để bảo toàn dữ liệu.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-icon" title="Xóa nhân viên (Safe-Delete)" style="border: none; background: transparent; cursor: pointer; padding: 5px; color: #DC2626;">
                      🗑️
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Phân trang -->
  <?php if ($totalPages > 1): ?>
    <div class="table-pagination" style="padding: 16px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #E8E5DF;">
      <span style="font-size: 13px; color: #6B7280;">
        Hiển thị trang <?= $page ?> / <?= $totalPages ?> (Tổng cộng <?= $total ?> nhân viên)
      </span>
      <div style="display: flex; gap: 6px;">
        <?php if ($page > 1): ?>
          <a href="<?= base_url('admin/employees?' . http_build_query(array_merge($filters, ['page' => $page - 1]))) ?>" class="page-btn">&larr; Trước</a>
        <?php endif; ?>
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="<?= base_url('admin/employees?' . http_build_query(array_merge($filters, ['page' => $p]))) ?>" class="page-btn <?= $p === $page ? 'active' : '' ?>">
            <?= $p ?>
          </a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
          <a href="<?= base_url('admin/employees?' . http_build_query(array_merge($filters, ['page' => $page + 1]))) ?>" class="page-btn">Sau &rarr;</a>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
