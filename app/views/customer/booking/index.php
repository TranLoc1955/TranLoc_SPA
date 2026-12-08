<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary, #F4F6F3); padding: var(--space-md, 16px) 0;">
  <div class="container">
    <nav class="breadcrumb" style="display: flex; gap: 8px; font-size: 13.5px; margin-bottom: 8px;">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('services') ?>">Dịch vụ Spa</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active" style="color: var(--color-primary-dark, #2D312E); font-weight: 600;">Đặt lịch trực tuyến</span>
    </nav>
    <h1 style="font-family: var(--font-serif, 'Be Vietnam Pro', sans-serif); font-size: 2.25rem; margin-bottom: 4px; color: var(--color-primary-dark, #2D312E);">
      Đặt Lịch Trải Nghiệm Liệu Trình
    </h1>
    <p style="color: var(--color-text-muted, #6F7771); font-size: 14.5px; margin-bottom: 0;">
      Quy trình đặt lịch thông minh 6 bước &bull; Đảm bảo tiêu chuẩn phục vụ chu đáo độc bản
    </p>
  </div>
</div>

<main id="booking-wizard-root" class="container section" style="padding-top: var(--space-xl, 32px); padding-bottom: var(--space-3xl, 64px);">

  <!-- 6-Step Visual Progress Bar -->
  <div class="booking-progress-container" style="margin-bottom: var(--space-2xl, 40px);">
    <div class="booking-progress-track">
      <div id="booking-progress-fill" class="booking-progress-fill" style="width: 0%;"></div>
    </div>
    <div class="booking-progress-steps">
      <button type="button" class="booking-step-btn active" data-step="1">
        <div class="booking-step-circle">1</div>
        <span class="booking-step-label">1. Dịch Vụ</span>
      </button>
      <button type="button" class="booking-step-btn" data-step="2" disabled>
        <div class="booking-step-circle">2</div>
        <span class="booking-step-label">2. Chuyên Viên</span>
      </button>
      <button type="button" class="booking-step-btn" data-step="3" disabled>
        <div class="booking-step-circle">3</div>
        <span class="booking-step-label">3. Ngày & Giờ</span>
      </button>
      <button type="button" class="booking-step-btn" data-step="4" disabled>
        <div class="booking-step-circle">4</div>
        <span class="booking-step-label">4. Thông Tin</span>
      </button>
      <button type="button" class="booking-step-btn" data-step="5" disabled>
        <div class="booking-step-circle">5</div>
        <span class="booking-step-label">5. Xác Nhận</span>
      </button>
      <button type="button" class="booking-step-btn" data-step="6" disabled>
        <div class="booking-step-circle">6</div>
        <span class="booking-step-label">6. Hoàn Tất</span>
      </button>
    </div>
  </div>

  <!-- Main Wizard Two-Column Layout -->
  <div class="booking-layout" style="display: grid; grid-template-columns: 1fr 340px; gap: var(--space-2xl, 32px); align-items: start;">

    <!-- LEFT COLUMN: Active Step Pane -->
    <div class="booking-main-content">

      <!-- ===================================================================
           BƯỚC 1: SELECT SERVICES
           =================================================================== -->
      <section id="booking-step-1" class="booking-step-pane">
        <div style="margin-bottom: var(--space-lg, 24px);">
          <h2 style="font-family: var(--font-serif, 'Be Vietnam Pro', sans-serif); font-size: 1.75rem; margin-bottom: 6px;">
            Bước 1: Lựa Chọn Dịch Vụ Liệu Trình
          </h2>
          <p style="color: var(--color-text-muted, #6F7771); font-size: 14.5px;">
            Quý khách có thể chọn <strong>một hoặc nhiều dịch vụ</strong> kết hợp. Hệ thống sẽ tự động tổng hợp thời lượng và cộng 15 phút thời gian đệm phục hồi.
          </p>
        </div>

        <!-- Filter Pills & Search Input -->
        <div style="display: flex; gap: var(--space-md, 16px); flex-wrap: wrap; margin-bottom: var(--space-xl, 24px); align-items: center;">
          <div class="bk-service-filter-pills" style="display: flex; gap: 6px; flex-wrap: wrap;">
            <button type="button" class="pill-btn active" data-filter="all">Tất Cả</button>
            <?php foreach ($categories as $cat): ?>
              <button type="button" class="pill-btn" data-filter="<?= e($cat['slug']) ?>">
                <?= e($cat['name']) ?>
              </button>
            <?php endforeach; ?>
          </div>
          <div style="flex: 1; min-width: 220px;">
            <input type="text" id="bk-service-search" class="form-input" placeholder="Tìm tên liệu trình hoặc công dụng...">
          </div>
        </div>

        <!-- Services List -->
        <div id="bk-services-list" style="display: flex; flex-direction: column; gap: var(--space-md, 16px);">
          <?php if (empty($services)): ?>
            <div class="card" style="padding: 32px; text-align: center; color: var(--color-text-muted);">
              Hiện chưa có dịch vụ nào đang mở đặt lịch.
            </div>
          <?php else: ?>
            <?php foreach ($services as $srv): ?>
              <div class="booking-service-card card <?= (in_array((int)$srv['id'], $preselectedServiceIds ?? [$preselectedServiceId ?? 0], true)) ? 'selected' : '' ?>"
                   data-id="<?= (int)$srv['id'] ?>"
                   data-name="<?= e($srv['name']) ?>"
                   data-price="<?= (float)$srv['price'] ?>"
                   data-duration="<?= (int)$srv['duration_minutes'] ?>"
                   data-category-slug="<?= e($srv['category_slug'] ?? '') ?>"
                   data-category-name="<?= e($srv['category_name'] ?? '') ?>"
                   data-image="<?= e(service_image_url($srv['thumbnail'] ?? null)) ?>"
                   style="display: grid; grid-template-columns: 100px 1fr auto; gap: var(--space-md, 16px); align-items: center; padding: 16px; border: 1.5px solid var(--color-border-subtle, #E5E8E4); border-radius: var(--radius-md, 12px); cursor: pointer; transition: all 0.2s ease;">
                
                <img src="<?= e(service_image_url($srv['thumbnail'] ?? null)) ?>" 
                     alt="<?= e($srv['name']) ?>" 
                     style="width: 100px; height: 80px; object-fit: cover; border-radius: var(--radius-sm, 8px);">

                <div>
                  <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <span class="badge" style="background: rgba(74, 107, 93, 0.1); color: var(--color-primary, #4A6B5D); font-size: 11px; font-weight: 600;">
                      <?= e($srv['category_name'] ?? 'Spa') ?>
                    </span>
                    <span style="font-size: 12.5px; color: var(--color-text-muted);">
                      ⏱ <?= (int)$srv['duration_minutes'] ?> phút
                    </span>
                  </div>
                  <h3 style="font-family: var(--font-serif, 'Be Vietnam Pro', sans-serif); font-size: 1.15rem; margin-bottom: 4px; color: var(--color-primary-dark);">
                    <?= e($srv['name']) ?>
                  </h3>
                  <p style="font-size: 13px; color: var(--color-text-muted); margin: 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    <?= e($srv['short_description'] ?? '') ?>
                  </p>
                </div>

                <div style="text-align: right; min-width: 130px;">
                  <div style="font-size: 1.05rem; font-weight: 700; color: var(--color-primary-dark, #2D312E); margin-bottom: 8px; white-space: nowrap;">
                    <?= format_vnd($srv['price']) ?>
                  </div>
                  <button type="button" class="btn btn-sm btn-select-service <?= ($preselectedServiceId === (int)$srv['id']) ? 'btn-primary' : 'btn-secondary' ?>" style="pointer-events: none;">
                    <?= ($preselectedServiceId === (int)$srv['id']) ? '✓ Đã Chọn' : '+ Chọn Liệu Trình' ?>
                  </button>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>

      <!-- ===================================================================
           BƯỚC 2: SELECT EMPLOYEE
           =================================================================== -->
      <section id="booking-step-2" class="booking-step-pane" style="display: none;">
        <div style="margin-bottom: var(--space-lg, 24px);">
          <h2 style="font-family: var(--font-serif, 'Be Vietnam Pro', sans-serif); font-size: 1.75rem; margin-bottom: 6px;">
            Bước 2: Lựa Chọn Chuyên Viên Phục Vụ
          </h2>
          <p style="color: var(--color-text-muted); font-size: 14.5px;">
            Chọn kỹ thuật viên bạn yêu thích hoặc để hệ thống tự động sắp xếp chuyên viên tay nghề cao và sẵn sàng nhất.
          </p>
        </div>

        <div id="bk-employee-list" style="display: flex; flex-direction: column; gap: var(--space-md, 16px);">
          <!-- Auto-assign card -->
          <div class="booking-employee-card card selected" data-id="auto"
               style="display: grid; grid-template-columns: 80px 1fr auto; gap: var(--space-md, 16px); align-items: center; padding: 18px; border: 2px solid var(--color-accent-gold, #D4AF37); border-radius: var(--radius-md, 12px); cursor: pointer;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: #FAF5EB; border: 2px solid var(--color-accent-gold); display: flex; align-items: center; justify-content: center; font-size: 32px; color: var(--color-accent-gold);">
              ✧
            </div>
            <div>
              <div class="badge" style="background: rgba(212, 175, 55, 0.15); color: #8C703D; font-size: 11px; font-weight: 700; margin-bottom: 4px;">
                ĐỀ XUẤT TỐI ƯU
              </div>
              <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin-bottom: 2px;">
                Để hệ thống tự động phân công Chuyên viên phù hợp nhất
              </h3>
              <p style="font-size: 13px; color: var(--color-text-muted); margin: 0;">
                Hệ thống tự động lựa chọn kỹ thuật viên đạt chuẩn chuyên môn cho toàn bộ dịch vụ quý khách chọn, có lịch hẹn thấp nhất trong ngày.
              </p>
            </div>
            <div style="text-align: right;">
              <span class="btn btn-sm btn-primary" style="pointer-events: none;">✓ Đang Chọn</span>
            </div>
          </div>

          <!-- Dynamic employees will be rendered here via API -->
          <div id="bk-specialists-container" style="display: flex; flex-direction: column; gap: var(--space-md, 16px);">
            <!-- Rendered by JS -->
          </div>
        </div>
      </section>

      <!-- ===================================================================
           BƯỚC 3: SELECT DATE & TIME
           =================================================================== -->
      <section id="booking-step-3" class="booking-step-pane" style="display: none;">
        <div style="margin-bottom: var(--space-lg, 24px);">
          <h2 style="font-family: var(--font-serif, 'Be Vietnam Pro', sans-serif); font-size: 1.75rem; margin-bottom: 6px;">
            Bước 3: Chọn Ngày & Khung Giờ Trải Nghiệm
          </h2>
          <p style="color: var(--color-text-muted); font-size: 14.5px;">
            Giờ mở cửa phục vụ: <strong><?= e(config('app.opening_hours', '08:00 - 20:30')) ?></strong> hàng ngày. Vui lòng chọn ngày trước để xem các khung giờ còn trống.
          </p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1.15fr; gap: var(--space-xl, 24px); align-items: start;">
          <!-- Calendar Widget -->
          <div>
            <div class="calendar-widget" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-1);">
              <div class="calendar-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3 id="bk-calendar-month-title" style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0;"></h3>
                <div style="display: flex; gap: 4px;">
                  <button type="button" id="bk-calendar-prev" class="action-btn" style="border: 1px solid var(--color-border-subtle); width: 32px; height: 32px; border-radius: 50%; cursor: pointer;">‹</button>
                  <button type="button" id="bk-calendar-next" class="action-btn" style="border: 1px solid var(--color-border-subtle); width: 32px; height: 32px; border-radius: 50%; cursor: pointer;">›</button>
                </div>
              </div>

              <div class="calendar-weekdays" style="display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; font-size: 12px; font-weight: 700; color: var(--color-text-muted); margin-bottom: 8px;">
                <span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span>
              </div>

              <div id="bk-calendar-days" class="calendar-days-grid" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px;">
                <!-- Rendered dynamically -->
              </div>
            </div>
            <div style="margin-top: 8px; font-size: 12px; text-align: center; color: var(--color-text-muted);">
              ✧ Không thể chọn ngày trong quá khứ &bull; Ngày viền vàng là hôm nay
            </div>
          </div>

          <!-- Time Slots Container -->
          <div>
            <div id="bk-date-select-notice" class="empty-state" style="padding: 48px 16px; border: 1.5px dashed var(--color-border-subtle); border-radius: var(--radius-md); text-align: center;">
              <div style="font-size: 2.25rem; color: var(--color-accent-gold); margin-bottom: 8px;">📅</div>
              <h4 style="font-size: 1.15rem; margin-bottom: 6px;">Vui lòng chọn ngày hẹn</h4>
              <p style="color: var(--color-text-muted); font-size: 13.5px; margin: 0;">
                Nhấp vào một ngày hợp lệ trên lịch bên trái để tải khung giờ trống thực tế từ hệ thống.
              </p>
            </div>

            <div id="bk-timeslots-container" style="display: none;">
              <div id="bk-slots-loading" style="display: none; text-align: center; padding: 24px; color: var(--color-text-muted); font-size: 14px;">
                ⏳ Đang kiểm tra lịch trống chuyên viên...
              </div>

              <div id="bk-slots-error" style="display: none; background: #FFF9E6; border: 1px solid #FFE58F; color: #874D00; padding: 16px; border-radius: var(--radius-md); font-size: 13.5px; line-height: 1.5; margin-bottom: 12px;"></div>

              <div id="bk-slots-content">
                <div style="margin-bottom: 12px; font-weight: 600; font-size: 13.5px; color: var(--color-primary-dark);">
                  🌅 Buổi Sáng (08:00 – 12:00)
                </div>
                <div id="bk-morning-slots" class="timeslot-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;"></div>

                <div style="margin-bottom: 12px; font-weight: 600; font-size: 13.5px; color: var(--color-primary-dark);">
                  ☀️ Buổi Chiều (13:00 – 17:30)
                </div>
                <div id="bk-afternoon-slots" class="timeslot-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;"></div>

                <div style="margin-bottom: 12px; font-weight: 600; font-size: 13.5px; color: var(--color-primary-dark);">
                  🌙 Buổi Tối (17:30 – 20:30)
                </div>
                <div id="bk-evening-slots" class="timeslot-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;"></div>
              </div>

              <div style="margin-top: 12px; font-size: 12.5px; color: var(--color-text-muted);">
                ✧ <em>Lưu ý:</em> Khung giờ gạch ngang là thời điểm nhân viên đã kín lịch hẹn hoặc đã hết ca trực.
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================================================================
           BƯỚC 4: CUSTOMER INFORMATION
           =================================================================== -->
      <section id="booking-step-4" class="booking-step-pane" style="display: none;">
        <div style="margin-bottom: var(--space-lg, 24px);">
          <h2 style="font-family: var(--font-serif, 'Be Vietnam Pro', sans-serif); font-size: 1.75rem; margin-bottom: 6px;">
            Bước 4: Thông Tin Người Đặt Lịch
          </h2>
          <p style="color: var(--color-text-muted); font-size: 14.5px;">
            Thông tin sẽ được sử dụng để xác nhận lịch hẹn và chuẩn bị phòng trị liệu theo đúng yêu cầu riêng của quý khách.
          </p>
        </div>

        <div class="card" style="padding: 24px; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md, 16px); margin-bottom: 16px;">
            <div class="form-group">
              <label for="bk-customer-name" class="form-label">Họ và tên quý khách <span class="required" style="color: var(--color-danger);">*</span></label>
              <input type="text" id="bk-customer-name" class="form-input" 
                     value="<?= e($currentUser['full_name'] ?? '') ?>" 
                     placeholder="Ví dụ: Hoàng Yến" required>
            </div>
            <div class="form-group">
              <label for="bk-customer-phone" class="form-label">Số điện thoại liên hệ <span class="required" style="color: var(--color-danger);">*</span></label>
              <input type="tel" id="bk-customer-phone" class="form-input" 
                     value="<?= e($currentUser['phone'] ?? '') ?>" 
                     placeholder="0912 345 678" required>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label for="bk-customer-email" class="form-label">Địa chỉ Email (Nhận phiếu xác nhận) <span class="required" style="color: var(--color-danger);">*</span></label>
            <input type="email" id="bk-customer-email" class="form-input" 
                   value="<?= e($currentUser['email'] ?? '') ?>" 
                   placeholder="hoangyen@example.com" required>
          </div>

          <div class="form-group" style="margin-bottom: 16px;">
            <label for="bk-customer-note" class="form-label">Ghi chú bổ sung cho Kỹ thuật viên (Tùy chọn)</label>
            <textarea id="bk-customer-note" class="form-textarea" rows="3" placeholder="Ví dụ: Tập trung massage vùng vai gáy, giảm lực ấn bắp chân, nhiệt độ phòng ấm hơn..."></textarea>
          </div>

          <div style="background-color: var(--color-bg-secondary); border-left: 3px solid var(--color-primary); padding: 10px 14px; border-radius: var(--radius-sm); font-size: 13px; color: var(--color-text-muted);">
            ✧ <strong>Cam kết bảo mật:</strong> Ghi chú chỉ phục vụ việc điều chỉnh liệu trình tối ưu nhất. <?= e(config('app.name', 'TranLoc SPA')) ?> tôn trọng quyền riêng tư và chu toàn trải nghiệm thư giãn nguyên bản.
          </div>
        </div>
      </section>

      <!-- ===================================================================
           BƯỚC 5: REVIEW & CONFIRM
           =================================================================== -->
      <section id="booking-step-5" class="booking-step-pane" style="display: none;">
        <div style="margin-bottom: var(--space-lg, 24px);">
          <h2 style="font-family: var(--font-serif, 'Be Vietnam Pro', sans-serif); font-size: 1.75rem; margin-bottom: 6px;">
            Bước 5: Kiểm Tra & Xác Nhận Lịch Hẹn
          </h2>
          <p style="color: var(--color-text-muted); font-size: 14.5px;">
            Vui lòng rà soát lại thông tin trước khi hoàn tất đặt chỗ. Quý khách có thể bấm <strong>[Chỉnh sửa]</strong> ở từng phần nếu muốn điều chỉnh.
          </p>
        </div>

        <!-- Services Breakdown Card -->
        <div class="card" style="padding: 20px; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); margin-bottom: 20px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0;">1. Dịch Vụ Đã Đăng Ký</h3>
            <button type="button" class="btn btn-text btn-sm" onclick="window.LumiereBooking.goToStep(1)">[Chỉnh sửa]</button>
          </div>

          <div class="table-container" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse;">
              <thead>
                <tr style="border-bottom: 1px solid var(--color-border-subtle); text-align: left; font-size: 13px; color: var(--color-text-muted);">
                  <th style="padding: 8px;">Liệu trình</th>
                  <th style="padding: 8px;">Thời lượng</th>
                  <th style="padding: 8px; text-align: right;">Đơn giá</th>
                </tr>
              </thead>
              <tbody id="bk-review-services-tbody">
                <!-- Rendered dynamically -->
              </tbody>
            </table>
          </div>

          <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--color-border-subtle); display: flex; flex-direction: column; gap: 6px; font-size: 14px;">
            <div style="display: flex; justify-content: space-between;">
              <span style="color: var(--color-text-muted);">Thời lượng liệu trình:</span>
              <span id="bk-review-service-duration" style="font-weight: 600;">0 phút</span>
            </div>
            <div style="display: flex; justify-content: space-between; color: var(--color-primary);">
              <span>Thời gian đệm chuẩn bị phòng:</span>
              <span id="bk-review-buffer-duration">+15 phút (Buffer Time)</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-weight: 700;">
              <span>Tổng thời gian tại Spa:</span>
              <span id="bk-review-total-duration">0 phút</span>
            </div>
            <div style="border-top: 1px dashed var(--color-border-subtle); margin: 6px 0;"></div>
            <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700; color: var(--color-primary-dark);">
              <span>Tổng thanh toán tại quầy:</span>
              <span id="bk-review-total-price">0 đ</span>
            </div>
          </div>
        </div>

        <!-- Specialist & Time Cards -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
          <!-- Specialist Review -->
          <div class="card" style="padding: 16px; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
              <h3 style="font-family: var(--font-serif); font-size: 1.05rem; margin: 0;">2. Chuyên Viên Phục Vụ</h3>
              <button type="button" class="btn btn-text btn-sm" onclick="window.LumiereBooking.goToStep(2)">[Chỉnh sửa]</button>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
              <img id="bk-review-emp-avatar" src="<?= e(default_avatar_url()) ?>" alt="Therapist" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-accent-gold); background: #E4E6EB;">
              <div>
                <h4 id="bk-review-emp-name" style="font-size: 1rem; margin-bottom: 2px;">Tự động phân công</h4>
                <div id="bk-review-emp-title" style="font-size: 12px; color: var(--color-text-muted);">Chuyên viên tay nghề cao</div>
              </div>
            </div>
          </div>

          <!-- Date & Time Review -->
          <div class="card" style="padding: 16px; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
              <h3 style="font-family: var(--font-serif); font-size: 1.05rem; margin: 0;">3. Thời Gian Hẹn</h3>
              <button type="button" class="btn btn-text btn-sm" onclick="window.LumiereBooking.goToStep(3)">[Chỉnh sửa]</button>
            </div>
            <div style="font-size: 14px;">
              <div style="margin-bottom: 4px;">Ngày hẹn: <strong id="bk-review-date" style="color: var(--color-primary-dark);">-</strong></div>
              <div>Khung giờ: <strong id="bk-review-time" style="color: var(--color-primary-dark);">-</strong></div>
            </div>
          </div>
        </div>

        <!-- Customer Review Card -->
        <div class="card" style="padding: 16px; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md);">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h3 style="font-family: var(--font-serif); font-size: 1.05rem; margin: 0;">4. Thông Tin Khách Hàng</h3>
            <button type="button" class="btn btn-text btn-sm" onclick="window.LumiereBooking.goToStep(4)">[Chỉnh sửa]</button>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 14px;">
            <div>Họ và tên: <strong id="bk-review-cust-name">-</strong></div>
            <div>Số điện thoại: <strong id="bk-review-cust-phone">-</strong></div>
            <div>Email: <span id="bk-review-cust-email">-</span></div>
            <div>Ghi chú: <span id="bk-review-cust-note" style="font-style: italic;">Không có</span></div>
          </div>
        </div>

        <!-- Simulated Race Condition Testing (Verification Requirement) -->
        <div style="background-color: var(--color-bg-secondary); border: 1px dashed var(--color-accent-gold); border-radius: var(--radius-md); padding: 14px; margin-top: 20px;">
          <label style="font-size: 13px; display: flex; gap: 8px; align-items: flex-start; cursor: pointer;">
            <input type="checkbox" id="bk-simulate-conflict-toggle" style="margin-top: 2px;">
            <span><strong>Kiểm tra Xung đột khung giờ (Simulate Slot Conflict):</strong> Bật tùy chọn này để mô phỏng kịch bản có khách hàng khác vừa đặt trùng giờ tại cùng một thời điểm. Hệ thống sẽ giữ nguyên Dịch vụ & Chuyên viên, chuyển về Bước 3 để chọn lại giờ.</span>
          </label>
        </div>
      </section>

      <!-- ===================================================================
           BƯỚC 6: BOOKING COMPLETE PLACEHOLDER (In case rendered on page)
           =================================================================== -->
      <section id="booking-step-6" class="booking-step-pane" style="display: none; text-align: center; padding: 32px 16px;">
        <!-- Redirected to /booking/complete/{code} directly -->
      </section>

      <!-- WIZARD NAVIGATION BAR (Steps 1 to 5) -->
      <div id="wizard-actions-bar" class="wizard-actions" style="margin-top: 24px; display: flex; justify-content: space-between; align-items: center;">
        <button type="button" id="wizard-prev-btn" class="btn btn-secondary" style="display: none;">
          &larr; Quay Lại
        </button>
        <div style="margin-left: auto;">
          <button type="button" id="wizard-next-btn" class="btn btn-primary btn-lg">
            Tiếp Tục: Chọn Chuyên Viên &rarr;
          </button>
        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN: Sticky Booking Summary -->
    <aside style="position: sticky; top: 100px;">
      <div class="card" style="padding: 20px; background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); box-shadow: var(--shadow-1);">
        <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-primary-dark); margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--color-border-subtle);">
          Tóm Tắt Lịch Hẹn
        </h3>

        <!-- Empty state when 0 services chosen -->
        <div id="bk-summary-empty-state" style="padding: 24px 0; text-align: center;">
          <div style="font-size: 1.5rem; color: var(--color-accent-gold); margin-bottom: 4px;">✧</div>
          <p style="color: var(--color-text-muted); font-size: 13px; margin: 0;">
            Chưa có dịch vụ nào được chọn. Vui lòng chọn ít nhất 01 liệu trình ở Bước 1.
          </p>
        </div>

        <!-- Active Summary Content -->
        <div id="bk-summary-content" style="display: none;">
          <!-- Services list -->
          <div style="margin-bottom: 16px;">
            <div style="font-weight: 600; font-size: 12px; text-transform: uppercase; color: var(--color-text-muted); margin-bottom: 8px; letter-spacing: 0.5px;">
              Dịch vụ đã chọn
            </div>
            <div id="bk-summary-services-list" style="display: flex; flex-direction: column; gap: 8px;">
              <!-- Rendered dynamically -->
            </div>
          </div>

          <div style="border-top: 1px solid var(--color-border-subtle); margin: 12px 0;"></div>

          <!-- Durations -->
          <div style="margin-bottom: 16px; font-size: 13.5px; display: flex; flex-direction: column; gap: 4px;">
            <div style="display: flex; justify-content: space-between; color: var(--color-text-muted);">
              <span>Thời gian liệu trình:</span>
              <span id="bk-summary-service-time" style="font-weight: 600; color: var(--color-primary-dark);">0 phút</span>
            </div>
            <div style="display: flex; justify-content: space-between; color: var(--color-primary);">
              <span>Thời gian đệm chuẩn bị:</span>
              <span id="bk-summary-buffer-time">+15 phút</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-weight: 700; color: var(--color-primary-dark);">
              <span>Tổng thời lượng:</span>
              <span id="bk-summary-total-time">0 phút</span>
            </div>
          </div>

          <div style="border-top: 1px solid var(--color-border-subtle); margin: 12px 0;"></div>

          <!-- Specialist -->
          <div style="margin-bottom: 12px;">
            <div style="color: var(--color-text-muted); font-size: 12px; margin-bottom: 2px;">Chuyên viên:</div>
            <div id="bk-summary-employee-name" style="font-weight: 600; font-size: 13.5px; color: var(--color-primary-dark);">
              Tự động phân công
            </div>
          </div>

          <!-- Date & Time -->
          <div style="margin-bottom: 16px;">
            <div style="color: var(--color-text-muted); font-size: 12px; margin-bottom: 2px;">Thời gian hẹn:</div>
            <div id="bk-summary-datetime" style="font-weight: 600; font-size: 13.5px; color: var(--color-primary-dark);">
              Chưa chọn ngày giờ
            </div>
          </div>

          <div style="border-top: 1px solid var(--color-border-subtle); margin: 12px 0;"></div>

          <!-- Total Price -->
          <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 14px;">
            <span style="font-size: 14px; font-weight: 600;">Tổng thanh toán:</span>
            <span id="bk-summary-total-price" style="font-size: 1.35rem; font-weight: 700; color: var(--color-primary-dark);">0 đ</span>
          </div>

          <div style="font-size: 12px; color: var(--color-text-muted); line-height: 1.4; text-align: center;">
            ✧ Thanh toán trực tiếp tại quầy sau khi trải nghiệm &bull; Hủy lịch trực tuyến trước 2 giờ
          </div>
        </div>
      </div>
    </aside>

  </div>
