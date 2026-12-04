<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary, #F4F6F3); padding: var(--space-md, 16px) 0;">
  <div class="container">
    <nav class="breadcrumb" style="display: flex; gap: 8px; font-size: 13.5px; margin-bottom: 8px;">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('account') ?>">Tài khoản</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active" style="color: var(--color-primary-dark); font-weight: 600;">Đánh giá của tôi</span>
    </nav>
    <h1 style="font-family: var(--font-serif); font-size: 2.25rem; margin-bottom: 0; color: var(--color-primary-dark);">
      Đánh Giá & Nhận Xét
    </h1>
  </div>
</div>

<main class="container section" style="padding-top: var(--space-xl, 32px); padding-bottom: var(--space-3xl, 64px);">

  <!-- Flash Messages -->
  <?php if ($flashSuccess = flash('success')): ?>
    <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 14px;">
      ✅ <?= e($flashSuccess) ?>
    </div>
  <?php endif; ?>
  <?php if ($flashError = flash('error')): ?>
    <div style="background-color: #FFF1F0; border: 1px solid #FFA39E; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 14px;">
      ❌ <?= e($flashError) ?>
    </div>
  <?php endif; ?>

  <div class="account-layout" style="display: grid; grid-template-columns: 260px 1fr; gap: var(--space-xl, 32px); align-items: start;">

    <!-- Account Sidebar Menu -->
    <aside class="account-sidebar" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-1);">
      <div style="text-align: center; padding-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); margin-bottom: var(--space-md);">
        <?php component('customer/sidebar-avatar'); ?>
        <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 15px;">
          <?= e(session_get('user_name')) ?>
        </div>
        <span style="font-size: 11.5px; color: var(--color-accent-gold); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
          Khách Hàng Thành Viên
        </span>
      </div>

      <nav style="display: flex; flex-direction: column; gap: 4px;">
        <a href="<?= base_url('account') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          👤 Hồ Sơ Cá Nhân
        </a>
        <a href="<?= base_url('appointments') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          📅 Lịch Hẹn Dịch Vụ
        </a>
        <a href="<?= base_url('orders') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          📦 Đơn Hàng Mỹ Phẩm
        </a>
        <a href="<?= base_url('account/reviews') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; font-weight: 700; background: #F4F6F3; color: var(--color-primary-dark); border-radius: var(--radius-sm);">
          ⭐ Đánh Giá Của Tôi
        </a>
      </nav>
    </aside>

    <!-- Main Content -->
    <div>
      <?php 
        $pendingProductsCount = count($pendingItems['products'] ?? []);
        $pendingServicesCount = count($pendingItems['services'] ?? []);
        $totalPending = $pendingProductsCount + $pendingServicesCount;
        $activeTab = $tab === 'pending' ? 'pending' : 'my_reviews';
      ?>

      <!-- Tab Buttons -->
      <div style="display: flex; gap: 12px; border-bottom: 2px solid var(--color-border-subtle); margin-bottom: 24px;">
        <a href="<?= base_url('account/reviews?tab=my_reviews') ?>" 
           style="padding: 10px 18px; font-size: 15px; font-weight: 600; text-decoration: none; border-bottom: 3px solid <?= $activeTab === 'my_reviews' ? 'var(--color-primary-dark)' : 'transparent' ?>; color: <?= $activeTab === 'my_reviews' ? 'var(--color-primary-dark)' : 'var(--color-text-muted)' ?>; margin-bottom: -2px;">
          Đánh Giá Của Tôi (<?= (int)$totalMyReviews ?>)
        </a>
        <a href="<?= base_url('account/reviews?tab=pending') ?>" 
           style="padding: 10px 18px; font-size: 15px; font-weight: 600; text-decoration: none; border-bottom: 3px solid <?= $activeTab === 'pending' ? 'var(--color-primary-dark)' : 'transparent' ?>; color: <?= $activeTab === 'pending' ? 'var(--color-primary-dark)' : 'var(--color-text-muted)' ?>; margin-bottom: -2px; display: inline-flex; align-items: center; gap: 6px;">
          Chờ Đánh Giá
          <?php if ($totalPending > 0): ?>
            <span style="background: #E63946; color: #FFF; font-size: 11px; padding: 1px 7px; border-radius: 10px; font-weight: 700;"><?= $totalPending ?></span>
          <?php endif; ?>
        </a>
      </div>

      <!-- TAB 1: DANH SÁCH ĐÃ ĐÁNH GIÁ (MY REVIEWS) -->
      <?php if ($activeTab === 'my_reviews'): ?>
        
        <!-- Filter Bar -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
          <div style="display: flex; gap: 8px;">
            <a href="<?= base_url('account/reviews?tab=my_reviews') ?>" class="btn btn-sm <?= empty($type) ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 12.5px; border-radius: 20px;">Tất cả</a>
            <a href="<?= base_url('account/reviews?tab=my_reviews&type=product') ?>" class="btn btn-sm <?= $type === 'product' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 12.5px; border-radius: 20px;">🧴 Mỹ phẩm</a>
            <a href="<?= base_url('account/reviews?tab=my_reviews&type=service') ?>" class="btn btn-sm <?= $type === 'service' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 12.5px; border-radius: 20px;">💆‍♀️ Dịch vụ Spa</a>
          </div>
          <span style="font-size: 13.5px; color: var(--color-text-muted);">Tổng số: <strong><?= (int)$totalMyReviews ?></strong> đánh giá</span>
        </div>

        <?php if (empty($myReviews)): ?>
          <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 48px 24px; text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 12px;">⭐</div>
            <h3 style="font-family: var(--font-serif); font-size: 1.25rem; margin-bottom: 8px;">Bạn chưa gửi đánh giá nào</h3>
            <p style="color: var(--color-text-muted); font-size: 14px; max-width: 420px; margin: 0 auto 20px;">
              Sau khi nhận hàng hoặc hoàn thành buổi trị liệu tại Spa, bạn có thể chia sẻ cảm nhận để nhận ưu đãi thành viên.
            </p>
            <?php if ($totalPending > 0): ?>
              <a href="<?= base_url('account/reviews?tab=pending') ?>" class="btn btn-primary btn-sm">
                Xem <?= $totalPending ?> đơn hàng / dịch vụ đang chờ đánh giá →
              </a>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <?php foreach ($myReviews as $rev): ?>
              <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-1);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
                  
                  <!-- Target Item Info -->
                  <div style="display: flex; gap: 14px; align-items: center;">
                    <?php if ($rev['reviewable_type'] === 'product'): ?>
                      <img src="<?= e(product_image_url($rev['product_thumbnail'])) ?>" 
                           alt="<?= e($rev['product_name']) ?>" 
                           style="width: 56px; height: 56px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle);">
                      <div>
                        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: var(--color-accent-gold); letter-spacing: 0.05em;">Mỹ phẩm hữu cơ</span>
                        <h4 style="margin: 2px 0 4px; font-size: 15px;">
                          <a href="<?= base_url('products/' . ($rev['product_slug'] ?: $rev['product_id'])) ?>" style="color: var(--color-primary-dark); text-decoration: none;">
                            <?= e($rev['product_name']) ?>
                          </a>
                        </h4>
                        <div style="font-size: 12px; color: var(--color-text-muted);">Đơn hàng: #<?= e($rev['order_code']) ?></div>
                      </div>
                    <?php else: ?>
                      <img src="<?= e(service_image_url($rev['service_thumbnail'] ?? null)) ?>" 
                           alt="<?= e($rev['service_name']) ?>" 
                           style="width: 56px; height: 56px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle);">
                      <div>
                        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: var(--color-primary); letter-spacing: 0.05em;">Dịch vụ trị liệu</span>
                        <h4 style="margin: 2px 0 4px; font-size: 15px;">
                          <a href="<?= base_url('services/' . ($rev['service_slug'] ?: $rev['service_id'])) ?>" style="color: var(--color-primary-dark); text-decoration: none;">
                            <?= e($rev['service_name']) ?>
                          </a>
                        </h4>
                        <div style="font-size: 12px; color: var(--color-text-muted);">Lịch hẹn: #<?= e($rev['appointment_code']) ?></div>
                      </div>
                    <?php endif; ?>
                  </div>

                  <!-- Status Badge -->
                  <div>
                    <?php if ($rev['status'] === 'approved'): ?>
                      <span class="badge" style="background: #E6F7ED; color: #237804; border: 1px solid #B7EB8F; font-size: 12px; padding: 4px 10px; border-radius: 12px; font-weight: 600;">
                        ● Đã được duyệt
                      </span>
                    <?php elseif ($rev['status'] === 'pending'): ?>
                      <span class="badge" style="background: #FFFBE6; color: #D48806; border: 1px solid #FFE58F; font-size: 12px; padding: 4px 10px; border-radius: 12px; font-weight: 600;">
                        ● Chờ ban quản lý duyệt
                      </span>
                    <?php elseif ($rev['status'] === 'rejected'): ?>
                      <span class="badge" style="background: #FFF1F0; color: #CF1322; border: 1px solid #FFA39E; font-size: 12px; padding: 4px 10px; border-radius: 12px; font-weight: 600;">
                        ● Bị từ chối
                      </span>
                    <?php else: ?>
                      <span class="badge" style="background: #F5F5F5; color: #595959; border: 1px solid #D9D9D9; font-size: 12px; padding: 4px 10px; border-radius: 12px; font-weight: 600;">
                        ● Tạm ẩn
                      </span>
                    <?php endif; ?>
                  </div>
                </div>

                <!-- Stars & Comment -->
                <div style="margin-top: 14px; padding-top: 12px; border-top: 1px dashed var(--color-border-subtle);">
                  <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <div style="color: #FADB14; font-size: 16px;">
                      <?= str_repeat('★', (int)$rev['rating']) . str_repeat('☆', 5 - (int)$rev['rating']) ?>
                    </div>
                    <span style="font-size: 12px; color: var(--color-text-muted);">
                      Ngày gửi: <?= format_date($rev['created_at'], 'H:i d/m/Y') ?>
                    </span>
                  </div>

                  <p style="font-size: 14.5px; line-height: 1.6; color: var(--color-text-main); margin-bottom: 10px;">
                    <?= nl2br(e($rev['comment'])) ?>
                  </p>

                  <!-- Rejection Reason if any -->
                  <?php if ($rev['status'] === 'rejected' && !empty($rev['rejection_reason'])): ?>
                    <div style="background: #FFF2F0; border-left: 3px solid #FF4D4F; padding: 8px 12px; border-radius: 0 4px 4px 0; font-size: 13px; color: #CF1322; margin-bottom: 10px;">
                      <strong>Lý do từ chối:</strong> <?= e($rev['rejection_reason']) ?>
                    </div>
                  <?php endif; ?>

                  <!-- Admin Reply if any -->
                  <?php if (!empty($rev['admin_reply'])): ?>
                    <div style="background: #FAF8F5; border-left: 3px solid var(--color-accent-gold); padding: 10px 14px; border-radius: 0 4px 4px 0; margin-top: 10px;">
                      <div style="font-size: 12px; font-weight: 700; color: var(--color-primary-dark); margin-bottom: 2px;">
                        🌸 Phản hồi từ Ban Quản Lý <?= e(config('app.name', 'TranLoc SPA')) ?>:
                      </div>
                      <div style="font-size: 13.5px; color: var(--color-text-main); line-height: 1.5;">
                        <?= nl2br(e($rev['admin_reply'])) ?>
                      </div>
                      <?php if (!empty($rev['replied_at'])): ?>
                        <div style="font-size: 11px; color: var(--color-text-muted); margin-top: 4px;">
                          <?= format_date($rev['replied_at'], 'H:i d/m/Y') ?>
                        </div>
                      <?php endif; ?>
                    </div>
                  <?php endif; ?>

                  <!-- Actions: Edit & Delete -->
                  <div style="display: flex; gap: 8px; margin-top: 12px; justify-content: flex-end;">
                    <button type="button" class="btn btn-outline btn-xs" 
                            onclick="openEditModal(<?= (int)$rev['id'] ?>, <?= (int)$rev['rating'] ?>, '<?= e(addslashes($rev['comment'])) ?>')"
                            style="font-size: 12px; padding: 4px 10px; border-radius: 4px;">
                      ✏️ Chỉnh sửa
                    </button>
                    <form method="POST" action="<?= base_url('reviews/' . $rev['id'] . '/delete') ?>" onsubmit="return confirm('Quý khách có chắc chắn muốn xóa đánh giá này không?');" style="margin: 0;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline btn-xs" style="font-size: 12px; padding: 4px 10px; border-radius: 4px; color: #CF1322; border-color: #FFA39E;">
                        🗑️ Xóa
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
              <div style="display: flex; justify-content: center; gap: 6px; margin-top: 24px;">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                  <a href="<?= base_url('account/reviews?tab=my_reviews' . (!empty($type) ? '&type=' . $type : '') . '&page=' . $p) ?>" 
                     class="btn btn-sm <?= $p === $currentPage ? 'btn-primary' : 'btn-outline' ?>" style="min-width: 36px; text-align: center;">
                    <?= $p ?>
                  </a>
                <?php endfor; ?>
              </div>
            <?php endif; ?>

          </div>
        <?php endif; ?>

      <!-- TAB 2: CHỜ ĐÁNH GIÁ (PENDING ITEMS) -->
      <?php else: ?>

        <?php if ($totalPending === 0): ?>
          <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 48px 24px; text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 12px;">🎉</div>
            <h3 style="font-family: var(--font-serif); font-size: 1.25rem; margin-bottom: 8px;">Tuyệt vời! Bạn không còn sản phẩm hay dịch vụ nào chưa đánh giá</h3>
            <p style="color: var(--color-text-muted); font-size: 14px; max-width: 440px; margin: 0 auto 20px;">
              Toàn bộ các đơn hàng đã nhận và lịch hẹn hoàn tất đều đã được ghi nhận đánh giá của bạn. Cảm ơn bạn đã luôn đồng hành cùng <?= e(config('app.name', 'TranLoc SPA')) ?>!
            </p>
            <a href="<?= base_url('services') ?>" class="btn btn-primary btn-sm">Khám phá thêm dịch vụ Spa →</a>
          </div>
        <?php else: ?>

          <!-- Dịch vụ Spa chờ đánh giá -->
          <?php if (!empty($pendingItems['services'])): ?>
            <div style="margin-bottom: 32px;">
              <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin-bottom: 14px; color: var(--color-primary-dark); display: flex; align-items: center; gap: 8px;">
                💆‍♀️ Dịch Vụ Spa Đã Hoàn Thành (<?= count($pendingItems['services']) ?>)
              </h3>
              <div style="display: flex; flex-direction: column; gap: 12px;">
                <?php foreach ($pendingItems['services'] as $ps): ?>
                  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-1); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div style="display: flex; gap: 14px; align-items: center;">
                      <img src="<?= e(service_image_url($ps['thumbnail'] ?? null)) ?>" 
                           alt="<?= e($ps['service_name']) ?>" 
                           style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle);">
                      <div>
                        <h4 style="font-size: 15px; margin: 0 0 4px; color: var(--color-primary-dark);">
                          <?= e($ps['service_name']) ?>
                        </h4>
                        <div style="font-size: 13px; color: var(--color-text-muted);">
                          Lịch hẹn: <strong>#<?= e($ps['appointment_code']) ?></strong> — Ngày thực hiện: <?= format_date($ps['appointment_date']) ?>
                        </div>
                      </div>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" 
                            onclick="openServiceModal(<?= (int)$ps['service_id'] ?>, <?= (int)$ps['appointment_id'] ?>, '<?= e(addslashes($ps['service_name'])) ?>')"
                            style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-weight: 600; padding: 8px 16px; border-radius: 4px;">
                      ⭐ Viết Đánh Giá
                    </button>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <!-- Sản phẩm mua đã giao chờ đánh giá -->
          <?php if (!empty($pendingItems['products'])): ?>
            <div>
              <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin-bottom: 14px; color: var(--color-primary-dark); display: flex; align-items: center; gap: 8px;">
                🧴 Sản Phẩm Mỹ Phẩm Đã Giao (<?= count($pendingItems['products']) ?>)
              </h3>
              <div style="display: flex; flex-direction: column; gap: 12px;">
                <?php foreach ($pendingItems['products'] as $pp): ?>
                  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-1); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div style="display: flex; gap: 14px; align-items: center;">
                      <img src="<?= e(product_image_url($pp['thumbnail'] ?? null)) ?>" 
                           alt="<?= e($pp['product_name']) ?>" 
                           style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border-subtle);">
                      <div>
                        <h4 style="font-size: 15px; margin: 0 0 4px; color: var(--color-primary-dark);">
                          <?= e($pp['product_name']) ?>
                        </h4>
                        <div style="font-size: 13px; color: var(--color-text-muted);">
                          Đơn hàng: <strong>#<?= e($pp['order_code']) ?></strong> — Đơn giá: <?= format_vnd($pp['unit_price']) ?>
                        </div>
                      </div>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" 
                            onclick="openProductModal(<?= (int)$pp['product_id'] ?>, <?= (int)$pp['order_item_id'] ?>, '<?= e(addslashes($pp['product_name'])) ?>')"
                            style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-weight: 600; padding: 8px 16px; border-radius: 4px;">
                      ⭐ Viết Đánh Giá
                    </button>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

        <?php endif; ?>

      <?php endif; ?>

    </div>
  </div>
