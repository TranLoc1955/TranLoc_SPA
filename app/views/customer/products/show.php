<?php $inStock = (int)$product['stock_quantity'] > 0; ?>

<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('products') ?>">Sản phẩm</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('products?category=' . $product['category_slug']) ?>"><?= e($product['category_name']) ?></a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active"><?= e($product['name']) ?></span>
    </nav>
  </div>
</div>

<main class="container section">
  <!-- Flash Message -->
  <?php if ($flashSuccess = flash('success')): ?>
    <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 14px;">
      ✅ <?= e($flashSuccess) ?>
    </div>
  <?php endif; ?>
  <?php if ($flashWarning = flash('warning')): ?>
    <div style="background-color: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #874D00; font-size: 14px;">
      ⚠️ <?= e($flashWarning) ?>
    </div>
  <?php endif; ?>

  <!-- Two-Column Product Detail Layout -->
  <div class="pd-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-2xl); align-items: start; margin-bottom: var(--space-3xl);">
    
    <!-- Cột Trái: Thư Viện Hình Ảnh (Gallery) -->
    <div>
      <div class="pd-main-image-wrapper" style="width: 100%; aspect-ratio: 1/1; background: #FAF9F6; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden; display: flex; align-items: center; justify-content: center; margin-bottom: var(--space-md);">
        <img 
          id="mainProductImage" 
          src="<?= e(product_image_url($product['thumbnail'])) ?>" 
          alt="<?= e($product['name']) ?>" 
          style="width: 100%; height: 100%; object-fit: contain; transition: transform 0.3s ease;"
          onerror="this.src='<?= product_image_url(null) ?>';"
        >
      </div>

      <!-- Thumbnails -->
      <div style="display: flex; gap: 10px; overflow-x: auto; padding-bottom: 6px;">
        <!-- Ảnh chính -->
        <button type="button" onclick="changeMainImage('<?= e(product_image_url($product['thumbnail'])) ?>', this)" 
                class="thumb-btn active" style="width: 72px; height: 72px; padding: 4px; border: 2px solid var(--color-primary-dark); border-radius: var(--radius-sm); background: #FFFFFF; cursor: pointer; flex-shrink: 0;">
          <img src="<?= e(product_image_url($product['thumbnail'])) ?>" alt="Ảnh thumbnail" style="width: 100%; height: 100%; object-fit: cover; border-radius: 2px;">
        </button>

        <?php if (!empty($gallery)): ?>
          <?php foreach ($gallery as $gImg): ?>
            <?php if ($gImg['image_url'] !== $product['thumbnail']): ?>
              <button type="button" onclick="changeMainImage('<?= e(product_image_url($gImg['image_url'])) ?>', this)" 
                      class="thumb-btn" style="width: 72px; height: 72px; padding: 4px; border: 2px solid transparent; border-radius: var(--radius-sm); background: #FFFFFF; cursor: pointer; flex-shrink: 0;">
                <img src="<?= e(product_image_url($gImg['image_url'])) ?>" alt="Ảnh thư viện" style="width: 100%; height: 100%; object-fit: cover; border-radius: 2px;">
              </button>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Cột Phải: Thông Tin & Đặt Mua -->
    <div>
      <span class="product-card-category" style="margin-bottom: var(--space-xs); display: block; font-size: 13px; letter-spacing: 0.1em; color: var(--color-accent-gold); font-weight: 700;">
        <?= e(strtoupper($product['category_name'])) ?>
      </span>

      <h1 style="font-family: var(--font-serif); font-size: 2.25rem; line-height: 1.25; margin-bottom: var(--space-sm); color: var(--color-primary-dark);">
        <?= e($product['name']) ?>
      </h1>

      <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: var(--space-sm); margin-bottom: var(--space-md); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle);">
        <div style="display: flex; align-items: center; gap: 8px;">
          <span style="color: var(--color-accent-gold); font-size: 1.1rem;">★★★★★</span>
          <span style="color: var(--color-text-muted); font-size: 13px;">(<?= number_format((float)$product['rating'], 1) ?> &bull; <?= (int)$product['review_count'] ?> đánh giá)</span>
        </div>
        <div style="font-size: 13px; color: var(--color-text-muted);">
          Mã SKU: <strong style="color: var(--color-text-main); font-family: monospace;"><?= e($product['sku']) ?></strong>
        </div>
      </div>

      <!-- Pricing -->
      <div style="display: flex; align-items: baseline; flex-wrap: wrap; gap: var(--space-sm) var(--space-md); margin-bottom: var(--space-lg);">
        <span class="price-current" style="font-size: 1.65rem; color: var(--color-primary-dark);">
          <?= format_vnd($product['price']) ?>
        </span>
        <?php if (!empty($product['original_price']) && (float)$product['original_price'] > (float)$product['price']): ?>
          <span class="price-original" style="font-size: 1.1rem;">
            <?= format_vnd($product['original_price']) ?>
          </span>
          <span style="background: #FFF1F0; color: #CF1322; border: 1px solid #FFA39E; font-size: 11.5px; font-weight: 700; padding: 2px 8px; border-radius: 4px; white-space: nowrap;">
            Tiết kiệm <?= format_vnd((float)$product['original_price'] - (float)$product['price']) ?>
          </span>
        <?php endif; ?>
      </div>

      <!-- Stock Status -->
      <div style="margin-bottom: var(--space-lg);">
        <?php if ($inStock): ?>
          <span class="badge badge-completed" style="font-weight: 600; padding: 4px 10px;">
            ● Còn hàng (Còn <?= (int)$product['stock_quantity'] ?> sản phẩm trong kho)
          </span>
        <?php else: ?>
          <span class="badge badge-cancelled" style="font-weight: 600; padding: 4px 10px;">
            ○ Tạm thời hết hàng
          </span>
        <?php endif; ?>
      </div>

      <!-- Add To Cart Form -->
      <?php if ($inStock): ?>
        <form method="POST" action="<?= base_url('cart/add') ?>" style="margin-bottom: var(--space-xl); background: #FAF9F6; padding: var(--space-lg); border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle);">
          <?= csrf_field() ?>
          <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
          <input type="hidden" name="redirect_to" value="cart">

          <div style="display: flex; align-items: center; gap: var(--space-md); flex-wrap: wrap;">
            <div style="display: flex; align-items: center; border: 1px solid var(--color-border-default); border-radius: var(--radius-md); background: #FFFFFF; overflow: hidden; height: 48px;">
              <button type="button" onclick="adjustQty(-1)" style="width: 44px; height: 100%; border: none; background: none; font-size: 1.2rem; cursor: pointer; color: var(--color-text-main);">-</button>
              <input 
                type="number" 
                id="productQtyInput" 
                name="quantity" 
                value="1" 
                min="1" 
                max="<?= (int)$product['stock_quantity'] ?>" 
                style="width: 54px; height: 100%; border: none; text-align: center; font-weight: 600; font-size: 15px;"
              >
              <button type="button" onclick="adjustQty(1)" style="width: 44px; height: 100%; border: none; background: none; font-size: 1.2rem; cursor: pointer; color: var(--color-text-main);">+</button>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="flex: 1; min-width: 200px; display: flex; align-items: center; justify-content: center; gap: 8px;">
              <?= simple_cart_icon(18) ?>
              <span>Thêm Vào Giỏ Hàng</span>
            </button>
          </div>
          <small style="display: block; color: var(--color-text-muted); font-size: 12px; margin-top: 8px;">
            ✧ Miễn phí giao hàng toàn quốc &bull; Đổi trả trong 7 ngày nếu không hài lòng
          </small>
        </form>
      <?php else: ?>
        <div style="background: #FFF1F0; border: 1px solid #FFA39E; padding: 14px 18px; border-radius: var(--radius-md); color: #CF1322; font-size: 14px; margin-bottom: var(--space-xl);">
          Sản phẩm hiện đang tạm thời hết hàng trong kho. Quý khách vui lòng liên hệ hotline <?= e(config('app.hotline', '0778591167')) ?> hoặc chọn các dòng sản phẩm tương đương bên dưới.
        </div>
      <?php endif; ?>

      <!-- Description Tabs / Sections -->
      <div style="display: flex; flex-direction: column; gap: var(--space-md);">
        <?php if (!empty($product['description'])): ?>
          <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); padding: var(--space-lg); border-radius: var(--radius-md);">
            <h3 style="font-size: 1.1rem; margin-bottom: var(--space-xs); color: var(--color-primary-dark); font-family: var(--font-serif);">
              Mô Tả Sản Phẩm
            </h3>
            <div style="font-size: 14px; line-height: 1.6; color: var(--color-text-muted); white-space: pre-line;">
              <?= e($product['description']) ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($product['ingredients'])): ?>
          <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); padding: var(--space-lg); border-radius: var(--radius-md);">
            <h3 style="font-size: 1.1rem; margin-bottom: var(--space-xs); color: var(--color-primary-dark); font-family: var(--font-serif);">
              Thành Phần Chi Tiết (Ingredients)
            </h3>
            <div style="font-size: 13.5px; line-height: 1.6; color: var(--color-text-muted);">
              <?= e($product['ingredients']) ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($product['usage_instructions'])): ?>
          <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); padding: var(--space-lg); border-radius: var(--radius-md);">
            <h3 style="font-size: 1.1rem; margin-bottom: var(--space-xs); color: var(--color-primary-dark); font-family: var(--font-serif);">
              Hướng Dẫn Sử Dụng & Lưu Ý
            </h3>
            <div style="font-size: 13.5px; line-height: 1.6; color: var(--color-text-muted); white-space: pre-line;">
              <?= e($product['usage_instructions']) ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- REVIEWS & RATINGS SECTION -->
  <section id="reviews-section" style="margin-top: var(--space-4xl); padding-top: var(--space-2xl); border-top: 1px solid var(--color-border-subtle);">
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: var(--space-xl); flex-wrap: wrap; gap: 16px;">
      <div>
        <span style="font-size: 12.5px; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-accent-gold); font-weight: 700;">ĐÁNH GIÁ TỪ NGƯỜI DÙNG</span>
        <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-primary-dark); margin: 4px 0 0 0;">Nhận Xét & Trải Nghiệm Khách Hàng</h2>
      </div>
      <span style="color: var(--color-text-muted); font-size: 14px;">
        Chỉ khách hàng đã mua và nhận hàng thành công mới có thể gửi đánh giá.
      </span>
    </div>

    <!-- Rating Breakdown Card -->
    <?php if (isset($ratingStats)): ?>
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 28px; box-shadow: var(--shadow-1); margin-bottom: 32px; display: grid; grid-template-columns: 240px 1fr; gap: 36px; align-items: center;">
        
        <!-- Big Score -->
        <div style="text-align: center; border-right: 1px solid var(--color-border-subtle); padding-right: 24px;">
          <div style="font-size: 3.5rem; font-weight: 700; color: var(--color-primary-dark); font-family: var(--font-serif); line-height: 1;">
            <?= number_format($ratingStats['average_rating'] ?: 5.0, 1) ?>
          </div>
          <div style="color: #FADB14; font-size: 24px; margin: 8px 0;">
            <?= str_repeat('★', (int)round($ratingStats['average_rating'] ?: 5)) ?>
          </div>
          <div style="font-size: 14px; color: var(--color-text-muted);">
            Dựa trên <strong><?= (int)$ratingStats['total_reviews'] ?></strong> đánh giá thực tế
          </div>
        </div>

        <!-- Rating Bars -->
        <div style="display: flex; flex-direction: column; gap: 8px;">
          <?php for ($star = 5; $star >= 1; $star--): ?>
            <?php 
              $count = $ratingStats['breakdown'][$star] ?? 0;
              $pct   = $ratingStats['percentages'][$star] ?? 0;
            ?>
            <div style="display: flex; align-items: center; gap: 12px; font-size: 13.5px;">
              <span style="width: 48px; color: var(--color-text-main); font-weight: 600;"><?= $star ?> sao</span>
              <div style="flex-grow: 1; height: 10px; background: #EFEFEF; border-radius: 5px; overflow: hidden;">
                <div style="width: <?= $pct ?>%; height: 100%; background: #FADB14; border-radius: 5px;"></div>
              </div>
              <span style="width: 70px; text-align: right; color: var(--color-text-muted); font-size: 12.5px;">
                <?= $count ?> (<?= $pct ?>%)
              </span>
            </div>
          <?php endfor; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Eligible Buyer Review Prompt Form -->
    <?php if (!empty($eligibleOrderItem)): ?>
      <div class="card" style="background: #FAF8F5; border: 2px dashed var(--color-accent-gold); border-radius: var(--radius-md); padding: 24px; margin-bottom: 32px;">
        <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin-top: 0; color: var(--color-primary-dark); margin-bottom: 6px;">
          ✨ Bạn đã mua sản phẩm này trong đơn hàng #<?= e($eligibleOrderItem['order_code']) ?>
        </h3>
        <p style="font-size: 14px; color: var(--color-text-muted); margin-bottom: 16px;">
          Hãy chia sẻ trải nghiệm về mùi hương, độ thẩm thấu và cảm giác trên làn da của bạn:
        </p>

        <form method="POST" action="<?= base_url('reviews/product') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
          <input type="hidden" name="order_item_id" value="<?= (int)$eligibleOrderItem['order_item_id'] ?>">

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">Đánh giá của bạn:</label>
            <div style="display: flex; gap: 8px; font-size: 26px; cursor: pointer;" id="prodDetailStarContainer">
              <span onclick="setProdDetailStars(1)">★</span>
              <span onclick="setProdDetailStars(2)">★</span>
              <span onclick="setProdDetailStars(3)">★</span>
              <span onclick="setProdDetailStars(4)">★</span>
              <span onclick="setProdDetailStars(5)">★</span>
            </div>
            <input type="hidden" name="rating" id="prodDetailRatingInput" value="5">
          </div>

          <div style="margin-bottom: 16px;">
            <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">
              Nhận xét chi tiết <span style="color: #CF1322;">*</span>
            </label>
            <textarea name="comment" required minlength="5" maxlength="1000" rows="3" 
                      placeholder="Cảm nhận thực tế của bạn sau thời gian sử dụng sản phẩm..."
                      style="width: 100%; padding: 10px 12px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 14px;"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-sm" style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-weight: 600; padding: 8px 20px;">
            Gửi Đánh Giá Ngay
          </button>
        </form>
      </div>

      <script>
      function setProdDetailStars(count) {
        document.getElementById('prodDetailRatingInput').value = count;
        const stars = document.getElementById('prodDetailStarContainer').querySelectorAll('span');
        stars.forEach((s, idx) => {
          s.style.color = idx < count ? '#FADB14' : '#D9D9D9';
        });
      }
      setProdDetailStars(5);
      </script>
    <?php endif; ?>

    <!-- Reviews List -->
    <?php if (empty($reviews)): ?>
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 40px; text-align: center;">
        <div style="font-size: 2.5rem; margin-bottom: 8px;">🧴</div>
        <h4 style="font-family: var(--font-serif); font-size: 1.15rem; margin-bottom: 6px;">Chưa có nhận xét nào cho sản phẩm này</h4>
        <p style="color: var(--color-text-muted); font-size: 14px; margin: 0;">
          Hãy là người đầu tiên sở hữu sản phẩm và gửi đánh giá để nhận quà tặng tri ân từ Spa!
        </p>
      </div>
    <?php else: ?>
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <?php foreach ($reviews as $rv): ?>
          <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
              <div style="display: flex; gap: 12px; align-items: center;">
                <div style="width: 44px; height: 44px; border-radius: 50%; background: #FAF0E6; color: var(--color-primary-dark); font-weight: 700; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                  <?= mb_substr($rv['customer_name'] ?? 'K', 0, 1) ?>
                </div>
                <div>
                  <div style="font-weight: 700; font-size: 14.5px; color: var(--color-primary-dark);">
                    <?= e($rv['customer_name'] ?? 'Khách hàng ' . config('app.name', 'TranLoc SPA')) ?>
                    <span style="display: inline-block; background: #E6F7ED; color: #237804; font-size: 11px; padding: 1px 6px; border-radius: 4px; margin-left: 6px; font-weight: 600;">
                      ✓ Đã mua hàng
                    </span>
                  </div>
                  <div style="font-size: 12px; color: var(--color-text-muted);">
                    <?= format_date($rv['created_at'], 'd/m/Y') ?>
                  </div>
                </div>
              </div>

              <div style="color: #FADB14; font-size: 16px;">
                <?= str_repeat('★', (int)$rv['rating']) . str_repeat('☆', 5 - (int)$rv['rating']) ?>
              </div>
            </div>

            <p style="font-size: 14.5px; line-height: 1.6; color: var(--color-text-main); margin: 0 0 12px;">
              <?= nl2br(e($rv['comment'])) ?>
            </p>

            <!-- Admin Reply if present -->
            <?php if (!empty($rv['admin_reply'])): ?>
              <div style="background: #FAF8F5; border-left: 3px solid var(--color-accent-gold); padding: 10px 14px; border-radius: 0 4px 4px 0; margin-top: 10px;">
                <div style="font-size: 12px; font-weight: 700; color: var(--color-primary-dark); margin-bottom: 2px;">
                  🌸 Phản hồi từ Ban Quản Lý <?= e(config('app.name', 'TranLoc SPA')) ?>:
                </div>
                <div style="font-size: 13.5px; color: var(--color-text-main); line-height: 1.5;">
                  <?= nl2br(e($rv['admin_reply'])) ?>
                </div>
                <?php if (!empty($rv['replied_at'])): ?>
                  <div style="font-size: 11px; color: var(--color-text-muted); margin-top: 4px;">
                    <?= format_date($rv['replied_at'], 'd/m/Y') ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </section>

  <!-- Related Products Section -->
  <?php if (!empty($relatedProducts)): ?>
    <section style="margin-top: var(--space-4xl); padding-top: var(--space-2xl); border-top: 1px solid var(--color-border-subtle);">
      <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: var(--space-xl);">
        <div>
          <span style="font-size: 12.5px; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-accent-gold); font-weight: 700;">LỰA CHỌN TƯƠNG ĐỒNG</span>
          <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-primary-dark); margin: 4px 0 0 0;">Sản Phẩm Cùng Chuyên Mục</h2>
        </div>
        <a href="<?= base_url('products?category=' . $product['category_slug']) ?>" class="btn btn-text">
          Xem tất cả &rarr;
        </a>
      </div>

      <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: var(--space-lg);">
        <?php foreach ($relatedProducts as $rp): ?>
          <div class="product-card">
            <div class="product-card-img">
              <a href="<?= base_url('products/' . ($rp['slug'] ?: $rp['id'])) ?>">
                <img src="<?= e(product_image_url($rp['thumbnail'])) ?>" alt="<?= e($rp['name']) ?>" loading="lazy" onerror="this.src='<?= product_image_url(null) ?>';">
              </a>
            </div>
            <div class="product-card-body">
              <span class="product-card-category"><?= e($rp['category_name']) ?></span>
              <h3 class="product-card-title">
                <a href="<?= base_url('products/' . ($rp['slug'] ?: $rp['id'])) ?>" style="text-decoration: none; color: inherit;">
                  <?= e($rp['name']) ?>
                </a>
              </h3>
              <div class="product-card-price">
                <span class="price-current"><?= format_vnd($rp['price']) ?></span>
                <?php if (!empty($rp['original_price']) && (float)$rp['original_price'] > (float)$rp['price']): ?>
                  <span class="price-original"><?= format_vnd($rp['original_price']) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<script>
  function changeMainImage(url, btn) {
    document.getElementById('mainProductImage').src = url;
    document.querySelectorAll('.thumb-btn').forEach(b => {
      b.style.borderColor = 'transparent';
      b.classList.remove('active');
    });
    btn.style.borderColor = 'var(--color-primary-dark)';
    btn.classList.add('active');
  }

  function adjustQty(delta) {
    const input = document.getElementById('productQtyInput');
    if (!input) return;
    let current = parseInt(input.value) || 1;
    const max = parseInt(input.getAttribute('max')) || 999;
    current += delta;
    if (current < 1) current = 1;
    if (current > max) current = max;
    input.value = current;
  }
</script>
