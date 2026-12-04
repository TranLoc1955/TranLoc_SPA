<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px;">Quản Lý Sản Phẩm & Kho Hàng</h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Theo dõi danh mục mỹ phẩm, liệu pháp tinh dầu, số lượng tồn kho và doanh số bán lẻ <?= e(config('app.name', 'TranLoc SPA')) ?>.
    </p>
  </div>
  <div class="page-actions" style="display: flex; gap: 8px;">
    <a href="<?= base_url('admin/categories') ?>" class="btn btn-outline btn-sm">
      <span>📁 Quản Lý Danh Mục</span>
    </a>
    <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary btn-sm">
      <span>➕ Thêm Sản Phẩm Mới</span>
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

<!-- Filter & Search Toolbar -->
<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-md) var(--space-lg); margin-bottom: var(--space-lg);">
  <form method="GET" action="<?= base_url('admin/products') ?>" style="display: flex; flex-wrap: wrap; gap: var(--space-md); align-items: flex-end;">
    <div style="flex: 2; min-width: 220px;">
      <label for="filter-search" style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: var(--color-text-muted); margin-bottom: 4px;">
        Tìm kiếm tên hoặc mã SKU
      </label>
      <input 
        type="text" 
        id="filter-search" 
        name="search" 
        class="form-input" 
        style="height: 40px;" 
        placeholder="Nhập tên sản phẩm, mã SKU..." 
        value="<?= e($filters['search'] ?? '') ?>"
      >
    </div>

    <div style="flex: 1.5; min-width: 180px;">
      <label for="filter-category" style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: var(--color-text-muted); margin-bottom: 4px;">
        Danh mục
      </label>
      <select id="filter-category" name="category_id" class="form-select" style="height: 40px;">
        <option value="">-- Tất cả danh mục --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= (isset($filters['category_id']) && (string)$filters['category_id'] === (string)$cat['id']) ? 'selected' : '' ?>>
            <?= e($cat['name']) ?> (<?= (int)$cat['product_count'] ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="flex: 1; min-width: 140px;">
      <label for="filter-status" style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: var(--color-text-muted); margin-bottom: 4px;">
        Trạng thái
      </label>
      <select id="filter-status" name="status" class="form-select" style="height: 40px;">
        <option value="">-- Tất cả --</option>
        <option value="active" <?= (isset($filters['status']) && $filters['status'] === 'active') ? 'selected' : '' ?>>● Đang bán</option>
        <option value="inactive" <?= (isset($filters['status']) && $filters['status'] === 'inactive') ? 'selected' : '' ?>>○ Tạm dừng</option>
      </select>
    </div>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary btn-sm" style="height: 40px; padding: 0 16px;">
        🔍 Lọc
      </button>
      <?php if (!empty($filters['search']) || !empty($filters['category_id']) || !empty($filters['status'])): ?>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-outline btn-sm" style="height: 40px; line-height: 38px; padding: 0 12px;" title="Xóa bộ lọc">
          ✖ Đặt lại
        </a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- Products Table -->
<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); overflow: hidden;">
  <div class="admin-table-container">
    <table class="admin-table" style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="background-color: var(--color-bg-secondary); border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
          <th style="padding: 14px 16px; width: 64px; text-align: center;">Hình</th>
          <th style="padding: 14px 16px; width: 110px;">Mã SKU</th>
          <th style="padding: 14px 16px;">Tên Sản Phẩm</th>
          <th style="padding: 14px 16px;">Danh Mục</th>
          <th style="padding: 14px 16px; text-align: right;">Giá Bán</th>
          <th style="padding: 14px 16px; text-align: center;">Tồn Kho</th>
          <th style="padding: 14px 16px; text-align: center;">Trạng Thái</th>
          <th style="padding: 14px 16px; text-align: right; width: 140px;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
          <tr>
            <td colspan="8" style="text-align: center; padding: 48px 16px; color: var(--color-text-muted);">
              Không tìm thấy sản phẩm nào phù hợp với điều kiện tìm kiếm.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($products as $p): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <!-- Ảnh thumbnail -->
              <td style="padding: 10px 16px; text-align: center;">
                <img 
                  src="<?= e(product_image_url($p['thumbnail'])) ?>" 
                  alt="<?= e($p['name']) ?>" 
                  style="width: 44px; height: 44px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle); background: #FAF9F6;"
                  onerror="this.src='<?= product_image_url(null) ?>';"
                >
              </td>

              <!-- Mã SKU -->
              <td style="padding: 14px 16px; font-family: monospace; font-size: 13px; font-weight: 600; color: var(--color-text-muted);">
                <?= e($p['sku']) ?>
              </td>

              <!-- Tên sản phẩm & nhãn nổi bật -->
              <td style="padding: 14px 16px;">
                <div style="font-weight: 600; color: var(--color-primary-dark); font-size: 14.5px; line-height: 1.3;">
                  <?= e($p['name']) ?>
                </div>
                <?php if (!empty($p['is_featured'])): ?>
                  <span style="display: inline-block; background: #FFF7E6; color: #D46B08; border: 1px solid #FFD591; font-size: 10.5px; font-weight: 600; padding: 1px 6px; border-radius: 3px; margin-top: 4px;">
                    ⭐ Nổi bật
                  </span>
                <?php endif; ?>
              </td>

              <!-- Danh mục -->
              <td style="padding: 14px 16px; font-size: 13px; color: var(--color-text-muted);">
                <?= e($p['category_name'] ?? '—') ?>
              </td>

              <!-- Giá bán & Giá gốc -->
              <td style="padding: 14px 16px; text-align: right; white-space: nowrap;">
                <strong style="color: var(--color-primary-dark); font-size: 14.5px;">
                  <?= format_vnd($p['price']) ?>
                </strong>
                <?php if (!empty($p['original_price']) && (float)$p['original_price'] > (float)$p['price']): ?>
                  <div style="font-size: 11.5px; color: var(--color-text-muted); text-decoration: line-through;">
                    <?= format_vnd($p['original_price']) ?>
                  </div>
                <?php endif; ?>
              </td>

              <!-- Tồn kho & Cảnh báo sắp hết hàng -->
              <td style="padding: 14px 16px; text-align: center;">
                <?php $stock = (int)$p['stock_quantity']; ?>
                <?php if ($stock <= 0): ?>
                  <span style="display: inline-block; background-color: #FFF1F0; border: 1px solid #FFA39E; color: #CF1322; padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                    ⚠️ Hết hàng (0)
                  </span>
                <?php elseif ($stock <= 5): ?>
                  <span style="display: inline-block; background-color: #FFFBE6; border: 1px solid #FFE58F; color: #D46B08; padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;" title="Sắp hết hàng!">
                    ⚡ Còn <?= $stock ?> sp
                  </span>
                <?php else: ?>
                  <span style="display: inline-block; background-color: #F6FFED; border: 1px solid #B7EB8F; color: #389E0D; padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                    <?= $stock ?> sp
                  </span>
                <?php endif; ?>
              </td>

              <!-- Trạng thái -->
              <td style="padding: 14px 16px; text-align: center;">
                <span class="admin-badge <?= $p['status'] === 'active' ? 'badge-confirmed' : 'badge-cancelled' ?>">
                  <?= $p['status'] === 'active' ? '● Đang bán' : '○ Tạm dừng' ?>
                </span>
              </td>

              <!-- Thao tác -->
              <td style="padding: 14px 16px; text-align: right;">
                <div style="display: inline-flex; gap: 6px; align-items: center;">
                  <!-- Nút Sửa -->
                  <a href="<?= base_url('admin/products/edit/' . $p['id']) ?>" class="btn btn-outline btn-sm" style="padding: 4px 8px;" title="Chỉnh sửa thông tin">
                    ✏️
                  </a>

                  <!-- Nút Đổi Trạng Thái (POST) -->
                  <form method="POST" action="<?= base_url('admin/products/toggle-status/' . $p['id']) ?>" style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm" style="padding: 4px 8px;" title="Bật/Tắt hiển thị kinh doanh">
                      🔄
                    </button>
                  </form>

                  <!-- Nút Xóa (POST) -->
                  <form method="POST" action="<?= base_url('admin/products/delete/' . $p['id']) ?>" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm [<?= e(addslashes($p['name'])) ?>]? Nếu sản phẩm đã từng phát sinh đơn hàng, hệ thống sẽ tự động chuyển sang Tạm Dừng Kinh Doanh để bảo toàn dữ liệu kế toán.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm" style="padding: 4px 8px; color: #E63946; border-color: #FFCCC7;" title="Xóa hoặc Ngừng kinh doanh">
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

  <!-- Phân trang (Pagination) -->
  <?php if ($totalPages > 1): ?>
    <div style="padding: 16px 20px; border-top: 1px solid var(--color-border-subtle); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-md); font-size: 13.5px; background: #FCFCFC;">
      <div style="color: var(--color-text-muted);">
        Hiển thị <strong><?= count($products) ?></strong> trên tổng số <strong><?= (int)$totalItems ?></strong> sản phẩm
      </div>
      <div style="display: flex; gap: 4px; align-items: center;">
        <?php
          $queryParams = $_GET;
          $buildPageUrl = function($pageNum) use ($queryParams) {
              $queryParams['page'] = $pageNum;
              return base_url('admin/products') . '?' . http_build_query($queryParams);
          };
        ?>

        <?php if ($currentPage > 1): ?>
          <a href="<?= e($buildPageUrl($currentPage - 1)) ?>" class="btn btn-outline btn-sm" style="padding: 4px 10px;">
            « Trước
          </a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <?php if ($i === $currentPage): ?>
            <span class="btn btn-primary btn-sm" style="padding: 4px 10px; min-width: 32px; text-align: center; pointer-events: none;">
              <?= $i ?>
            </span>
          <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
            <a href="<?= e($buildPageUrl($i)) ?>" class="btn btn-outline btn-sm" style="padding: 4px 10px; min-width: 32px; text-align: center;">
              <?= $i ?>
            </a>
          <?php elseif (abs($i - $currentPage) == 3): ?>
            <span style="padding: 0 4px; color: var(--color-text-muted);">...</span>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
          <a href="<?= e($buildPageUrl($currentPage + 1)) ?>" class="btn btn-outline btn-sm" style="padding: 4px 10px;">
            Sau »
          </a>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
