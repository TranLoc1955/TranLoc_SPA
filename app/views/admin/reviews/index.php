<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
  <div>
    <h1 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-primary-dark); margin-bottom: 4px;">
      Quản Lý & Kiểm Duyệt Đánh Giá
    </h1>
    <p style="color: var(--color-text-muted); font-size: 13.5px; margin: 0;">
      Kiểm duyệt trải nghiệm của khách hàng từ các đơn mua mỹ phẩm và lịch hẹn hoàn thành, quản lý phản hồi chính thức của Spa.
    </p>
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
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
  
  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 18px; border-left: 4px solid #D48806;">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Chờ Duyệt (Pending)</div>
    <div style="font-size: 1.8rem; font-weight: 700; color: #D48806; margin-top: 4px;"><?= (int)$pendingCount ?></div>
    <a href="<?= base_url('admin/reviews?status=pending') ?>" style="font-size: 12px; color: #D48806; text-decoration: none;">Xem các đánh giá chờ duyệt →</a>
  </div>

  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 18px; border-left: 4px solid #389E0D;">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Đã Phê Duyệt (Approved)</div>
    <div style="font-size: 1.8rem; font-weight: 700; color: #389E0D; margin-top: 4px;"><?= (int)$approvedCount ?></div>
    <a href="<?= base_url('admin/reviews?status=approved') ?>" style="font-size: 12px; color: #389E0D; text-decoration: none;">Đang hiển thị công khai →</a>
  </div>

  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 18px; border-left: 4px solid #CF1322;">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Bị Từ Chối (Rejected)</div>
    <div style="font-size: 1.8rem; font-weight: 700; color: #CF1322; margin-top: 4px;"><?= (int)$rejectedCount ?></div>
    <a href="<?= base_url('admin/reviews?status=rejected') ?>" style="font-size: 12px; color: #CF1322; text-decoration: none;">Xem đánh giá bị từ chối →</a>
  </div>

  <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 18px; border-left: 4px solid #8C8C8C;">
    <div style="font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Đang Ẩn (Hidden)</div>
    <div style="font-size: 1.8rem; font-weight: 700; color: #595959; margin-top: 4px;"><?= (int)$hiddenCount ?></div>
    <a href="<?= base_url('admin/reviews?status=hidden') ?>" style="font-size: 12px; color: #595959; text-decoration: none;">Xem đánh giá tạm ẩn →</a>
  </div>

</div>

<!-- Filter Bar -->
<div class="card" style="margin-bottom: var(--space-xl); padding: var(--space-lg); background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
  <form action="<?= base_url('admin/reviews') ?>" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--space-md); align-items: flex-end;">
    
    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block;">Từ khóa tìm kiếm</label>
      <input type="text" name="search" class="form-control" placeholder="Nội dung, Tên KH, Tên SP/DV..." value="<?= e($filters['search'] ?? '') ?>" style="width: 100%; height: 38px; padding: 0 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block;">Loại đánh giá</label>
      <select name="type" style="width: 100%; height: 38px; padding: 0 8px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
        <option value="">-- Tất cả đối tượng --</option>
        <option value="product" <?= ($filters['type'] ?? '') === 'product' ? 'selected' : '' ?>>🧴 Mỹ phẩm (Product)</option>
        <option value="service" <?= ($filters['type'] ?? '') === 'service' ? 'selected' : '' ?>>💆‍♀️ Dịch vụ Spa (Service)</option>
      </select>
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block;">Xếp hạng sao</label>
      <select name="rating" style="width: 100%; height: 38px; padding: 0 8px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
        <option value="">-- Tất cả số sao --</option>
        <option value="5" <?= (string)($filters['rating'] ?? '') === '5' ? 'selected' : '' ?>>5 Sao (★★★★★)</option>
        <option value="4" <?= (string)($filters['rating'] ?? '') === '4' ? 'selected' : '' ?>>4 Sao (★★★★☆)</option>
        <option value="3" <?= (string)($filters['rating'] ?? '') === '3' ? 'selected' : '' ?>>3 Sao (★★★☆☆)</option>
        <option value="2" <?= (string)($filters['rating'] ?? '') === '2' ? 'selected' : '' ?>>2 Sao (★★☆☆☆)</option>
        <option value="1" <?= (string)($filters['rating'] ?? '') === '1' ? 'selected' : '' ?>>1 Sao (★☆☆☆☆)</option>
      </select>
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block;">Trạng thái duyệt</label>
      <select name="status" style="width: 100%; height: 38px; padding: 0 8px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
        <option value="">-- Tất cả trạng thái --</option>
        <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Chờ duyệt (Pending)</option>
        <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Đã duyệt (Approved)</option>
        <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Bị từ chối (Rejected)</option>
        <option value="hidden" <?= ($filters['status'] ?? '') === 'hidden' ? 'selected' : '' ?>>Đã ẩn (Hidden)</option>
      </select>
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block;">Từ ngày</label>
      <input type="date" name="from_date" value="<?= e($filters['from_date'] ?? '') ?>" style="width: 100%; height: 38px; padding: 0 8px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
    </div>

    <div>
      <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block;">Đến ngày</label>
      <input type="date" name="to_date" value="<?= e($filters['to_date'] ?? '') ?>" style="width: 100%; height: 38px; padding: 0 8px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13px;">
    </div>

    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary btn-sm" style="flex: 1; height: 38px; font-size: 13px;">
        🔍 Lọc
      </button>
      <a href="<?= base_url('admin/reviews') ?>" class="btn btn-outline btn-sm" title="Đặt lại bộ lọc" style="height: 38px; line-height: 26px; padding: 0 12px;">
        🔄
      </a>
    </div>

  </form>
