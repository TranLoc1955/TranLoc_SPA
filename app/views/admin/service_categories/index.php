<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px; font-family: var(--font-heading); color: var(--color-primary-dark);">
      Quản Lý Danh Mục Dịch Vụ Spa
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Phân loại các gói trị liệu đả thông kinh lạc, chăm sóc da mặt, thải độc và nghỉ dưỡng <?= e(config('app.name', 'TranLoc SPA')) ?>.
    </p>
  </div>
  <div class="page-actions" style="display: flex; gap: var(--space-sm);">
    <a href="<?= base_url('admin/services') ?>" class="btn btn-outline btn-sm">
      💆‍♀️ Xem Dịch Vụ Spa
    </a>
    <a href="<?= base_url('admin/service-categories/create') ?>" class="btn btn-primary btn-sm">
      <span>➕ Thêm Danh Mục Mới</span>
    </a>
  </div>
</div>

<!-- Flash Messages -->
<?php if ($success = flash_get('success') ?? flash('success')): ?>
  <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 13.5px; display: flex; align-items: center; gap: 8px;">
    <span>✅</span> <span><?= e($success) ?></span>
  </div>
<?php endif; ?>

<?php if ($error = flash_get('error') ?? flash('error')): ?>
  <div style="background-color: #FFF1F0; border: 1px solid #FFA39E; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 13.5px; display: flex; align-items: center; gap: 8px;">
    <span>❌</span> <span><?= e($error) ?></span>
  </div>
<?php endif; ?>

<?php if ($warning = flash_get('warning') ?? flash('warning')): ?>
  <div style="background-color: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #874D00; font-size: 13.5px; display: flex; align-items: center; gap: 8px;">
    <span>⚠️</span> <span><?= e($warning) ?></span>
  </div>
<?php endif; ?>

<!-- Ô TÌM KIẾM DANH MỤC -->
<div class="card" style="margin-bottom: var(--space-lg); padding: var(--space-md) var(--space-lg); background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
  <form action="<?= base_url('admin/service-categories') ?>" method="GET" style="display: flex; gap: var(--space-sm); align-items: center; max-width: 500px;">
    <input 
      type="text" 
      name="search" 
      class="form-control" 
      placeholder="Tìm kiếm danh mục theo tên..." 
      value="<?= e($search ?? '') ?>"
      style="flex: 1;"
    >
    <button type="submit" class="btn btn-primary btn-sm">Tìm kiếm</button>
    <?php if (!empty($search)): ?>
      <a href="<?= base_url('admin/service-categories') ?>" class="btn btn-outline btn-sm">Bỏ lọc</a>
    <?php endif; ?>
  </form>
</div>