</main>

<!-- MODAL ĐÁNH GIÁ SẢN PHẨM -->
<div id="productReviewModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; padding: 16px;">
  <div style="background: #FFFFFF; border-radius: 8px; width: 100%; max-width: 520px; padding: 24px; box-shadow: var(--shadow-2); position: relative;">
    <button type="button" onclick="closeProductModal()" style="position: absolute; right: 16px; top: 16px; background: none; border: none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
    <h3 style="font-family: var(--font-serif); font-size: 1.35rem; margin-top: 0; margin-bottom: 6px; color: var(--color-primary-dark);">
      Đánh Giá Sản Phẩm
    </h3>
    <p id="productModalName" style="color: var(--color-accent-gold); font-weight: 600; font-size: 14.5px; margin-bottom: 18px;"></p>

    <form method="POST" action="<?= base_url('reviews/product') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="product_id" id="prodModalId">
      <input type="hidden" name="order_item_id" id="prodModalOrderItemId">

      <div style="margin-bottom: 16px;">
        <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px;">Mức độ hài lòng của bạn:</label>
        <div style="display: flex; gap: 8px; font-size: 28px; cursor: pointer;" id="prodStarContainer">
          <span onclick="setStars('prod', 1)">★</span>
          <span onclick="setStars('prod', 2)">★</span>
          <span onclick="setStars('prod', 3)">★</span>
          <span onclick="setStars('prod', 4)">★</span>
          <span onclick="setStars('prod', 5)">★</span>
        </div>
        <input type="hidden" name="rating" id="prodRatingInput" value="5">
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">
          Nội dung nhận xét <span style="color: #CF1322;">*</span>
        </label>
        <textarea name="comment" required minlength="5" maxlength="1000" rows="4" 
                  placeholder="Hãy chia sẻ trải nghiệm mùi hương, kết cấu và cảm giác trên làn da sau khi dùng sản phẩm..."
                  style="width: 100%; padding: 10px 12px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-family: inherit; font-size: 14px;"></textarea>
        <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">Độ dài từ 5 đến 1000 ký tự.</div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" class="btn btn-outline btn-sm" onclick="closeProductModal()">Hủy</button>
        <button type="submit" class="btn btn-primary btn-sm" style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-weight: 600;">Gửi Đánh Giá</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL ĐÁNH GIÁ DỊCH VỤ -->
