<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <div style="margin-bottom: 4px;">
      <a href="<?= base_url('admin/service-categories') ?>" style="color: var(--color-text-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
        ← Quay lại danh sách danh mục
      </a>
    </div>
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px; font-family: var(--font-heading); color: var(--color-primary-dark);">
      Chỉnh Sửa Danh Mục: <?= e($category['name']) ?>
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Cập nhật tên, đường dẫn, mô tả và thứ tự hiển thị của nhóm dịch vụ.
    </p>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div style="background-color: #FFF2F0; border: 1px solid #FFCCC7; padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 13.5px; max-width: 760px;">
    <strong>⚠️ Vui lòng kiểm tra lại thông tin sau:</strong>
    <ul style="margin: 6px 0 0 18px; padding: 0;">
      <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-xl); max-width: 760px; box-shadow: var(--shadow-sm);">
  <form method="POST" action="<?= base_url('admin/service-categories/update/' . $category['id']) ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <!-- Tên danh mục -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label for="name" class="form-label" style="font-weight: 600; font-size: 13.5px;">
        Tên danh mục dịch vụ <span style="color: #CF1322;">*</span>
      </label>
      <input 
        type="text" 
        id="name" 
        name="name" 
        class="form-control" 
        value="<?= e($old['name'] ?? $category['name']) ?>" 
        required 
        autofocus
      >
    </div>

    <!-- Slug -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label for="slug" class="form-label" style="font-weight: 600; font-size: 13.5px;">
        Đường dẫn Slug
      </label>
      <input 
        type="text" 
        id="slug" 
        name="slug" 
        class="form-control" 
        value="<?= e($old['slug'] ?? $category['slug']) ?>"
      >
    </div>

    <!-- Mô tả danh mục -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label for="description" class="form-label" style="font-weight: 600; font-size: 13.5px;">Mô tả danh mục</label>
      <textarea 
        id="description" 
        name="description" 
        class="form-control" 
        rows="3"
      ><?= e($old['description'] ?? $category['description']) ?></textarea>
    </div>

    <!-- Ảnh đại diện hiện tại & Upload ảnh mới -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label class="form-label" style="font-weight: 600; font-size: 13.5px;">Hình ảnh đại diện</label>
      
      <?php if (!empty($category['image'])): ?>
        <div style="display: flex; align-items: center; gap: var(--space-md); margin-bottom: var(--space-sm); padding: 10px; background: #FAF9F6; border: 1px solid var(--color-border-subtle); border-radius: 6px;">
          <img src="<?= e(service_image_url($category['image'])) ?>" alt="<?= e($category['name']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid var(--color-border-subtle);">
          <div style="font-size: 12.5px; color: var(--color-text-muted);">
            <div>Ảnh hiện tại đang sử dụng.</div>
            <div style="font-size: 11.5px; color: #888;">Tải ảnh mới bên dưới nếu muốn thay thế ảnh này.</div>
          </div>
        </div>
      <?php endif; ?>

      <input 
        type="file" 
        id="image" 
        name="image" 
        class="form-control" 
        accept="image/jpeg,image/png,image/webp"
      >
      <div style="margin-top: 6px;">
        <input 
          type="text" 
          name="image_url" 
          class="form-control" 
          placeholder="Hoặc dán URL hình ảnh mới (https://...)" 
          value="<?= e($old['image_url'] ?? '') ?>"
        >
      </div>
    </div>

    <!-- Thứ tự & Trạng thái -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); margin-bottom: var(--space-xl);">
      <div>
        <label for="display_order" class="form-label" style="font-weight: 600; font-size: 13.5px;">Thứ tự hiển thị</label>
        <input 
          type="number" 
          id="display_order" 
          name="display_order" 
          class="form-control" 
          value="<?= e($old['display_order'] ?? $category['display_order']) ?>" 
          min="0"
        >
      </div>

      <div>
        <label for="status" class="form-label" style="font-weight: 600; font-size: 13.5px;">Trạng thái hoạt động</label>
        <select id="status" name="status" class="form-control">
          <?php $currentStatus = $old['status'] ?? $category['status']; ?>
          <option value="active" <?= $currentStatus === 'active' ? 'selected' : '' ?>>Đang hoạt động (Hiển thị)</option>
          <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : '' ?>>Tạm ẩn</option>
        </select>
      </div>
    </div>

    <!-- Nút hành động -->
    <div style="display: flex; gap: var(--space-sm); justify-content: flex-end; border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-lg);">
      <a href="<?= base_url('admin/service-categories') ?>" class="btn btn-outline" style="min-width: 120px; text-align: center;">
        Hủy Bỏ
      </a>
      <button type="submit" class="btn btn-primary" style="min-width: 160px;">
        Cập Nhật Danh Mục
      </button>
    </div>

  </form>
</div>