</div>

<!-- Table of Reviews -->
<div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm);">
  <div style="overflow-x: auto;">
    <table class="table" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
      <thead>
        <tr style="background: #FAF9F6; border-bottom: 1px solid var(--color-border-subtle); text-align: left;">
          <th style="padding: 12px 16px; width: 60px;">ID</th>
          <th style="padding: 12px 16px;">Khách Hàng</th>
          <th style="padding: 12px 16px;">Đối Tượng Đánh Giá</th>
          <th style="padding: 12px 16px; width: 100px;">Xếp Hạng</th>
          <th style="padding: 12px 16px;">Nội Dung Nhận Xét</th>
          <th style="padding: 12px 16px; width: 130px; text-align: center;">Trạng Thái</th>
          <th style="padding: 12px 16px; width: 110px;">Ngày Tạo</th>
          <th style="padding: 12px 16px; width: 160px; text-align: right;">Hành Động</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($reviews)): ?>
          <tr>
            <td colspan="8" style="padding: 40px; text-align: center; color: var(--color-text-muted);">
              Không tìm thấy bản ghi đánh giá nào khớp với tiêu chí tìm kiếm.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($reviews as $r): ?>
            <tr style="border-bottom: 1px solid var(--color-border-subtle); vertical-align: top;">
              <td style="padding: 14px 16px; font-weight: 700; color: var(--color-primary-dark);">
                #<?= $r['id'] ?>
              </td>

              <!-- Customer info -->
              <td style="padding: 14px 16px;">
                <div style="font-weight: 600; color: var(--color-primary-dark);"><?= e($r['customer_name'] ?? 'Khách hàng') ?></div>
                <div style="font-size: 12px; color: var(--color-text-muted);"><?= e($r['customer_email'] ?? '') ?></div>
              </td>

              <!-- Target item -->
              <td style="padding: 14px 16px;">
                <?php if ($r['reviewable_type'] === 'product'): ?>
                  <span style="font-size: 11px; text-transform: uppercase; color: var(--color-accent-gold); font-weight: 700;">🧴 Sản phẩm</span>
                  <div style="font-weight: 600; font-size: 13.5px;"><?= e($r['product_name'] ?? 'Sản phẩm #' . $r['product_id']) ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);">Đơn: #<?= e($r['order_code'] ?? 'N/A') ?></div>
                <?php else: ?>
                  <span style="font-size: 11px; text-transform: uppercase; color: var(--color-primary); font-weight: 700;">💆‍♀️ Dịch vụ Spa</span>
                  <div style="font-weight: 600; font-size: 13.5px;"><?= e($r['service_name'] ?? 'Dịch vụ #' . $r['service_id']) ?></div>
                  <div style="font-size: 11.5px; color: var(--color-text-muted);">Lịch hẹn: #<?= e($r['appointment_code'] ?? 'N/A') ?></div>
                <?php endif; ?>
              </td>

              <!-- Rating -->
              <td style="padding: 14px 16px; white-space: nowrap;">
                <div style="color: #FADB14; font-size: 14px;">
                  <?= str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating']) ?>
                </div>
                <div style="font-size: 12px; font-weight: 600; color: var(--color-text-main); margin-top: 2px;">
                  <?= (int)$r['rating'] ?> / 5 sao
                </div>
              </td>

              <!-- Comment -->
              <td style="padding: 14px 16px; max-width: 280px;">
                <div style="font-size: 13px; line-height: 1.5; color: var(--color-text-main);">
                  <?= e(mb_strimwidth($r['comment'], 0, 110, '...')) ?>
                </div>
                <?php if (!empty($r['admin_reply'])): ?>
                  <div style="margin-top: 6px; font-size: 12px; color: var(--color-primary); background: #FAF8F5; padding: 4px 8px; border-radius: 4px; border-left: 2px solid var(--color-accent-gold);">
                    💬 <strong>Đã phản hồi:</strong> <?= e(mb_strimwidth($r['admin_reply'], 0, 60, '...')) ?>
                  </div>
                <?php endif; ?>
                <?php if ($r['status'] === 'rejected' && !empty($r['rejection_reason'])): ?>
                  <div style="margin-top: 6px; font-size: 12px; color: #CF1322; background: #FFF1F0; padding: 4px 8px; border-radius: 4px;">
                    ❌ <strong>Lý do từ chối:</strong> <?= e($r['rejection_reason']) ?>
                  </div>
                <?php endif; ?>
              </td>

              <!-- Status -->
              <td style="padding: 14px 16px; text-align: center;">
                <?php if ($r['status'] === 'approved'): ?>
                  <span style="background: #E6F7ED; color: #237804; border: 1px solid #B7EB8F; font-size: 11.5px; padding: 3px 8px; border-radius: 12px; font-weight: 600; display: inline-block;">
                    Đã duyệt
                  </span>
                <?php elseif ($r['status'] === 'pending'): ?>
                  <span style="background: #FFFBE6; color: #D48806; border: 1px solid #FFE58F; font-size: 11.5px; padding: 3px 8px; border-radius: 12px; font-weight: 600; display: inline-block;">
                    Chờ duyệt
                  </span>
                <?php elseif ($r['status'] === 'rejected'): ?>
                  <span style="background: #FFF1F0; color: #CF1322; border: 1px solid #FFA39E; font-size: 11.5px; padding: 3px 8px; border-radius: 12px; font-weight: 600; display: inline-block;">
                    Bị từ chối
                  </span>
                <?php else: ?>
                  <span style="background: #F5F5F5; color: #595959; border: 1px solid #D9D9D9; font-size: 11.5px; padding: 3px 8px; border-radius: 12px; font-weight: 600; display: inline-block;">
                    Tạm ẩn
                  </span>
                <?php endif; ?>
              </td>

              <!-- Date -->
              <td style="padding: 14px 16px; font-size: 12.5px; color: var(--color-text-muted); white-space: nowrap;">
                <?= format_date($r['created_at'], 'd/m/Y') ?>
                <div style="font-size: 11px;"><?= format_date($r['created_at'], 'H:i') ?></div>
              </td>

              <!-- Actions -->
              <td style="padding: 14px 16px; text-align: right; white-space: nowrap;">
                <div style="display: inline-flex; gap: 4px; justify-content: flex-end;">
                  
                  <a href="<?= base_url('admin/reviews/' . $r['id']) ?>" class="btn btn-outline btn-xs" title="Xem chi tiết" style="padding: 3px 7px;">
                    👁️
                  </a>

                  <?php if ($r['status'] !== 'approved'): ?>
                    <form method="POST" action="<?= base_url('admin/reviews/' . $r['id'] . '/approve') ?>" style="margin: 0; display: inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-xs" title="Phê duyệt" style="background: #389E0D; color: #FFF; padding: 3px 7px; border: none; border-radius: 4px;">
                        ✓
                      </button>
                    </form>
                  <?php endif; ?>

                  <?php if ($r['status'] !== 'rejected'): ?>
                    <button type="button" class="btn btn-xs" onclick="openRejectModal(<?= (int)$r['id'] ?>)" title="Từ chối" style="background: #CF1322; color: #FFF; padding: 3px 7px; border: none; border-radius: 4px;">
                      ✕
                    </button>
                  <?php endif; ?>

                  <?php if ($r['status'] === 'approved'): ?>
                    <form method="POST" action="<?= base_url('admin/reviews/' . $r['id'] . '/hide') ?>" style="margin: 0; display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn ẩn đánh giá này khỏi trang công khai?');">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-xs" title="Ẩn hiển thị" style="background: #8C8C8C; color: #FFF; padding: 3px 7px; border: none; border-radius: 4px;">
                        🚫
                      </button>
                    </form>
                  <?php endif; ?>

                  <button type="button" class="btn btn-outline btn-xs" onclick="openReplyModal(<?= (int)$r['id'] ?>, '<?= e(addslashes($r['admin_reply'] ?? '')) ?>')" title="Phản hồi" style="padding: 3px 7px;">
                    💬
                  </button>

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
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-top: 1px solid var(--color-border-subtle); background: #FAF9F6;">
      <span style="font-size: 13px; color: var(--color-text-muted);">
        Trang <?= $page ?> / <?= $totalPages ?> (Tổng <?= (int)$total ?> đánh giá)
      </span>
      <div style="display: flex; gap: 4px;">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <?php $query = array_merge($_GET, ['page' => $p]); ?>
          <a href="<?= base_url('admin/reviews') . '?' . http_build_query($query) ?>" class="btn btn-sm <?= $p === $page ? 'btn-primary' : 'btn-outline' ?>" style="min-width: 32px; padding: 4px 8px; text-align: center;">
            <?= $p ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<!-- MODAL TỪ CHỐI ĐÁNH GIÁ (REJECT MODAL) -->
