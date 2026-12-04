<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-xl);">
  <div>
    <h1 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-primary-dark); margin-bottom: 4px;">
      Chỉnh Sửa Mã Voucher #<?= e($voucher['code']) ?>
    </h1>
    <p style="color: var(--color-text-muted); font-size: 13.5px; margin: 0;">
      Đã sử dụng: <strong><?= (int)$voucher['used_count'] ?></strong> / <strong><?= (int)$voucher['usage_limit'] ?></strong> lượt.
    </p>
  </div>
  <div>
    <a href="<?= base_url('admin/vouchers') ?>" class="btn btn-outline" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border: 1px solid var(--color-border-subtle); background: #FFF; color: var(--color-text-main); border-radius: var(--radius-sm); text-decoration: none; font-size: 13.5px;">
      ← Quay lại danh sách
    </a>
  </div>
</div>

<?php if ($hasUsage): ?>
  <div class="alert alert-warning" style="margin-bottom: var(--space-lg); background: #FFFBE6; border: 1px solid #FFE58F; padding: 12px 16px; border-radius: 4px; color: #D48806; font-size: 13px;">
    ⚠️ <strong>Lưu ý:</strong> Voucher này đã được khách hàng sử dụng trong các giao dịch trước đây. Hãy cẩn trọng khi điều chỉnh hình thức chiết khấu hoặc mã code để đảm bảo tính toàn vẹn dữ liệu.
  </div>
<?php endif; ?>

<?php if ($error = flash_get('error')): ?>
  <div class="alert alert-danger" style="margin-bottom: var(--space-lg); display: flex; align-items: center; gap: 8px; background: #FFF1F0; border: 1px solid #FFA39E; padding: 12px 16px; border-radius: 4px; color: #CF1322;">
    <span>❌ <?= e($error) ?></span>
  </div>
<?php endif; ?>