<!-- BẢNG DANH MỤC DỊCH VỤ -->
<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); overflow: hidden; box-shadow: var(--shadow-sm);">
  <div style="overflow-x: auto;">
    <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
      <thead>
        <tr style="background-color: #FAF9F6; border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
          <th style="padding: 9px 8px;">ID</th>
          <th style="padding: 9px 8px;">Hình Ảnh</th>
          <th style="padding: 9px 8px;">Tên Danh Mục</th>
          <th style="padding: 9px 8px;">Slug URL</th>
          <th style="padding: 9px 8px; min-width: 165px;">Mô Tả</th>
          <th style="padding: 9px 8px; text-align: center;">Số Dịch Vụ</th>
          <th style="padding: 9px 8px; text-align: center;">Thứ Tự</th>
          <th style="padding: 9px 8px; text-align: center;">Trạng Thái</th>
          <th style="padding: 9px 8px; text-align: right;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($categories)): ?>
          <tr>
            <td colspan="9" style="text-align: center; padding: 48px 16px; color: var(--color-text-muted);">
              Chưa có danh mục dịch vụ nào. Vui lòng bấm <strong>"Thêm Danh Mục Mới"</strong> để khởi tạo.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($categories as $cat): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              
              <!-- ID -->
              <td style="padding: 14px 16px; color: var(--color-text-muted); font-size: 13px;">
                #<?= e($cat['id']) ?>
              </td>

              <!-- Hình Ảnh -->
              <td style="padding: 14px 16px;">
                <?php if (!empty($cat['image'])): ?>
                  <img src="<?= e(service_image_url($cat['image'])) ?>" alt="<?= e($cat['name']) ?>" style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid var(--color-border-subtle); display: block;">
                <?php else: ?>
                  <div style="width: 48px; height: 48px; border-radius: 6px; background: #FAF7F2; border: 1px dashed var(--color-border-subtle); display: grid; place-content: center; font-size: 16px;">
                    🗂️
                  </div>
                <?php endif; ?>
              </td>

              <!-- Tên Danh Mục -->
              <td style="padding: 10px 10px; white-space: nowrap;">
                <strong style="color: var(--color-primary-dark); font-size: 13px;">
                  <?= e($cat['name']) ?>
                </strong>
              </td>

              <!-- Slug -->
              <td style="padding: 10px 10px; font-family: monospace; font-size: 11.5px; color: var(--color-text-muted); white-space: nowrap;">
                <?= e($cat['slug']) ?>
              </td>

              <!-- Mô Tả -->
              <td style="padding: 9px 8px; color: var(--color-text-muted); font-size: 12px; min-width: 165px; max-width: 240px;">
                <?= e($cat['description'] ? mb_strimwidth($cat['description'], 0, 75, '...') : '—') ?>
              </td>

              <!-- Số Dịch Vụ -->
              <td style="padding: 14px 16px; text-align: center;">
                <a href="<?= base_url('admin/services?category_id=' . $cat['id']) ?>" class="badge badge-primary" title="Xem các dịch vụ thuộc danh mục này" style="font-size: 12.5px; padding: 4px 8px; border-radius: 12px; background: #FAF7F2; color: var(--color-primary-dark); border: 1px solid var(--color-border-subtle);">
                  <?= (int)$cat['service_count'] ?> dịch vụ
                </a>
              </td>

              <!-- Thứ Tự Hiển Thị -->
              <td style="padding: 14px 16px; text-align: center; color: var(--color-text-muted); font-size: 13px;">
                <?= (int)$cat['display_order'] ?>
              </td>

              <!-- Trạng Thái -->
              <td style="padding: 14px 16px; text-align: center;">
                <?php if ($cat['status'] === 'active'): ?>
                  <span class="badge badge-confirmed" style="background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F;">Đang hoạt động</span>
                <?php else: ?>
                  <span class="badge badge-pending" style="background:#F5F5F5; color:#8C8C8C; border:1px solid #D9D9D9;">Tạm ẩn</span>
                <?php endif; ?>
              </td>

              <!-- Thao Tác -->
              <td style="padding: 14px 16px; text-align: right;">
                <div style="display: flex; gap: 6px; justify-content: flex-end;">
                  
                  <!-- Nút Sửa -->
                  <a href="<?= base_url('admin/service-categories/edit/' . $cat['id']) ?>" class="btn btn-outline btn-sm" title="Chỉnh sửa">
                    Sửa
                  </a>

                  <!-- Nút Bật/Tắt Trạng thái -->
                  <form action="<?= base_url('admin/service-categories/toggle-status/' . $cat['id']) ?>" method="POST" style="display: inline;">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" class="btn btn-sm btn-outline" title="<?= $cat['status'] === 'active' ? 'Ẩn danh mục' : 'Kích hoạt danh mục' ?>">
                      <?= $cat['status'] === 'active' ? 'Ẩn' : 'Hiện' ?>
                    </button>
                  </form>

                  <!-- Nút Xóa -->
                  <form action="<?= base_url('admin/service-categories/delete/' . $cat['id']) ?>" method="POST" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục [<?= e(addslashes($cat['name'])) ?>]?');">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" class="btn btn-sm btn-outline" style="color: #CF1322; border-color: #FFA39E;" title="Xóa danh mục">
                      Xóa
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
</div>