<div id="rejectModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; padding: 16px;">
  <div style="background: #FFFFFF; border-radius: 8px; width: 100%; max-width: 480px; padding: 24px; box-shadow: var(--shadow-2); position: relative;">
    <button type="button" onclick="closeRejectModal()" style="position: absolute; right: 16px; top: 16px; background: none; border: none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
    <h3 style="font-size: 1.25rem; margin-top: 0; margin-bottom: 8px; color: #CF1322;">
      Từ Chối Phê Duyệt Đánh Giá
    </h3>
    <p style="font-size: 13.5px; color: var(--color-text-muted); margin-bottom: 16px;">
      Vui lòng nhập lý do từ chối để thông báo minh bạch tới khách hàng:
    </p>

    <form id="rejectForm" method="POST" action="">
      <?= csrf_field() ?>
      <div style="margin-bottom: 16px;">
        <label style="display: block; font-weight: 600; font-size: 13.5px; margin-bottom: 6px;">
          Lý do từ chối <span style="color: #CF1322;">*</span>
        </label>
        <textarea name="rejection_reason" required rows="3" 
                  placeholder="Ví dụ: Đánh giá chứa ngôn từ không phù hợp, spam hoặc không liên quan đến sản phẩm/dịch vụ..."
                  style="width: 100%; padding: 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13.5px;"></textarea>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 8px;">
        <button type="button" class="btn btn-outline btn-sm" onclick="closeRejectModal()">Hủy</button>
        <button type="submit" class="btn btn-sm" style="background: #CF1322; color: #FFF; border: none; font-weight: 600; padding: 6px 16px; border-radius: 4px;">
          Xác Nhận Từ Chối
        </button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL PHẢN HỒI ĐÁNH GIÁ (REPLY MODAL) -->
