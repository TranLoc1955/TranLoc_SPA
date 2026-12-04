<!-- Page Breadcrumb -->
<div style="background-color: var(--color-bg-secondary); padding: var(--space-md) 0;">
  <div class="container">
    <nav class="breadcrumb">
      <span class="breadcrumb-item"><a href="<?= base_url() ?>">Trang chủ</a></span>
      <span class="breadcrumb-separator">/</span>
      <span class="breadcrumb-item active">Về Chúng Tôi</span>
    </nav>
    <h1 style="font-size: 2.25rem; margin-bottom: 0;">Câu Chuyện Thương Hiệu <?= e(config('app.name', 'TranLoc SPA')) ?></h1>
  </div>
</div>

<div class="container section">
  <!-- Story Block -->
  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-3xl); align-items: center; margin-bottom: var(--space-4xl);">
    <div>
      <span class="section-subtitle">Khởi Nguồn Từ Tinh Hoa Trị Liệu</span>
      <h2>Tái Sinh Năng Lượng Tự Nhiên</h2>
      <p class="lead">
        <?= e(config('app.name', 'TranLoc SPA')) ?> (<?= e(config('app.company_name', 'CONG TY TNHH CNPM SPA')) ?>) là biểu trưng cho sự tinh khiết, an yên và khởi đầu tươi mới của một chu kỳ chữa lành.
      </p>
      <p style="color: var(--color-text-muted); line-height: var(--line-height-relaxed); margin-bottom: var(--space-md);">
        Tọa lạc tại <?= e(config('app.address', '150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng')) ?>, chúng tôi mang đến chốn dừng chân bình yên giữa lòng phố thị, nơi vẻ đẹp rạng rỡ bắt nguồn từ trạng thái thư thái sâu bên trong tâm hồn và thể chất khỏe mạnh.
      </p>
      <p style="color: var(--color-text-muted); line-height: var(--line-height-relaxed);">
        Toàn bộ các liệu trình tại <?= e(config('app.name', 'TranLoc SPA')) ?> là sự giao thoa hài hòa giữa y học cổ truyền Đông phương và công nghệ thẩm mỹ tế bào sinh học chuẩn Châu Âu.
      </p>
    </div>
    <div style="aspect-ratio: 4/3; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-2);">
      <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=800&auto=format&fit=crop&q=80" alt="Không gian thư giãn Spa" style="width: 100%; height: 100%; object-fit: cover;">
    </div>
  </div>

  <!-- Space Showcase (The Sanctuary) -->
  <div style="margin-bottom: var(--space-4xl);">
    <div class="section-header">
      <span class="section-subtitle">Không Gian Kiến Trúc</span>
      <h2>Nơi Tĩnh Lặng Trọn Vẹn</h2>
      <p class="lead">Hệ thống phòng trị liệu đạt chuẩn riêng tư cao cấp với hương thơm xô thơm và ánh nến ấm cúng</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-lg);">
      <div style="aspect-ratio: 4/3; border-radius: var(--radius-md); overflow: hidden;">
        <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=600&auto=format&fit=crop&q=80" alt="Phòng massage riêng tư" style="width: 100%; height: 100%; object-fit: cover;">
      </div>
      <div style="aspect-ratio: 4/3; border-radius: var(--radius-md); overflow: hidden;">
        <img src="https://images.unsplash.com/photo-1519735777090-ec97164dc2a0?w=600&auto=format&fit=crop&q=80" alt="Bồn ngâm khoáng thảo mộc" style="width: 100%; height: 100%; object-fit: cover;">
      </div>
      <div style="aspect-ratio: 4/3; border-radius: var(--radius-md); overflow: hidden;">
        <img src="https://images.unsplash.com/photo-1603006905003-be475563bc59?w=600&auto=format&fit=crop&q=80" alt="Trị liệu mùi hương xô thơm" style="width: 100%; height: 100%; object-fit: cover;">
      </div>
    </div>
  </div>

  <!-- Master Therapists -->
  <div style="margin-bottom: var(--space-4xl);">
    <div class="section-header">
      <span class="section-subtitle">Đội Ngũ Chuyên Gia</span>
      <h2>Bàn Tay Trị Liệu Tận Tâm</h2>
      <p class="lead">Những người thấu hiểu từng thớ cơ và mang lại sự nâng niu trọn vẹn nhất cho bạn</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-xl);">
      <div class="card" style="text-align: center;">
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=300&auto=format&fit=crop&q=80" alt="KTV Mai Phương" style="width: 100px; height: 100px; border-radius: var(--radius-full); object-fit: cover; margin: 0 auto var(--space-md); border: 2px solid var(--color-accent-gold);">
        <h3>Nguyễn Mai Phương</h3>
        <span class="badge badge-confirmed" style="margin-bottom: var(--space-sm);">7 Năm Kinh Nghiệm</span>
        <p class="form-helper">Chuyên viên Massage Trị liệu Cấp cao, bàn tay bấm huyệt giải tỏa đau mỏi cơ sâu xuất sắc.</p>
      </div>

      <div class="card" style="text-align: center;">
        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=300&auto=format&fit=crop&q=80" alt="KTV Thu Hà" style="width: 100px; height: 100px; border-radius: var(--radius-full); object-fit: cover; margin: 0 auto var(--space-md); border: 2px solid var(--color-accent-gold);">
        <h3>Trần Thu Hà</h3>
        <span class="badge badge-confirmed" style="margin-bottom: var(--space-sm);">5 Năm Kinh Nghiệm</span>
        <p class="form-helper">Chuyên gia Chăm sóc da sinh học & Nâng cơ mặt tế bào gốc hoa sen, am hiểu sâu sắc về làn da.</p>
      </div>

      <div class="card" style="text-align: center;">
        <img src="https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=300&auto=format&fit=crop&q=80" alt="KTV Mỹ Linh" style="width: 100px; height: 100px; border-radius: var(--radius-full); object-fit: cover; margin: 0 auto var(--space-md); border: 2px solid var(--color-accent-gold);">
        <h3>Lê Mỹ Linh</h3>
        <span class="badge badge-confirmed" style="margin-bottom: var(--space-sm);">6 Năm Kinh Nghiệm</span>
        <p class="form-helper">Chuyên viên Dưỡng sinh & Khai thông kinh lạc vùng đầu, mang đến giấc ngủ sâu và bình yên.</p>
      </div>
    </div>
  </div>

  <!-- Booking CTA Banner -->
  <div class="card" style="background-color: var(--color-primary-dark); color: var(--color-text-inverse); text-align: center; padding: var(--space-3xl);">
    <h2 style="color: #FFFFFF; margin-bottom: var(--space-xs);">Sẵn Sàng Cho Khoảnh Khắc Của Riêng Bạn?</h2>
    <p style="color: #D1D5D2; max-width: 520px; margin: 0 auto var(--space-xl);">
      Hãy để <?= e(config('app.name', 'TranLoc SPA')) ?> chăm sóc cơ thể bạn với những tinh chất thiên nhiên lành dịu nhất ngay hôm nay.
    </p>
    <a href="<?= base_url('booking') ?>" class="btn btn-gold btn-lg">Khám Phá Dịch Vụ & Đặt Lịch</a>
  </div>
</div>