<div id="serviceReviewModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; padding: 16px;">
  <div style="background: #FFFFFF; border-radius: 8px; width: 100%; max-width: 520px; padding: 24px; box-shadow: var(--shadow-2); position: relative;">
    <button type="button" onclick="closeServiceModal()" style="position: absolute; right: 16px; top: 16px; background: none; border: none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
    <h3 style="font-family: var(--font-serif); font-size: 1.35rem; margin-top: 0; margin-bottom: 6px; color: var(--color-primary-dark);">
      Đánh Giá Trải Nghiệm Dịch Vụ
    </h3>
    <p id="serviceModalName" style="color: var(--color-primary); font-weight: 600; font-size: 14.5px; margin-bottom: 18px;"></p>

    <form method="POST" action="<?= base_url('reviews/service') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="service_id" id="srvModalId">
      <input type="hidden" name="appointment_id" id="srvModalAppointmentId">

      <div style="margin-bottom: 16px;">
        <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px;">Mức độ hài lòng của bạn:</label>
        <div style="display: flex; gap: 8px; font-size: 28px; cursor: pointer;" id="srvStarContainer">
          <span onclick="setStars('srv', 1)">★</span>
          <span onclick="setStars('srv', 2)">★</span>
          <span onclick="setStars('srv', 3)">★</span>
          <span onclick="setStars('srv', 4)">★</span>
          <span onclick="setStars('srv', 5)">★</span>
        </div>
        <input type="hidden" name="rating" id="srvRatingInput" value="5">
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">
          Nội dung nhận xét <span style="color: #CF1322;">*</span>
        </label>
        <textarea name="comment" required minlength="5" maxlength="1000" rows="4" 
                  placeholder="Chia sẻ về không gian, kỹ thuật trị liệu của chuyên viên và hiệu quả thư giãn sau buổi hẹn..."
                  style="width: 100%; padding: 10px 12px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-family: inherit; font-size: 14px;"></textarea>
        <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">Độ dài từ 5 đến 1000 ký tự.</div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" class="btn btn-outline btn-sm" onclick="closeServiceModal()">Hủy</button>
        <button type="submit" class="btn btn-primary btn-sm" style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-weight: 600;">Gửi Đánh Giá</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL CHỈNH SỬA ĐÁNH GIÁ (EDIT) -->