<div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-xl); max-width: 900px;">
  <form action="<?= base_url('admin/vouchers/' . $voucher['id'] . '/update') ?>" method="POST" id="voucherForm">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
      
      <!-- Mã Voucher -->
      <div>
        <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
          Mã Voucher (Code) <span style="color: #CF1322;">*</span>
        </label>
        <input type="text" name="code" value="<?= e($old['code'] ?? $voucher['code']) ?>" required style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid <?= !empty($errors['code']) ? '#CF1322' : 'var(--color-border-subtle)' ?>; border-radius: 4px; text-transform: uppercase; font-family: monospace; font-weight: 700;">
        <?php if (!empty($errors['code'])): ?>
          <div style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['code']) ?></div>
        <?php endif; ?>
      </div>

      <!-- Tên chiến dịch / Mô tả -->
      <div>
        <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
          Tên Chiến Dịch / Mô Tả Ngắn <span style="color: #CF1322;">*</span>
        </label>
        <input type="text" name="name" value="<?= e($old['name'] ?? $voucher['name']) ?>" required style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid <?= !empty($errors['name']) ? '#CF1322' : 'var(--color-border-subtle)' ?>; border-radius: 4px;">
        <?php if (!empty($errors['name'])): ?>
          <div style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['name']) ?></div>
        <?php endif; ?>
      </div>

    </div>

    <div style="background: #FAFAFA; border: 1px solid var(--color-border-subtle); border-radius: 6px; padding: 18px; margin-bottom: 20px;">
      <h3 style="font-size: 14px; font-weight: 700; color: var(--color-primary-dark); margin: 0 0 14px 0;">Cấu Hình Chiết Khấu & Giá Trị Giảm</h3>

      <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
        <!-- Loại chiết khấu -->
        <div>
          <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
            Hình Thức Giảm Giá <span style="color: #CF1322;">*</span>
          </label>
          <select name="discount_type" id="discountTypeSelect" required style="width: 100%; height: 40px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px;">
            <option value="percentage" <?= ($old['discount_type'] ?? $voucher['discount_type']) === 'percentage' ? 'selected' : '' ?>>Theo Phần Trăm (%)</option>
            <option value="fixed" <?= ($old['discount_type'] ?? $voucher['discount_type']) === 'fixed' ? 'selected' : '' ?>>Số Tiền Cố Định (VNĐ)</option>
          </select>
        </div>

        <!-- Giá trị giảm -->
        <div>
          <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
            Giá Trị Giảm <span style="color: #CF1322;">*</span>
          </label>
          <input type="number" step="any" min="0" name="discount_value" id="discountValueInput" value="<?= e($old['discount_value'] ?? $voucher['discount_value']) ?>" required style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid <?= !empty($errors['discount_value']) ? '#CF1322' : 'var(--color-border-subtle)' ?>; border-radius: 4px;">
          <?php if (!empty($errors['discount_value'])): ?>
            <div style="color: #CF1322; font-size: 12px; margin-top: 4px;"><?= e($errors['discount_value']) ?></div>
          <?php endif; ?>
        </div>

        <!-- Giảm tối đa (chỉ khi % ) -->
        <div id="maxDiscountGroup">
          <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
            Số Tiền Giảm Tối Đa (VNĐ)
          </label>
          <input type="number" step="1000" min="0" name="max_discount_amount" value="<?= e($old['max_discount_amount'] ?? $voucher['max_discount_amount']) ?>" placeholder="Để trống nếu không giới hạn" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid <?= !empty($errors['max_discount_amount']) ? '#CF1322' : 'var(--color-border-subtle)' ?>; border-radius: 4px;">
        </div>

      </div>
    </div>

    <!-- Điều kiện & Phạm vi -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
      
      <div>
        <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
          Giá Trị Đơn Hàng Tối Thiểu (VNĐ)
        </label>
        <input type="number" step="1000" min="0" name="min_order_value" value="<?= e($old['min_order_value'] ?? $voucher['min_order_value']) ?>" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--color-border-subtle); border-radius: 4px;">
      </div>

      <div>
        <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
          Phạm Vi Áp Dụng <span style="color: #CF1322;">*</span>
        </label>
        <select name="applicable_to" style="width: 100%; height: 40px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px;">
          <option value="all" <?= ($old['applicable_to'] ?? $voucher['applicable_to']) === 'all' ? 'selected' : '' ?>>Áp dụng cho Tất Cả (Sản phẩm & Dịch vụ Spa)</option>
          <option value="product" <?= ($old['applicable_to'] ?? $voucher['applicable_to']) === 'product' ? 'selected' : '' ?>>Chỉ áp dụng cho Đơn Mua Sản Phẩm Mỹ Phẩm</option>
          <option value="service" <?= ($old['applicable_to'] ?? $voucher['applicable_to']) === 'service' ? 'selected' : '' ?>>Chỉ áp dụng cho Đặt Lịch Hẹn Dịch Vụ Spa</option>
        </select>
      </div>

    </div>

    <!-- Thời hạn & Hạn mức -->
    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 16px; margin-bottom: 24px;">
      
      <div>
        <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
          Ngày Bắt Đầu <span style="color: #CF1322;">*</span>
        </label>
        <input type="datetime-local" name="start_date" value="<?= e($old['start_date'] ?? date('Y-m-d\TH:i', strtotime($voucher['start_date']))) ?>" required style="width: 100%; height: 40px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 12.5px;">
      </div>

      <div>
        <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
          Ngày Hết Hạn <span style="color: #CF1322;">*</span>
        </label>
        <input type="datetime-local" name="end_date" value="<?= e($old['end_date'] ?? date('Y-m-d\TH:i', strtotime($voucher['end_date']))) ?>" required style="width: 100%; height: 40px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 12.5px;">
      </div>

      <div>
        <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
          Tổng Lượt Sử Dụng <span style="color: #CF1322;">*</span>
        </label>
        <input type="number" min="<?= (int)$voucher['used_count'] ?>" name="usage_limit" value="<?= e($old['usage_limit'] ?? $voucher['usage_limit']) ?>" required style="width: 100%; height: 40px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px;">
        <small style="color: var(--color-text-muted); font-size: 11px;">Đã dùng: <?= (int)$voucher['used_count'] ?></small>
      </div>

      <div>
        <label class="form-label" style="display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px;">
          Lượt / Mỗi Khách Hàng <span style="color: #CF1322;">*</span>
        </label>
        <input type="number" min="1" name="per_user_limit" value="<?= e($old['per_user_limit'] ?? $voucher['per_user_limit']) ?>" required style="width: 100%; height: 40px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px;">
      </div>

    </div>

    <!-- Trạng thái kích hoạt -->
    <div style="margin-bottom: 28px; padding-top: 16px; border-top: 1px solid var(--color-border-subtle);">
      <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13.5px; font-weight: 600;">
        <input type="checkbox" name="is_active" value="1" <?= (!empty($old['is_active']) && $old['is_active'] != '0') ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: var(--color-primary);">
        Đang kích hoạt voucher này
      </label>
    </div>

    <!-- Buttons -->
    <div style="display: flex; gap: 12px; align-items: center;">
      <button type="submit" class="btn btn-primary" style="padding: 10px 24px; background: var(--color-primary); color: #FFF; border: none; border-radius: 4px; font-weight: 600; font-size: 14px; cursor: pointer;">
        Cập Nhật Voucher
      </button>
      <a href="<?= base_url('admin/vouchers') ?>" style="padding: 10px 20px; border: 1px solid var(--color-border-subtle); background: #FFF; color: var(--color-text-muted); text-decoration: none; border-radius: 4px; font-size: 13.5px;">
        Hủy bỏ
      </a>
    </div>

  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const discountTypeSelect = document.getElementById('discountTypeSelect');
  const maxDiscountGroup = document.getElementById('maxDiscountGroup');
  const discountValueInput = document.getElementById('discountValueInput');

  function toggleDiscountFields() {
    if (discountTypeSelect.value === 'percentage') {
      maxDiscountGroup.style.display = 'block';
      discountValueInput.placeholder = 'VD: 20 (%)';
      discountValueInput.max = '100';
    } else {
      maxDiscountGroup.style.display = 'none';
      discountValueInput.placeholder = 'VD: 100000 (VNĐ)';
      discountValueInput.removeAttribute('max');
    }
  }

  discountTypeSelect.addEventListener('change', toggleDiscountFields);
  toggleDiscountFields();
});
</script>
