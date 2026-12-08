<!-- Hero Section -->
<section class="hero-section" id="heroSection">
  <div class="container">
    <div class="hero-grid">
      <div class="hero-content">
        <span class="section-subtitle">Chữa Lành &amp; Phục Hồi Năng Lượng</span>
        <h1 class="hero-title">Nơi Thân - Tâm - Trí Tìm Về Miền Tĩnh Lặng</h1>
        <p class="lead">
          Trải nghiệm nghệ thuật trị liệu thảo dược phương Đông kết hợp công nghệ thẩm mỹ hữu cơ chuẩn Châu Âu trong không gian tĩnh tại thuần khiết.
        </p>
        <div class="hero-actions">
          <a href="<?= base_url('booking') ?>" class="btn btn-primary">Đặt Lịch Trải Nghiệm</a>
          <a href="<?= base_url('products') ?>" class="btn btn-secondary">Khám Phá Cửa Hàng</a>
        </div>
      </div>

      <!-- 3D Interactive Luxury Spa Sanctuary Scene -->
      <div class="hero-visual" aria-hidden="true">
        <div class="hero-3d-stage" id="hero3dStage">
          <div class="hero-3d-rig" id="hero3dRig">
            <div class="hero-3d-idle">
              <div class="hero-aura-glow"></div>

              <!-- 3D Gyroscopic Orbital Rings -->
              <div class="hero-orbit hero-orbit--outer">
                <span class="hero-orbit-dot hero-orbit-dot--gold"></span>
              </div>
              <div class="hero-orbit hero-orbit--inner">
                <span class="hero-orbit-dot hero-orbit-dot--sage"></span>
              </div>

              <!-- Mindful Breathing Ripple Rings -->
              <div class="hero-pulse-ring hero-pulse-ring--1"></div>
              <div class="hero-pulse-ring hero-pulse-ring--2"></div>

              <!-- Central 3D Sanctuary Medallion -->
              <div class="hero-3d-medallion">
                <div class="hero-medallion-rim"></div>
                <div class="hero-medallion-core">
                  <svg class="hero-lotus-svg" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                      <linearGradient id="heroLotusGold" x1="30" y1="20" x2="150" y2="160" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#E8D2A6"/>
                        <stop offset="50%" stop-color="#C4A470"/>
                        <stop offset="100%" stop-color="#9A7C4A"/>
                      </linearGradient>
                      <linearGradient id="heroLotusSage" x1="40" y1="40" x2="140" y2="150" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#B8D4BE"/>
                        <stop offset="100%" stop-color="#6A8D73"/>
                      </linearGradient>
                    </defs>
                    <circle cx="90" cy="90" r="74" stroke="url(#heroLotusGold)" stroke-width="1" stroke-dasharray="4 6" opacity="0.7"/>
                    <circle cx="90" cy="90" r="56" stroke="url(#heroLotusSage)" stroke-width="1" opacity="0.5"/>
                    <path d="M90 124C64 114 48 92 52 64C68 74 82 94 90 124Z" fill="url(#heroLotusSage)" fill-opacity="0.35" stroke="url(#heroLotusGold)" stroke-width="1.2"/>
                    <path d="M90 124C116 114 132 92 128 64C112 74 98 94 90 124Z" fill="url(#heroLotusSage)" fill-opacity="0.35" stroke="url(#heroLotusGold)" stroke-width="1.2"/>
                    <path d="M90 126C70 106 66 76 74 48C86 64 90 92 90 126Z" fill="url(#heroLotusGold)" fill-opacity="0.24" stroke="url(#heroLotusGold)" stroke-width="1.3"/>
                    <path d="M90 126C110 106 114 76 106 48C94 64 90 92 90 126Z" fill="url(#heroLotusGold)" fill-opacity="0.24" stroke="url(#heroLotusGold)" stroke-width="1.3"/>
                    <path d="M90 32C106 60 108 98 90 128C72 98 74 60 90 32Z" fill="url(#heroLotusGold)" fill-opacity="0.45" stroke="#E8D2A6" stroke-width="1.5"/>
                    <path d="M52 134C68 140 112 140 128 134" stroke="url(#heroLotusGold)" stroke-width="1.4" stroke-linecap="round" opacity="0.88"/>
                    <path d="M66 144C78 148 102 148 114 144" stroke="url(#heroLotusSage)" stroke-width="1.2" stroke-linecap="round" opacity="0.72"/>
                    <circle cx="90" cy="22" r="3.2" fill="#E8D2A6"/>
                  </svg>
                  <div class="hero-medallion-caption">
                    <span class="hero-medallion-kicker"><?= e(mb_strtoupper(config('app.name', 'TranLoc SPA'))) ?></span>
                    <span class="hero-medallion-sub">Thân &bull; Tâm &bull; Trí</span>
                  </div>
                </div>
                <div class="hero-medallion-shine"></div>
              </div>

              <!-- 3 Floating 3D Depth Pillar Cards -->
              <div class="hero-float-card hero-float-card--body">
                <span class="hero-float-icon">🌿</span>
                <div>
                  <div class="hero-float-title">Thân Tĩnh Tại</div>
                  <div class="hero-float-desc">Thảo mộc &amp; Đá bazan</div>
                </div>
              </div>

              <div class="hero-float-card hero-float-card--mind">
                <span class="hero-float-icon">✧</span>
                <div>
                  <div class="hero-float-title">Tâm An Nhiên</div>
                  <div class="hero-float-desc">Hương liệu hữu cơ 100%</div>
                </div>
              </div>

              <div class="hero-float-card hero-float-card--spirit">
                <span class="hero-float-icon">✦</span>
                <div>
                  <div class="hero-float-title">Trí Khai Thông</div>
                  <div class="hero-float-desc">Tái tạo năng lượng sâu</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Section 2: Brand Introduction -->
