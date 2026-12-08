<!-- Breadcrumb -->
<div style="background-color: var(--color-bg-secondary, #F4F6F3); padding: var(--space-md, 16px) 0;">
  <div class="container">
    <nav class="breadcrumb" style="display: flex; gap: 8px; font-size: 13.5px; margin-bottom: 8px;">
      <span class="breadcrumb-item"><a href="<?= base_url('/') ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item"><a href="<?= base_url('services') ?>">Dịch vụ Spa</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active" style="color: var(--color-primary-dark); font-weight: 600;"><?= e($service['name']) ?></span>
    </nav>
  </div>
</div>

<main class="container section" style="padding-top: var(--space-xl, 32px); padding-bottom: var(--space-3xl, 64px);">

  <!-- Flash Messages -->
  <?php if ($flashSuccess = flash('success')): ?>
    <div style="background-color: #F6FFED; border: 1px solid #B7EB8F; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #274916; font-size: 14px;">
      ✅ <?= e($flashSuccess) ?>
    </div>
  <?php endif; ?>
  <?php if ($flashError = flash('error')): ?>
    <div style="background-color: #FFF1F0; border: 1px solid #FFA39E; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: var(--space-lg); color: #CF1322; font-size: 14px;">
      ❌ <?= e($flashError) ?>
    </div>
  <?php endif; ?>

  <!-- Top Hero / Overview -->
  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 48px; align-items: start;">
    
    <!-- Image -->
    <div style="border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-1); background: #FAF9F6; max-height: 440px;">
      <img 
        src="<?= e(service_image_url($service['thumbnail'] ?? null)) ?>" 
        alt="<?= e($service['name']) ?>" 
        style="width: 100%; height: 100%; object-fit: cover; max-height: 440px;"
        onerror="this.src='https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80';"
      >
    </div>

    <!-- Info & Booking Action -->
    <div>
      <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
        <span style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-primary); font-weight: 700; background: #EBF2EE; padding: 4px 10px; border-radius: 4px;">
          <?= e($service['category_name'] ?? 'Liệu trình Spa') ?>
        </span>
        <span style="font-size: 13px; color: var(--color-text-muted);">
          Mã DV: <strong><?= e($service['service_code']) ?></strong>
        </span>
      </div>

      <h1 style="font-family: var(--font-serif); font-size: 2.2rem; color: var(--color-primary-dark); margin: 0 0 12px; line-height: 1.25;">
        <?= e($service['name']) ?>
      </h1>

      <!-- Rating summary header -->
      <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
        <div style="color: #FADB14; font-size: 18px;">
          <?= str_repeat('★', (int)round($ratingStats['average_rating'] ?: 5)) ?>
        </div>
        <strong style="font-size: 16px; color: var(--color-primary-dark);">
          <?= number_format($ratingStats['average_rating'] ?: 5.0, 1) ?> / 5.0
        </strong>
        <span style="color: var(--color-text-muted); font-size: 14px;">
          (<?= (int)$ratingStats['total_reviews'] ?> đánh giá từ khách hàng)
        </span>
      </div>

      <!-- Price & Duration Box -->
      <div style="background: #FAF9F6; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
          <span style="font-size: 14px; color: var(--color-text-muted);">Giá liệu trình niêm yết:</span>
          <strong style="font-size: 1.55rem; color: var(--color-primary-dark); font-family: var(--font-serif); white-space: nowrap;">
            <?= format_vnd($service['price']) ?>
          </strong>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px; color: var(--color-text-main); border-top: 1px dashed var(--color-border-subtle); padding-top: 10px;">
          <span>⏱️ Thời lượng thực hiện:</span>
          <strong><?= (int)$service['duration_minutes'] ?> phút thư giãn</strong>
        </div>
      </div>

      <!-- Booking CTA -->
      <div style="display: flex; gap: 12px; margin-bottom: 24px;">
        <a href="<?= base_url('booking?service_id=' . $service['id']) ?>" 
           class="btn btn-primary" 
           style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-size: 16px; font-weight: 700; padding: 14px 28px; border-radius: 4px; flex-grow: 1; text-align: center; text-decoration: none;">
          ✨ Đặt Lịch Dịch Vụ Ngay
        </a>
      </div>

      <div style="font-size: 13.5px; color: var(--color-text-muted); line-height: 1.5;">
        🌿 <em>Trải nghiệm không gian trị liệu chuẩn phong cách Wellness thanh lịch, sử dụng 100% thảo mộc hữu cơ và tinh dầu thuần tự nhiên.</em>
      </div>

    </div>
  </div>

  <!-- Detailed Tabs / Content: Description, Benefits, Steps -->
  <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; margin-bottom: 60px;">
    <div>
      <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-primary-dark); margin-bottom: 16px; padding-bottom: 8px; border-bottom: 2px solid var(--color-border-subtle);">
        Mô Tả & Quy Trình Trị Liệu
      </h2>

      <div style="font-size: 15px; line-height: 1.8; color: var(--color-text-main); margin-bottom: 24px;">
        <?= nl2br(e($service['description'] ?? '')) ?>
      </div>

      <?php if (!empty($service['steps'])): ?>
        <?php
          $rawSteps = $service['steps'];
          $stepsList = [];
          if (is_array($rawSteps)) {
              $stepsList = $rawSteps;
          } elseif (is_string($rawSteps)) {
              $decodedSteps = json_decode($rawSteps, true);
              if (json_last_error() === JSON_ERROR_NONE && is_array($decodedSteps)) {
                  $stepsList = $decodedSteps;
              }
          }
        ?>
        <div style="margin-bottom: 28px;">
          <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--color-primary-dark); margin-bottom: 14px;">
            Các Bước Thực Hiện:
          </h3>
          <?php if (!empty($stepsList)): ?>
            <ol class="service-steps-list">
              <?php foreach ($stepsList as $idx => $st): ?>
                <?php
                  if (is_array($st)) {
                      $stepNum   = (int) ($st['step'] ?? ($idx + 1));
                      $stepTitle = trim((string) ($st['title'] ?? ''));
                      $stepDesc  = trim((string) ($st['desc'] ?? ($st['description'] ?? '')));
                  } else {
                      $stepNum   = $idx + 1;
                      $stepTitle = "Bước {$stepNum}";
                      $stepDesc  = trim((string) $st);
                  }
                ?>
                <li class="service-step-item">
                  <div class="service-step-badge"><?= $stepNum ?></div>
                  <div class="service-step-content">
                    <span class="service-step-kicker">Bước <?= $stepNum ?></span>
                    <?php if ($stepTitle !== ''): ?>
                      <h4 class="service-step-title"><?= e($stepTitle) ?></h4>
                    <?php endif; ?>
                    <?php if ($stepDesc !== ''): ?>
                      <p class="service-step-desc"><?= nl2br(e($stepDesc)) ?></p>
                    <?php endif; ?>
                  </div>
                </li>
              <?php endforeach; ?>
            </ol>
          <?php else: ?>
            <div style="background: #FFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 16px 20px; line-height: 1.7;">
              <?= nl2br(e((string) $rawSteps)) ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($service['benefits'])): ?>
        <?php
          $benefitItems = array_values(array_filter(array_map('trim', preg_split('/[;\r\n]+/', (string) $service['benefits']))));
        ?>
        <div style="margin-bottom: 28px;">
          <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--color-primary-dark); margin-bottom: 12px;">
            Hiệu Quả & Lợi Ích Trị Liệu:
          </h3>
          <div style="background: #FAF9F6; border-left: 4px solid var(--color-primary); border-radius: 0 var(--radius-sm) var(--radius-sm) 0; padding: 14px 18px; font-size: 14.5px; line-height: 1.6;">
            <?php if (count($benefitItems) > 1): ?>
              <ul class="service-benefits-list">
                <?php foreach ($benefitItems as $benefit): ?>
                  <li>
                    <span class="service-benefit-check">✓</span>
                    <span><?= e($benefit) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <?= nl2br(e($service['benefits'])) ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!empty($service['contraindications'])): ?>
        <div style="margin-bottom: 28px;">
          <h3 style="font-family: var(--font-serif); font-size: 1.2rem; color: #CF1322; margin-bottom: 12px;">
            ⚠️ Lưu Ý & Chống Chỉ Định:
          </h3>
          <div style="background: #FFF1F0; border: 1px solid #FFA39E; border-radius: var(--radius-sm); padding: 14px 18px; font-size: 14px; color: #555; line-height: 1.6;">
            <?= nl2br(e($service['contraindications'])) ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Quick Sidebar info -->
    <div>
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-1);">
        <h3 style="font-family: var(--font-serif); font-size: 1.2rem; margin-bottom: 16px; color: var(--color-primary-dark); border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 8px;">
          Cam Kết Chất Lượng
        </h3>
        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 14px; font-size: 14px; line-height: 1.5;">
          <li style="display: flex; gap: 10px;">
            <span>🌿</span>
            <span>Nguyên liệu 100% thảo mộc hữu cơ cao cấp nhập khẩu.</span>
          </li>
          <li style="display: flex; gap: 10px;">
            <span>👩‍⚕️</span>
            <span>Chuyên viên giàu kinh nghiệm, đạt chứng chỉ Spa quốc tế.</span>
          </li>
          <li style="display: flex; gap: 10px;">
            <span>✨</span>
            <span>Không gian phòng riêng yên tĩnh, hương tinh dầu thư thái.</span>
          </li>
          <li style="display: flex; gap: 10px;">
            <span>☕</span>
            <span>Thưởng thức trà dưỡng nhan thảo mộc miễn phí sau liệu trình.</span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <!-- REVIEWS & RATING SECTION -->
  <section id="reviews-section" style="border-top: 2px solid var(--color-border-subtle); padding-top: 48px;">
    
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
      <h2 style="font-family: var(--font-serif); font-size: 1.8rem; color: var(--color-primary-dark); margin: 0;">
        Đánh Giá Từ Khách Hàng Thực Tế
      </h2>
      <span style="color: var(--color-text-muted); font-size: 14px;">
        Tất cả đánh giá đều được xác thực từ khách hàng đã hoàn thành buổi trị liệu.
      </span>
    </div>

    <!-- Rating Breakdown Card -->
    <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 28px; box-shadow: var(--shadow-1); margin-bottom: 36px; display: grid; grid-template-columns: 240px 1fr; gap: 36px; align-items: center;">
      
      <!-- Big Score -->
      <div style="text-align: center; border-right: 1px solid var(--color-border-subtle); padding-right: 24px;">
        <div style="font-size: 3.5rem; font-weight: 700; color: var(--color-primary-dark); font-family: var(--font-serif); line-height: 1;">
          <?= number_format($ratingStats['average_rating'] ?: 5.0, 1) ?>
        </div>
        <div style="color: #FADB14; font-size: 24px; margin: 8px 0;">
          <?= str_repeat('★', (int)round($ratingStats['average_rating'] ?: 5)) ?>
        </div>
        <div style="font-size: 14px; color: var(--color-text-muted);">
          Dựa trên <strong><?= (int)$ratingStats['total_reviews'] ?></strong> lượt đánh giá
        </div>
      </div>

      <!-- Bars -->
      <div style="display: flex; flex-direction: column; gap: 8px;">
        <?php for ($star = 5; $star >= 1; $star--): ?>
          <?php 
            $count = $ratingStats['breakdown'][$star] ?? 0;
            $pct   = $ratingStats['percentages'][$star] ?? 0;
          ?>
          <div style="display: flex; align-items: center; gap: 12px; font-size: 13.5px;">
            <span style="width: 48px; color: var(--color-text-main); font-weight: 600;"><?= $star ?> sao</span>
            <div style="flex-grow: 1; height: 10px; background: #EFEFEF; border-radius: 5px; overflow: hidden;">
              <div style="width: <?= $pct ?>%; height: 100%; background: #FADB14; border-radius: 5px;"></div>
            </div>
            <span style="width: 70px; text-align: right; color: var(--color-text-muted); font-size: 12.5px;">
              <?= $count ?> (<?= $pct ?>%)
            </span>
          </div>
        <?php endfor; ?>
      </div>

    </div>

    <!-- Eligible Review Prompt / Form -->
    <?php if (!empty($eligibleAppointment)): ?>
      <div class="card" style="background: #FAF8F5; border: 2px dashed var(--color-accent-gold); border-radius: var(--radius-md); padding: 24px; margin-bottom: 36px;">
        <h3 style="font-family: var(--font-serif); font-size: 1.25rem; margin-top: 0; color: var(--color-primary-dark); margin-bottom: 8px;">
          ✨ Bạn đã hoàn thành buổi trị liệu này (Lịch hẹn #<?= e($eligibleAppointment['appointment_code']) ?>)
        </h3>
        <p style="font-size: 14px; color: var(--color-text-muted); margin-bottom: 16px;">
          Hãy chia sẻ cảm nhận thực tế của bạn về chất lượng dịch vụ và tay nghề của kỹ thuật viên:
        </p>

        <form method="POST" action="<?= base_url('reviews/service') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="service_id" value="<?= (int)$service['id'] ?>">
          <input type="hidden" name="appointment_id" value="<?= (int)$eligibleAppointment['appointment_id'] ?>">

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">Mức độ hài lòng của bạn:</label>
            <div style="display: flex; gap: 8px; font-size: 26px; cursor: pointer;" id="serviceDetailStarContainer">
              <span onclick="setServiceDetailStars(1)">★</span>
              <span onclick="setServiceDetailStars(2)">★</span>
              <span onclick="setServiceDetailStars(3)">★</span>
              <span onclick="setServiceDetailStars(4)">★</span>
              <span onclick="setServiceDetailStars(5)">★</span>
            </div>
            <input type="hidden" name="rating" id="serviceDetailRatingInput" value="5">
          </div>

          <div style="margin-bottom: 16px;">
            <label style="display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px;">
              Nhận xét của bạn <span style="color: #CF1322;">*</span>
            </label>
            <textarea name="comment" required minlength="5" maxlength="1000" rows="3" 
                      placeholder="Chia sẻ trải nghiệm của bạn (tối thiểu 5 ký tự)..."
                      style="width: 100%; padding: 10px 12px; border: 1px solid var(--color-border-subtle); border-radius: 4px; font-size: 14px;"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-sm" style="background: var(--color-accent-gold); border-color: var(--color-accent-gold); color: #FFF; font-weight: 600; padding: 8px 20px;">
            Gửi Đánh Giá Của Bạn
          </button>
        </form>
      </div>

      <script>
      function setServiceDetailStars(count) {
        document.getElementById('serviceDetailRatingInput').value = count;
        const stars = document.getElementById('serviceDetailStarContainer').querySelectorAll('span');
        stars.forEach((s, idx) => {
          s.style.color = idx < count ? '#FADB14' : '#D9D9D9';
        });
      }
      setServiceDetailStars(5);
      </script>
    <?php endif; ?>

    <!-- Approved Reviews List -->
    <?php if (empty($reviews)): ?>
      <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 40px; text-align: center;">
        <div style="font-size: 2.5rem; margin-bottom: 8px;">🌸</div>
        <h4 style="font-family: var(--font-serif); font-size: 1.15rem; margin-bottom: 6px;">Chưa có đánh giá nào</h4>
        <p style="color: var(--color-text-muted); font-size: 14px; margin: 0;">
          Hãy là khách hàng đầu tiên trải nghiệm liệu trình và chia sẻ cảm nhận cùng cộng đồng <?= e(config('app.name', 'TranLoc SPA')) ?>!
        </p>
      </div>
    <?php else: ?>
      <div style="display: flex; flex-direction: column; gap: 20px;">
        <?php foreach ($reviews as $rv): ?>
          <div class="card" style="background: #FFFFFF; border: 1px solid var(--color-border-subtle); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
              <div style="display: flex; gap: 12px; align-items: center;">
                <div style="width: 44px; height: 44px; border-radius: 50%; background: #FAF0E6; color: var(--color-primary-dark); font-weight: 700; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                  <?= mb_substr($rv['customer_name'] ?? 'K', 0, 1) ?>
                </div>
                <div>
                  <div style="font-weight: 700; font-size: 14.5px; color: var(--color-primary-dark);">
                    <?= e($rv['customer_name'] ?? 'Khách hàng ' . config('app.name', 'TranLoc SPA')) ?>
                    <span style="display: inline-block; background: #E6F7ED; color: #237804; font-size: 11px; padding: 1px 6px; border-radius: 4px; margin-left: 6px; font-weight: 600;">
                      ✓ Đã trải nghiệm dịch vụ
                    </span>
                  </div>
                  <div style="font-size: 12px; color: var(--color-text-muted);">
                    <?= format_date($rv['created_at'], 'd/m/Y') ?>
                  </div>
                </div>
              </div>

              <div style="color: #FADB14; font-size: 16px;">
                <?= str_repeat('★', (int)$rv['rating']) . str_repeat('☆', 5 - (int)$rv['rating']) ?>
              </div>
            </div>

            <p style="font-size: 14.5px; line-height: 1.6; color: var(--color-text-main); margin: 0 0 12px;">
              <?= nl2br(e($rv['comment'])) ?>
            </p>

            <!-- Admin Reply if present -->
            <?php if (!empty($rv['admin_reply'])): ?>
              <div style="background: #FAF8F5; border-left: 3px solid var(--color-accent-gold); padding: 10px 14px; border-radius: 0 4px 4px 0; margin-top: 10px;">
                <div style="font-size: 12px; font-weight: 700; color: var(--color-primary-dark); margin-bottom: 2px;">
                  🌸 Phản hồi từ Ban Quản Lý <?= e(config('app.name', 'TranLoc SPA')) ?>:
                </div>
                <div style="font-size: 13.5px; color: var(--color-text-main); line-height: 1.5;">
                  <?= nl2br(e($rv['admin_reply'])) ?>
                </div>
                <?php if (!empty($rv['replied_at'])): ?>
                  <div style="font-size: 11px; color: var(--color-text-muted); margin-top: 4px;">
                    <?= format_date($rv['replied_at'], 'd/m/Y') ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </section>

</main>