</main>

<!-- ===================================================================
     MODAL: GUEST AUTH GATE (Khi khách vãng lai nhấn tiếp tục qua Bước 4)
     =================================================================== -->
<div id="booking-auth-modal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
  <div class="modal" role="dialog" aria-modal="true" style="background: #FFFFFF; border-radius: var(--radius-md); max-width: 460px; width: 90%; padding: 24px; box-shadow: var(--shadow-2);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
      <h3 style="font-family: var(--font-serif); font-size: 1.35rem; margin: 0;">Đăng Nhập Để Tiếp Tục</h3>
      <button type="button" onclick="window.LumiereBooking.closeModal('booking-auth-modal')" style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
    </div>
    <div class="modal-body">
      <p style="color: var(--color-text-muted); font-size: 14px; margin-bottom: 20px;">
        Để lưu trữ lịch hẹn và chuẩn bị phòng trị liệu chu đáo, quý khách vui lòng đăng nhập tài khoản. Dịch vụ và khung giờ quý khách vừa chọn sẽ được <strong>giữ nguyên 100%</strong>.
      </p>

      <a href="<?= base_url('login') ?>" class="btn btn-primary btn-block" style="display: block; text-align: center; margin-bottom: 12px;">
        Đăng Nhập Ngay
      </a>
      <a href="<?= base_url('register') ?>" class="btn btn-secondary btn-block" style="display: block; text-align: center;">
        Tạo Tài Khoản Mới
      </a>
    </div>
  </div>
