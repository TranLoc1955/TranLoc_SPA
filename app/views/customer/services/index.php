<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary, #F4F6F3); padding: var(--space-md, 16px) 0;">
  <div class="container">
    <nav class="breadcrumb" style="display: flex; gap: 8px; font-size: 13.5px; margin-bottom: 8px;">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active" style="color: var(--color-primary-dark); font-weight: 600;">Dịch vụ Spa</span>
    </nav>
    <div style="display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; gap: var(--space-sm);">
      <h1 style="font-family: var(--font-serif); font-size: 2.25rem; margin-bottom: 0; color: var(--color-primary-dark);">
        Dịch Vụ Trị Liệu & Chăm Sóc Sức Khỏe
      </h1>
      <span style="color: var(--color-text-muted); font-size: 13.5px;">
        Hiển thị <strong><?= count($services) ?></strong> trên tổng số <strong><?= (int)$totalItems ?></strong> liệu trình
      </span>
    </div>
  </div>
</div>

<main class="container section" style="padding-top: var(--space-xl, 32px); padding-bottom: var(--space-3xl, 64px);">
  
  <!-- Filter & Search Toolbar -->
  <div style="margin-bottom: var(--space-xl, 32px); display: flex; flex-direction: column; gap: var(--space-md, 16px);">
    
    <!-- Category Filter Pills -->
    <div class="filter-pills" style="margin-bottom: 0; display: flex; flex-wrap: wrap; gap: 8px;">
      <a href="<?= base_url('services') . '?' . http_build_query(array_merge($_GET, ['category_id' => '', 'page' => 1])) ?>" 
         class="filter-pill <?= empty($filters['category_id']) ? 'active' : '' ?>"
         style="padding: 6px 14px; border-radius: 20px; font-size: 13px; text-decoration: none; border: 1px solid <?= empty($filters['category_id']) ? 'var(--color-primary-dark)' : 'var(--color-border-subtle)' ?>; background: <?= empty($filters['category_id']) ? 'var(--color-primary-dark)' : '#FFF' ?>; color: <?= empty($filters['category_id']) ? '#FFF' : 'var(--color-text-main)' ?>;">
        Tất Cả Liệu Trình (<?= (int)$totalItems ?>)
      </a>
      <?php foreach ($categories as $cat): ?>
        <?php 
          $isActive = (isset($filters['category_id']) && (int)$filters['category_id'] === (int)$cat['id']);
          $catQuery = array_merge($_GET, ['category_id' => $cat['id'], 'page' => 1]);
        ?>
        <a href="<?= base_url('services') . '?' . http_build_query($catQuery) ?>" 
           class="filter-pill <?= $isActive ? 'active' : '' ?>"
           style="padding: 6px 14px; border-radius: 20px; font-size: 13px; text-decoration: none; border: 1px solid <?= $isActive ? 'var(--color-primary-dark)' : 'var(--color-border-subtle)' ?>; background: <?= $isActive ? 'var(--color-primary-dark)' : '#FFF' ?>; color: <?= $isActive ? '#FFF' : 'var(--color-text-main)' ?>;">
          <?= e($cat['name']) ?> (<?= (int)$cat['service_count'] ?>)
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Search & Controls Bar -->
    <form method="GET" action="<?= base_url('services') ?>" style="display: flex; align-items: center; justify-content: space-between; gap: var(--space-md, 16px); flex-wrap: wrap; background: #FFFFFF; padding: 12px 18px; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); box-shadow: var(--shadow-1);">
      <?php if (!empty($filters['category_id'])): ?>
        <input type="hidden" name="category_id" value="<?= e($filters['category_id']) ?>">
      <?php endif; ?>

      <!-- Search Input -->
      <div style="position: relative; flex: 2; min-width: 220px;">
        <input 
          type="text" 
          name="search" 
          placeholder="Tìm tên dịch vụ hoặc công dụng trị liệu..." 
          value="<?= e($filters['search'] ?? '') ?>" 
          style="width: 100%; height: 40px; font-size: 13.5px; padding-left: 36px; border: 1px solid var(--color-border-subtle); border-radius: 4px;"
        >
        <span style="position: absolute; left: 12px; top: 11px; color: var(--color-text-muted); pointer-events: none;">
          🔍
        </span>
      </div>

      <!-- Price Filter -->
      <div style="display: flex; align-items: center; gap: 6px; flex: 1.5; min-width: 220px;">
        <input 
          type="number" 
          name="min_price" 
          placeholder="Giá từ" 
          value="<?= e($filters['min_price'] ?? '') ?>" 
          min="0" 
          step="50000"
          style="width: 100%; height: 40px; font-size: 13px; border: 1px solid var(--color-border-subtle); border-radius: 4px; padding: 0 8px;"
        >
        <span style="color: var(--color-text-muted);">-</span>
        <input 
          type="number" 
          name="max_price" 
          placeholder="Đến giá" 
          value="<?= e($filters['max_price'] ?? '') ?>" 
          min="0" 
          step="50000"
          style="width: 100%; height: 40px; font-size: 13px; border: 1px solid var(--color-border-subtle); border-radius: 4px; padding: 0 8px;"
        >
      </div>

      <!-- Sort Dropdown -->
      <div style="flex: 1; min-width: 170px;">
        <select name="sort" style="width: 100%; height: 40px; font-size: 13px; border: 1px solid var(--color-border-subtle); border-radius: 4px; padding: 0 8px;" onchange="this.form.submit()">
          <option value="default" <?= ($filters['sort'] ?? '') === 'default' ? 'selected' : '' ?>>Mặc định</option>
          <option value="rating" <?= ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>Đánh giá cao nhất ⭐</option>
          <option value="popular" <?= ($filters['sort'] ?? '') === 'popular' ? 'selected' : '' ?>>Nhiều lượt đặt nhất 🔥</option>
          <option value="price-asc" <?= ($filters['sort'] ?? '') === 'price-asc' ? 'selected' : '' ?>>Giá tăng dần</option>
          <option value="price-desc" <?= ($filters['sort'] ?? '') === 'price-desc' ? 'selected' : '' ?>>Giá giảm dần</option>
          <option value="duration-asc" <?= ($filters['sort'] ?? '') === 'duration-asc' ? 'selected' : '' ?>>Thời lượng ngắn nhất</option>
          <option value="duration-desc" <?= ($filters['sort'] ?? '') === 'duration-desc' ? 'selected' : '' ?>>Thời lượng dài nhất</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary" style="height: 40px; padding: 0 16px; font-size: 13.5px; border-radius: 4px;">
        Áp Dụng
      </button>
    </form>
  </div>

  <!-- Services Grid -->
  <?php if (empty($services)): ?>
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 48px 24px; text-align: center;">
      <div style="font-size: 3rem; margin-bottom: 12px;">💆‍♀️</div>
      <h3 style="font-family: var(--font-serif); font-size: 1.25rem; margin-bottom: 8px;">Không tìm thấy liệu trình phù hợp</h3>
      <p style="color: var(--color-text-muted); font-size: 14px; max-width: 440px; margin: 0 auto 20px;">
        Hãy thử điều chỉnh lại bộ lọc giá, thời lượng hoặc tìm kiếm bằng từ khóa khác.
      </p>
      <a href="<?= base_url('services') ?>" class="btn btn-primary btn-sm">Xem tất cả dịch vụ</a>
    </div>
  <?php else: ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;">
      <?php foreach ($services as $srv): ?>
        <div class="card service-card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-1); display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s;">
          
          <!-- Image -->
          <div style="position: relative; height: 200px; overflow: hidden; background: #FAF9F6;">
            <a href="<?= base_url('services/' . ($srv['slug'] ?: $srv['id'])) ?>">
              <img 
                src="<?= e(service_image_url($srv['thumbnail'] ?? null)) ?>" 
                alt="<?= e($srv['name']) ?>" 
                style="width: 100%; height: 100%; object-fit: cover;"
                onerror="this.src='https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=600&auto=format&fit=crop&q=80';"
              >
            </a>
            <?php if (!empty($srv['is_featured'])): ?>
              <span style="position: absolute; top: 12px; left: 12px; background: var(--color-accent-gold); color: #FFF; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.05em;">
                Đặc sắc
              </span>
            <?php endif; ?>
            <span style="position: absolute; bottom: 12px; right: 12px; background: rgba(0,0,0,0.65); color: #FFF; font-size: 12px; padding: 2px 8px; border-radius: 4px;">
              ⏱️ <?= (int)$srv['duration_minutes'] ?> phút
            </span>
          </div>

          <!-- Body -->
          <div style="padding: 18px 20px; display: flex; flex-direction: column; flex-grow: 1;">
            <span style="font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-primary); font-weight: 600; margin-bottom: 4px;">
              <?= e($srv['category_name']) ?>
            </span>
            <h3 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0 0 8px; line-height: 1.35;">
              <a href="<?= base_url('services/' . ($srv['slug'] ?: $srv['id'])) ?>" style="color: var(--color-primary-dark); text-decoration: none;">
                <?= e($srv['name']) ?>
              </a>
            </h3>

            <!-- Rating & Reviews -->
            <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 12px; font-size: 13px;">
              <div style="color: #FADB14;">
                <?= str_repeat('★', (int)round($srv['rating'] ?: 5)) ?>
              </div>
              <strong style="color: var(--color-text-main);"><?= number_format($srv['rating'] ?: 5.0, 1) ?></strong>
              <span style="color: var(--color-text-muted); font-size: 12px;">
                (<?= (int)$srv['review_count'] ?> đánh giá)
              </span>
            </div>

            <!-- Price & Actions -->
            <div style="margin-top: auto; padding-top: 14px; border-top: 1px solid var(--color-border-subtle); display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
              <div style="min-width: 0;">
                <span style="font-size: 11px; color: var(--color-text-muted); display: block;">Chi phí liệu trình</span>
                <strong style="font-size: 1.05rem; color: var(--color-primary-dark); white-space: nowrap; display: inline-block;">
                  <?= format_vnd($srv['price']) ?>
                </strong>
              </div>
              <div style="display: flex; gap: 6px; flex-shrink: 0;">
                <a href="<?= base_url('services/' . ($srv['slug'] ?: $srv['id'])) ?>" class="btn btn-outline btn-sm" style="font-size: 12px; padding: 6px 10px; border-radius: 4px; letter-spacing: 0.03em; white-space: nowrap;">
                  Chi tiết
                </a>
                <a href="<?= base_url('booking?service_id=' . $srv['id']) ?>" class="btn btn-primary btn-sm" style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-size: 12px; padding: 6px 10px; border-radius: 4px; font-weight: 600; letter-spacing: 0.03em; white-space: nowrap;">
                  Đặt lịch
                </a>
              </div>
            </div>

          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <div style="display: flex; justify-content: center; gap: 6px; margin-top: 40px;">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <?php $pageQuery = array_merge($_GET, ['page' => $p]); ?>
          <a href="<?= base_url('services') . '?' . http_build_query($pageQuery) ?>" 
             class="btn btn-sm <?= $p === $currentPage ? 'btn-primary' : 'btn-outline' ?>" 
             style="min-width: 38px; text-align: center; border-radius: 4px;">
            <?= $p ?>
          </a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>

  <?php endif; ?>

</main>
