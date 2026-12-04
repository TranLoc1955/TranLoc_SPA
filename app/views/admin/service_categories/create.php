<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <div style="margin-bottom: 4px;">
      <a href="<?= base_url('admin/service-categories') ?>" style="color: var(--color-text-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
        ← Quay lại danh sách danh mục
      </a>
    </div>
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px; font-family: var(--font-heading); color: var(--color-primary-dark);">
      Thêm Danh Mục Dịch Vụ Mới
    </h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Khởi tạo nhóm phân loại dịch vụ spa, liệu trình massage, chăm sóc da hoặc gói nghỉ dưỡng.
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
  <form method="POST" action="<?= base_url('admin/service-categories/store') ?>" enctype="multipart/form-data">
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
        placeholder="Ví dụ: Massage Trị Liệu, Chăm Sóc Da Mặt, Thư Giãn Toàn Diện..." 
        value="<?= e($old['name'] ?? '') ?>" 
        required 
        autofocus
      >
      <div class="form-helper" style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">
        Đường dẫn SEO (Slug) sẽ được hệ thống tự động sinh theo tên danh mục nếu để trống.
      </div>
    </div>

    <!-- Slug tùy chỉnh (Tùy chọn) -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label for="slug" class="form-label" style="font-weight: 600; font-size: 13.5px;">
        Đường dẫn Slug (Tùy chọn)
      </label>
      <input 
        type="text" 
        id="slug" 
        name="slug" 
        class="form-control" 
        placeholder="de-trong-de-tu-sinh-slug" 
        value="<?= e($old['slug'] ?? '') ?>"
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
        placeholder="Giới thiệu sơ lược về mục đích, đối tượng hoặc công dụng của nhóm dịch vụ này..."
      ><?= e($old['description'] ?? '') ?></textarea>
    </div>

    <!-- Ảnh đại diện -->
    <div class="form-group" style="margin-bottom: var(--space-md);">
      <label for="image" class="form-label" style="font-weight: 600; font-size: 13.5px;">Hình ảnh đại diện</label>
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
          placeholder="Hoặc dán URL hình ảnh trực tiếp (https://...)" 
          value="<?= e($old['image_url'] ?? '') ?>"
        >
      </div>
      <div class="form-helper" style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">
        Hỗ trợ định dạng JPG, PNG, WEBP. Tối đa 5MB.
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
          value="<?= e($old['display_order'] ?? '0') ?>" 
          min="0"
        >
      </div>

      <div>
        <label for="status" class="form-label" style="font-weight: 600; font-size: 13.5px;">Trạng thái hoạt động</label>
        <select id="status" name="status" class="form-control">
          <option value="active" <?= ($old['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Đang hoạt động (Hiển thị)</option>
          <option value="inactive" <?= ($old['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Tạm ẩn</option>
        </select>
      </div>
    </div>

    <!-- Nút hành động -->
    <div style="display: flex; gap: var(--space-sm); justify-content: flex-end; border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-lg);">
      <a href="<?= base_url('admin/service-categories') ?>" class="btn btn-outline" style="min-width: 120px; text-align: center;">
        Hủy Bỏ
      </a>
      <button type="submit" class="btn btn-primary" style="min-width: 160px;">
        Lưu Danh Mục
      </button>
    </div>

  </form>
</div>
