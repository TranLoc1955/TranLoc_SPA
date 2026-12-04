<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('products') ?>">Sản phẩm</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Giỏ hàng</span>
    </nav>
    <h1 style="font-size: 2.25rem; margin-bottom: 0;">Giỏ Hàng Của Quý Khách</h1>
  </div>
</div>

<main class="container section">
  <!-- Flash Messages -->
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

  <?php if (!empty($cartDetails['warnings'])): ?>
    <div style="background-color: #FFF2F0; border: 1px solid #FFCCC7; padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 13.5px;">
      <strong>⚠️ Lưu ý về số lượng tồn kho sản phẩm:</strong>
      <ul style="margin: 6px 0 0 18px; padding: 0;">
        <?php foreach ($cartDetails['warnings'] as $w): ?>
          <li><?= e($w) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if (empty($cartDetails['items'])): ?>
    <!-- Empty Cart State -->
    <div class="empty-state" style="padding: var(--space-4xl) 0; text-align: center;">
      <div class="empty-state-icon" style="font-size: 3rem; color: var(--color-accent-gold); margin-bottom: var(--space-md);">✧</div>
      <h2 style="font-family: var(--font-serif); font-size: 1.75rem; margin-bottom: var(--space-sm);">Giỏ hàng của quý khách đang trống</h2>
      <p style="color: var(--color-text-muted); max-width: 480px; margin: 0 auto var(--space-xl); font-size: 14.5px; line-height: 1.6;">
        Hãy nuông chiều bản thân bằng các dòng tinh dầu thiên nhiên nguyên chất và mỹ phẩm hữu cơ cao cấp được chiết xuất độc quyền tại <?= e(config('app.name', 'TranLoc SPA')) ?>.
      </p>
      <a href="<?= base_url('products') ?>" class="btn btn-primary">
        🌿 Khám Phá Sản Phẩm Ngay
      </a>
    </div>
  <?php else: ?>
    <!-- Active Cart Content -->
    <div class="checkout-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-xl); align-items: start;">
      
      <!-- Bảng danh sách sản phẩm trong giỏ -->
      <div>
        <div class="table-container" style="background-color: var(--color-surface); border-radius: var(--radius-md); box-shadow: var(--shadow-1); border: 1px solid var(--color-border-subtle); overflow: hidden;">
          <table class="table" style="width: 100%; border-collapse: collapse;">
            <thead>
              <tr style="background-color: var(--color-bg-secondary); border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
                <th style="padding: 14px 16px; width: 44%;">Sản Phẩm</th>
                <th style="padding: 14px 16px; width: 18%; text-align: right;">Đơn Giá</th>
                <th style="padding: 14px 16px; width: 18%; text-align: center;">Số Lượng</th>
                <th style="padding: 14px 16px; width: 15%; text-align: right;">Thành Tiền</th>
                <th style="padding: 14px 16px; width: 5%; text-align: center;"></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cartDetails['items'] as $item): ?>
                <tr style="border-bottom: 1px solid var(--color-border-subtle); <?= !$item['is_available'] ? 'background-color: #FFF9F9;' : '' ?>">
                  <!-- Sản phẩm -->
                  <td style="padding: 14px 16px;">
                    <div style="display: flex; gap: 12px; align-items: center;">
                      <img 
                        src="<?= e(product_image_url($item['thumbnail'])) ?>" 
                        alt="<?= e($item['name']) ?>" 
                        style="width: 56px; height: 56px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle); background: #FAF9F6; flex-shrink: 0;"
                        onerror="this.src='<?= product_image_url(null) ?>';"
                      >
                      <div>
                        <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-accent-gold); font-weight: 700;">
                          <?= e($item['category_name']) ?>
                        </span>
                        <div style="font-weight: 600; font-size: 14px; margin-top: 2px;">
                          <a href="<?= base_url('products/' . ($item['slug'] ?: $item['product_id'])) ?>" style="text-decoration: none; color: var(--color-text-main);">
                            <?= e($item['name']) ?>
                          </a>
                        </div>
                        <div style="font-size: 12px; color: var(--color-text-muted); font-family: monospace;">
                          SKU: <?= e($item['sku']) ?>
                        </div>
                        <?php if (!$item['is_available']): ?>
                          <div style="color: #CF1322; font-size: 11.5px; font-weight: 600; margin-top: 2px;">
                            ⚠️ <?= e($item['warning']) ?>
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>

                  <!-- Đơn giá -->
                  <td style="padding: 14px 16px; text-align: right; white-space: nowrap;">
                    <strong style="color: var(--color-primary-dark); font-size: 14.5px;">
                      <?= format_vnd($item['price']) ?>
                    </strong>
                    <?php if (!empty($item['original_price']) && (float)$item['original_price'] > (float)$item['price']): ?>
                      <div style="font-size: 11.5px; color: var(--color-text-muted); text-decoration: line-through;">
                        <?= format_vnd($item['original_price']) ?>
                      </div>
                    <?php endif; ?>
                  </td>

                  <!-- Số lượng (Form cập nhật) -->
                  <td style="padding: 14px 16px; text-align: center;">
                    <form method="POST" action="<?= base_url('cart/update') ?>" style="display: inline-flex; align-items: center; border: 1px solid var(--color-border-default); border-radius: var(--radius-sm); background: #FFFFFF; overflow: hidden; height: 36px;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="item_id" value="<?= (int)$item['item_id'] ?>">
                      <button type="submit" name="quantity" value="<?= max(0, (int)$item['quantity'] - 1) ?>" style="width: 30px; height: 100%; border: none; background: none; font-size: 14px; cursor: pointer;" title="Giảm số lượng">-</button>
                      <input 
                        type="number" 
                        name="quantity" 
                        value="<?= (int)$item['quantity'] ?>" 
                        min="1" 
                        max="<?= (int)$item['stock_quantity'] ?>" 
                        onchange="this.form.submit()"
                        style="width: 44px; height: 100%; border: none; text-align: center; font-weight: 600; font-size: 13.5px;"
                      >
                      <button type="submit" name="quantity" value="<?= min((int)$item['stock_quantity'], (int)$item['quantity'] + 1) ?>" style="width: 30px; height: 100%; border: none; background: none; font-size: 14px; cursor: pointer;" title="Tăng số lượng">+</button>
                    </form>
                  </td>

                  <!-- Thành tiền -->
                  <td style="padding: 14px 16px; text-align: right; white-space: nowrap;">
                    <strong style="color: var(--color-primary-dark); font-size: 15px;">
                      <?= format_vnd($item['line_total']) ?>
                    </strong>
                  </td>

                  <!-- Thao tác xóa -->
                  <td style="padding: 14px 16px; text-align: center;">
                    <form method="POST" action="<?= base_url('cart/remove') ?>" onsubmit="return confirm('Bạn có chắc chắn muốn bỏ sản phẩm này khỏi giỏ hàng?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="item_id" value="<?= (int)$item['item_id'] ?>">
                      <button type="submit" class="btn btn-text" style="color: #CF1322; font-size: 16px; padding: 4px;" title="Xóa khỏi giỏ">
                        🗑️
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div style="margin-top: var(--space-md); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm);">
          <a href="<?= base_url('products') ?>" class="btn btn-outline btn-sm">
            &larr; Tiếp tục chọn sản phẩm khác
          </a>
        </div>
      </div>

      <!-- Tóm Tắt Đơn Hàng & Nút Đặt Hàng -->
      <div>
        <div class="sticky-order-summary" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-xl); box-shadow: var(--shadow-1);">
          <h2 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: var(--space-md); color: var(--color-primary-dark); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle);">
            Tóm Tắt Đơn Hàng
          </h2>

          <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-sm); font-size: 14.5px;">
            <span style="color: var(--color-text-muted);">Tổng số lượng:</span>
            <strong><?= (int)$cartDetails['total_quantity'] ?> món</strong>
          </div>

          <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-sm); font-size: 14.5px;">
            <span style="color: var(--color-text-muted);">Tiền hàng tạm tính:</span>
            <strong style="color: var(--color-text-main); font-size: 15px;"><?= format_vnd($cartDetails['subtotal']) ?></strong>
          </div>

          <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-md); font-size: 14.5px;">
            <span style="color: var(--color-text-muted);">Phí giao hàng:</span>
            <strong style="color: var(--color-accent-gold);">Miễn phí vận chuyển</strong>
          </div>

          <div style="height: 1px; background: var(--color-border-subtle); margin: var(--space-md) 0;"></div>

          <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: var(--space-xl);">
            <span style="font-size: 1.125rem; font-weight: 600;">Tổng thanh toán:</span>
            <span style="font-size: 1.625rem; font-weight: 700; color: var(--color-primary-dark);">
              <?= format_vnd($cartDetails['total_price']) ?>
            </span>
          </div>

          <?php if ($cartDetails['has_out_of_stock']): ?>
            <button class="btn btn-primary btn-block btn-lg" disabled style="opacity: 0.6; cursor: not-allowed; margin-bottom: var(--space-sm);">
              Chưa Thể Thanh Toán
            </button>
            <div style="color: #CF1322; font-size: 12.5px; text-align: center; margin-bottom: var(--space-sm);">
              Vui lòng xóa hoặc giảm số lượng các sản phẩm vượt tồn kho để tiến hành thanh toán.
            </div>
          <?php else: ?>
            <a href="<?= base_url('checkout') ?>" class="btn btn-primary btn-block btn-lg" style="margin-bottom: var(--space-sm); text-align: center; font-size: 15px;">
              Tiến Hành Đặt Hàng &rarr;
            </a>
          <?php endif; ?>

          <div style="text-align: center; font-size: 12px; color: var(--color-text-muted); margin-top: var(--space-md); line-height: 1.5;">
            ✧ Cam kết 100% thảo mộc hữu cơ chính hãng &bull; Đổi trả trong 7 ngày
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</main>