<section class="section">
  <div class="container">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3xl); align-items: center;">
      <div>
        <span class="section-subtitle">Về <?= e(config('app.name', 'TranLoc SPA')) ?></span>
        <h2 class="section-title">Hơi Thở Thiên Nhiên Trong Lòng Phố Thị</h2>
        <p class="lead" style="margin-bottom: var(--space-md);">
          Được lấy cảm hứng từ ánh sáng thanh khiết và sức mạnh tái sinh của cỏ cây, <?= e(config('app.name', 'TranLoc SPA')) ?> mang đến không gian nghỉ ngơi tách biệt khỏi sự xô bồ thường nhật.
        </p>
        <p style="color: var(--color-text-muted); line-height: var(--line-height-relaxed); margin-bottom: var(--space-lg);">
          Mỗi liệu trình tại <?= e(config('app.name', 'TranLoc SPA')) ?> được thiết kế độc bản theo thể trạng của từng khách hàng, ứng dụng 100% tinh dầu hữu cơ chưng cất tự nhiên và đá khoáng bazan núi lửa, đánh thức các giác quan và phục hồi sinh lực sâu từ bên trong.
        </p>
        <a href="<?= base_url('about') ?>" class="btn btn-text">Tìm hiểu câu chuyện thương hiệu &rarr;</a>
      </div>
      <div style="aspect-ratio: 4/3; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-2);">
        <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80" alt="Không gian <?= e(config('app.name', 'TranLoc SPA')) ?>" style="width: 100%; height: 100%; object-fit: cover;">
      </div>
    </div>
  </div>
</section>

