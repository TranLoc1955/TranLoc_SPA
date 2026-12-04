<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <div style="margin-bottom: 4px;">
      <a href="<?= base_url('admin/services') ?>" style="color: var(--color-text-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
        ← Quay lại danh sách dịch vụ
      </a>
    </div>
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px; font-family: var(--font-heading); color: var(--color-primary-dark);">
      Chỉnh Sửa Dịch Vụ: <?= e($service['name']) ?>
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Mã dịch vụ: <strong><?= e($service['service_code']) ?></strong> · Cập nhật biểu phí, thời lượng và thông tin điều trị.
    </p>
  </div>
  <div class="page-actions">
    <a href="<?= base_url('admin/services/detail/' . $service['id']) ?>" class="btn btn-outline btn-sm">
      👁️ Xem Chi Tiết
    </a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div style="background-color: #FFF2F0; border: 1px solid #FFCCC7; padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 13.5px; max-width: 900px;">
    <strong>⚠️ Vui lòng kiểm tra lại thông tin sau:</strong>
    <ul style="margin: 6px 0 0 18px; padding: 0;">
      <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-xl); max-width: 900px; box-shadow: var(--shadow-sm);">
  <form method="POST" action="<?= base_url('admin/services/update/' . $service['id']) ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <!-- HÀNG 1: Mã dịch vụ & Tên dịch vụ -->
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-md); margin-bottom: var(--space-md);">
      <div>
        <label for="service_code" class="form-label" style="font-weight: 600; font-size: 13.5px;">Mã Dịch Vụ</label>
        <input 
          type="text" 
          id="service_code" 
          name="service_code" 
          class="form-control" 
          value="<?= e($old['service_code'] ?? $service['service_code']) ?>"
        >
      </div>

      <div>
        <label for="name" class="form-label" style="font-weight: 600; font-size: 13.5px;">
          Tên Dịch Vụ Spa <span style="color: #CF1322;">*</span>
        </label>
        <input 
          type="text" 
          id="name" 
          name="name" 
          class="form-control" 
          value="<?= e($old['name'] ?? $service['name']) ?>" 
          required 
          autofocus
        >
      </div>
    </div>

    <!-- HÀNG 2: Danh mục, Thời lượng, Giá dịch vụ -->
    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: var(--space-md); margin-bottom: var(--space-md);">
      <div>
        <label for="category_id" class="form-label" style="font-weight: 600; font-size: 13.5px;">
          Danh Mục <span style="color: #CF1322;">*</span>
        </label>
        <select id="category_id" name="category_id" class="form-control" required>
          <?php $currentCat = $old['category_id'] ?? $service['category_id']; ?>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= ((string)$currentCat === (string)$cat['id']) ? 'selected' : '' ?>>
              <?= e($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label for="duration_minutes" class="form-label" style="font-weight: 600; font-size: 13.5px;">
          Thời Lượng (Phút) <span style="color: #CF1322;">*</span>
        </label>
        <input 
          type="number" 
          id="duration_minutes" 
          name="duration_minutes" 
          class="form-control" 
          value="<?= e($old['duration_minutes'] ?? $service['duration_minutes']) ?>" 
          min="1" 
          step="5" 
          required
        >
      </div>

      <div>
        <label for="price" class="form-label" style="font-weight: 600; font-size: 13.5px;">
          Giá Liệu Trình (VNĐ) <span style="color: #CF1322;">*</span>
        </label>
        <input 
          type="number" 
          id="price" 
          name="price" 
          class="form-control" 
          value="<?= (int)($old['price'] ?? $service['price']) ?>" 
          min="1000" 
          step="10000" 
          required
        >
      </div>
    </div>

    <!-- HÀNG 3: Hình ảnh đại diện -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label class="form-label" style="font-weight: 600; font-size: 13.5px;">Hình Ảnh Đại Diện Dịch Vụ</label>
      
      <?php if (!empty($service['thumbnail'])): ?>
        <div style="display: flex; align-items: center; gap: var(--space-md); margin-bottom: var(--space-sm); padding: 10px; background: #FAF9F6; border: 1px solid var(--color-border-subtle); border-radius: 6px;">
          <img src="<?= e(service_image_url($service['thumbnail'])) ?>" alt="<?= e($service['name']) ?>" style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid var(--color-border-subtle);">
          <div style="font-size: 12.5px; color: var(--color-text-muted);">
            <div>Ảnh hiện tại đang sử dụng.</div>
            <div style="font-size: 11.5px; color: #888;">Tải ảnh mới bên dưới hoặc dán URL mới để cập nhật ảnh khác.</div>
          </div>
        </div>
      <?php endif; ?>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); align-items: center;">
        <div>
          <input 
            type="file" 
            name="thumbnail_file" 
            id="thumbnail_file" 
            class="form-control" 
            accept="image/jpeg,image/png,image/webp"
          >
          <div class="form-helper" style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">
            Tải ảnh từ máy tính (JPG, PNG, WEBP tối đa 5MB).
          </div>
        </div>
        <div>
          <input 
            type="text" 
            name="thumbnail" 
            id="thumbnail_url" 
            class="form-control" 
            placeholder="Hoặc URL hình ảnh (https://...)" 
            value="<?= e($old['thumbnail'] ?? $service['thumbnail']) ?>"
          >
        </div>
      </div>
    </div>

    <!-- HÀNG 4: Mô tả dịch vụ -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label for="description" class="form-label" style="font-weight: 600; font-size: 13.5px;">Mô Tả Liệu Trình</label>
      <textarea 
        id="description" 
        name="description" 
        class="form-control" 
        rows="3"
      ><?= e($old['description'] ?? $service['description']) ?></textarea>
    </div>

    <!-- HÀNG 5: Lợi ích & Chống chỉ định -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); margin-bottom: var(--space-md);">
      <div>
        <label for="benefits" class="form-label" style="font-weight: 600; font-size: 13.5px;">Lợi Ích Trị Liệu</label>
        <textarea 
          id="benefits" 
          name="benefits" 
          class="form-control" 
          rows="3"
        ><?= e($old['benefits'] ?? $service['benefits']) ?></textarea>
      </div>

      <div>
        <label for="contraindications" class="form-label" style="font-weight: 600; font-size: 13.5px;">Chống Chỉ Định Y Khoa</label>
        <textarea 
          id="contraindications" 
          name="contraindications" 
          class="form-control" 
          rows="3"
        ><?= e($old['contraindications'] ?? $service['contraindications']) ?></textarea>
      </div>
    </div>

    <!-- HÀNG 6: Quy trình các bước -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label for="steps_raw" class="form-label" style="font-weight: 600; font-size: 13.5px;">Quy Trình Các Bước Liệu Trình</label>
      <textarea 
        id="steps_raw" 
        name="steps_raw" 
        class="form-control" 
        rows="4" 
        placeholder="Nhập mỗi bước trên 1 dòng theo mẫu: Tiêu đề bước | Mô tả chi tiết"
      ><?= e($old['steps_raw'] ?? '') ?></textarea>
      <div class="form-helper" style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">
        Định dạng: <code>Bước 1: Tên bước | Mô tả chi tiết</code>
      </div>
    </div>

    <!-- HÀNG 7: Nổi bật & Trạng thái -->
    <div style="display: flex; gap: var(--space-xl); align-items: center; margin-bottom: var(--space-xl); background: #FAF9F6; padding: 12px 18px; border-radius: 6px; border: 1px solid var(--color-border-subtle); flex-wrap: wrap;">
      <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13.5px; font-weight: 600;">
        <?php $isFeatured = !empty($old['is_featured'] ?? $service['is_featured']); ?>
        <input 
          type="checkbox" 
          name="is_featured" 
          value="1" 
          <?= $isFeatured ? 'checked' : '' ?>
        >
        ⭐ Đánh dấu là Dịch Vụ Nổi Bật (Hiển thị trang chủ)
      </label>

      <div style="display: flex; align-items: center; gap: 8px; margin-left: auto;">
        <label for="status" style="font-size: 13px; font-weight: 600;">Trạng thái:</label>
        <select id="status" name="status" class="form-control" style="width: 170px;">
          <?php $currentStatus = $old['status'] ?? $service['status']; ?>
          <option value="active" <?= $currentStatus === 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
          <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : '' ?>>Tạm ngưng phục vụ</option>
        </select>
      </div>
    </div>

    <!-- Nút hành động -->
    <div style="display: flex; gap: var(--space-sm); justify-content: flex-end; border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-lg);">
      <a href="<?= base_url('admin/services') ?>" class="btn btn-outline" style="min-width: 120px; text-align: center;">
        Hủy Bỏ
      </a>
      <button type="submit" class="btn btn-primary" style="min-width: 170px;">
        Cập Nhật Dịch Vụ
      </button>
    </div>

  </form>
</div>
