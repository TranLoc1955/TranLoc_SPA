<main class="page-container container" style="max-width: 900px; padding-top: var(--space-2xl); padding-bottom: var(--space-3xl);">

  <!-- Breadcrumb -->
  <nav class="breadcrumb" aria-label="Đường dẫn điều hướng" style="margin-bottom: var(--space-lg); font-size: 13.5px;">
    <a href="<?= base_url() ?>">Trang chủ</a>
    <span class="breadcrumb-separator">/</span>
    <a href="<?= base_url('account/orders') ?>">Đơn hàng của tôi</a>
    <span class="breadcrumb-separator">/</span>
    <a href="<?= base_url('account/orders/' . $order['id']) ?>">#<?= e($order['order_code']) ?></a>
    <span class="breadcrumb-separator">/</span>
    <span class="breadcrumb-current">Thanh toán</span>
  </nav>

  <!-- Flash Messages -->
  <?php if ($success = flash_get('success')): ?>
    <div class="alert alert-success" style="margin-bottom: var(--space-lg); display: flex; align-items: center; gap: 8px;">
      <i data-lucide="check-circle" style="color: #2E7D32;"></i>
      <span><?= e($success) ?></span>
    </div>
  <?php endif; ?>

  <?php if ($error = flash_get('error')): ?>
    <div class="alert alert-danger" style="margin-bottom: var(--space-lg); display: flex; align-items: center; gap: 8px;">
      <i data-lucide="alert-circle" style="color: #CF1322;"></i>
      <span><?= e($error) ?></span>
    </div>
  <?php endif; ?>

  <!-- Card Chính: Thông Tin Thanh Toán -->
  <div class="card" style="border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-xl); background: #FFFFFF; box-shadow: var(--shadow-sm); margin-bottom: var(--space-xl);">
    
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: var(--space-md); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: var(--space-md); margin-bottom: var(--space-lg);">
      <div>
        <span style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-accent-gold); font-weight: 600;">
          ✧ Cổng Thanh Toán An Toàn
        </span>
        <h1 style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--color-primary-dark); margin: 4px 0;">
          Đơn Hàng #<?= e($order['order_code']) ?>
        </h1>
        <div style="font-size: 13.5px; color: var(--color-text-muted);">
          Ngày tạo: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?> · Người nhận: <strong><?= e($order['customer_name']) ?></strong>
        </div>
      </div>

      <div style="text-align: right;">
        <div style="font-size: 12px; color: var(--color-text-muted); margin-bottom: 4px;">Trạng thái thanh toán:</div>
        <div><?= payment_status_badge($payment['payment_status'] ?? $order['payment_status']) ?></div>
      </div>
    </div>

    <!-- Tóm Tắt Số Tiền Cần Thanh Toán -->
    <div style="background: var(--color-surface, #FAF7F2); border-radius: var(--radius-sm); padding: var(--space-md) var(--space-lg); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm); margin-bottom: var(--space-xl);">
      <div>
        <div style="font-size: 13px; color: var(--color-text-muted);">Tổng số tiền thanh toán:</div>
        <div style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 700; color: #CF1322;">
          <?= format_vnd($order['total_price']) ?>
        </div>
      </div>
      <div style="text-align: right;">
        <div style="font-size: 13px; color: var(--color-text-muted);">Hình thức:</div>
        <strong style="color: var(--color-primary-dark); font-size: 14.5px;">
          <?= payment_method_label($order['payment_method']) ?>
        </strong>
      </div>
    </div>

    <!-- NỘI DUNG 1: PHƯƠNG THỨC CHUYỂN KHOẢN NGÂN HÀNG (VIETQR) -->
    <?php if ($order['payment_method'] === 'bank_transfer'): ?>
      
      <?php if (($payment['payment_status'] ?? 'pending') === 'completed'): ?>
        <!-- Khi đã thanh toán thành công -->
        <div style="background: #F6FFED; border: 1px solid #B7EB8F; border-radius: var(--radius-sm); padding: var(--space-lg); text-align: center; margin-bottom: var(--space-xl);">
          <div style="font-size: 2.2rem; margin-bottom: var(--space-xs);">🌿</div>
          <h3 style="color: #2E7D32; font-size: 1.2rem; margin-bottom: 6px;">Thanh Toán Đã Được Xác Nhận Hoàn Tất</h3>
          <p style="font-size: 13.5px; color: #555; max-width: 550px; margin: 0 auto;">
            Hệ thống <?= e(config('app.name', 'TranLoc SPA')) ?> đã đối soát thành công giao dịch chuyển khoản cho đơn hàng này. Nhân viên chuẩn bị đóng gói và bàn giao sản phẩm sớm nhất đến quý khách.
          </p>
          <?php if (!empty($payment['confirmed_at'])): ?>
            <div style="font-size: 12.5px; color: #777; margin-top: 8px;">
              Thời gian xác nhận: <strong><?= date('d/m/Y H:i:s', strtotime($payment['confirmed_at'])) ?></strong>
            </div>
          <?php endif; ?>
        </div>

      <?php else: ?>
        <!-- Khi đang chờ chuyển khoản -->
        <div style="display: grid; grid-template-columns: 1fr; gap: var(--space-xl); margin-bottom: var(--space-xl);">
          
          <div style="background: #FFFFFF; border: 1px dashed var(--color-accent-gold); border-radius: var(--radius-md); padding: var(--space-lg);">
            <div style="display: flex; gap: var(--space-xl); flex-wrap: wrap; align-items: center; justify-content: center;">
              
              <!-- Cột Mã VietQR -->
              <div style="text-align: center; max-width: 260px;">
                <div style="padding: 12px; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-sm); box-shadow: var(--shadow-sm); display: inline-block;">
                  <img src="<?= e($vietQrUrl) ?>" alt="VietQR Payment Code" style="width: 100%; max-width: 220px; display: block;">
                </div>
                <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 8px;">
                  📲 Mở App ngân hàng quét mã QR để điền tự động
                </div>
              </div>

              <!-- Cột Chi tiết Tài khoản Chuyển tiền -->
              <div style="flex: 1; min-width: 280px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: var(--space-sm);">
                  <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #52C41A;"></span>
                  <strong style="color: var(--color-primary-dark); font-size: 15px;">Thông Tin Tài Khoản <?= e(config('app.name', 'TranLoc SPA')) ?></strong>
                  <?php if (!empty($bankConfig['is_demo'])): ?>
                    <span style="font-size: 11px; background: #FFF7E6; color: #D46B08; border: 1px solid #FFD591; padding: 2px 6px; border-radius: 4px;">Tài Khoản Demo</span>
                  <?php endif; ?>
                </div>

                <div style="background: #FAFAFA; border: 1px solid var(--color-border-subtle); border-radius: 6px; padding: 14px; font-size: 13.5px; line-height: 1.8;">
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="color: var(--color-text-muted);">Ngân hàng:</span>
                    <strong><?= e($bankConfig['bank_name']) ?></strong>
                  </div>
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="color: var(--color-text-muted);">Chi nhánh:</span>
                    <span><?= e($bankConfig['branch'] ?? 'Toàn quốc') ?></span>
                  </div>
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="color: var(--color-text-muted);">Số tài khoản:</span>
                    <div>
                      <strong id="stkValue" style="font-family: monospace; font-size: 15px; color: var(--color-primary-dark); letter-spacing: 0.05em;"><?= e($bankConfig['account_number']) ?></strong>
                      <button type="button" onclick="copyText('stkValue', this)" class="btn btn-sm btn-outline" style="padding: 1px 8px; font-size: 11px; margin-left: 6px;">Sao chép</button>
                    </div>
                  </div>
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="color: var(--color-text-muted);">Chủ tài khoản:</span>
                    <strong style="text-transform: uppercase;"><?= e($bankConfig['account_holder']) ?></strong>
                  </div>
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="color: var(--color-text-muted);">Số tiền:</span>
                    <div>
                      <strong id="amountValue" style="color: #CF1322; font-family: monospace; font-size: 15px;"><?= (int)$order['total_price'] ?></strong>
                      <span style="font-size: 12px; color: #555;"> (<?= format_vnd($order['total_price']) ?>)</span>
                      <button type="button" onclick="copyText('amountValue', this)" class="btn btn-sm btn-outline" style="padding: 1px 8px; font-size: 11px; margin-left: 6px;">Sao chép</button>
                    </div>
                  </div>
                  <div style="display: flex; justify-content: space-between; align-items: center; background: #FFFBE6; padding: 6px 10px; border-radius: 4px; border: 1px solid #FFE58F;">
                    <span style="color: #D48806; font-weight: 500;">Nội dung chuyển khoản:</span>
                    <div>
                      <strong id="syntaxValue" style="color: #CF1322; font-family: monospace; font-size: 15px;"><?= e($transferSyntax) ?></strong>
                      <button type="button" onclick="copyText('syntaxValue', this)" class="btn btn-sm btn-outline" style="padding: 1px 8px; font-size: 11px; margin-left: 6px; background:#fff;">Sao chép</button>
                    </div>
                  </div>
                </div>

                <div style="font-size: 12px; color: var(--color-text-muted); margin-top: 10px; line-height: 1.5;">
                  ⚠️ <em>Lưu ý quan trọng: Quý khách vui lòng nhập chính xác <strong>Nội dung chuyển khoản</strong> để hệ thống tự động nhận diện đơn hàng của quý khách.</em>
                </div>
              </div>

            </div>
          </div>

          <!-- FORM: Khách hàng gửi thông báo đã chuyển khoản -->
          <div style="background: #FAFAFA; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-lg);">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: var(--space-sm);">
              <i data-lucide="bell" style="color: var(--color-primary-dark); width: 18px; height: 18px;"></i>
              <h3 style="font-size: 1.1rem; color: var(--color-primary-dark); margin: 0;">Thông Báo Đã Chuyển Khoản Cho Spa</h3>
            </div>
            <p style="font-size: 13px; color: var(--color-text-muted); margin-bottom: var(--space-md);">
              Sau khi quý khách đã thực hiện chuyển khoản thành công từ ngân hàng, vui lòng gửi thông tin giao dịch dưới đây để chuyên viên <?= e(config('app.name', 'TranLoc SPA')) ?> ưu tiên đối soát.
            </p>

            <?php if (!empty($payment['bank_reference'])): ?>
              <div style="background: #E6F7FF; border: 1px solid #91D5FF; border-radius: 4px; padding: 12px; font-size: 13px; color: #0050B3; margin-bottom: var(--space-md);">
                💬 <strong>Quý khách đã gửi thông báo giao dịch:</strong><br>
                Mã tham chiếu: <code style="font-weight: 700; background: #fff; padding: 2px 6px; border-radius: 3px;"><?= e($payment['bank_reference']) ?></code>
                <?php if (!empty($payment['proof_image'])): ?>
                  · <a href="<?= e(product_image_url($payment['proof_image'])) ?>" target="_blank" style="color: #096DD9; text-decoration: underline;">Xem ảnh biên nhận đã tải lên</a>
                <?php endif; ?>
                <div style="font-size: 12px; color: #555; margin-top: 4px;">Quý khách có thể gửi lại thông tin mới nếu cần bổ sung.</div>
              </div>
            <?php endif; ?>

            <form action="<?= base_url('account/orders/' . $order['id'] . '/payment/notify') ?>" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

              <div class="form-group" style="margin-bottom: var(--space-md);">
                <label class="form-label" for="bank_reference">
                  Mã giao dịch ngân hàng / 4 số cuối tài khoản gửi tiền <span style="color:#CF1322;">*</span>
                </label>
                <input 
                  type="text" 
                  name="bank_reference" 
                  id="bank_reference" 
                  class="form-control" 
                  placeholder="Ví dụ: FT24110912345678 hoặc MB 4 số cuối 6868"
                  value="<?= e($payment['bank_reference'] ?? '') ?>"
                  required
                >
                <div class="form-helper" style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">
                  Mã giao dịch hiển thị trên biên nhận ngân hàng của quý khách sau khi chuyển thành công.
                </div>
              </div>

              <div class="form-group" style="margin-bottom: var(--space-md);">
                <label class="form-label" for="proof_image">
                  Ảnh chụp biên lai / Màn hình chuyển khoản thành công (Không bắt buộc)
                </label>
                <input 
                  type="file" 
                  name="proof_image" 
                  id="proof_image" 
                  class="form-control" 
                  accept="image/jpeg,image/png,image/webp"
                >
                <div class="form-helper" style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px;">
                  Định dạng ảnh: JPG, PNG, WEBP. Dung lượng tối đa: 5MB.
                </div>
              </div>

              <div class="form-group" style="margin-bottom: var(--space-lg);">
                <label class="form-label" for="customer_notes">Ghi chú bổ sung (nếu có)</label>
                <textarea 
                  name="customer_notes" 
                  id="customer_notes" 
                  rows="2" 
                  class="form-control" 
                  placeholder="Ghi chú thêm về thời gian chuyển hoặc ngân hàng gửi tiền..."
                ></textarea>
              </div>

              <button type="submit" class="btn btn-primary" style="min-width: 220px;">
                <i data-lucide="send" style="width: 16px; height: 16px; margin-right: 6px;"></i>
                Gửi Xác Nhận Đã Chuyển Tiền
              </button>
            </form>
          </div>

        </div>
      <?php endif; ?>

    <!-- NỘI DUNG 2: PHƯƠNG THỨC TIỀN MẶT KHI NHẬN HÀNG (COD) -->
    <?php else: ?>

      <div style="background: #F8F9F8; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: var(--space-xl); text-align: center; margin-bottom: var(--space-xl);">
        <div style="width: 60px; height: 60px; border-radius: 50%; background: #E6F7ED; color: #2E7D32; display: grid; place-content: center; margin: 0 auto var(--space-md); font-size: 24px;">
          💵
        </div>
        <h3 style="color: var(--color-primary-dark); font-size: 1.25rem; margin-bottom: 8px;">
          Thanh Toán Tiền Mặt Khi Nhận Hàng (COD)
        </h3>
        <p style="font-size: 14px; color: var(--color-text-muted); max-width: 520px; margin: 0 auto var(--space-md); line-height: 1.6;">
          <?= e($codConfig['description']) ?>
        </p>

        <div style="background: #FFFFFF; border: 1px dashed var(--color-border-subtle); border-radius: 6px; padding: 12px 18px; display: inline-block; text-align: left; margin-bottom: var(--space-md);">
          <div>Địa chỉ nhận hàng: <strong><?= e($order['shipping_address']) ?></strong></div>
          <div>Số tiền cần thanh toán cho Shipper: <strong style="color: #CF1322; font-size: 15px;"><?= format_vnd($order['total_price']) ?></strong></div>
        </div>

        <div style="font-size: 13px; color: #777;">
          <?= e($codConfig['instructions']) ?>
        </div>
      </div>

    <?php endif; ?>

    <!-- Nút điều hướng chân trang -->
    <div style="display: flex; gap: var(--space-sm); justify-content: center; flex-wrap: wrap; border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-lg);">
      <a href="<?= base_url('account/orders/' . $order['id']) ?>" class="btn btn-outline" style="min-width: 170px;">
        📦 Chi Tiết Đơn Hàng
      </a>
      <a href="<?= base_url('account/orders') ?>" class="btn btn-secondary" style="min-width: 170px;">
        📜 Danh Sách Đơn Hàng
      </a>
      <a href="<?= base_url('products') ?>" class="btn btn-primary" style="min-width: 160px;">
        🌿 Tiếp Tục Mua Sắm
      </a>
    </div>

  </div>

</main>

<script>
  function copyText(elementId, btnElement) {
    const el = document.getElementById(elementId);
    if (!el) return;
    const text = el.innerText.trim();
    navigator.clipboard.writeText(text).then(function() {
      const originalText = btnElement.innerText;
      btnElement.innerText = 'Đã chép!';
      btnElement.style.borderColor = '#52C41A';
      btnElement.style.color = '#52C41A';
      setTimeout(function() {
        btnElement.innerText = originalText;
        btnElement.style.borderColor = '';
        btnElement.style.color = '';
      }, 2000);
    }).catch(function(err) {
      console.error('Không thể sao chép văn bản: ', err);
    });
  }
</script>