<div id="editReviewModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; padding: 16px;">
  <div style="background: #FFFFFF; border-radius: 8px; width: 100%; max-width: 520px; padding: 24px; box-shadow: var(--shadow-2); position: relative;">
    <button type="button" onclick="closeEditModal()" style="position: absolute; right: 16px; top: 16px; background: none; border: none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
    <h3 style="font-family: var(--font-serif); font-size: 1.35rem; margin-top: 0; margin-bottom: 6px; color: var(--color-primary-dark);">
      Chỉnh Sửa Đánh Giá
    </h3>
    <p style="color: var(--color-text-muted); font-size: 13.5px; margin-bottom: 18px;">
      Lưu ý: Sau khi cập nhật, đánh giá sẽ được gửi lại cho Ban Quản lý kiểm duyệt trước khi hiển thị công khai.
    </p>

    <form id="editReviewForm" method="POST" action="">
      <?= csrf_field() ?>

      <div style="margin-bottom: 16px;">
        <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px;">Mức độ hài lòng của bạn:</label>
        <div style="display: flex; gap: 8px; font-size: 28px; cursor: pointer;" id="editStarContainer">
          <span onclick="setStars('edit', 1)">★</span>
          <span onclick="setStars('edit', 2)">★</span>
          <span onclick="setStars('edit', 3)">★</span>
          <span onclick="setStars('edit', 4)">★</span>
          <span onclick="setStars('edit', 5)">★</span>
        </div>
        <input type="hidden" name="rating" id="editRatingInput" value="5">
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">
          Nội dung nhận xét <span style="color: #CF1322;">*</span>
        </label>
        <textarea name="comment" id="editCommentTextarea" required minlength="5" maxlength="1000" rows="4" 
                  style="width: 100%; padding: 10px 12px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-family: inherit; font-size: 14px;"></textarea>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" class="btn btn-outline btn-sm" onclick="closeEditModal()">Hủy</button>
        <button type="submit" class="btn btn-primary btn-sm" style="background: var(--color-primary-dark); border-color: var(--color-primary-dark); color: #FFF; font-weight: 600;">Lưu Thay Đổi</button>
      </div>
    </form>
  </div>
