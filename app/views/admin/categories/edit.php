<div class="page-header" style="margin-bottom: var(--space-xl); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md);">
  <div class="page-header-text">
    <div style="margin-bottom: 4px;">
      <a href="<?= base_url('admin/categories') ?>" style="color: var(--color-text-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
        ← Quay lại danh sách danh mục
      </a>
    </div>
    <h1 class="page-title" style="font-size: 1.75rem; margin-bottom: 4px;">Chỉnh Sửa Danh Mục: <?= e($category['name'] ?? '') ?></h1>
    <p class="page-subtitle" style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 0;">
      Cập nhật tên, mô tả và thứ tự sắp xếp cho danh mục sản phẩm #<?= e($category['id'] ?? '') ?>.
    </p>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div style="background-color: #FFF2F0; border: 1px solid #FFCCC7; padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 13.5px;">
    <strong>⚠️ Vui lòng kiểm tra lại thông tin sau:</strong>
    <ul style="margin: 6px 0 0 18px; padding: 0;">
      <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card" style="background: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--color-border-subtle); padding: var(--space-xl); max-width: 760px;">
  <form method="POST" action="<?= base_url('admin/categories/update/' . $category['id']) ?>">
    <?= csrf_field() ?>

    <div class="form-group <?= isset($errors['name']) ? 'has-error' : '' ?>">
      <label for="name" class="form-label">Tên danh mục <span class="required">*</span></label>
      <input 
        type="text" 
        id="name" 
        name="name" 
        class="form-input" 
        value="<?= e($old['name'] ?? $category['name'] ?? '') ?>" 
        required 
        autofocus
      >
      <?php if (isset($errors['name'])): ?>
        <span class="form-error"><?= e($errors['name']) ?></span>
      <?php else: ?>
        <small style="color: var(--color-text-muted); font-size: 12px; margin-top: 4px;">
          Slug hiện tại: <code style="background: #F0F2F0; padding: 2px 6px; border-radius: 3px; font-size: 12px;"><?= e($category['slug'] ?? '') ?></code>
        </small>
      <?php endif; ?>
    </div>

    <div class="form-group" style="margin-top: var(--space-md);">
      <label for="description" class="form-label">Mô tả danh mục</label>
      <textarea 
        id="description" 
        name="description" 
        class="form-textarea" 
        rows="4" 
        placeholder="Giới thiệu sơ lược về đặc tính, công dụng hoặc nhóm sản phẩm này..."
      ><?= e($old['description'] ?? $category['description'] ?? '') ?></textarea>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); margin-top: var(--space-md);">
      <div class="form-group">
        <label for="display_order" class="form-label">Thứ tự ưu tiên hiển thị</label>
        <input 
          type="number" 
          id="display_order" 
          name="display_order" 
          class="form-input" 
          value="<?= (int)($old['display_order'] ?? $category['display_order'] ?? 0) ?>" 
          min="0"
        >
        <small style="color: var(--color-text-muted); font-size: 12px; margin-top: 4px;">Số nhỏ hơn sẽ được ưu tiên hiển thị trước.</small>
      </div>

      <div class="form-group">
        <label for="status" class="form-label">Trạng thái phát hành</label>
        <?php $curStatus = $old['status'] ?? $category['status'] ?? 'active'; ?>
        <select id="status" name="status" class="form-select">
          <option value="active" <?= $curStatus === 'active' ? 'selected' : '' ?>>● Hoạt động (Hiển thị)</option>
          <option value="inactive" <?= $curStatus === 'inactive' ? 'selected' : '' ?>>○ Tạm ẩn</option>
        </select>
      </div>
    </div>

    <div style="margin-top: var(--space-xl); padding-top: var(--space-lg); border-top: 1px solid var(--color-border-subtle); display: flex; justify-content: flex-end; gap: var(--space-sm);">
      <a href="<?= base_url('admin/categories') ?>" class="btn btn-outline" style="min-width: 110px; text-align: center;">
        Hủy bỏ
      </a>
      <button type="submit" class="btn btn-primary" style="min-width: 140px;">
        💾 Cập Nhật Danh Mục
      </button>
    </div>
  </form>
</div>