<div id="replyModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; padding: 16px;">
  <div style="background: #FFFFFF; border-radius: 8px; width: 100%; max-width: 500px; padding: 24px; box-shadow: var(--shadow-2); position: relative;">
    <button type="button" onclick="closeReplyModal()" style="position: absolute; right: 16px; top: 16px; background: none; border: none; font-size: 20px; cursor: pointer; color: #888;">✕</button>
    <h3 style="font-size: 1.25rem; margin-top: 0; margin-bottom: 8px; color: var(--color-primary-dark);">
      Phản Hồi Chính Thức Từ Ban Quản Lý
    </h3>
    <p style="font-size: 13.5px; color: var(--color-text-muted); margin-bottom: 16px;">
      Nội dung phản hồi sẽ được hiển thị công khai ngay dưới đánh giá của khách hàng.
    </p>

    <form id="replyForm" method="POST" action="">
      <?= csrf_field() ?>
      <div style="margin-bottom: 16px;">
        <label style="display: block; font-weight: 600; font-size: 13.5px; margin-bottom: 6px;">
          Nội dung phản hồi <span style="color: #CF1322;">*</span>
        </label>
        <textarea name="admin_reply" id="replyTextarea" required rows="4" 
                  placeholder="Ví dụ: Dạ <?= e(config('app.name', 'TranLoc SPA')) ?> cảm ơn Quý khách rất nhiều vì đã chia sẻ cảm nhận tuyệt vời..."
                  style="width: 100%; padding: 10px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 13.5px;"></textarea>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 8px;">
        <button type="button" class="btn btn-outline btn-sm" onclick="closeReplyModal()">Hủy</button>
        <button type="submit" class="btn btn-primary btn-sm" style="font-weight: 600; padding: 6px 16px;">
          Gửi Phản Hồi
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openRejectModal(reviewId) {
  document.getElementById('rejectForm').action = '<?= base_url('admin/reviews/') ?>' + reviewId + '/reject';
  document.getElementById('rejectModal').style.display = 'flex';
}
function closeRejectModal() {
  document.getElementById('rejectModal').style.display = 'none';
}

function openReplyModal(reviewId, currentReply) {
  document.getElementById('replyForm').action = '<?= base_url('admin/reviews/') ?>' + reviewId + '/reply';
  document.getElementById('replyTextarea').value = currentReply || '';
  document.getElementById('replyModal').style.display = 'flex';
}
function closeReplyModal() {
  document.getElementById('replyModal').style.display = 'none';
}
</script>
