<div class="page-header">
  <div class="page-header-text">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
      <a href="<?= base_url('admin/employees/' . $employee['id']) ?>" style="color: #6B7280; text-decoration: none; font-size: 13px;">&larr; Quay lại hồ sơ nhân viên</a>
    </div>
    <h1 class="page-title">Phân Công Dịch Vụ: <?= e($employee['full_name']) ?></h1>
    <p class="page-subtitle">Chọn các dịch vụ Spa mà KTV này có đủ chứng chỉ và kỹ năng thực hiện để khách hàng có thể chọn khi đặt lịch.</p>
  </div>
  <div class="page-actions">
    <a href="<?= base_url('admin/employees/' . $employee['id']) ?>" class="btn btn-outline btn-sm">Xem Hồ Sơ</a>
  </div>
</div>

<form method="POST" action="<?= base_url('admin/employees/' . $employee['id'] . '/services/update') ?>" class="admin-card" style="max-width: 900px; margin: 0 auto; padding: 28px;">
  <?= csrf_field() ?>

  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #E8E5DF;">
    <div>
      <span style="font-size: 13px; color: #6B7280;">Kỹ thuật viên:</span>
      <strong style="color: var(--color-primary-dark); font-size: 16px; margin-left: 6px;"><?= e($employee['full_name']) ?></strong>
      <span class="code-badge" style="margin-left: 8px;"><?= e($employee['employee_code']) ?></span>
    </div>
    <div style="display: flex; gap: 8px;">
      <button type="button" class="btn btn-outline btn-sm" onclick="toggleAllServices(true)">Chọn Tất Cả</button>
      <button type="button" class="btn btn-outline btn-sm" onclick="toggleAllServices(false)">Bỏ Chọn Tất Cả</button>
    </div>
  </div>

  <div style="display: flex; flex-direction: column; gap: 24px;">
    <?php foreach ($categories as $cat): ?>
      <?php 
        // Lọc các dịch vụ thuộc danh mục này
        $catServices = array_filter($allServices, fn($s) => (int)$s['category_id'] === (int)$cat['id']);
        if (empty($catServices)) continue;
      ?>
      <div style="background: #FAF9F6; border: 1px solid #E8E5DF; border-radius: 8px; padding: 16px;">
        <h4 style="font-family: var(--font-serif); font-size: 1.1rem; margin: 0 0 12px 0; color: var(--color-primary-dark); display: flex; align-items: center; gap: 8px;">
          <span>📁 <?= e($cat['name']) ?></span>
          <span style="font-size: 12px; font-weight: normal; color: #6B7280;">(<?= count($catServices) ?> dịch vụ)</span>
        </h4>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px;">
          <?php foreach ($catServices as $srv): ?>
            <label style="display: flex; align-items: flex-start; gap: 10px; font-size: 13px; cursor: pointer; padding: 10px; background: #FFFFFF; border: 1px solid #E8E5DF; border-radius: 6px; transition: border-color 0.2s;">
              <input type="checkbox" name="service_ids[]" value="<?= $srv['id'] ?>" class="srv-checkbox" style="margin-top: 3px;" <?= in_array($srv['id'], $assignedServiceIds) ? 'checked' : '' ?>>
              <div style="flex: 1;">
                <strong style="color: var(--color-charcoal, #2D312E); display: block; font-size: 13.5px; margin-bottom: 2px;">
                  <?= e($srv['name']) ?>
                </strong>
                <div style="font-size: 11.5px; color: #6B7280;">
                  <span>⏱️ <?= format_duration($srv['duration_minutes']) ?></span> &bull; 
                  <span style="color: #4A6B5D; font-weight: 600;"><?= format_vnd($srv['price']) ?></span>
                </div>
              </div>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; border-top: 1px solid #E8E5DF; padding-top: 20px;">
    <a href="<?= base_url('admin/employees/' . $employee['id']) ?>" class="btn btn-outline">Hủy Bỏ</a>
    <button type="submit" class="btn btn-primary">Lưu Phân Công Dịch Vụ</button>
  </div>
</form>

<script>
function toggleAllServices(check) {
  document.querySelectorAll('.srv-checkbox').forEach(cb => cb.checked = check);
}
</script>
