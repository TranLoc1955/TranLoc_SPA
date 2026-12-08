<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px; font-family: var(--font-heading); color: var(--color-primary-dark);">
      Quản Lý Dịch Vụ Spa
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Danh mục các liệu trình massage, chăm sóc da mặt, thải độc và gói thư giãn <?= e(config('app.name', 'TranLoc SPA')) ?>.
    </p>
  </div>
  <div class="page-actions" style="display: flex; gap: var(--space-sm);">
    <a href="<?= base_url('admin/service-categories') ?>" class="btn btn-outline btn-sm">
      🗂️ Quản Lý Danh Mục
    </a>
    <a href="<?= base_url('admin/services/create') ?>" class="btn btn-primary btn-sm">
      <span>➕ Thêm Dịch Vụ Mới</span>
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

<!-- BỘ LỌC TÌM KIẾM DỊCH VỤ -->
<div class="card" style="margin-bottom: var(--space-xl); padding: var(--space-lg); background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
  <form action="<?= base_url('admin/services') ?>" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-md); align-items: flex-end;">
    
    <!-- Tìm kiếm -->
    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Tìm kiếm từ khóa</label>
      <input 
        type="text" 
        name="search" 
        class="form-control" 
        placeholder="Tên dịch vụ, mã SRV-..." 
        value="<?= e($filters['search'] ?? '') ?>"
      >
    </div>

    <!-- Danh mục -->
    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Danh mục dịch vụ</label>
      <select name="category_id" class="form-control">
        <option value="">-- Tất cả danh mục --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= ((string)($filters['category_id'] ?? '') === (string)$cat['id']) ? 'selected' : '' ?>>
            <?= e($cat['name']) ?> (<?= (int)$cat['service_count'] ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Trạng thái -->
    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Trạng thái</label>
      <select name="status" class="form-control">
        <option value="">-- Tất cả trạng thái --</option>
        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
        <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Tạm ngưng phục vụ</option>
      </select>
    </div>

    <!-- Sắp xếp -->
    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">Sắp xếp theo</label>
      <select name="sort" class="form-control">
        <option value="id-desc" <?= ($filters['sort'] ?? '') === 'id-desc' ? 'selected' : '' ?>>Mới nhất</option>
        <option value="price-asc" <?= ($filters['sort'] ?? '') === 'price-asc' ? 'selected' : '' ?>>Giá tăng dần</option>
        <option value="price-desc" <?= ($filters['sort'] ?? '') === 'price-desc' ? 'selected' : '' ?>>Giá giảm dần</option>
        <option value="duration-asc" <?= ($filters['sort'] ?? '') === 'duration-asc' ? 'selected' : '' ?>>Thời lượng ngắn nhất</option>
        <option value="duration-desc" <?= ($filters['sort'] ?? '') === 'duration-desc' ? 'selected' : '' ?>>Thời lượng dài nhất</option>
        <option value="name-asc" <?= ($filters['sort'] ?? '') === 'name-asc' ? 'selected' : '' ?>>Tên A - Z</option>
        <option value="rating" <?= ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>Đánh giá sao cao nhất</option>
        <option value="popular" <?= ($filters['sort'] ?? '') === 'popular' ? 'selected' : '' ?>>Lượt đặt nhiều nhất</option>
      </select>
    </div>

    <!-- Nút hành động -->
    <div style="display: flex; gap: var(--space-xs);">
      <button type="submit" class="btn btn-primary btn-sm" style="flex: 1;">
        Lọc
      </button>
      <a href="<?= base_url('admin/services') ?>" class="btn btn-outline btn-sm" title="Đặt lại bộ lọc">
        Đặt lại
      </a>
    </div>

  </form>
</div>

<!-- BẢNG DANH SÁCH DỊCH VỤ -->
<div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm);">
  <div style="overflow-x: auto;">
    <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
      <thead>
        <tr style="background: #FAF9F6; border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
          <th style="padding: 9px 8px;">Mã</th>
          <th style="padding: 9px 8px;">Hình Ảnh</th>
          <th style="padding: 9px 8px; min-width: 155px;">Tên Dịch Vụ</th>
          <th style="padding: 9px 8px;">Danh Mục</th>
          <th style="padding: 9px 8px; text-align: center;">Thời Lượng</th>
          <th style="padding: 9px 8px; text-align: right;">Giá Liệu Trình</th>
          <th style="padding: 9px 8px; text-align: center;">Đánh Giá</th>
          <th style="padding: 9px 8px; text-align: center;">Trạng Thái</th>
          <th style="padding: 9px 8px; text-align: right;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($services)): ?>
          <?php foreach ($services as $srv): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              
              <!-- Mã dịch vụ -->
              <td style="padding: 12px 16px; font-family: monospace; font-size: 12.5px; color: var(--color-text-muted);">
                <?= e($srv['service_code']) ?>
              </td>

              <!-- Thumbnail -->
              <td style="padding: 12px 16px;">
                <img 
                  src="<?= e(service_image_url($srv['thumbnail'])) ?>" 
                  alt="<?= e($srv['name']) ?>" 
                  style="width: 52px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid var(--color-border-subtle); display: block;"
                >
              </td>

              <!-- Tên dịch vụ -->
              <td style="padding: 12px 16px;">
                <div style="display: flex; align-items: center; gap: 6px;">
                  <a href="<?= base_url('admin/services/detail/' . $srv['id']) ?>" style="font-weight: 600; color: var(--color-primary-dark); text-decoration: none;">
                    <?= e($srv['name']) ?>
                  </a>
                  <?php if (!empty($srv['is_featured'])): ?>
                    <span style="font-size: 11px; background: #FFF7E6; color: #D48806; border: 1px solid #FFE58F; padding: 1px 5px; border-radius: 4px;" title="Dịch vụ nổi bật">⭐ Nổi bật</span>
                  <?php endif; ?>
                </div>
                <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 2px;">
                  Slug: <code style="font-size: 11px;"><?= e($srv['slug']) ?></code>
                </div>
              </td>

              <!-- Danh mục -->
              <td style="padding: 12px 16px; font-size: 13px;">
                <span style="background: #F4EBE1; color: var(--color-primary-dark); padding: 3px 8px; border-radius: 4px; font-weight: 500;">
                  <?= e($srv['category_name']) ?>
                </span>
              </td>

              <!-- Thời lượng -->
              <td style="padding: 10px 10px; text-align: center; font-weight: 500; white-space: nowrap;">
                ⏱️ <?= format_duration((int)$srv['duration_minutes']) ?>
              </td>

              <!-- Giá dịch vụ -->
              <td style="padding: 10px 10px; text-align: right; font-weight: 700; color: #CF1322; font-family: var(--font-heading); font-size: 13px; white-space: nowrap;">
                <?= format_vnd($srv['price']) ?>
              </td>

              <!-- Đánh giá & Lượt đặt -->
              <td style="padding: 10px 10px; text-align: center; font-size: 12px; white-space: nowrap;">
                <div>⭐ <strong><?= number_format((float)$srv['rating'], 1) ?></strong> <span style="color: #888;">(<?= (int)$srv['review_count'] ?>)</span></div>
                <div style="color: var(--color-text-muted); font-size: 11px;"><?= (int)$srv['bookings_count'] ?> lượt đặt</div>
              </td>

              <!-- Trạng thái -->
              <td style="padding: 12px 16px; text-align: center;">
                <?php if ($srv['status'] === 'active'): ?>
                  <span class="badge badge-confirmed" style="background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F;">Hoạt động</span>
                <?php else: ?>
                  <span class="badge badge-pending" style="background:#F5F5F5; color:#8C8C8C; border:1px solid #D9D9D9;">Tạm ngưng</span>
                <?php endif; ?>
              </td>

              <!-- Thao tác -->
              <td style="padding: 12px 16px; text-align: right;">
                <div style="display: flex; gap: 4px; justify-content: flex-end;">
                  
                  <!-- Nút Chi tiết -->
                  <a href="<?= base_url('admin/services/detail/' . $srv['id']) ?>" class="btn btn-outline btn-sm" title="Xem chi tiết">
                    Xem
                  </a>

                  <!-- Nút Sửa -->
                  <a href="<?= base_url('admin/services/edit/' . $srv['id']) ?>" class="btn btn-outline btn-sm" title="Chỉnh sửa">
                    Sửa
                  </a>

                  <!-- Nút Bật/Tắt -->
                  <form action="<?= base_url('admin/services/toggle-status/' . $srv['id']) ?>" method="POST" style="display: inline;">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" class="btn btn-sm btn-outline" title="<?= $srv['status'] === 'active' ? 'Tạm ngưng phục vụ' : 'Kích hoạt dịch vụ' ?>">
                      <?= $srv['status'] === 'active' ? 'Ẩn' : 'Hiện' ?>
                    </button>
                  </form>

                  <!-- Nút Xóa -->
                  <form action="<?= base_url('admin/services/delete/' . $srv['id']) ?>" method="POST" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa dịch vụ [<?= e(addslashes($srv['name'])) ?>]? Nếu dịch vụ đã có lịch sử đặt hẹn, hệ thống sẽ tự động chuyển sang tạm ngưng để bảo toàn dữ liệu.');">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" class="btn btn-sm btn-outline" style="color: #CF1322; border-color: #FFA39E;" title="Xóa dịch vụ">
                      Xóa
                    </button>
                  </form>

                </div>
              </td>

            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" style="padding: 40px; text-align: center; color: var(--color-text-muted);">
              Không tìm thấy dịch vụ Spa nào phù hợp với bộ lọc hiện tại.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- PHÂN TRANG -->
  <?php if ($totalPages > 1): ?>
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; border-top: 1px solid var(--color-border-subtle); flex-wrap: wrap; gap: var(--space-sm);">
      <div style="font-size: 13px; color: var(--color-text-muted);">
        Hiển thị trang <?= $page ?> / <?= $totalPages ?> (Tổng cộng <?= $total ?> dịch vụ)
      </div>

      <div style="display: flex; gap: 4px;">
        <?php
          $queryParams = $_GET;
          for ($p = 1; $p <= $totalPages; $p++):
            $queryParams['page'] = $p;
            $pageUrl = base_url('admin/services') . '?' . http_build_query($queryParams);
        ?>
          <a href="<?= $pageUrl ?>" class="btn btn-sm <?= $p === $page ? 'btn-primary' : 'btn-outline' ?>" style="min-width: 32px; text-align: center;">
            <?= $p ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
