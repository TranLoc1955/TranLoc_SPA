<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
  <div>
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
      <a href="<?= base_url('admin/reviews') ?>" style="color: var(--color-primary); font-size: 13.5px; text-decoration: none;">
        ← Quay lại danh sách đánh giá
      </a>
    </div>
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <h1 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-primary-dark); margin: 0;">
        Chi Tiết Đánh Giá #<?= (int)$review['id'] ?>
      </h1>
      <?php if ($review['status'] === 'approved'): ?>
        <span style="background: #E6F7ED; color: #237804; border: 1px solid #B7EB8F; font-size: 12px; padding: 3px 10px; border-radius: 12px; font-weight: 600;">
          ● Đã phê duyệt (Approved)
        </span>
      <?php elseif ($review['status'] === 'pending'): ?>
        <span style="background: #FFFBE6; color: #D48806; border: 1px solid #FFE58F; font-size: 12px; padding: 3px 10px; border-radius: 12px; font-weight: 600;">
          ● Chờ kiểm duyệt (Pending)
        </span>
      <?php elseif ($review['status'] === 'rejected'): ?>
        <span style="background: #FFF1F0; color: #CF1322; border: 1px solid #FFA39E; font-size: 12px; padding: 3px 10px; border-radius: 12px; font-weight: 600;">
          ● Đã từ chối (Rejected)
        </span>
      <?php else: ?>
        <span style="background: #F5F5F5; color: #595959; border: 1px solid #D9D9D9; font-size: 12px; padding: 3px 10px; border-radius: 12px; font-weight: 600;">
          ● Đang ẩn (Hidden)
        </span>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Flash Messages -->
<?php if ($success = flash_get('success')): ?>
  <div class="alert alert-success" style="margin-bottom: var(--space-lg); display: flex; align-items: center; gap: 8px; background: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: 4px; color: #274916;">
    <span>✅ <?= e($success) ?></span>
  </div>
<?php endif; ?>