<!-- Section 3: Featured Services -->
<section class="section" style="background-color: var(--color-bg-secondary);">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Liệu Trình Chữ Ký</span>
      <h2 class="section-title">Dịch Vụ Trị Liệu & Thư Giãn Nổi Bật</h2>
      <p class="lead">Được tạo tác bởi các chuyên gia chăm sóc sắc đẹp và trị liệu cơ thể giàu kinh nghiệm</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-xl);" class="service-grid">
      <!-- Service 1 -->
      <div class="service-card">
        <div class="service-card-img">
          <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=800&auto=format&fit=crop&q=80" alt="Massage Đá Nóng Thảo Dược">
          <span class="service-duration-badge">⏱ 60 Phút</span>
        </div>
        <div class="service-card-body">
          <h3 class="service-card-title">Massage Đá Nóng Thảo Dược</h3>
          <p class="service-card-desc">Sử dụng đá bazan núi lửa giữ nhiệt kết hợp tinh dầu oải hương giúp thư giãn cơ sâu và giải tỏa stress.</p>
          <div class="product-card-price">
            <span class="price-current">650.000 đ</span>
          </div>
          <div style="display: flex; gap: var(--space-xs); margin-top: auto;">
            <a href="<?= base_url('service-detail?id=1') ?>" class="btn btn-secondary btn-sm" style="flex: 1;">Chi Tiết</a>
            <a href="<?= base_url('booking?service_id=1') ?>" class="btn btn-primary btn-sm" style="flex: 1.2;">Đặt Lịch</a>
          </div>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="service-card">
        <div class="service-card-img">
          <img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80" alt="Chăm Sóc Da Tinh Chất Hoa Sen">
          <span class="service-duration-badge">⏱ 75 Phút</span>
        </div>
        <div class="service-card-body">
          <h3 class="service-card-title">Chăm Sóc Da Tinh Chất Hoa Sen</h3>
          <p class="service-card-desc">Liệu trình phục hồi da mặt bằng tế bào gốc hoa sen tuyết kết hợp massage nâng cơ chuẩn Nhật Bản.</p>
          <div class="product-card-price">
            <span class="price-current">790.000 đ</span>
          </div>
          <div style="display: flex; gap: var(--space-xs); margin-top: auto;">
            <a href="<?= base_url('service-detail?id=2') ?>" class="btn btn-secondary btn-sm" style="flex: 1;">Chi Tiết</a>
            <a href="<?= base_url('booking?service_id=2') ?>" class="btn btn-primary btn-sm" style="flex: 1.2;">Đặt Lịch</a>
          </div>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="service-card">
        <div class="service-card-img">
          <img src="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?w=800&auto=format&fit=crop&q=80" alt="Massage Trị Liệu Cổ Vai Gáy">
          <span class="service-duration-badge">⏱ 45 Phút</span>
        </div>
        <div class="service-card-body">
          <h3 class="service-card-title">Massage Trị Liệu Cổ Vai Gáy</h3>
          <p class="service-card-desc">Giải pháp hoàn hảo cho dân văn phòng giúp dứt điểm cơn đau mỏi, xua tan căng thẳng mệt mỏi tức thì.</p>
          <div class="product-card-price">
            <span class="price-current">450.000 đ</span>
          </div>
          <div style="display: flex; gap: var(--space-xs); margin-top: auto;">
            <a href="<?= base_url('service-detail?id=3') ?>" class="btn btn-secondary btn-sm" style="flex: 1;">Chi Tiết</a>
            <a href="<?= base_url('booking?service_id=3') ?>" class="btn btn-primary btn-sm" style="flex: 1.2;">Đặt Lịch</a>
          </div>
        </div>
      </div>
    </div>

    <div style="text-align: center; margin-top: var(--space-2xl);">
      <a href="<?= base_url('services') ?>" class="btn btn-secondary">Xem Toàn Bộ Menu Dịch Vụ &rarr;</a>
    </div>
  </div>
</section>

