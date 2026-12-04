<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
  <div>
    <!-- Breadcrumb -->
    <div style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 6px;">
      <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a> / 
      <a href="<?= base_url('admin/services') ?>">Quản lý dịch vụ</a> / 
      <span style="color: var(--color-primary-dark); font-weight: 600;">[<?= e($service['service_code']) ?>]</span>
    </div>
    <div style="display: flex; align-items: center; gap: 8px;">
      <h1 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-primary-dark); margin: 0;">
        <?= e($service['name']) ?>
      </h1>
      <?php if (!empty($service['is_featured'])): ?>
        <span style="font-size: 12px; background: #FFF7E6; color: #D48806; border: 1px solid #FFE58F; padding: 2px 8px; border-radius: 4px;">⭐ Nổi bật</span>
      <?php endif; ?>
    </div>
  </div>

  <div style="display: flex; gap: var(--space-xs); align-items: center;">
    <?php if ($service['status'] === 'active'): ?>
      <span class="badge badge-confirmed" style="background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F; padding: 6px 12px; font-size: 13px;">Hoạt động</span>
    <?php else: ?>
      <span class="badge badge-pending" style="background:#F5F5F5; color:#8C8C8C; border:1px solid #D9D9D9; padding: 6px 12px; font-size: 13px;">Tạm ngưng</span>
    <?php endif; ?>

    <a href="<?= base_url('admin/services/edit/' . $service['id']) ?>" class="btn btn-primary btn-sm">
      ✏️ Chỉnh Sửa
    </a>

    <a href="<?= base_url('admin/services') ?>" class="btn btn-outline btn-sm">
      &larr; Danh Sách
    </a>
  </div>
</div>