<?php if ($error = flash_get('error')): ?>
  <div class="alert alert-danger" style="margin-bottom: var(--space-lg); display: flex; align-items: center; gap: 8px; background: #FFF1F0; border: 1px solid #FFA39E; padding: 12px 16px; border-radius: 4px; color: #CF1322;">
    <span>❌ <?= e($error) ?></span>
  </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">

  <!-- LEFT COLUMN: REVIEW CONTENT & MODERATION -->
  <div style="display: flex; flex-direction: column; gap: 24px;">

    <!-- Card 1: Review Body & Stars -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.15rem; color: var(--color-primary-dark); margin-top: 0; margin-bottom: 16px; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 10px;">
        1. Nội Dung Đánh Giá Của Khách Hàng
      </h3>

      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
        <div style="color: #FADB14; font-size: 24px;">
          <?= str_repeat('★', (int)$review['rating']) . str_repeat('☆', 5 - (int)$review['rating']) ?>
        </div>
        <strong style="font-size: 1.2rem; color: var(--color-primary-dark);">
          <?= (int)$review['rating'] ?> / 5 sao
        </strong>
      </div>

      <div style="background: #FAF9F6; border-left: 4px solid var(--color-accent-gold); padding: 16px 20px; border-radius: 0 4px 4px 0; margin-bottom: 16px;">
        <p style="font-size: 15px; line-height: 1.7; color: var(--color-text-main); margin: 0; white-space: pre-line;">
          <?= e($review['comment']) ?>
        </p>
      </div>

      <div style="display: flex; justify-content: space-between; font-size: 13px; color: var(--color-text-muted);">
        <span>Thời điểm gửi: <strong><?= format_date($review['created_at'], 'H:i:s d/m/Y') ?></strong></span>
        <?php if (!empty($review['updated_at'])): ?>
          <span>Cập nhật gần nhất: <strong><?= format_date($review['updated_at'], 'H:i:s d/m/Y') ?></strong></span>
        <?php endif; ?>
      </div>
    </div>

    <!-- Card 2: Rejection Reason (If Rejected) -->
    <?php if ($review['status'] === 'rejected' && !empty($review['rejection_reason'])): ?>
      <div class="card" style="background: #FFF1F0; border: 1px solid #FFA39E; border-radius: var(--radius-md); padding: 20px;">
        <h4 style="color: #CF1322; margin-top: 0; margin-bottom: 8px; font-size: 1rem;">
          ❌ Đánh giá này đã bị từ chối phê duyệt
        </h4>
        <div style="font-size: 14px; color: #555;">
          <strong>Lý do từ chối:</strong> <?= e($review['rejection_reason']) ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Card 3: Admin Reply Section -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.15rem; color: var(--color-primary-dark); margin-top: 0; margin-bottom: 16px; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 10px;">
        2. Phản Hồi Từ Ban Quản Lý Spa
      </h3>

      <?php if (!empty($review['admin_reply'])): ?>
        <div style="background: #FAF8F5; border-left: 4px solid var(--color-primary); padding: 16px 20px; border-radius: 0 4px 4px 0; margin-bottom: 16px;">
          <div style="font-size: 12px; font-weight: 700; color: var(--color-primary); margin-bottom: 4px;">
            🌸 ĐÃ PHẢN HỒI (Hiển thị công khai)
          </div>
          <div style="font-size: 14.5px; line-height: 1.6; color: var(--color-text-main);">
            <?= nl2br(e($review['admin_reply'])) ?>
          </div>
          <?php if (!empty($review['replied_at'])): ?>
            <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 6px;">
              Thời gian phản hồi: <?= format_date($review['replied_at'], 'H:i:s d/m/Y') ?>
            </div>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <p style="font-size: 13.5px; color: var(--color-text-muted); margin-bottom: 16px;">
          Chưa có phản hồi chính thức nào cho đánh giá này.
        </p>
      <?php endif; ?>

      <form method="POST" action="<?= base_url('admin/reviews/' . $review['id'] . '/reply') ?>">
        <?= csrf_field() ?>
        <div style="margin-bottom: 12px;">
          <label style="display: block; font-weight: 600; font-size: 13.5px; margin-bottom: 6px;">
            <?= !empty($review['admin_reply']) ? 'Cập nhật lại nội dung phản hồi:' : 'Nhập nội dung phản hồi mới:' ?>
          </label>
          <textarea name="admin_reply" required rows="3" style="width: 100%; padding: 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13.5px;"><?= e($review['admin_reply'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-sm" style="font-weight: 600;">
          <?= !empty($review['admin_reply']) ? 'Lưu Phản Hồi Mới' : 'Gửi Phản Hồi Công Khai' ?>
        </button>
      </form>
    </div>

    <!-- Card 4: Moderation Actions Bar -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.15rem; color: var(--color-primary-dark); margin-top: 0; margin-bottom: 16px; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 10px;">
        3. Thao Tác Kiểm Duyệt Trạng Thái
      </h3>

      <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        
        <!-- Approve Action -->
        <?php if ($review['status'] !== 'approved'): ?>
          <form method="POST" action="<?= base_url('admin/reviews/' . $review['id'] . '/approve') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm" style="background: #389E0D; color: #FFF; font-weight: 600; padding: 8px 16px; border: none; border-radius: 4px;">
              ✓ Phê Duyệt Đánh Giá
            </button>
          </form>
        <?php endif; ?>

        <!-- Hide Action -->
        <?php if ($review['status'] === 'approved'): ?>
          <form method="POST" action="<?= base_url('admin/reviews/' . $review['id'] . '/hide') ?>" onsubmit="return confirm('Bạn có chắc chắn muốn ẩn đánh giá này khỏi trang công khai?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm" style="background: #8C8C8C; color: #FFF; font-weight: 600; padding: 8px 16px; border: none; border-radius: 4px;">
              🚫 Ẩn Đánh Giá
            </button>
          </form>
        <?php endif; ?>

        <!-- Reject Action Trigger -->
        <?php if ($review['status'] !== 'rejected'): ?>
          <button type="button" class="btn btn-sm" onclick="document.getElementById('rejectBox').style.display = 'block'" style="background: #CF1322; color: #FFF; font-weight: 600; padding: 8px 16px; border: none; border-radius: 4px;">
            ✕ Từ Chối Đánh Giá
          </button>
        <?php endif; ?>

      </div>

      <!-- Reject Input Box (Toggled) -->
      <div id="rejectBox" style="display: none; margin-top: 18px; padding-top: 18px; border-top: 1px dashed var(--color-border-subtle);">
        <form method="POST" action="<?= base_url('admin/reviews/' . $review['id'] . '/reject') ?>">
          <?= csrf_field() ?>
          <div style="margin-bottom: 12px;">
            <label style="display: block; font-weight: 600; font-size: 13.5px; margin-bottom: 6px; color: #CF1322;">
              Lý do từ chối đánh giá <span style="color: #CF1322;">*</span>
            </label>
            <textarea name="rejection_reason" required rows="2" placeholder="Nhập lý do từ chối..." style="width: 100%; padding: 8px 10px; border: 1px solid #FFA39E; border-radius: 4px; font-size: 13.5px;"></textarea>
          </div>
          <div style="display: flex; gap: 8px;">
            <button type="button" class="btn btn-outline btn-xs" onclick="document.getElementById('rejectBox').style.display = 'none'">Hủy</button>
            <button type="submit" class="btn btn-sm" style="background: #CF1322; color: #FFF; font-weight: 600; border: none; border-radius: 4px;">
              Xác Nhận Từ Chối
            </button>
          </div>
        </form>
      </div>

    </div>

  </div>

  <!-- RIGHT COLUMN: METADATA & LINKED OBJECTS -->
  <div style="display: flex; flex-direction: column; gap: 24px;">

    <!-- Card: Customer Info -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.1rem; color: var(--color-primary-dark); margin-top: 0; margin-bottom: 12px; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px;">
        Thông Tin Khách Hàng
      </h3>
      <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13.5px;">
        <div>Họ và tên: <strong style="color: var(--color-primary-dark);"><?= e($review['customer_name'] ?? 'Khách hàng') ?></strong></div>
        <div>Email: <span><?= e($review['customer_email'] ?? 'N/A') ?></span></div>
        <div>Mã khách hàng: <code>#<?= (int)$review['user_id'] ?></code></div>
      </div>
    </div>

    <!-- Card: Linked Target Object -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-sm);">
      <h3 style="font-size: 1.1rem; color: var(--color-primary-dark); margin-top: 0; margin-bottom: 12px; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px;">
        Đối Tượng Được Đánh Giá
      </h3>

      <?php if ($review['reviewable_type'] === 'product'): ?>
        <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13.5px;">
          <div>Loại hình: <span style="font-weight: 700; color: var(--color-accent-gold);">🧴 MỸ PHẨM HỮU CƠ</span></div>
          <div>Tên sản phẩm: <strong><?= e($review['product_name']) ?></strong></div>
          <div>Mã đơn hàng liên kết: 
            <?php if (!empty($review['order_code'])): ?>
              <span style="font-weight: 600; color: var(--color-primary-dark);">#<?= e($review['order_code']) ?></span>
            <?php else: ?>
              <em>Không có</em>
            <?php endif; ?>
          </div>
          <?php if (!empty($review['product_slug'])): ?>
            <div style="margin-top: 6px;">
              <a href="<?= base_url('products/' . $review['product_slug']) ?>" target="_blank" style="font-size: 12.5px; color: var(--color-primary);">
                Xem trang sản phẩm công khai ↗
              </a>
            </div>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13.5px;">
          <div>Loại hình: <span style="font-weight: 700; color: var(--color-primary);">💆‍♀️ LIỆU TRÌNH DỊCH VỤ SPA</span></div>
          <div>Tên dịch vụ: <strong><?= e($review['service_name']) ?></strong></div>
          <div>Mã lịch hẹn liên kết: 
            <?php if (!empty($review['appointment_code'])): ?>
              <a href="<?= base_url('admin/appointments/' . $review['appointment_id']) ?>" style="font-weight: 600; color: var(--color-primary);">
                #<?= e($review['appointment_code']) ?> ↗
              </a>
            <?php else: ?>
              <em>Không có</em>
            <?php endif; ?>
          </div>
          <?php if (!empty($review['service_slug'])): ?>
            <div style="margin-top: 6px;">
              <a href="<?= base_url('services/' . $review['service_slug']) ?>" target="_blank" style="font-size: 12.5px; color: var(--color-primary);">
                Xem trang dịch vụ công khai ↗
              </a>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>

</div>
