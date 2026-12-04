<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
  <div>
    <h1 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-primary-dark); margin-bottom: 4px;">
      Quản Lý Mã Giảm Giá & Voucher
    </h1>
    <p style="color: var(--color-text-muted); font-size: 13.5px; margin: 0;">
      Thiết lập chính sách chiết khấu, hạn mức lượt dùng, giới hạn khách hàng và áp dụng cho sản phẩm hoặc dịch vụ Spa.
    </p>
  </div>
  <div>
    <a href="<?= base_url('admin/vouchers/create') ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; background: var(--color-primary); color: #fff; padding: 10px 18px; border-radius: var(--radius-sm); text-decoration: none; font-weight: 500; font-size: 14px;">
      <span>➕</span> Tạo Mã Voucher Mới
    </a>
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

<!-- Quick Stat Counters -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 24px;">
  
  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 16px; border-left: 4px solid var(--color-primary);">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Tổng Mã Voucher</div>
    <div style="font-size: 1.7rem; font-weight: 700; color: var(--color-primary-dark); margin-top: 4px;"><?= (int)($counts['all'] ?? 0) ?></div>
    <a href="<?= base_url('admin/vouchers') ?>" style="font-size: 12px; color: var(--color-primary); text-decoration: none;">Xem tất cả →</a>
  </div>

  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 16px; border-left: 4px solid #389E0D;">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Đang Kích Hoạt</div>
    <div style="font-size: 1.7rem; font-weight: 700; color: #389E0D; margin-top: 4px;"><?= (int)($counts['active'] ?? 0) ?></div>
    <a href="<?= base_url('admin/vouchers?status=active') ?>" style="font-size: 12px; color: #389E0D; text-decoration: none;">Đang có hiệu lực →</a>
  </div>

  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 16px; border-left: 4px solid #D48806;">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Hết Lượt Dùng</div>
    <div style="font-size: 1.7rem; font-weight: 700; color: #D48806; margin-top: 4px;"><?= (int)($counts['depleted'] ?? 0) ?></div>
    <a href="<?= base_url('admin/vouchers?status=depleted') ?>" style="font-size: 12px; color: #D48806; text-decoration: none;">Đã chạm hạn mức →</a>
  </div>

  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 16px; border-left: 4px solid #CF1322;">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Hết Hạn</div>
    <div style="font-size: 1.7rem; font-weight: 700; color: #CF1322; margin-top: 4px;"><?= (int)($counts['expired'] ?? 0) ?></div>
    <a href="<?= base_url('admin/vouchers?status=expired') ?>" style="font-size: 12px; color: #CF1322; text-decoration: none;">Quá thời hạn →</a>
  </div>

  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 16px; border-left: 4px solid #8C8C8C;">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Tạm Khóa</div>
    <div style="font-size: 1.7rem; font-weight: 700; color: #595959; margin-top: 4px;"><?= (int)($counts['inactive'] ?? 0) ?></div>
    <a href="<?= base_url('admin/vouchers?status=inactive') ?>" style="font-size: 12px; color: #595959; text-decoration: none;">Đang tắt →</a>
  </div>

</div>