</div>

<!-- ===================================================================
     MODAL: CONFIRMATION DIALOG (Bước 5)
     =================================================================== -->
<div id="booking-confirm-modal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
  <div class="modal" role="dialog" aria-modal="true" style="background: #FFFFFF; border-radius: var(--radius-md); max-width: 440px; width: 90%; padding: 24px; box-shadow: var(--shadow-2);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
      <h3 style="font-family: var(--font-serif); font-size: 1.35rem; margin: 0;">Xác Nhận Đặt Lịch Hẹn</h3>
      <button type="button" onclick="window.LumiereBooking.closeModal('booking-confirm-modal')" style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
    </div>
    <div class="modal-body">
      <p style="font-size: 14.5px; line-height: 1.5; margin-bottom: 16px;">
        Quý khách xác nhận đặt lịch hẹn tại <strong><?= e(config('app.name', 'TranLoc SPA')) ?></strong> với thông tin sau:
      </p>
      <div style="background-color: var(--color-bg-secondary); padding: 14px; border-radius: var(--radius-sm); font-size: 13.5px; line-height: 1.6; margin-bottom: 16px;">
        <div>Thời gian: <strong id="bk-modal-confirm-date"></strong> lúc <strong id="bk-modal-confirm-time"></strong></div>
        <div>Chuyên viên: <strong id="bk-modal-confirm-emp"></strong></div>
        <div>Tổng chi phí: <strong id="bk-modal-confirm-total" style="color: var(--color-primary-dark);"></strong> (Thanh toán tại quầy)</div>
      </div>
      <p style="font-size: 12.5px; color: var(--color-text-muted); margin-bottom: 0;">
        ✧ Hệ thống sẽ lưu giữ thông tin và nhân viên sẽ liên hệ xác nhận trước 30 phút.
      </p>
    </div>
    <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
      <button type="button" class="btn btn-secondary btn-sm" onclick="window.LumiereBooking.closeModal('booking-confirm-modal')">Xem Lại</button>
      <button type="button" id="btn-submit-booking-final" class="btn btn-primary btn-sm">Đồng Ý & Đặt Lịch</button>
    </div>
  </div>
