<!-- Page Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url() ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('account') ?>">Tài khoản</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Mã ưu đãi đã dùng</span>
    </nav>
    <h1 style="font-size: 2rem; margin-bottom: 0;">Lịch Sử Sử Dụng Voucher</h1>
  </div>
</div>

<div class="container section" style="padding: 36px 20px;">
  <div class="account-layout" style="display: grid; grid-template-columns: 260px 1fr; gap: var(--space-xl, 32px); align-items: start;">

    <!-- Account Sidebar Menu -->
    <aside class="account-sidebar" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-1);">
      <div style="text-align: center; padding-bottom: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); margin-bottom: var(--space-md);">
        <?php component('customer/sidebar-avatar'); ?>
        <div style="font-weight: 700; color: var(--color-primary-dark); font-size: 15px;">
          <?= e(session_get('user_name')) ?>
        </div>
        <span style="font-size: 11.5px; color: var(--color-accent-gold); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
          Khách Hàng Thành Viên
        </span>
      </div>

      <nav style="display: flex; flex-direction: column; gap: 4px;">
        <a href="<?= base_url('account') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          👤 Hồ Sơ Cá Nhân
        </a>
        <a href="<?= base_url('appointments') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          📅 Lịch Hẹn Của Tôi
        </a>
        <a href="<?= base_url('orders') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          📦 Đơn Hàng Mỹ Phẩm
        </a>
        <a href="<?= base_url('account/reviews') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          ⭐ Đánh Giá Của Tôi
        </a>
        <a href="<?= base_url('account/vouchers') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-primary); background: rgba(74, 107, 93, 0.08); font-weight: 600;">
          🎟️ Mã Ưu Đãi Của Tôi
        </a>
        <a href="<?= base_url('account/notifications') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          🔔 Thông Báo Của Tôi
        </a>
      </nav>

      <div style="padding-top: var(--space-md); border-top: 1px solid var(--color-border-subtle); margin-top: var(--space-md);">
        <form method="POST" action="<?= base_url('logout') ?>" onsubmit="return confirm('Quý khách có chắc chắn muốn đăng xuất tài khoản?');">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-outline btn-block btn-sm" style="color: #E63946; border-color: #FFCCC7; width: 100%;">
            🚪 Đăng Xuất
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content Area -->
    <main class="account-main">
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-xl); box-shadow: var(--shadow-1);">
        
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 16px; margin-bottom: 20px;">
          <div>
            <h2 style="font-size: 1.4rem; color: var(--color-primary-dark); margin: 0 0 4px 0;">Mã Khuyến Mãi Đã Sử Dụng</h2>
            <p style="color: var(--color-text-muted); font-size: 13px; margin: 0;">Theo dõi các voucher ưu đãi bạn đã áp dụng thành công trong các đơn hàng hoặc lịch hẹn.</p>
          </div>
          <div>
            <a href="<?= base_url('vouchers') ?>" class="btn btn-sm" style="background: var(--color-primary); color: #FFF; padding: 8px 14px; border-radius: 4px; text-decoration: none; font-size: 13px;">
              Săn Mã Mới 🎁
            </a>
          </div>
        </div>

        <?php if (empty($usages)): ?>
          <div style="text-align: center; padding: 48px 20px;">
            <div style="font-size: 40px; margin-bottom: 8px;">🎟️</div>
            <h4 style="color: var(--color-primary-dark); margin-bottom: 6px;">Quý khách chưa sử dụng mã voucher nào</h4>
            <p style="color: var(--color-text-muted); font-size: 13.5px; margin-bottom: 16px;">Hãy khám phá các chương trình khuyến mãi hiện có và áp dụng tại trang thanh toán.</p>
            <a href="<?= base_url('vouchers') ?>" class="btn btn-outline" style="border: 1px solid var(--color-primary); color: var(--color-primary); text-decoration: none; padding: 8px 18px; border-radius: 4px; font-size: 13px;">
              Xem Danh Sách Voucher
            </a>
          </div>
        <?php else: ?>
          <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
              <thead>
                <tr style="background: #FAFAFA; border-bottom: 1px solid var(--color-border-subtle); color: var(--color-text-muted); font-size: 12px; text-transform: uppercase;">
                  <th style="padding: 12px 14px;">Mã Ưu Đãi</th>
                  <th style="padding: 12px 14px;">Đơn Hàng / Lịch Hẹn</th>
                  <th style="padding: 12px 14px;">Số Tiền Tiết Kiệm</th>
                  <th style="padding: 12px 14px;">Thời Điểm Dùng</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($usages as $u): ?>
                  <tr style="border-bottom: 1px solid var(--color-border-subtle);">
                    <td style="padding: 14px;">
                      <div style="font-family: monospace; font-size: 14px; font-weight: 700; color: var(--color-primary-dark);">
                        <?= e($u['code']) ?>
                      </div>
                      <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 2px;">
                        <?= e($u['name']) ?>
                      </div>
                    </td>
                    <td style="padding: 14px;">
                      <?php if (!empty($u['order_code'])): ?>
                        <div>
                          <a href="<?= base_url('orders/' . $u['order_id']) ?>" style="color: var(--color-primary); text-decoration: none; font-weight: 600;">
                            Đơn #<?= e($u['order_code']) ?>
                          </a>
                        </div>
                        <span style="font-size: 11px; color: var(--color-text-muted);">Sản phẩm mỹ phẩm</span>
                      <?php elseif (!empty($u['appointment_code'])): ?>
                        <div>
                          <a href="<?= base_url('appointments/' . $u['appointment_id']) ?>" style="color: var(--color-primary); text-decoration: none; font-weight: 600;">
                            Lịch #<?= e($u['appointment_code']) ?>
                          </a>
                        </div>
                        <span style="font-size: 11px; color: var(--color-text-muted);">Dịch vụ Spa</span>
                      <?php else: ?>
                        <span style="color: var(--color-text-muted);">—</span>
                      <?php endif; ?>
                    </td>
                    <td style="padding: 14px;">
                      <span style="color: #389E0D; font-weight: 700; font-size: 14px;">
                        -<?= number_format($u['discount_amount'], 0, ',', '.') ?> đ
                      </span>
                    </td>
                    <td style="padding: 14px; font-size: 12.5px; color: var(--color-text-muted);">
                      <?= date('d/m/Y H:i', strtotime($u['used_at'])) ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <?php if ($totalPages > 1): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0 0 0; margin-top: 14px; border-top: 1px solid var(--color-border-subtle); font-size: 13px;">
              <div style="color: var(--color-text-muted);">
                Trang <?= (int)$page ?> / <?= (int)$totalPages ?> (Tổng <?= (int)$total ?> lượt dùng)
              </div>
              <div style="display: flex; gap: 4px;">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                  <a href="<?= base_url('account/vouchers?page=' . $i) ?>" style="padding: 4px 10px; border-radius: 4px; text-decoration: none; border: 1px solid <?= $i === $page ? 'var(--color-primary)' : 'var(--color-border-subtle)' ?>; background: <?= $i === $page ? 'var(--color-primary)' : '#FFF' ?>; color: <?= $i === $page ? '#FFF' : 'var(--color-text-main)' ?>;">
                    <?= $i ?>
                  </a>
                <?php endfor; ?>
              </div>
            </div>
          <?php endif; ?>

        <?php endif; ?>

      </div>
    </main>

  </div>
</div>
