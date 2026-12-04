<!-- Page Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url() ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('account') ?>">Tài khoản</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Thông báo</span>
    </nav>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
      <h1 style="font-size: 2rem; margin-bottom: 0;">Trung Tâm Thông Báo</h1>
      <?php if ($unreadCount > 0): ?>
        <form action="<?= base_url('api/notifications/read-all') ?>" method="POST" style="margin: 0;">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <button type="submit" class="btn btn-sm btn-outline" style="border: 1px solid var(--color-primary); color: var(--color-primary); background: #FFF; padding: 6px 14px; border-radius: 4px; font-size: 13px; cursor: pointer;">
            ✓ Đánh dấu tất cả là đã đọc (<?= (int)$unreadCount ?>)
          </button>
        </form>
      <?php endif; ?>
    </div>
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
        <a href="<?= base_url('account/vouchers') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-text-muted);">
          🎟️ Mã Ưu Đãi Của Tôi
        </a>
        <a href="<?= base_url('account/notifications') ?>" class="btn btn-text" style="text-align: left; justify-content: flex-start; padding: 8px 12px; color: var(--color-primary); background: rgba(74, 107, 93, 0.08); font-weight: 600;">
          🔔 Thông Báo Của Tôi
          <?php if ($unreadCount > 0): ?>
            <span style="background: #CF1322; color: #FFF; font-size: 11px; padding: 1px 6px; border-radius: 10px; margin-left: auto;">
              <?= (int)$unreadCount ?>
            </span>
          <?php endif; ?>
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
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg); box-shadow: var(--shadow-1);">
        
        <!-- Filter Tabs -->
        <div style="display: flex; gap: 8px; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 12px; margin-bottom: 20px; overflow-x: auto;">
          <?php
            $tabs = [
              'all'         => 'Tất Cả',
              'unread'      => 'Chưa Đọc' . ($unreadCount > 0 ? ' (' . $unreadCount . ')' : ''),
              'read'        => 'Đã Đọc',
              'order'       => '📦 Đơn Hàng',
              'appointment' => '📅 Lịch Hẹn',
              'promo'       => '🎟️ Khuyến Mãi'
            ];
          ?>
          <?php foreach ($tabs as $key => $title): ?>
            <a href="<?= base_url('account/notifications?filter=' . $key) ?>" style="padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 13px; font-weight: 500; white-space: nowrap; <?= $currentFilter === $key ? 'background: var(--color-primary); color: #FFF;' : 'background: #F5F5F5; color: var(--color-text-main);' ?>">
              <?= $title ?>
            </a>
          <?php endforeach; ?>
        </div>

        <?php if ($success = flash_get('success')): ?>
          <div style="background: #F6FFED; border: 1px solid #B7EB8F; padding: 10px 14px; border-radius: 4px; color: #274916; font-size: 13.5px; margin-bottom: 16px;">
            ✅ <?= e($success) ?>
          </div>
        <?php endif; ?>

        <?php if (empty($notifications)): ?>
          <div style="text-align: center; padding: 48px 20px;">
            <div style="font-size: 40px; margin-bottom: 8px;">📭</div>
            <h4 style="color: var(--color-primary-dark); margin-bottom: 6px;">Không có thông báo nào</h4>
            <p style="color: var(--color-text-muted); font-size: 13.5px;">Bạn sẽ nhận được các thông báo tức thời về lịch hẹn spa, cập nhật đơn hàng mỹ phẩm và ưu đãi tại đây.</p>
          </div>
        <?php else: ?>
          <div style="display: flex; flex-direction: column; gap: 12px;">
            <?php foreach ($notifications as $n): ?>
              <?php
                $isUnread = !$n['is_read'];
                $icon = match($n['type']) {
                  'order'       => '📦',
                  'appointment' => '📅',
                  'promo'       => '🎟️',
                  default       => '🔔',
                };

                // Link to target resource
                $targetLink = '#';
                if (!empty($n['reference_id'])) {
                  if (in_array($n['reference_type'], ['order', 'orders'])) {
                    $targetLink = base_url('orders/' . $n['reference_id']);
                  } elseif (in_array($n['reference_type'], ['appointment', 'appointments'])) {
                    $targetLink = base_url('appointments/' . $n['reference_id']);
                  }
                }
              ?>
              <div class="notification-item" style="display: flex; gap: 14px; padding: 16px; border-radius: 6px; border: 1px solid <?= $isUnread ? '#B7EB8F' : 'var(--color-border-subtle)' ?>; background: <?= $isUnread ? '#FCFFF9' : '#FFFFFF' ?>; position: relative;">
                
                <!-- Type Icon -->
                <div style="width: 40px; height: 40px; border-radius: 50%; background: <?= $isUnread ? '#E6FFFB' : '#F5F5F5' ?>; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                  <?= $icon ?>
                </div>

                <!-- Content -->
                <div style="flex: 1;">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px;">
                    <div>
                      <h4 style="margin: 0 0 4px 0; font-size: 14px; font-weight: <?= $isUnread ? '700' : '600' ?>; color: var(--color-primary-dark);">
                        <?= e($n['title']) ?>
                        <?php if ($isUnread): ?>
                          <span style="display: inline-block; width: 7px; height: 7px; background: #52C41A; border-radius: 50%; margin-left: 4px; vertical-align: middle;"></span>
                        <?php endif; ?>
                      </h4>
                      <p style="margin: 0 0 6px 0; font-size: 13px; color: var(--color-text-main); line-height: 1.5;">
                        <?= nl2br(e($n['message'])) ?>
                      </p>
                    </div>

                    <!-- Dropdown / Action options -->
                    <div style="display: flex; gap: 6px; align-items: center; flex-shrink: 0;">
                      <?php if ($isUnread): ?>
                        <form action="<?= base_url('api/notifications/' . $n['id'] . '/read') ?>" method="POST" style="margin: 0;">
                          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                          <button type="submit" title="Đánh dấu đã đọc" style="padding: 2px 8px; border: 1px solid var(--color-border-subtle); background: #FFF; color: var(--color-primary); border-radius: 3px; font-size: 11px; cursor: pointer;">
                            Đã đọc
                          </button>
                        </form>
                      <?php endif; ?>

                      <form action="<?= base_url('api/notifications/' . $n['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa thông báo này?');" style="margin: 0;">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <button type="submit" title="Xóa thông báo" style="padding: 2px 6px; border: 1px solid #FFA39E; background: #FFF1F0; color: #CF1322; border-radius: 3px; font-size: 11px; cursor: pointer;">
                          ✕
                        </button>
                      </form>
                    </div>
                  </div>

                  <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11.5px; color: var(--color-text-muted); margin-top: 6px;">
                    <span><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?></span>
                    <?php if ($targetLink !== '#'): ?>
                      <a href="<?= $targetLink ?>" style="color: var(--color-primary); text-decoration: none; font-weight: 600;">
                        Xem chi tiết giao dịch →
                      </a>
                    <?php endif; ?>
                  </div>
                </div>

              </div>
            <?php endforeach; ?>
          </div>

          <!-- Pagination -->
          <?php if ($totalPages > 1): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0 0 0; margin-top: 14px; border-top: 1px solid var(--color-border-subtle); font-size: 13px;">
              <div style="color: var(--color-text-muted);">
                Trang <?= (int)$page ?> / <?= (int)$totalPages ?> (Tổng <?= (int)$total ?> thông báo)
              </div>
              <div style="display: flex; gap: 4px;">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                  <a href="<?= base_url('account/notifications?' . http_build_query(['filter' => $currentFilter, 'page' => $i])) ?>" style="padding: 4px 10px; border-radius: 4px; text-decoration: none; border: 1px solid <?= $i === $page ? 'var(--color-primary)' : 'var(--color-border-subtle)' ?>; background: <?= $i === $page ? 'var(--color-primary)' : '#FFF' ?>; color: <?= $i === $page ? '#FFF' : 'var(--color-text-main)' ?>;">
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