<!-- Flash Messages -->
<?php if ($success = flash_get('success') ?? flash('success')): ?>
  <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 13.5px;">
    ✅ <?= e($success) ?>
  </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-xl); align-items: flex-start;">
  
  <!-- CỘT TRÁI: TỔNG QUAN & HÌNH ẢNH -->
  <div style="display: flex; flex-direction: column; gap: var(--space-xl);">
    
    <!-- Card Tổng quan -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-sm);">
      <div style="margin-bottom: var(--space-lg); text-align: center;">
        <img 
          src="<?= e(service_image_url($service['thumbnail'])) ?>" 
          alt="<?= e($service['name']) ?>" 
          style="width: 100%; max-height: 280px; object-fit: cover; border-radius: 8px; border: 1px solid var(--color-border-subtle);"
        >
      </div>

      <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
        🌿 Thông Số Liệu Trình
      </h3>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); font-size: 13.5px; line-height: 1.8;">
        <div>
          <span style="color: var(--color-text-muted);">Mã dịch vụ:</span><br>
          <strong style="font-family: monospace; font-size: 14.5px;"><?= e($service['service_code']) ?></strong>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Danh mục phụ trách:</span><br>
          <span style="background: #F4EBE1; color: var(--color-primary-dark); padding: 2px 8px; border-radius: 4px; font-weight: 500;">
            <?= e($service['category_name']) ?>
          </span>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Thời lượng liệu trình:</span><br>
          <strong style="font-size: 15px; color: var(--color-primary-dark);">
            ⏱️ <?= format_duration((int)$service['duration_minutes']) ?>
          </strong>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Giá dịch vụ:</span><br>
          <strong style="font-size: 1.4rem; color: #CF1322; font-family: var(--font-heading);">
            <?= format_vnd($service['price']) ?>
          </strong>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Đánh giá chất lượng:</span><br>
          <span>⭐ <strong><?= number_format((float)$service['rating'], 1) ?>/5.0</strong> (<?= (int)$service['review_count'] ?> đánh giá)</span>
        </div>

        <div>
          <span style="color: var(--color-text-muted);">Tổng lượt khách đặt:</span><br>
          <strong><?= (int)$service['bookings_count'] ?> lượt đặt</strong>
        </div>

        <div style="grid-column: span 2;">
          <span style="color: var(--color-text-muted);">Đường dẫn tĩnh (Slug):</span><br>
          <code style="font-size: 12px; color: var(--color-text-muted);"><?= e($service['slug']) ?></code>
        </div>
      </div>
    </div>

    <!-- Card Quy trình các bước (Steps) -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-sm);">
      <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-md); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
        📋 Quy Trình Thực Hiện Từng Bước
      </h3>

      <?php
        $stepsList = [];
        if (!empty($service['steps'])) {
            $stepsList = is_string($service['steps']) ? json_decode($service['steps'], true) : $service['steps'];
        }
      ?>

      <?php if (!empty($stepsList) && is_array($stepsList)): ?>
        <div style="display: flex; flex-direction: column; gap: var(--space-md);">
          <?php foreach ($stepsList as $idx => $st): ?>
            <div style="display: flex; gap: var(--space-md); align-items: flex-start;">
              <div style="width: 28px; height: 28px; border-radius: 50%; background: var(--color-primary-dark); color: #fff; display: grid; place-content: center; font-size: 12px; font-weight: 700; flex-shrink: 0;">
                <?= (int)($st['step'] ?? ($idx + 1)) ?>
              </div>
              <div style="font-size: 13.5px; line-height: 1.6;">
                <strong style="color: var(--color-primary-dark); font-size: 14px;"><?= e($st['title'] ?? '') ?></strong>
                <p style="margin: 2px 0 0; color: var(--color-text-muted); font-size: 13px;"><?= e($st['desc'] ?? '') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p style="font-size: 13px; color: var(--color-text-muted); font-style: italic; margin: 0;">
          Chưa cấu hình các bước thực hiện chi tiết cho liệu trình này.
        </p>
      <?php endif; ?>
    </div>

  </div>

  <!-- CỘT PHẢI: MÔ TẢ, LỢI ÍCH, CHỐNG CHỈ ĐỊNH & THAO TÁC -->
  <div style="display: flex; flex-direction: column; gap: var(--space-xl);">

    <!-- Mô tả chi tiết -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-sm);">
      <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-primary-dark); margin-bottom: var(--space-sm); padding-bottom: var(--space-xs); border-bottom: 1px solid var(--color-border-subtle);">
        📖 Giới Thiệu Liệu Trình
      </h3>
      <p style="font-size: 13.5px; line-height: 1.7; color: var(--color-text-main); margin: 0;">
        <?= nl2br(e($service['description'] ?: 'Chưa có mô tả cho dịch vụ này.')) ?>
      </p>
    </div>

    <!-- Lợi ích trị liệu -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-sm);">
      <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: #2E7D32; margin-bottom: var(--space-sm); padding-bottom: var(--space-xs); border-bottom: 1px solid #B7EB8F;">
        ✨ Lợi Ích Trị Liệu Sức Khỏe & Làn Da
      </h3>
      <p style="font-size: 13.5px; line-height: 1.7; color: #274916; margin: 0;">
        <?= nl2br(e($service['benefits'] ?: 'Chưa cập nhật thông tin lợi ích trị liệu.')) ?>
      </p>
    </div>

    <!-- Chống chỉ định y khoa -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-sm);">
      <h3 style="font-family: var(--font-heading); font-size: 1.15rem; color: #CF1322; margin-bottom: var(--space-sm); padding-bottom: var(--space-xs); border-bottom: 1px solid #FFA39E;">
        ⚠️ Chống Chỉ Định Y Khoa & Cảnh Báo
      </h3>
      <p style="font-size: 13.5px; line-height: 1.7; color: #820014; margin: 0;">
        <?= nl2br(e($service['contraindications'] ?: 'Không có chống chỉ định đặc biệt.')) ?>
      </p>
    </div>

    <!-- Card Safe-Delete & Thao tác quản lý -->
    <div class="card" style="background: #FAF9F6; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg);">
      <h4 style="font-size: 1rem; color: var(--color-primary-dark); margin-bottom: var(--space-sm);">
        🔒 Chính Sách Bảo Toàn Lịch Sử (Safe-Delete)
      </h4>
      <div style="font-size: 13px; line-height: 1.6; color: var(--color-text-muted); margin-bottom: var(--space-md);">
        <?php if ($hasBookingHistory): ?>
          <div style="background: #FFF7E6; border: 1px solid #FFD591; padding: 10px 14px; border-radius: 4px; color: #D46B08;">
            🛡️ Dịch vụ này <strong>đã có lịch sử đặt hẹn</strong> của khách hàng. Nếu xóa, hệ thống sẽ tự động chuyển sang <strong>Tạm ngưng phục vụ (Inactive)</strong> để bảo toàn snapshot kế toán và dữ liệu lịch hẹn cũ.
          </div>
        <?php else: ?>
          <div>Dịch vụ này chưa có lịch hẹn phát sinh nào, có thể xóa hoàn toàn khỏi cơ sở dữ liệu nếu cần.</div>
        <?php endif; ?>
      </div>

      <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap;">
        <!-- Bật/Tắt Trạng thái -->
        <form action="<?= base_url('admin/services/toggle-status/' . $service['id']) ?>" method="POST" style="flex: 1;">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center;">
            <?= $service['status'] === 'active' ? 'Ẩn Dịch Vụ (Inactive)' : 'Kích Hoạt Dịch Vụ' ?>
          </button>
        </form>

        <!-- Xóa Dịch vụ -->
        <form action="<?= base_url('admin/services/delete/' . $service['id']) ?>" method="POST" style="flex: 1;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa dịch vụ [<?= e(addslashes($service['name'])) ?>]?');">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center; color: #CF1322; border-color: #FFA39E;">
            Xóa Dịch Vụ
          </button>
        </form>
      </div>
    </div>

  </div>

</div>
