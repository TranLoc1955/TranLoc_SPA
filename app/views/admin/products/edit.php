<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <div style="margin-bottom: 4px;">
      <a href="<?= base_url('admin/products') ?>" style="color: var(--color-text-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
        ← Quay lại danh sách sản phẩm
      </a>
    </div>
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px;">
      Chỉnh Sửa Sản Phẩm: <?= e($product['name'] ?? '') ?>
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Mã SKU: <strong style="color: var(--color-primary-dark);"><?= e($product['sku'] ?? '') ?></strong> &bull;
      Slug: <code style="background: #F0F2F0; padding: 2px 6px; border-radius: 3px; font-size: 12px;"><?= e($product['slug'] ?? '') ?></code>
    </p>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div style="background-color: #FFF2F0; border: 1px solid #FFCCC7; padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 13.5px;">
    <strong>⚠️ Vui lòng kiểm tra lại các thông tin sau:</strong>
    <ul style="margin: 6px 0 0 18px; padding: 0;">
      <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="POST" action="<?= base_url('admin/products/update/' . $product['id']) ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-xl); align-items: start;">
    <!-- CỘT TRÁI: THÔNG TIN CHÍNH -->
    <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
      <!-- Thông tin nhận diện & định giá -->
      <div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-xl);">
        <h3 style="font-size: 1.1rem; margin-bottom: var(--space-lg); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle); color: var(--color-primary-dark);">
          1. Thông Tin Nhận Diện & Định Giá
        </h3>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-md);">
          <div class="form-group <?= isset($errors['sku']) ? 'has-error' : '' ?>">
            <label for="sku" class="form-label">Mã SKU <span class="required">*</span></label>
            <input 
              type="text" 
              id="sku" 
              name="sku" 
              class="form-input" 
              value="<?= e($old['sku'] ?? $product['sku'] ?? '') ?>" 
              required
            >
            <?php if (isset($errors['sku'])): ?>
              <span class="form-error"><?= e($errors['sku']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= isset($errors['name']) ? 'has-error' : '' ?>">
            <label for="name" class="form-label">Tên sản phẩm <span class="required">*</span></label>
            <input 
              type="text" 
              id="name" 
              name="name" 
              class="form-input" 
              value="<?= e($old['name'] ?? $product['name'] ?? '') ?>" 
              required
            >
            <?php if (isset($errors['name'])): ?>
              <span class="form-error"><?= e($errors['name']) ?></span>
            <?php endif; ?>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: var(--space-md); margin-top: var(--space-md);">
          <div class="form-group <?= isset($errors['category_id']) ? 'has-error' : '' ?>">
            <label for="category_id" class="form-label">Danh mục <span class="required">*</span></label>
            <?php $selCat = (string)($old['category_id'] ?? $product['category_id'] ?? ''); ?>
            <select id="category_id" name="category_id" class="form-select" required>
              <option value="">-- Chọn danh mục --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $selCat === (string)$cat['id'] ? 'selected' : '' ?>>
                  <?= e($cat['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category_id'])): ?>
              <span class="form-error"><?= e($errors['category_id']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= isset($errors['price']) ? 'has-error' : '' ?>">
            <label for="price" class="form-label">Giá bán (VNĐ) <span class="required">*</span></label>
            <input 
              type="number" 
              id="price" 
              name="price" 
              class="form-input" 
              value="<?= e($old['price'] ?? $product['price'] ?? '') ?>" 
              min="0" 
              step="1000" 
              required
            >
            <?php if (isset($errors['price'])): ?>
              <span class="form-error"><?= e($errors['price']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= isset($errors['original_price']) ? 'has-error' : '' ?>">
            <label for="original_price" class="form-label">Giá niêm yết / Gốc</label>
            <input 
              type="number" 
              id="original_price" 
              name="original_price" 
              class="form-input" 
              placeholder="Để trống nếu không giảm giá" 
              value="<?= e($old['original_price'] ?? $product['original_price'] ?? '') ?>" 
              min="0" 
              step="1000"
            >
            <?php if (isset($errors['original_price'])): ?>
              <span class="form-error"><?= e($errors['original_price']) ?></span>
            <?php endif; ?>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); margin-top: var(--space-md);">
          <div class="form-group <?= isset($errors['stock_quantity']) ? 'has-error' : '' ?>">
            <label for="stock_quantity" class="form-label">Số lượng tồn kho <span class="required">*</span></label>
            <input 
              type="number" 
              id="stock_quantity" 
              name="stock_quantity" 
              class="form-input" 
              value="<?= (int)($old['stock_quantity'] ?? $product['stock_quantity'] ?? 0) ?>" 
              min="0" 
              required
            >
            <?php if (isset($errors['stock_quantity'])): ?>
              <span class="form-error"><?= e($errors['stock_quantity']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group" style="display: flex; flex-direction: column; justify-content: center; margin-top: 18px;">
            <?php $isFeat = !empty($old['is_featured'] ?? $product['is_featured']); ?>
            <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px;">
              <input 
                type="checkbox" 
                name="is_featured" 
                value="1" 
                <?= $isFeat ? 'checked' : '' ?>
                style="width: 18px; height: 18px; accent-color: var(--color-primary-dark);"
              >
              <strong>Gắn nhãn Sản Phẩm Nổi Bật</strong>
            </label>
            <small style="color: var(--color-text-muted); font-size: 12px; margin-left: 26px;">Sẽ được ưu tiên hiển thị tại trang chủ và danh sách nổi bật.</small>
          </div>
        </div>
      </div>

      <!-- Mô tả & Hướng dẫn sử dụng -->
      <div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-xl);">
        <h3 style="font-size: 1.1rem; margin-bottom: var(--space-lg); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle); color: var(--color-primary-dark);">
          2. Chi Tiết Sản Phẩm & Thành Phần
        </h3>

        <div class="form-group">
          <label for="description" class="form-label">Mô tả tổng quan sản phẩm</label>
          <textarea 
            id="description" 
            name="description" 
            class="form-textarea" 
            rows="5" 
            placeholder="Giới thiệu công dụng chính, mùi hương, kết cấu và trải nghiệm khi sử dụng..."
          ><?= e($old['description'] ?? $product['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group" style="margin-top: var(--space-md);">
          <label for="ingredients" class="form-label">Thành phần chi tiết (Ingredients)</label>
          <textarea 
            id="ingredients" 
            name="ingredients" 
            class="form-textarea" 
            rows="3" 
            placeholder="Ví dụ: Lavandula Angustifolia Oil, Jojoba Seed Oil, Tocopherol (Vitamin E), Tinh dầu Tràm Trà hữu cơ..."
          ><?= e($old['ingredients'] ?? $product['ingredients'] ?? '') ?></textarea>
        </div>

        <div class="form-group" style="margin-top: var(--space-md);">
          <label for="usage_instructions" class="form-label">Hướng dẫn sử dụng & Lưu ý (Usage)</label>
          <textarea 
            id="usage_instructions" 
            name="usage_instructions" 
            class="form-textarea" 
            rows="3" 
            placeholder="Ví dụ: Nhỏ 2-3 giọt vào lòng bàn tay xoa nhẹ rồi vỗ đều lên da mặt sau bước làm sạch. Dùng ban đêm."
          ><?= e($old['usage_instructions'] ?? $product['usage_instructions'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- CỘT PHẢI: HÌNH ẢNH & XUẤT BẢN -->
    <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
      <!-- Hình ảnh sản phẩm -->
      <div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-xl);">
        <h3 style="font-size: 1.1rem; margin-bottom: var(--space-md); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle); color: var(--color-primary-dark);">
          Ảnh Đại Diện (Thumbnail)
        </h3>

        <!-- Khung Preview Ảnh -->
        <div style="text-align: center; margin-bottom: var(--space-md);">
          <img 
            id="thumbPreview" 
            src="<?= product_image_url($product['thumbnail'] ?? null) ?>" 
            alt="Thumbnail sản phẩm" 
            style="width: 100%; max-height: 220px; object-fit: contain; background: #FAF9F6; border: 1px dashed var(--color-border-subtle); border-radius: var(--radius-sm); padding: 8px;"
            onerror="this.src='<?= product_image_url(null) ?>';"
          >
          <?php if (!empty($product['thumbnail'])): ?>
            <div style="font-size: 11.5px; color: var(--color-text-muted); margin-top: 6px; word-break: break-all;">
              Hiện tại: <?= e($product['thumbnail']) ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Tải lên từ máy -->
        <div class="form-group <?= isset($errors['thumbnail']) ? 'has-error' : '' ?>">
          <label for="thumbnail_file" class="form-label">Tải tệp ảnh mới (nếu muốn thay thế)</label>
          <input 
            type="file" 
            id="thumbnail_file" 
            name="thumbnail_file" 
            class="form-input" 
            style="padding-top: 10px; height: auto;" 
            accept="image/jpeg,image/png,image/webp,image/gif"
            onchange="previewUploadedImage(this)"
          >
          <?php if (isset($errors['thumbnail'])): ?>
            <span class="form-error"><?= e($errors['thumbnail']) ?></span>
          <?php else: ?>
            <small style="color: var(--color-text-muted); font-size: 12px; margin-top: 4px;">Để trống nếu muốn giữ nguyên ảnh hiện tại.</small>
          <?php endif; ?>
        </div>

        <!-- Hoặc nhập link ảnh bên ngoài -->
        <div class="form-group" style="margin-top: var(--space-md);">
          <label for="image_url" class="form-label">Hoặc nhập link URL ảnh mới</label>
          <input 
            type="url" 
            id="image_url" 
            name="image_url" 
            class="form-input" 
            placeholder="https://images.unsplash.com/..." 
            value="<?= e($old['image_url'] ?? '') ?>"
            onchange="previewUrlImage(this.value)"
          >
        </div>
      </div>

      <!-- Xuất bản & Lưu -->
      <div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-xl);">
        <h3 style="font-size: 1.1rem; margin-bottom: var(--space-md); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border-subtle); color: var(--color-primary-dark);">
          Trạng Thái & Lưu
        </h3>

        <div class="form-group">
          <label for="status" class="form-label">Trạng thái kinh doanh</label>
          <?php $curSt = $old['status'] ?? $product['status'] ?? 'active'; ?>
          <select id="status" name="status" class="form-select">
            <option value="active" <?= $curSt === 'active' ? 'selected' : '' ?>>● Đang kinh doanh (Hiển thị)</option>
            <option value="inactive" <?= $curSt === 'inactive' ? 'selected' : '' ?>>○ Tạm dừng kinh doanh (Ẩn)</option>
          </select>
        </div>

        <div style="margin-top: var(--space-lg); display: flex; flex-direction: column; gap: 8px;">
          <button type="submit" class="btn btn-primary btn-block">
            💾 Cập Nhật Sản Phẩm
          </button>
          <a href="<?= base_url('admin/products') ?>" class="btn btn-outline btn-block" style="text-align: center;">
            Hủy Bỏ
          </a>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  function previewUploadedImage(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('thumbPreview').src = e.target.result;
      }
      reader.readAsDataURL(input.files[0]);
    }
  }

  function previewUrlImage(url) {
    if (url && url.trim().length > 0) {
      document.getElementById('thumbPreview').src = url;
    }
  }
</script>