</div>

<!-- ===================================================================
     CLIENT-SIDE JAVASCRIPT CONTROLLER FOR BOOKING WIZARD
     =================================================================== -->
<script>
window.LumiereBooking = (function() {
  const isLoggedIn = <?= json_encode(is_logged_in()) ?>;
  const csrfToken = <?= json_encode(csrf_token()) ?>;
  const baseUrl = <?= json_encode(base_url()) ?>;
  const defaultAvatarUrl = <?= json_encode(default_avatar_url()) ?>;

  const State = {
    step: 1,
    hasQualifiedEmployees: true,
    services: [], // [{ id, name, price, duration, image, category_name }]
    employee: {
      id: 'auto',
      name: 'Để hệ thống tự động phân công Chuyên viên phù hợp nhất',
      title: 'Hệ thống tự động chọn kỹ thuật viên tay nghề cao và sẵn sàng phục vụ',
      avatar: defaultAvatarUrl
    },
    appointment: {
      date: null,
      displayDate: '',
      startTime: null,
      endTime: null,
      timeString: ''
    },
    customer: {
      name: <?= json_encode($currentUser['full_name'] ?? '') ?>,
      phone: <?= json_encode($currentUser['phone'] ?? '') ?>,
      email: <?= json_encode($currentUser['email'] ?? '') ?>,
      note: ''
    },
    calendarMonth: new Date()
  };

  // Pre-load preselected services, employee, date and time if provided via URL (Prompt 21 AI Assistant)
  document.addEventListener('DOMContentLoaded', function() {
    const preselectedCards = document.querySelectorAll('.booking-service-card.selected');
    preselectedCards.forEach(card => addServiceFromCard(card));

    const preEmpId = <?= json_encode($preselectedEmployeeId ?? null) ?>;
    if (preEmpId) {
      if (preEmpId === 'auto') {
        State.employee = { id: 'auto', name: 'Hệ thống tự động phân công Chuyên viên', title: 'Tự động phân công', avatar: defaultAvatarUrl };
      } else {
        State.employee.id = parseInt(preEmpId, 10);
      }
    }

    const preDate = <?= json_encode($preselectedDate ?? null) ?>;
    const preTime = <?= json_encode($preselectedTime ?? null) ?>;
    if (preDate) {
      State.appointment.date = preDate;
      const parts = preDate.split('-');
      if (parts.length === 3) {
        State.appointment.displayDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
      }
    }
    if (preTime) {
      State.appointment.startTime = preTime;
      State.appointment.timeString = preTime;
    }

    initEvents();
    updateUI();
  });

  function addServiceFromCard(card) {
    const id = parseInt(card.dataset.id, 10);
    if (!State.services.some(s => s.id === id)) {
      State.services.push({
        id: id,
        name: card.dataset.name,
        price: parseFloat(card.dataset.price),
        duration: parseInt(card.dataset.duration, 10),
        image: card.dataset.image,
        categoryName: card.dataset.categoryName
      });
    }
  }

  function removeService(id) {
    State.services = State.services.filter(s => s.id !== id);
    const card = document.querySelector(`.booking-service-card[data-id="${id}"]`);
    if (card) {
      card.classList.remove('selected');
      const btn = card.querySelector('.btn-select-service');
      if (btn) {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-secondary');
        btn.textContent = '+ Chọn Liệu Trình';
      }
    }
    updateUI();
  }

  function initEvents() {
    // Step 1: Service card clicks
    document.querySelectorAll('.booking-service-card').forEach(card => {
      card.addEventListener('click', function() {
        const id = parseInt(this.dataset.id, 10);
        const idx = State.services.findIndex(s => s.id === id);
        const btn = this.querySelector('.btn-select-service');

        if (idx >= 0) {
          State.services.splice(idx, 1);
          this.classList.remove('selected');
          if (btn) {
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-secondary');
            btn.textContent = '+ Chọn Liệu Trình';
          }
        } else {
          addServiceFromCard(this);
          this.classList.add('selected');
          if (btn) {
            btn.classList.remove('btn-secondary');
            btn.classList.add('btn-primary');
            btn.textContent = '✓ Đã Chọn';
          }
        }
        updateUI();
      });
    });

    // Step 1: Category filter pills
    document.querySelectorAll('.bk-service-filter-pills .pill-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.bk-service-filter-pills .pill-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        filterServices();
      });
    });

    // Step 1: Search input
    document.getElementById('bk-service-search')?.addEventListener('input', filterServices);

    // Prev / Next buttons
    document.getElementById('wizard-prev-btn')?.addEventListener('click', function() {
      if (State.step > 1) goToStep(State.step - 1);
    });

    document.getElementById('wizard-next-btn')?.addEventListener('click', handleNextStep);

    // Step 2: Auto employee card
    document.querySelector('.booking-employee-card[data-id="auto"]')?.addEventListener('click', function() {
      selectEmployee('auto', 'Để hệ thống tự động phân công Chuyên viên phù hợp nhất', 'Chuyên viên tay nghề cao và sẵn sàng phục vụ', defaultAvatarUrl);
    });

    // Step 3: Calendar buttons
    document.getElementById('bk-calendar-prev')?.addEventListener('click', function() {
      State.calendarMonth.setMonth(State.calendarMonth.getMonth() - 1);
      renderCalendar();
    });
    document.getElementById('bk-calendar-next')?.addEventListener('click', function() {
      State.calendarMonth.setMonth(State.calendarMonth.getMonth() + 1);
      renderCalendar();
    });

    // Step 4: Input listeners
    document.getElementById('bk-customer-name')?.addEventListener('input', e => State.customer.name = e.target.value.trim());
    document.getElementById('bk-customer-phone')?.addEventListener('input', e => State.customer.phone = e.target.value.trim());
    document.getElementById('bk-customer-email')?.addEventListener('input', e => State.customer.email = e.target.value.trim());
    document.getElementById('bk-customer-note')?.addEventListener('input', e => State.customer.note = e.target.value.trim());

    // Submit booking button
    document.getElementById('btn-submit-booking-final')?.addEventListener('click', submitBooking);

    // Close modals when clicking on backdrop
    ['booking-auth-modal', 'booking-confirm-modal'].forEach(modalId => {
      document.getElementById(modalId)?.addEventListener('click', function(e) {
        if (e.target === this) {
          closeModal(modalId);
        }
      });
    });
  }

  function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.display = 'flex';
    el.style.opacity = '1';
    el.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('active');
    el.style.opacity = '0';
    el.style.display = 'none';
    document.body.style.overflow = '';
  }

  function filterServices() {
    const activeFilter = document.querySelector('.bk-service-filter-pills .pill-btn.active')?.dataset.filter || 'all';
    const keyword = (document.getElementById('bk-service-search')?.value || '').toLowerCase().trim();

    document.querySelectorAll('.booking-service-card').forEach(card => {
      const catSlug = card.dataset.categorySlug || '';
      const name = (card.dataset.name || '').toLowerCase();
      const matchCat = (activeFilter === 'all' || catSlug === activeFilter);
      const matchSearch = (!keyword || name.includes(keyword));

      card.style.display = (matchCat && matchSearch) ? 'grid' : 'none';
    });
  }

  function handleNextStep() {
    if (State.step === 1) {
      if (State.services.length === 0) {
        alert('Vui lòng chọn ít nhất 01 dịch vụ để tiếp tục.');
        return;
      }
      loadAvailableEmployees();
      goToStep(2);
    } else if (State.step === 2) {
      if (!State.hasQualifiedEmployees) {
        alert('Hiện chưa có chuyên viên nào phụ trách trọn gói các dịch vụ bạn vừa chọn. Vui lòng quay lại Bước 1 để đổi dịch vụ.');
        return;
      }
      renderCalendar();
      if (State.appointment.date) {
        loadAvailableSlots();
      }
      goToStep(3);
    } else if (State.step === 3) {
      if (!State.appointment.date || !State.appointment.startTime) {
        alert('Vui lòng chọn ngày và khung giờ hẹn trước khi tiếp tục.');
        return;
      }
      // Check auth gate
      if (!isLoggedIn) {
        openModal('booking-auth-modal');
        return;
      }
      goToStep(4);
    } else if (State.step === 4) {
      const name = document.getElementById('bk-customer-name')?.value.trim();
      const phone = document.getElementById('bk-customer-phone')?.value.trim();
      const email = document.getElementById('bk-customer-email')?.value.trim();

      if (!name || !phone || !email) {
        alert('Vui lòng điền đầy đủ họ tên, số điện thoại và email nhận phiếu hẹn.');
        return;
      }
      State.customer.name = name;
      State.customer.phone = phone;
      State.customer.email = email;
      State.customer.note = document.getElementById('bk-customer-note')?.value.trim() || '';

      renderStep5();
      goToStep(5);
    } else if (State.step === 5) {
      // Open confirm modal
      document.getElementById('bk-modal-confirm-date').textContent = State.appointment.displayDate;
      document.getElementById('bk-modal-confirm-time').textContent = State.appointment.timeString;
      document.getElementById('bk-modal-confirm-emp').textContent = State.employee.name;
      document.getElementById('bk-modal-confirm-total').textContent = formatVND(getTotalPrice());
      openModal('booking-confirm-modal');
    }
  }

  function goToStep(stepNumber) {
    if (stepNumber < 1 || stepNumber > 6) return;

    document.querySelectorAll('.booking-step-pane').forEach(p => p.style.display = 'none');
    const target = document.getElementById(`booking-step-${stepNumber}`);
    if (target) target.style.display = 'block';

    State.step = stepNumber;
    updateUI();

    // Adjust Nav buttons
    const prevBtn = document.getElementById('wizard-prev-btn');
    const nextBtn = document.getElementById('wizard-next-btn');

    if (prevBtn) prevBtn.style.display = (stepNumber > 1 && stepNumber < 6) ? 'inline-block' : 'none';
    if (nextBtn) {
      if (stepNumber === 1) nextBtn.textContent = 'Tiếp Tục: Chọn Chuyên Viên →';
      else if (stepNumber === 2) nextBtn.textContent = 'Tiếp Tục: Chọn Ngày & Giờ →';
      else if (stepNumber === 3) nextBtn.textContent = 'Tiếp Tục: Điền Thông Tin →';
      else if (stepNumber === 4) nextBtn.textContent = 'Tiếp Tục: Kiểm Tra & Xác Nhận →';
      else if (stepNumber === 5) nextBtn.textContent = 'Xác Nhận Đặt Lịch Hẹn';
      nextBtn.style.display = (stepNumber < 6) ? 'inline-block' : 'none';
    }

    window.scrollTo({ top: 180, behavior: 'smooth' });
  }

  function loadAvailableEmployees() {
    const serviceIds = State.services.map(s => s.id).join(',');
    const container = document.getElementById('bk-specialists-container');
    const autoCard = document.querySelector('.booking-employee-card[data-id="auto"]');
    if (!container) return;

    State.hasQualifiedEmployees = true;
    container.innerHTML = '<div style="text-align:center; padding:16px; color:#888;">⏳ Đang tìm kiếm chuyên viên đủ điều kiện...</div>';

    fetch(`${baseUrl}/booking/available-employees?service_ids=${serviceIds}`)
      .then(res => res.json())
      .then(data => {
        if (!data.success || !data.employees || data.employees.length === 0) {
          State.hasQualifiedEmployees = false;
          if (autoCard) autoCard.style.display = 'none';
          container.innerHTML = `
            <div style="background: #FFF9E6; border: 1px solid #FFE58F; color: #874D00; padding: 14px 16px; border-radius: 10px; font-size: 13.5px; line-height: 1.5;">
              ⚠️ Hiện tại chưa có kỹ thuật viên nào được phân công phụ trách trọn gói các dịch vụ bạn vừa chọn. Vui lòng quay lại Bước 1 để chọn dịch vụ khác hoặc tách thành 2 lịch hẹn riêng.
            </div>
          `;
          return;
        }

        State.hasQualifiedEmployees = true;
        if (autoCard) autoCard.style.display = 'grid';

        if (State.employee.id !== 'auto' && !data.employees.some(e => Number(e.id) === Number(State.employee.id))) {
          selectEmployee('auto', 'Để hệ thống tự động phân công Chuyên viên phù hợp nhất', 'Chuyên viên tay nghề cao và sẵn sàng phục vụ', defaultAvatarUrl);
        }

        container.innerHTML = data.employees.map(emp => `
          <div class="booking-employee-card card ${State.employee.id === emp.id ? 'selected' : ''}" data-id="${emp.id}"
               onclick="window.LumiereBooking.selectEmployee(${emp.id}, '${escapeHtml(emp.full_name)}', '${escapeHtml(emp.role_title)}', '${emp.avatar}')"
               style="display: grid; grid-template-columns: 80px 1fr auto; gap: 16px; align-items: center; padding: 16px; border: 1.5px solid var(--color-border-subtle); border-radius: 12px; cursor: pointer;">
            <img src="${emp.avatar}" alt="${escapeHtml(emp.full_name)}" style="width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-accent-gold);">
            <div>
              <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
                <h3 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0;">${escapeHtml(emp.full_name)}</h3>
                <span style="color: #D4AF37; font-size: 13px;">★ ${emp.rating}</span>
              </div>
              <div style="font-size: 12.5px; color: var(--color-primary); font-weight: 600; margin-bottom: 2px;">${escapeHtml(emp.role_title)} (${emp.experience_years} năm kinh nghiệm)</div>
              <p style="font-size: 13px; color: var(--color-text-muted); margin: 0; line-height: 1.4;">${escapeHtml(emp.bio || 'Chuyên gia trị liệu giàu kinh nghiệm và tận tâm')}</p>
            </div>
            <div style="text-align: right;">
              <span class="btn btn-sm ${State.employee.id === emp.id ? 'btn-primary' : 'btn-secondary'}" style="pointer-events: none;">
                ${State.employee.id === emp.id ? '✓ Đang Chọn' : 'Chọn Chuyên Viên'}
              </span>
            </div>
          </div>
        `).join('');
      })
      .catch(() => {
        State.hasQualifiedEmployees = false;
        if (autoCard) autoCard.style.display = 'none';
        container.innerHTML = '<div style="background: #FFF1F0; border: 1px solid #FFA39E; color: #CF1322; padding: 12px 16px; border-radius: 10px; font-size: 13.5px;">❌ Không thể tải danh sách chuyên viên. Vui lòng thử lại.</div>';
      });
  }

  function selectEmployee(id, name, title, avatar) {
    State.employee = { id, name, title, avatar };

    document.querySelectorAll('.booking-employee-card').forEach(c => {
      c.classList.remove('selected');
      const btn = c.querySelector('.btn');
      if (btn) {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-secondary');
        btn.textContent = 'Chọn Chuyên Viên';
      }
    });

    const activeCard = document.querySelector(`.booking-employee-card[data-id="${id}"]`);
    if (activeCard) {
      activeCard.classList.add('selected');
      const btn = activeCard.querySelector('.btn');
      if (btn) {
        btn.classList.remove('btn-secondary');
        btn.classList.add('btn-primary');
        btn.textContent = '✓ Đang Chọn';
      }
    }

    updateUI();
  }

  function renderCalendar() {
    const title = document.getElementById('bk-calendar-month-title');
    const daysGrid = document.getElementById('bk-calendar-days');
    if (!title || !daysGrid) return;

    const dt = State.calendarMonth;
    const year = dt.getFullYear();
    const month = dt.getMonth(); // 0-indexed

    const monthNames = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
    title.textContent = `${monthNames[month]} Năm ${year}`;

    const firstDay = new Date(year, month, 1).getDay(); // 0 = Sunday
    const startOffset = (firstDay === 0 ? 7 : firstDay) - 1; // 0 = Mon
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    const today = new Date();
    today.setHours(0,0,0,0);

    let html = '';
    for (let i = 0; i < startOffset; i++) {
      html += '<div></div>';
    }

    for (let day = 1; day <= daysInMonth; day++) {
      const curDate = new Date(year, month, day);
      curDate.setHours(0,0,0,0);
      const isPast = curDate < today;
      const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
      const isSelected = State.appointment.date === dateStr;
      const isToday = curDate.getTime() === today.getTime();

      let borderStyle = isToday ? 'border: 1.5px solid var(--color-accent-gold);' : 'border: 1px solid var(--color-border-subtle);';
      let bgStyle = isSelected ? 'background: var(--color-primary-dark); color: #FFF;' : (isPast ? 'background: #F9F9F9; color: #BBB;' : 'background: #FFF; color: #333;');

      html += `
        <button type="button" class="calendar-day-btn" data-date="${dateStr}" ${isPast ? 'disabled' : ''}
                style="height: 38px; border-radius: 6px; font-weight: ${isSelected || isToday ? '700' : '400'}; cursor: ${isPast ? 'not-allowed' : 'pointer'}; ${borderStyle} ${bgStyle}">
          ${day}
        </button>
      `;
    }

    daysGrid.innerHTML = html;

    daysGrid.querySelectorAll('.calendar-day-btn:not(:disabled)').forEach(btn => {
      btn.addEventListener('click', function() {
        const date = this.dataset.date;
        State.appointment.date = date;
        const [y, m, d] = date.split('-').map(Number);
        const selDt = new Date(y, m - 1, d);
        const weekdays = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
        State.appointment.displayDate = `${weekdays[selDt.getDay()]}, ${String(d).padStart(2, '0')}/${String(m).padStart(2, '0')}/${y}`;
        State.appointment.startTime = null;
        State.appointment.endTime = null;
        State.appointment.timeString = '';

        renderCalendar();
        loadAvailableSlots();
        updateUI();
      });
    });
  }

  function loadAvailableSlots() {
    const notice = document.getElementById('bk-date-select-notice');
    const container = document.getElementById('bk-timeslots-container');
    const loading = document.getElementById('bk-slots-loading');
    const errorBox = document.getElementById('bk-slots-error');
    const content = document.getElementById('bk-slots-content');

    if (!State.appointment.date) {
      if (notice) notice.style.display = 'block';
      if (container) container.style.display = 'none';
      if (errorBox) errorBox.style.display = 'none';
      return;
    }

    if (notice) notice.style.display = 'none';
    if (container) container.style.display = 'block';
    if (loading) loading.style.display = 'block';
    if (errorBox) errorBox.style.display = 'none';
    if (content) content.style.display = 'none';

    const serviceIds = State.services.map(s => s.id).join(',');
    const empId = State.employee.id;

    fetch(`${baseUrl}/booking/available-slots?date=${State.appointment.date}&service_ids=${serviceIds}&employee_id=${empId}`)
      .then(res => res.json())
      .then(data => {
        if (loading) loading.style.display = 'none';

        if (!data.success || !data.slots) {
          const msg = data.message || 'Không thể tải khung giờ cho ngày và dịch vụ đã chọn.';
          if (content) content.style.display = 'none';
          if (errorBox) {
            errorBox.textContent = '⚠️ ' + msg;
            errorBox.style.display = 'block';
          }
          alert(msg);
          return;
        }

        if (errorBox) errorBox.style.display = 'none';
        if (content) content.style.display = 'block';
        renderSlotsGrid(data.slots);
      })
      .catch(() => {
        if (loading) loading.style.display = 'none';
        if (content) content.style.display = 'none';
        if (errorBox) {
          errorBox.textContent = '❌ Không thể kết nối để tải khung giờ. Vui lòng thử lại.';
          errorBox.style.display = 'block';
        }
      });
  }

  function renderSlotsGrid(slots) {
    const morningSlots = slots.filter(s => s.time < '12:00');
    const afternoonSlots = slots.filter(s => s.time >= '12:00' && s.time < '17:30');
    const eveningSlots = slots.filter(s => s.time >= '17:30');

    const renderSlotBtn = (s) => {
      const isSelected = State.appointment.startTime === s.time;
      const isAvail = s.available;

      return `
        <button type="button" class="timeslot-btn" data-time="${s.time}" data-endtime="${s.end_time}" ${!isAvail ? 'disabled' : ''}
                style="padding: 10px 4px; font-size: 13.5px; border-radius: 8px; font-weight: 600; cursor: ${isAvail ? 'pointer' : 'not-allowed'};
                       ${isSelected ? 'background: var(--color-primary-dark); color: #FFF; border: 2px solid var(--color-accent-gold);' : (isAvail ? 'background: #FFF; border: 1.5px solid var(--color-border-subtle); color: var(--color-primary-dark);' : 'background: #F5F5F5; border: 1px dashed #DDD; color: #AAA; text-decoration: line-through;')}">
          ${s.time}
        </button>
      `;
    };

    document.getElementById('bk-morning-slots').innerHTML = morningSlots.map(renderSlotBtn).join('') || '<div style="font-size:12px;color:#888;">Hết slot</div>';
    document.getElementById('bk-afternoon-slots').innerHTML = afternoonSlots.map(renderSlotBtn).join('') || '<div style="font-size:12px;color:#888;">Hết slot</div>';
    document.getElementById('bk-evening-slots').innerHTML = eveningSlots.map(renderSlotBtn).join('') || '<div style="font-size:12px;color:#888;">Hết slot</div>';

    document.querySelectorAll('.timeslot-btn:not(:disabled)').forEach(btn => {
      btn.addEventListener('click', function() {
        State.appointment.startTime = this.dataset.time;
        State.appointment.endTime = this.dataset.endtime;
        State.appointment.timeString = `${this.dataset.time} – ${this.dataset.endtime}`;
        renderSlotsGrid(slots);
        updateUI();
      });
    });
  }

  function renderStep5() {
    const tbody = document.getElementById('bk-review-services-tbody');
    if (tbody) {
      tbody.innerHTML = State.services.map(s => `
        <tr style="border-bottom: 1px solid var(--color-border-subtle);">
          <td style="padding: 10px 8px; display: flex; align-items: center; gap: 10px;">
            <img src="${s.image}" alt="${escapeHtml(s.name)}" style="width: 44px; height: 44px; border-radius: 6px; object-fit: cover;">
            <div>
              <strong>${escapeHtml(s.name)}</strong>
              <div style="font-size: 12px; color: var(--color-text-muted);">${escapeHtml(s.categoryName)}</div>
            </div>
          </td>
          <td style="padding: 10px 8px;">${s.duration} phút</td>
          <td style="padding: 10px 8px; text-align: right; font-weight: 700; color: var(--color-primary-dark);">${formatVND(s.price)}</td>
        </tr>
      `).join('');
    }

    document.getElementById('bk-review-service-duration').textContent = `${getServiceDuration()} phút`;
    document.getElementById('bk-review-total-duration').textContent = `${getTotalDuration()} phút`;
    document.getElementById('bk-review-total-price').textContent = formatVND(getTotalPrice());

    document.getElementById('bk-review-emp-name').textContent = State.employee.name;
    document.getElementById('bk-review-emp-title').textContent = State.employee.title;
    document.getElementById('bk-review-emp-avatar').src = State.employee.avatar || defaultAvatarUrl;

    document.getElementById('bk-review-date').textContent = State.appointment.displayDate;
    document.getElementById('bk-review-time').textContent = State.appointment.timeString;

    document.getElementById('bk-review-cust-name').textContent = State.customer.name;
    document.getElementById('bk-review-cust-phone').textContent = State.customer.phone;
    document.getElementById('bk-review-cust-email').textContent = State.customer.email;
    document.getElementById('bk-review-cust-note').textContent = State.customer.note || 'Không có ghi chú đặc biệt';
  }

  function submitBooking() {
    closeModal('booking-confirm-modal');

    // Simulate conflict test
    const simulateToggle = document.getElementById('bk-simulate-conflict-toggle');
    if (simulateToggle && simulateToggle.checked) {
      alert('⚠️ Khung giờ này vừa có khách hàng khác đặt trước! Hệ thống đã giữ nguyên Dịch vụ & Chuyên viên, vui lòng chọn lại khung giờ.');
      State.appointment.startTime = null;
      State.appointment.endTime = null;
      State.appointment.timeString = '';
      goToStep(3);
      loadAvailableSlots();
      return;
    }

    const payload = {
      csrf_token: csrfToken,
      service_ids: State.services.map(s => s.id),
      employee_id: State.employee.id,
      appointment_date: State.appointment.date,
      start_time: State.appointment.startTime,
      customer_name: State.customer.name,
      customer_phone: State.customer.phone,
      customer_email: State.customer.email,
      customer_note: State.customer.note
    };

    const submitBtn = document.getElementById('btn-submit-booking-final');
    if (submitBtn) submitBtn.disabled = true;

    fetch(`${baseUrl}/booking/confirm`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify(payload)
    })
    .then(async res => {
      const data = await res.json().catch(() => ({}));
      return { status: res.status, data };
    })
    .then(({ status, data }) => {
      if (submitBtn) submitBtn.disabled = false;

      if (data.success && data.redirect_url) {
        window.location.href = data.redirect_url;
      } else if (status === 401 || data.require_login) {
        openModal('booking-auth-modal');
      } else if (data.error_code === 'SLOT_TAKEN') {
        alert('⚠️ ' + data.message);
        State.appointment.startTime = null;
        State.appointment.endTime = null;
        State.appointment.timeString = '';
        goToStep(3);
        loadAvailableSlots();
      } else {
        const detailErrors = data.errors && typeof data.errors === 'object' ? Object.values(data.errors).join('\n') : '';
        const errMsg = detailErrors || data.message || 'Có lỗi xảy ra khi tạo lịch hẹn.';
        alert('❌ ' + errMsg);
      }
    })
    .catch(() => {
      if (submitBtn) submitBtn.disabled = false;
      alert('❌ Lỗi kết nối hệ thống. Vui lòng kiểm tra lại đường truyền mạng.');
    });
  }

  function updateUI() {
    // 1. Progress track fill
    const fill = document.getElementById('booking-progress-fill');
    if (fill) {
      fill.style.width = `${((State.step - 1) / 5) * 100}%`;
    }

    // 2. Step buttons
    document.querySelectorAll('.booking-step-btn').forEach(btn => {
      const bStep = parseInt(btn.dataset.step, 10);
      btn.classList.remove('active', 'completed');
      if (bStep < State.step) {
        btn.classList.add('completed');
        btn.disabled = false;
      } else if (bStep === State.step) {
        btn.classList.add('active');
        btn.disabled = false;
      } else {
        btn.disabled = true;
      }
    });

    // 3. Right summary card
    const emptyState = document.getElementById('bk-summary-empty-state');
    const content = document.getElementById('bk-summary-content');

    if (State.services.length === 0) {
      if (emptyState) emptyState.style.display = 'block';
      if (content) content.style.display = 'none';
    } else {
      if (emptyState) emptyState.style.display = 'none';
      if (content) content.style.display = 'block';

      const sList = document.getElementById('bk-summary-services-list');
      if (sList) {
        sList.innerHTML = State.services.map(s => `
          <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
            <div style="flex: 1; padding-right: 8px;">
              <strong style="color: var(--color-primary-dark);">${escapeHtml(s.name)}</strong>
              <div style="font-size: 11.5px; color: var(--color-text-muted);">${s.duration} phút</div>
            </div>
            <div style="font-weight: 600; color: var(--color-primary-dark);">${formatVND(s.price)}</div>
            <button type="button" onclick="window.LumiereBooking.removeService(${s.id})" style="background: none; border: none; color: #BBB; cursor: pointer; padding: 0 4px; font-size: 14px;">✕</button>
          </div>
        `).join('');
      }

      document.getElementById('bk-summary-service-time').textContent = `${getServiceDuration()} phút`;
      document.getElementById('bk-summary-total-time').textContent = `${getTotalDuration()} phút`;
      document.getElementById('bk-summary-employee-name').textContent = State.employee.name;
      document.getElementById('bk-summary-datetime').textContent = State.appointment.timeString ? `${State.appointment.displayDate} (${State.appointment.timeString})` : 'Chưa chọn ngày giờ';
      document.getElementById('bk-summary-total-price').textContent = formatVND(getTotalPrice());
    }
  }

  function getServiceDuration() {
    return State.services.reduce((sum, s) => sum + s.duration, 0);
  }

  function getTotalDuration() {
    return State.services.length > 0 ? getServiceDuration() + 15 : 0;
  }

  function getTotalPrice() {
    return State.services.reduce((sum, s) => sum + s.price, 0);
  }

  function formatVND(num) {
    return new Intl.NumberFormat('vi-VN').format(num) + ' đ';
  }

  function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, function(m) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
    });
  }

  return {
    goToStep,
    selectEmployee,
    removeService,
    closeModal
  };
})();
</script>