<!-- Section 4: Featured Products -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Chăm Sóc Tại Nhà</span>
      <h2 class="section-title">Mỹ Phẩm & Tinh Dầu Hữu Cơ Cao Cấp</h2>
      <p class="lead">Chiết xuất từ các loài thực vật quý hiếm, lành tính và an toàn cho mọi làn da</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--space-lg);" class="product-grid">
      <!-- Product 1 -->
      <div class="product-card">
        <a href="<?= base_url('product-detail?id=1') ?>" class="product-card-img">
          <img src="https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80" alt="Tinh Dầu Tràm Trà">
        </a>
        <div class="product-card-body">
          <span class="product-card-category">Tinh Dầu Hữu Cơ</span>
          <h3 class="product-card-title"><a href="<?= base_url('product-detail?id=1') ?>">Tinh Dầu Thảo Mộc Tràm Trà 30ml</a></h3>
          <div class="product-card-price">
            <span class="price-current">450.000 đ</span>
            <span class="price-original">520.000 đ</span>
          </div>
          <button class="btn btn-secondary btn-block btn-sm" onclick="if(window.Lumiere && Lumiere.Cart) Lumiere.Cart.add(1, 1)">Thêm Vào Giỏ</button>
        </div>
      </div>

      <!-- Product 2 -->
      <div class="product-card">
        <a href="<?= base_url('product-detail?id=2') ?>" class="product-card-img">
          <img src="https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80" alt="Serum Hoa Sen">
        </a>
        <div class="product-card-body">
          <span class="product-card-category">Chăm Sóc Da Mặt</span>
          <h3 class="product-card-title"><a href="<?= base_url('product-detail?id=2') ?>">Serum Tái Tạo Da Tế Bào Gốc Hoa Sen</a></h3>
          <div class="product-card-price">
            <span class="price-current">890.000 đ</span>
            <span class="price-original">1.050.000 đ</span>
          </div>
          <button class="btn btn-secondary btn-block btn-sm" onclick="if(window.Lumiere && Lumiere.Cart) Lumiere.Cart.add(2, 1)">Thêm Vào Giỏ</button>
        </div>
      </div>

      <!-- Product 3 -->
      <div class="product-card">
        <a href="<?= base_url('product-detail?id=3') ?>" class="product-card-img">
          <img src="https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80" alt="Kem Dưỡng Ngọc Trai">
        </a>
        <div class="product-card-body">
          <span class="product-card-category">Chăm Sóc Da Mặt</span>
          <h3 class="product-card-title"><a href="<?= base_url('product-detail?id=3') ?>">Kem Dưỡng Ẩm Ngọc Trai & Tơ Tằm</a></h3>
          <div class="product-card-price">
            <span class="price-current">680.000 đ</span>
          </div>
          <button class="btn btn-secondary btn-block btn-sm" onclick="if(window.Lumiere && Lumiere.Cart) Lumiere.Cart.add(3, 1)">Thêm Vào Giỏ</button>
        </div>
      </div>

      <!-- Product 4 -->
      <div class="product-card">
        <a href="<?= base_url('product-detail?id=4') ?>" class="product-card-img">
          <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80" alt="Dầu Massage Oải Hương">
        </a>
        <div class="product-card-body">
          <span class="product-card-category">Chăm Sóc Cơ Thể</span>
          <h3 class="product-card-title"><a href="<?= base_url('product-detail?id=4') ?>">Dầu Massage Thư Giãn Toàn Thân Oải Hương</a></h3>
          <div class="product-card-price">
            <span class="price-current">390.000 đ</span>
            <span class="price-original">450.000 đ</span>
          </div>
          <button class="btn btn-secondary btn-block btn-sm" onclick="if(window.Lumiere && Lumiere.Cart) Lumiere.Cart.add(4, 1)">Thêm Vào Giỏ</button>
        </div>
      </div>
    </div>

    <div style="text-align: center; margin-top: var(--space-2xl);">
      <a href="<?= base_url('products') ?>" class="btn btn-secondary">Xem Tất Cả Sản Phẩm &rarr;</a>
    </div>
  </div>
</section>