</div>

<script>
function setStars(prefix, count) {
  const container = document.getElementById(prefix + 'StarContainer');
  const input = document.getElementById(prefix + 'RatingInput');
  input.value = count;
  const stars = container.querySelectorAll('span');
  stars.forEach((star, idx) => {
    if (idx < count) {
      star.style.color = '#FADB14';
    } else {
      star.style.color = '#D9D9D9';
    }
  });
}

function openProductModal(productId, orderItemId, productName) {
  document.getElementById('prodModalId').value = productId;
  document.getElementById('prodModalOrderItemId').value = orderItemId;
  document.getElementById('productModalName').innerText = productName;
  setStars('prod', 5);
  document.getElementById('productReviewModal').style.display = 'flex';
}
function closeProductModal() {
  document.getElementById('productReviewModal').style.display = 'none';
}

function openServiceModal(serviceId, appointmentId, serviceName) {
  document.getElementById('srvModalId').value = serviceId;
  document.getElementById('srvModalAppointmentId').value = appointmentId;
  document.getElementById('serviceModalName').innerText = serviceName;
  setStars('srv', 5);
  document.getElementById('serviceReviewModal').style.display = 'flex';
}
function closeServiceModal() {
  document.getElementById('serviceReviewModal').style.display = 'none';
}

function openEditModal(reviewId, rating, comment) {
  const form = document.getElementById('editReviewForm');
  form.action = '<?= base_url('reviews/') ?>' + reviewId + '/update';
  setStars('edit', rating);
  document.getElementById('editCommentTextarea').value = comment;
  document.getElementById('editReviewModal').style.display = 'flex';
}
function closeEditModal() {
  document.getElementById('editReviewModal').style.display = 'none';
}
</script>