<!-- Filter Bar -->
<div class="card" style="margin-bottom: var(--space-xl); padding: var(--space-lg); background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
  <form action="<?= base_url('admin/vouchers') ?>" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-md); align-items: flex-end;">
    
    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block; font-weight: 500;">Tìm kiếm mã hoặc tên</label>
      <input type="text" name="search" class="form-control" placeholder="Nhập mã code, tên voucher..." value="<?= e($filters['search'] ?? '') ?>" style="width: 100%; height: 38px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block; font-weight: 500;">Trạng thái</label>
      <select name="status" class="form-select" style="width: 100%; height: 38px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
        <option value="">-- Tất cả trạng thái --</option>
        <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
        <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Tạm tắt (Inactive)</option>
        <option value="expired" <?= ($filters['status'] ?? '') === 'expired' ? 'selected' : '' ?>>Hết hạn</option>
        <option value="depleted" <?= ($filters['status'] ?? '') === 'depleted' ? 'selected' : '' ?>>Hết lượt sử dụng</option>
        <option value="scheduled" <?= ($filters['status'] ?? '') === 'scheduled' ? 'selected' : '' ?>>Chưa bắt đầu</option>
      </select>
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block; font-weight: 500;">Hình thức giảm</label>
      <select name="discount_type" class="form-select" style="width: 100%; height: 38px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
        <option value="">-- Tất cả hình thức --</option>
        <option value="percentage" <?= ($filters['discount_type'] ?? '') === 'percentage' ? 'selected' : '' ?>>Theo phần trăm (%)</option>
        <option value="fixed" <?= ($filters['discount_type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Số tiền cố định (đ)</option>
      </select>
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block; font-weight: 500;">Phạm vi áp dụng</label>
      <select name="applicable_to" class="form-select" style="width: 100%; height: 38px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
        <option value="">-- Tất cả phạm vi --</option>
        <option value="all" <?= ($filters['applicable_to'] ?? '') === 'all' ? 'selected' : '' ?>>Cả Sản phẩm & Dịch vụ</option>
        <option value="product" <?= ($filters['applicable_to'] ?? '') === 'product' ? 'selected' : '' ?>>Chỉ Sản phẩm</option>
        <option value="service" <?= ($filters['applicable_to'] ?? '') === 'service' ? 'selected' : '' ?>>Chỉ Dịch vụ Spa</option>
      </select>
    </div>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-secondary" style="height: 38px; padding: 0 16px; background: var(--color-secondary, #D4AF37); color: #fff; border: none; border-radius: 4px; font-weight: 500; cursor: pointer; flex: 1;">
        Lọc
      </button>
      <a href="<?= base_url('admin/vouchers') ?>" class="btn btn-outline" style="height: 38px; line-height: 36px; padding: 0 14px; border: 1px solid var(--color-border-subtle); color: var(--color-text-muted); text-decoration: none; border-radius: 4px; font-size: 13px;">
        Xóa
      </a>
    </div>

  </form>
</div>

<!-- Vouchers Table -->
<div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden;">
  <div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
      <thead>
        <tr style="background: #FAFAFA; border-bottom: 1px solid var(--color-border-subtle); color: var(--color-text-muted); font-size: 12px; text-transform: uppercase;">
          <th style="padding: 14px 16px;">Mã / Tên Voucher</th>
          <th style="padding: 14px 16px;">Mức Giảm</th>
          <th style="padding: 14px 16px;">Điều Kiện Đơn Hàng</th>
          <th style="padding: 14px 16px;">Áp Dụng Cho</th>
          <th style="padding: 14px 16px;">Thời Hạn</th>
          <th style="padding: 14px 16px; text-align: center;">Đã Dùng / Hạn Mức</th>
          <th style="padding: 14px 16px; text-align: center;">Trạng Thái</th>
          <th style="padding: 14px 16px; text-align: right;">Hành Động</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($vouchers)): ?>
          <tr>
            <td colspan="8" style="padding: 40px; text-align: center; color: var(--color-text-muted);">
              Không tìm thấy mã voucher nào phù hợp với bộ lọc hiện tại.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($vouchers as $v): ?>
            <?php
              $now = date('Y-m-d H:i:s');
              $isExpired = $v['end_date'] < $now;
              $isNotStarted = $v['start_date'] > $now;
              $isDepleted = $v['used_count'] >= $v['usage_limit'];
              
              if (!$v['is_active']) {
                $statusBadge = '<span style="background: #F5F5F5; color: #595959; border: 1px solid #D9D9D9; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">Tạm tắt</span>';
              } elseif ($isExpired) {
                $statusBadge = '<span style="background: #FFF1F0; color: #CF1322; border: 1px solid #FFA39E; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">Hết hạn</span>';
              } elseif ($isDepleted) {
                $statusBadge = '<span style="background: #FFF7E6; color: #D48806; border: 1px solid #FFD591; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">Hết lượt</span>';
              } elseif ($isNotStarted) {
                $statusBadge = '<span style="background: #E6F7FF; color: #096DD9; border: 1px solid #91D5FF; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">Chưa bắt đầu</span>';
              } else {
                $statusBadge = '<span style="background: #F6FFED; color: #389E0D; border: 1px solid #B7EB8F; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">Hoạt động</span>';
              }

              $scopeLabel = match($v['applicable_to']) {
                'product' => '<span style="color: #722ED1; background: #F9F0FF; padding: 2px 6px; border-radius: 3px; font-size: 11px; font-weight: 500;">Chỉ Sản Phẩm</span>',
                'service' => '<span style="color: #13C2C2; background: #E6FFFB; padding: 2px 6px; border-radius: 3px; font-size: 11px; font-weight: 500;">Chỉ Dịch Vụ Spa</span>',
                default   => '<span style="color: #096DD9; background: #E6F7FF; padding: 2px 6px; border-radius: 3px; font-size: 11px; font-weight: 500;">Tất Cả SP & DV</span>',
              };
            ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle);">
              <td style="padding: 14px 16px;">
                <div style="font-family: monospace; font-size: 14px; font-weight: 700; color: var(--color-primary-dark); letter-spacing: 0.5px;">
                  <?= e($v['code']) ?>
                </div>
                <div style="color: var(--color-text-muted); font-size: 12px; margin-top: 2px;">
                  <?= e($v['name']) ?>
                </div>
              </td>
              <td style="padding: 14px 16px;">
                <?php if ($v['discount_type'] === 'percentage'): ?>
                  <span style="font-weight: 700; color: #D48806; font-size: 14px;">Giảm <?= (float)$v['discount_value'] ?>%</span>
                  <?php if ($v['max_discount_amount'] > 0): ?>
                    <div style="font-size: 11px; color: var(--color-text-muted); margin-top: 2px;">
                      Tối đa: <?= number_format($v['max_discount_amount'], 0, ',', '.') ?> đ
                    </div>
                  <?php endif; ?>
                <?php else: ?>
                  <span style="font-weight: 700; color: #389E0D; font-size: 14px;">Giảm <?= number_format($v['discount_value'], 0, ',', '.') ?> đ</span>
                <?php endif; ?>
              </td>
              <td style="padding: 14px 16px;">
                <div>Đơn từ: <strong><?= number_format($v['min_order_value'], 0, ',', '.') ?> đ</strong></div>
                <div style="font-size: 11px; color: var(--color-text-muted); margin-top: 2px;">
                  <?= (int)$v['per_user_limit'] ?> lần / tài khoản
                </div>
              </td>
              <td style="padding: 14px 16px;">
                <?= $scopeLabel ?>
              </td>
              <td style="padding: 14px 16px; font-size: 12px;">
                <div>Từ: <?= date('d/m/Y H:i', strtotime($v['start_date'])) ?></div>
                <div style="color: <?= $isExpired ? '#CF1322' : 'var(--color-text-muted)' ?>;">
                  Đến: <?= date('d/m/Y H:i', strtotime($v['end_date'])) ?>
                </div>
              </td>
              <td style="padding: 14px 16px; text-align: center;">
                <div style="font-weight: 600; font-size: 13px;">
                  <?= (int)$v['used_count'] ?> / <?= (int)$v['usage_limit'] ?>
                </div>
                <div style="width: 80px; height: 5px; background: #F0F0F0; border-radius: 3px; margin: 4px auto 0; overflow: hidden;">
                  <?php $pct = min(100, round(($v['used_count'] / max(1, $v['usage_limit'])) * 100)); ?>
                  <div style="width: <?= $pct ?>%; height: 100%; background: <?= $pct >= 100 ? '#CF1322' : 'var(--color-primary)' ?>;"></div>
                </div>
              </td>
              <td style="padding: 14px 16px; text-align: center;">
                <?= $statusBadge ?>
              </td>
              <td style="padding: 14px 16px; text-align: right;">
                <div style="display: inline-flex; gap: 6px; align-items: center;">
                  <!-- Toggle Active Form -->
                  <form action="<?= base_url('admin/vouchers/' . $v['id'] . '/toggle') ?>" method="POST" style="margin: 0;">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" title="<?= $v['is_active'] ? 'Tắt voucher' : 'Kích hoạt voucher' ?>" style="padding: 4px 8px; border: 1px solid var(--color-border-subtle); background: <?= $v['is_active'] ? '#FFF1F0' : '#F6FFED' ?>; color: <?= $v['is_active'] ? '#CF1322' : '#389E0D' ?>; border-radius: 4px; font-size: 12px; cursor: pointer;">
                      <?= $v['is_active'] ? 'Tắt' : 'Bật' ?>
                    </button>
                  </form>

                  <!-- Edit Button -->
                  <a href="<?= base_url('admin/vouchers/' . $v['id'] . '/edit') ?>" style="padding: 4px 8px; border: 1px solid var(--color-border-subtle); background: #FFFFFF; color: var(--color-primary); border-radius: 4px; font-size: 12px; text-decoration: none;">
                    Sửa
                  </a>

                  <!-- Delete Form -->
                  <form action="<?= base_url('admin/vouchers/' . $v['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa voucher này không? Nếu đã có người sử dụng, hệ thống sẽ tự động chuyển sang trạng thái Tắt.');" style="margin: 0;">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <button type="submit" style="padding: 4px 8px; border: 1px solid #FFA39E; background: #FFF1F0; color: #CF1322; border-radius: 4px; font-size: 12px; cursor: pointer;">
                      Xóa
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; border-top: 1px solid var(--color-border-subtle); background: #FAFAFA; font-size: 13px;">
      <div style="color: var(--color-text-muted);">
        Hiển thị trang <?= (int)$page ?> / <?= (int)$totalPages ?> (Tổng <?= (int)$total ?> voucher)
      </div>
      <div style="display: flex; gap: 4px;">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a href="<?= base_url('admin/vouchers?' . http_build_query(array_merge($filters, ['page' => $i]))) ?>" style="padding: 4px 10px; border-radius: 4px; text-decoration: none; border: 1px solid <?= $i === $page ? 'var(--color-primary)' : 'var(--color-border-subtle)' ?>; background: <?= $i === $page ? 'var(--color-primary)' : '#FFF' ?>; color: <?= $i === $page ? '#FFF' : 'var(--color-text-main)' ?>;">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
