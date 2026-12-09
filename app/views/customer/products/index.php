<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Sản phẩm</span>
    </nav>
    <div style="display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; gap: var(--space-sm);">
      <h1 style="font-size: 2.25rem; margin-bottom: 0;">Mỹ Phẩm & Tinh Dầu Hữu Cơ</h1>
      <span style="color: var(--color-text-muted); font-size: 13.5px;">
        Hiển thị <strong><?= count($products) ?></strong> trên tổng số <strong><?= (int)$totalItems ?></strong> sản phẩm
      </span>
    </div>
  </div>
</div>

<main class="container section">
  <!-- Filter & Search Toolbar -->
  <div class="table-toolbar" style="margin-bottom: var(--space-xl); display: flex; flex-direction: column; gap: var(--space-md);">
    
    <!-- Category Filter Pills -->
    <div class="filter-pills" style="margin-bottom: 0; display: flex; flex-wrap: wrap; gap: 8px;">
      <a href="<?= base_url('products') . '?' . http_build_query(array_merge($_GET, ['category' => '', 'page' => 1])) ?>" 
         class="filter-pill <?= empty($filters['category_slug']) && empty($filters['category_id']) ? 'active' : '' ?>">
        Tất Cả (<?= (int)$totalItems ?>)
      </a>
      <?php foreach ($categories as $cat): ?>
        <?php 
          $isActive = (isset($filters['category_slug']) && $filters['category_slug'] === $cat['slug']) 
                   || (isset($filters['category_id']) && (int)$filters['category_id'] === (int)$cat['id']);
          $catQuery = array_merge($_GET, ['category' => $cat['slug'], 'page' => 1]);
        ?>
        <a href="<?= base_url('products') . '?' . http_build_query($catQuery) ?>" 
           class="filter-pill <?= $isActive ? 'active' : '' ?>">
          <?= e($cat['name']) ?> (<?= (int)$cat['product_count'] ?>)
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Search, Price & Sort Controls Bar -->
    <form method="GET" action="<?= base_url('products') ?>" style="display: flex; align-items: center; justify-content: space-between; gap: var(--space-md); flex-wrap: wrap; background: #FFFFFF; padding: 12px 18px; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle);">
      <?php if (!empty($filters['category_slug'])): ?>
        <input type="hidden" name="category" value="<?= e($filters['category_slug']) ?>">
      <?php endif; ?>

      <!-- Search Input -->
      <div style="position: relative; flex: 2; min-width: 220px;">
        <input 
          type="text" 
          name="search" 
          class="form-input" 
          placeholder="Tìm tên sản phẩm, công dụng hoặc mã SKU..." 
          value="<?= e($filters['search'] ?? '') ?>" 
          style="height: 40px; font-size: 13.5px; padding-left: 36px;"
        >
        <span style="position: absolute; left: 12px; top: 11px; color: var(--color-text-light); pointer-events: none;">
          🔍
        </span>
      </div>

      <!-- Price Range Quick Filter -->
      <div style="display: flex; align-items: center; gap: 6px; flex: 1.5; min-width: 220px;">
        <input 
          type="number" 
          name="min_price" 
          class="form-input" 
          placeholder="Giá từ" 
          value="<?= e($filters['min_price'] ?? '') ?>" 
          min="0" 
          step="50000"
          style="height: 40px; font-size: 13px;"
        >
        <span style="color: var(--color-text-muted);">-</span>
        <input 
          type="number" 
          name="max_price" 
          class="form-input" 
          placeholder="Đến giá" 
          value="<?= e($filters['max_price'] ?? '') ?>" 
          min="0" 
          step="50000"
          style="height: 40px; font-size: 13px;"
        >
      </div>

      <!-- Sort Dropdown -->
      <div style="flex: 1; min-width: 170px;">
        <select name="sort" class="form-select" style="height: 40px; font-size: 13px;" onchange="this.form.submit()">
          <option value="default" <?= ($filters['sort'] ?? '') === 'default' ? 'selected' : '' ?>>Mới nhất</option>
          <option value="price-asc" <?= ($filters['sort'] ?? '') === 'price-asc' ? 'selected' : '' ?>>Giá: Thấp đến cao</option>
          <option value="price-desc" <?= ($filters['sort'] ?? '') === 'price-desc' ? 'selected' : '' ?>>Giá: Cao đến thấp</option>
          <option value="name-asc" <?= ($filters['sort'] ?? '') === 'name-asc' ? 'selected' : '' ?>>Tên A - Z</option>
          <option value="rating" <?= ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>Đánh giá cao nhất</option>
          <option value="featured" <?= ($filters['sort'] ?? '') === 'featured' ? 'selected' : '' ?>>Sản phẩm nổi bật</option>
        </select>
      </div>

      <!-- Action Buttons -->
      <div style="display: flex; gap: 6px;">
        <button type="submit" class="btn btn-primary btn-sm" style="height: 40px; padding: 0 16px;">
          Lọc
        </button>
        <?php if (!empty($filters['search']) || !empty($filters['min_price']) || !empty($filters['max_price']) || (!empty($filters['sort']) && $filters['sort'] !== 'default')): ?>
          <a href="<?= base_url('products') ?>" class="btn btn-outline btn-sm" style="height: 40px; line-height: 38px; padding: 0 12px;" title="Xóa bộ lọc">
            ✖ Đặt lại
          </a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Product Catalog Grid -->
  <?php if (empty($products)): ?>
    <div class="empty-state" style="padding: var(--space-4xl) 0; text-align: center;">
      <div class="empty-state-icon" style="font-size: 3rem; margin-bottom: var(--space-md);">🌿</div>
      <h3 class="empty-state-title" style="font-family: var(--font-serif); font-size: 1.75rem; margin-bottom: var(--space-xs);">
        Không Tìm Thấy Sản Phẩm Phù Hợp
      </h3>
      <p class="empty-state-desc" style="color: var(--color-text-muted); max-width: 480px; margin: 0 auto var(--space-lg);">
        Rất tiếc, hiện tại không có sản phẩm nào khớp với tiêu chí tìm kiếm của bạn. Quý khách vui lòng thử tìm từ khóa khác hoặc xóa bộ lọc để xem toàn bộ danh mục.
      </p>
      <a href="<?= base_url('products') ?>" class="btn btn-secondary">
        Xem Tất Cả Sản Phẩm
      </a>
    </div>
  <?php else: ?>
    <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: var(--space-lg); margin-bottom: var(--space-2xl);">
      <?php foreach ($products as $p): ?>
        <?php $inStock = (int)$p['stock_quantity'] > 0; ?>
        <div class="product-card">
          <!-- Thumbnail & Badges -->
          <div class="product-card-img" style="position: relative;">
            <a href="<?= base_url('products/' . ($p['slug'] ?: $p['id'])) ?>">
              <img 
                src="<?= e(product_image_url($p['thumbnail'])) ?>" 
                alt="<?= e($p['name']) ?>" 
                loading="lazy"
                onerror="this.src='<?= product_image_url(null) ?>';"
              >
            </a>
            <?php if (!empty($p['is_featured'])): ?>
              <span style="position: absolute; top: 10px; left: 10px; background: #C4A470; color: #FFFFFF; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 3px; letter-spacing: 0.05em; text-transform: uppercase;">
                Nổi Bật
              </span>
            <?php endif; ?>
            <?php if (!$inStock): ?>
              <div style="position: absolute; inset: 0; background: rgba(255,255,255,0.7); display: flex; align-items: center; justify-content: center;">
                <span style="background: #2D3748; color: #FFFFFF; font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 4px;">
                  Hết Hàng
                </span>
              </div>
            <?php endif; ?>
          </div>

          <!-- Body -->
          <div class="product-card-body">
            <span class="product-card-category"><?= e($p['category_name']) ?></span>
            <h3 class="product-card-title">
              <a href="<?= base_url('products/' . ($p['slug'] ?: $p['id'])) ?>" style="text-decoration: none; color: inherit;">
                <?= e($p['name']) ?>
              </a>
            </h3>

            <div class="product-card-price">
              <span class="price-current"><?= format_vnd($p['price']) ?></span>
              <?php if (!empty($p['original_price']) && (float)$p['original_price'] > (float)$p['price']): ?>
                <span class="price-original"><?= format_vnd($p['original_price']) ?></span>
              <?php endif; ?>
            </div>

            <!-- Actions -->
            <div style="display: grid; grid-template-columns: 1fr auto; gap: 8px; margin-top: auto; padding-top: var(--space-sm);">
              <a href="<?= base_url('products/' . ($p['slug'] ?: $p['id'])) ?>" class="btn btn-outline btn-sm" style="text-align: center;">
                Chi Tiết
              </a>
              <?php if ($inStock): ?>
                <form method="POST" action="<?= base_url('cart/add') ?>" style="display: inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                  <input type="hidden" name="quantity" value="1">
                  <input type="hidden" name="redirect_to" value="cart">
                  <button type="submit" class="btn btn-primary btn-sm" title="Thêm vào giỏ hàng" aria-label="Thêm vào giỏ hàng" style="padding: 0 12px;">
                    <?= simple_cart_icon(16) ?>
                  </button>
                </form>
              <?php else: ?>
                <button class="btn btn-sm" disabled style="opacity: 0.5; cursor: not-allowed; padding: 0 12px;">
                  Hết
                </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <?php
        $queryParams = $_GET;
        $buildPageUrl = function($pageNum) use ($queryParams) {
            $queryParams['page'] = $pageNum;
            return base_url('products') . '?' . http_build_query($queryParams);
        };
      ?>
      <div class="pagination" style="margin-top: var(--space-xl); display: flex; justify-content: center; gap: 6px; align-items: center;">
        <?php if ($currentPage > 1): ?>
          <a href="<?= e($buildPageUrl($currentPage - 1)) ?>" class="page-item" aria-label="Trang trước">&lsaquo;</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <?php if ($i === $currentPage): ?>
            <span class="page-item active"><?= $i ?></span>
          <?php elseif ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
            <a href="<?= e($buildPageUrl($i)) ?>" class="page-item"><?= $i ?></a>
          <?php elseif (abs($i - $currentPage) == 3): ?>
            <span style="padding: 0 4px; color: var(--color-text-muted);">...</span>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
          <a href="<?= e($buildPageUrl($currentPage + 1)) ?>" class="page-item" aria-label="Trang sau">&rsaquo;</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</main>