<!-- Section 5: Why Choose Us -->
<section class="section" style="background-color: var(--color-bg-secondary);">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Giá Trị Cốt Lõi</span>
      <h2 class="section-title">Tại Sao Nên Lựa Chọn <?= e(config('app.name', 'TranLoc SPA')) ?>?</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-xl);">
      <div class="card" style="text-align: center;">
        <div style="width: 56px; height: 56px; border-radius: var(--radius-full); background-color: var(--color-bg-secondary); margin: 0 auto var(--space-md); display: grid; place-content: center; color: var(--color-primary-dark);">
          <i data-lucide="leaf"></i>
        </div>
        <h3>100% Hữu Cơ & Lành Tính</h3>
        <p class="form-helper">Các sản phẩm và nguyên liệu đều đạt chứng nhận hữu cơ quốc tế, không paraben, không hương liệu tổng hợp.</p>
      </div>

      <div class="card" style="text-align: center;">
        <div style="width: 56px; height: 56px; border-radius: var(--radius-full); background-color: var(--color-bg-secondary); margin: 0 auto var(--space-md); display: grid; place-content: center; color: var(--color-primary-dark);">
          <i data-lucide="award"></i>
        </div>
        <h3>Kỹ Thuật Viên Tay Nghề Cao</h3>
        <p class="form-helper">100% chuyên viên trị liệu có chứng chỉ đào tạo bài bản từ 4–7 năm kinh nghiệm với tinh thần phục vụ tận tâm.</p>
      </div>

      <div class="card" style="text-align: center;">
        <div style="width: 56px; height: 56px; border-radius: var(--radius-full); background-color: var(--color-bg-secondary); margin: 0 auto var(--space-md); display: grid; place-content: center; color: var(--color-primary-dark);">
          <i data-lucide="shield-check"></i>
        </div>
        <h3>Không Gian Riêng Tư & An Yên</h3>
        <p class="form-helper">Quy chuẩn phòng trị liệu khép kín, ánh sáng dịu nhẹ và âm thanh sóng não thư thái độc quyền.</p>
      </div>
    </div>
  </div>
</section>

<!-- Section 6: Customer Reviews -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-subtitle">Cảm Nhận Thực Tế</span>
      <h2 class="section-title">Khách Hàng Chia Sẻ Về <?= e(config('app.name', 'TranLoc SPA')) ?></h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-xl);">
      <div class="card">
        <div style="color: var(--color-accent-gold); font-size: 1.25rem; margin-bottom: var(--space-xs);">★★★★★</div>
        <p style="font-style: italic; color: var(--color-text-main); margin-bottom: var(--space-md);">
          "Không gian ở <?= e(config('app.name', 'TranLoc SPA')) ?> thực sự tĩnh lặng và sang trọng. Kỹ thuật viên Mai Phương có tay nghề rất êm ái, vùng vai gáy của mình nhẹ nhõm hẳn sau liệu trình."
        </p>
        <div style="border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-sm);">
          <strong style="color: var(--color-primary-dark); font-size: 13px;">Hoàng Yến N.</strong>
          <div class="form-helper">Massage Đá Nóng Thảo Dược</div>
        </div>
      </div>

      <div class="card">
        <div style="color: var(--color-accent-gold); font-size: 1.25rem; margin-bottom: var(--space-xs);">★★★★★</div>
        <p style="font-style: italic; color: var(--color-text-main); margin-bottom: var(--space-md);">
          "Mình rất kỹ tính khi chọn nơi chăm sóc da mặt, nhưng <?= e(config('app.name', 'TranLoc SPA')) ?> làm mình hoàn toàn bất ngờ. Mỹ phẩm mùi thơm thảo mộc tự nhiên, da căng bóng mịn màng sau 75 phút."
        </p>
        <div style="border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-sm);">
          <strong style="color: var(--color-primary-dark); font-size: 13px;">Thanh Trúc P.</strong>
          <div class="form-helper">Chăm Sóc Da Mặt Tinh Chất Hoa Sen</div>
        </div>
      </div>

      <div class="card">
        <div style="color: var(--color-accent-gold); font-size: 1.25rem; margin-bottom: var(--space-xs);">★★★★★</div>
        <p style="font-style: italic; color: var(--color-text-main); margin-bottom: var(--space-md);">
          "Làm việc bàn giấy nhiều nên cổ vai gáy nhức buốt. Đến đây massage 45 phút xong cảm giác như vừa cởi bỏ được tảng đá. Rất khuyên mọi người nên trải nghiệm!"
        </p>
        <div style="border-top: 1px solid var(--color-border-subtle); padding-top: var(--space-sm);">
          <strong style="color: var(--color-primary-dark); font-size: 13px;">Minh Quân Đ.</strong>
          <div class="form-helper">Massage Cổ Vai Gáy Chuyên Sâu</div>
        </div>
      </div>
    </div>
  </div>
</section>
