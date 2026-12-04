<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px;">Quản Lý Danh Mục Sản Phẩm</h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Phân loại các dòng mỹ phẩm, tinh dầu hữu cơ và liệu pháp mùi hương <?= e(config('app.name', 'TranLoc SPA')) ?>.
    </p>
  </div>
  <div class="page-actions">
    <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary btn-sm">
      <span>➕ Thêm Danh Mục Mới</span>
    </a>
  </div>
</div>

<!-- Flash Messages -->
<?php if ($flashSuccess = flash('success')): ?>
  <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 13.5px;">
    ✅ <?= e($flashSuccess) ?>
  </div>
<?php endif; ?>
<?php if ($flashWarning = flash('warning')): ?>
  <div style="background-color: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #874D00; font-size: 13.5px;">
    ⚠️ <?= e($flashWarning) ?>
  </div>
<?php endif; ?>

<!-- Bảng danh mục sản phẩm -->
<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); overflow: hidden;">
  <div class="admin-table-container">
    <table class="admin-table" style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="background-color: var(--color-bg-secondary); border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
          <th style="padding: 14px 16px; width: 60px;">ID</th>
          <th style="padding: 14px 16px;">Tên Danh Mục</th>
          <th style="padding: 14px 16px;">Slug URL</th>
          <th style="padding: 14px 16px;">Mô Tả</th>
          <th style="padding: 14px 16px; text-align: center;">Sản Phẩm</th>
          <th style="padding: 14px 16px; text-align: center;">Thứ Tự</th>
          <th style="padding: 14px 16px; text-align: center;">Trạng Thái</th>
          <th style="padding: 14px 16px; text-align: right; width: 140px;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($categories)): ?>
          <tr>
            <td colspan="8" style="text-align: center; padding: 48px 16px; color: var(--color-text-muted);">
              Chưa có danh mục sản phẩm nào. Vui lòng bấm <strong>"Thêm Danh Mục Mới"</strong> để khởi tạo.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($categories as $cat): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 14px 16px; color: var(--color-text-muted); font-size: 13px;">
                #<?= e($cat['id']) ?>
              </td>
              <td style="padding: 14px 16px;">
                <strong style="color: var(--color-primary-dark); font-size: 14.5px;"><?= e($cat['name']) ?></strong>
              </td>
              <td style="padding: 14px 16px; font-family: monospace; font-size: 12.5px; color: var(--color-text-muted);">
                <?= e($cat['slug']) ?>
              </td>
              <td style="padding: 14px 16px; font-size: 13px; color: var(--color-text-muted); max-width: 280px; line-height: 1.4;">
                <?= !empty($cat['description']) ? e($cat['description']) : '<em>(Chưa có mô tả)</em>' ?>
              </td>
              <td style="padding: 14px 16px; text-align: center;">
                <span class="badge badge-<?= (int)$cat['product_count'] > 0 ? 'confirmed' : 'cancelled' ?>" style="font-weight: 600;">
                  <?= (int) $cat['product_count'] ?> sp
                </span>
              </td>
              <td style="padding: 14px 16px; text-align: center; font-size: 13px;">
                <?= (int) $cat['display_order'] ?>
              </td>
              <td style="padding: 14px 16px; text-align: center;">
                <span class="admin-badge <?= $cat['status'] === 'active' ? 'badge-confirmed' : 'badge-cancelled' ?>">
                  <?= $cat['status'] === 'active' ? '● Hoạt động' : '○ Tạm ẩn' ?>
                </span>
              </td>
              <td style="padding: 14px 16px; text-align: right;">
                <div style="display: inline-flex; gap: 6px; align-items: center;">
                  <!-- Nút Sửa -->
                  <a href="<?= base_url('admin/categories/edit/' . $cat['id']) ?>" class="btn btn-outline btn-sm" style="padding: 4px 8px;" title="Chỉnh sửa">
                    ✏️
                  </a>

                  <!-- Nút Đổi Trạng Thái (POST) -->
                  <form method="POST" action="<?= base_url('admin/categories/toggle-status/' . $cat['id']) ?>" style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm" style="padding: 4px 8px;" title="Bật/Tắt hiển thị">
                      🔄
                    </button>
                  </form>

                  <!-- Nút Xóa (POST) -->
                  <form method="POST" action="<?= base_url('admin/categories/delete/' . $cat['id']) ?>" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục [<?= e(addslashes($cat['name'])) ?>]? Nếu đang có sản phẩm liên kết, hệ thống sẽ từ chối xóa để bảo vệ dữ liệu.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm" style="padding: 4px 8px; color: #E63946; border-color: #FFCCC7;" title="Xóa danh mục">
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
</div>
