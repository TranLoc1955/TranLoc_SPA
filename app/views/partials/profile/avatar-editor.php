<?php
/**
 * Component thay đổi ảnh đại diện dùng chung cho Profile Customer & Staff
 * Biến truyền vào:
 * - string $avatarUrl
 * - bool $hasCustomAvatar
 * - string $userName
 * - string $uploadAction
 * - string $removeAction
 * - string $linkedSelector (tùy chọn, selector của img khác cần xem trước đồng bộ)
 */
$linkedSelector = $linkedSelector ?? '';
?>
<div class="profile-avatar-editor" style="display: flex; align-items: center; gap: var(--space-lg, 20px); flex-wrap: wrap; padding: 16px 20px; background: var(--color-bg-primary, #FAF8F5); border: 1px solid var(--color-border-subtle, #E8E5DF); border-radius: var(--radius-md, 10px); margin-bottom: var(--space-lg, 24px);">
  <div style="position: relative; flex-shrink: 0;">
    <img
      id="profileAvatarPreview"
      src="<?= e($avatarUrl) ?>"
      alt="<?= e($userName) ?>"
      style="width: 84px; height: 84px; border-radius: 50%; object-fit: cover; border: 2.5px solid <?= !empty($hasCustomAvatar) ? 'var(--color-accent-gold, #C4A470)' : '#D0D5DD' ?>; box-shadow: var(--shadow-1); display: block; background: #E4E6EB;"
    >
  </div>

  <div style="flex: 1; min-width: 240px;">
    <div style="font-weight: 700; font-size: 15px; color: var(--color-primary-dark, #344336); margin-bottom: 4px;">
      Ảnh Đại Diện Cá Nhân
    </div>
    <p id="avatarFileStatus" style="margin: 0 0 12px 0; font-size: 12.5px; color: var(--color-text-muted, #737A74);">
      Chấp nhận ảnh <strong>JPG, JPEG, PNG, WEBP</strong> dung lượng tối đa <strong>5MB</strong>.
    </p>

    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
      <form id="profileAvatarUploadForm" method="POST" action="<?= e($uploadAction) ?>" enctype="multipart/form-data" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin: 0;">
        <?= csrf_field() ?>
        <input
          type="file"
          id="profileAvatarInput"
          name="avatar_file"
          accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
          style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); border: 0;"
        >
        <label for="profileAvatarInput" class="btn btn-outline btn-sm" style="cursor: pointer; margin: 0; display: inline-flex; align-items: center; gap: 6px;">
          <span>📷 Chọn Ảnh Mới</span>
        </label>
        <button type="submit" id="profileAvatarSaveBtn" class="btn btn-primary btn-sm" disabled style="opacity: 0.55; cursor: not-allowed;">
          ✓ Lưu Ảnh Đại Diện
        </button>
      </form>

      <?php if (!empty($hasCustomAvatar) && !empty($removeAction)): ?>
        <form method="POST" action="<?= e($removeAction) ?>" onsubmit="return confirm('Xóa ảnh đại diện hiện tại và quay về nền xám mặc định?');" style="margin: 0;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-outline btn-sm" style="color: #B45309; border-color: #FCD34D;">
            ✕ Xóa Ảnh Đại Diện
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
(function () {
  const input = document.getElementById('profileAvatarInput');
  const preview = document.getElementById('profileAvatarPreview');
  const saveBtn = document.getElementById('profileAvatarSaveBtn');
  const statusEl = document.getElementById('avatarFileStatus');
  const form = document.getElementById('profileAvatarUploadForm');
  const linkedSelector = <?= json_encode($linkedSelector, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

  if (!input || !preview || !saveBtn || !form) return;

  const originalSrc = preview.getAttribute('src');
  const maxBytes = 5 * 1024 * 1024;
  const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
  const allowedExts = ['jpg', 'jpeg', 'png', 'webp'];

  const setSaveEnabled = function (enabled) {
    saveBtn.disabled = !enabled;
    saveBtn.style.opacity = enabled ? '1' : '0.55';
    saveBtn.style.cursor = enabled ? 'pointer' : 'not-allowed';
  };

  input.addEventListener('change', function () {
    const file = input.files && input.files[0];
    if (!file) {
      preview.src = originalSrc;
      setSaveEnabled(false);
      return;
    }

    const ext = (file.name.split('.').pop() || '').toLowerCase();
    if ((!allowedTypes.includes(file.type) && !allowedExts.includes(ext)) || file.size > maxBytes) {
      statusEl.innerHTML = '<span style="color:#CF1322;font-weight:600;">Tệp không hợp lệ. Chỉ nhận JPG, JPEG, PNG, WEBP dung lượng tối đa 5MB.</span>';
      input.value = '';
      preview.src = originalSrc;
      setSaveEnabled(false);
      return;
    }

    const reader = new FileReader();
    reader.onload = function (evt) {
      const dataUrl = evt.target && evt.target.result ? evt.target.result : '';
      if (!dataUrl) return;
      preview.src = dataUrl;
      if (linkedSelector) {
        document.querySelectorAll(linkedSelector).forEach(function (el) {
          if (el.tagName === 'IMG') el.src = dataUrl;
        });
      }
      const sizeKb = Math.max(1, Math.round(file.size / 1024));
      statusEl.innerHTML = '<span style="color:#1E7E34;font-weight:600;">Đã chọn: ' + file.name.replace(/[<>]/g, '') + ' (' + sizeKb + ' KB). Nhấn "Lưu Ảnh Đại Diện" để xác nhận.</span>';
      setSaveEnabled(true);
    };
    reader.readAsDataURL(file);
  });

  form.addEventListener('submit', function (e) {
    if (!input.files || !input.files.length) {
      e.preventDefault();
      statusEl.innerHTML = '<span style="color:#CF1322;font-weight:600;">Vui lòng chọn một tệp ảnh trước khi lưu.</span>';
    }
  });
})();
</script>
