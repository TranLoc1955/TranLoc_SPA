/**
 * ==========================================================================
 * LUMIÈRE SPA — ADMIN UNIFIED DEMO DATA ENGINE
 * Single source of truth for Admin Dashboard, Reports, Catalog & Operations
 * All data strictly labeled as DEMO / ILLUSTRATIVE
 * ==========================================================================
 */

window.AdminDemoData = (function () {
  'use strict';

  // Base Products (10 items - unified with demo-data.js)
  const products = [
    {
      id: 1,
      code: "PRD-001",
      name: "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
      slug: "tinh-dau-thao-moc-tram-tra",
      categoryId: "essential-oils",
      categoryName: "Tinh Dầu Hữu Cơ",
      price: 450000,
      originalPrice: 520000,
      stockQuantity: 14,
      image: "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 48,
      rating: 5.0,
      description: "Chiết xuất 100% từ tràm trà hữu cơ vùng cao nguyên, giúp kháng viêm, làm dịu nốt mụn sưng đỏ."
    },
    {
      id: 2,
      code: "PRD-002",
      name: "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
      slug: "serum-tai-tao-te-bao-goc-hoa-sen",
      categoryId: "skincare",
      categoryName: "Chăm Sóc Da Mặt",
      price: 890000,
      originalPrice: 1050000,
      stockQuantity: 8,
      image: "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 65,
      rating: 4.9,
      description: "Công thức đột phá từ dịch chiết tế bào hoa sen tuyết và Hyaluronic Acid đa phân tử."
    },
    {
      id: 3,
      code: "PRD-003",
      name: "Kem Dưỡng Ẩm Trắng Mịn Ngọc Trai & Tơ Tằm",
      slug: "kem-duong-am-ngoc-trai-to-tam",
      categoryId: "skincare",
      categoryName: "Chăm Sóc Da Mặt",
      price: 680000,
      originalPrice: 750000,
      stockQuantity: 20,
      image: "https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 38,
      rating: 4.8,
      description: "Bột ngọc trai nguyên chất thủy phân kết hợp protein tơ tằm đem lại làn da sáng mịn."
    },
    {
      id: 4,
      code: "PRD-004",
      name: "Dầu Massage Thư Giãn Toàn Thân Oải Hương & Hoàng Đàn",
      slug: "dau-massage-thu-gian-oai-huong",
      categoryId: "body-care",
      categoryName: "Chăm Sóc Cơ Thể",
      price: 390000,
      originalPrice: 450000,
      stockQuantity: 12,
      image: "https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 52,
      rating: 5.0,
      description: "Hòa quyện giữa tinh dầu oải hương Pháp dịu êm và gỗ hoàng đàn ấm áp."
    },
    {
      id: 5,
      code: "PRD-005",
      name: "Muối Khoáng Ngâm Chân Thảo Dược Cổ Truyền",
      slug: "muoi-khoang-ngam-chan-thao-duoc",
      categoryId: "body-care",
      categoryName: "Chăm Sóc Cơ Thể",
      price: 220000,
      originalPrice: null,
      stockQuantity: 25,
      image: "https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 74,
      rating: 4.9,
      description: "Muối hồng Himalaya kết hợp gừng gió, quế khâu và ngải cứu khô giúp lưu thông khí huyết."
    },
    {
      id: 6,
      code: "PRD-006",
      name: "Mặt Nạ Đất Sét Khoáng Thải Độc & Se Khít Lỗ Chân Lông",
      slug: "mat-na-dat-set-khoang-thai-doc",
      categoryId: "skincare",
      categoryName: "Chăm Sóc Da Mặt",
      price: 360000,
      originalPrice: 420000,
      stockQuantity: 18,
      image: "https://images.unsplash.com/photo-1567928805162-f673f8a4cb5e?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 30,
      rating: 4.7,
      description: "Đất sét xanh Pháp tự nhiên hút sạch tạp chất, kim loại nặng và cặn bã nhờn tích tụ."
    },
    {
      id: 7,
      code: "PRD-007",
      name: "Nến Thơm Trị Liệu Sáp Đậu Nành Hương Rừng Thông & Xô Thơm",
      slug: "nen-thom-sap-dau-nanh-huong-rung-thong",
      categoryId: "aromatherapy",
      categoryName: "Hương Thơm Thư Giãn",
      price: 320000,
      originalPrice: null,
      stockQuantity: 15,
      image: "https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 26,
      rating: 5.0,
      description: "Sáp đậu nành 100% tự nhiên cháy sạch không khói độc, tinh dầu thông tuyết và xô thơm thanh lọc không khí."
    },
    {
      id: 8,
      code: "PRD-008",
      name: "Nước Cân Bằng Hoa Hồng Cổ Huế Chưng Cất Nguyên Chất",
      slug: "nuoc-can-bang-hoa-hong-co-hue",
      categoryId: "skincare",
      categoryName: "Chăm Sóc Da Mặt",
      price: 290000,
      originalPrice: 340000,
      stockQuantity: 3, // LOW STOCK ALERT
      image: "https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 62,
      rating: 4.9,
      description: "Hydrosol hoa hồng cổ xứ Huế thu hái sáng sớm, cấp ẩm thanh khiết và cân bằng pH tức thì."
    },
    {
      id: 9,
      code: "PRD-009",
      name: "Tẩy Tế Bào Chết Cơ Thể Hạt Cà Phê & Dừa Bến Tre",
      slug: "tay-te-bao-chet-ca-phe-dua-ben-tre",
      categoryId: "body-care",
      categoryName: "Chăm Sóc Cơ Thể",
      price: 250000,
      originalPrice: null,
      stockQuantity: 19,
      image: "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 41,
      rating: 4.8,
      description: "Bột cà phê Robusta rang mộc xay mịn hòa cùng dầu dừa tinh khiết, nhẹ nhàng làm sạch lớp sừng sần sùi."
    },
    {
      id: 10,
      code: "PRD-010",
      name: "Tinh Dầu Vỏ Bưởi Hồng Kích Thích Mọc Tóc & Thư Giãn",
      slug: "tinh-dau-vo-buoi-hong",
      categoryId: "essential-oils",
      categoryName: "Tinh Dầu Hữu Cơ",
      price: 310000,
      originalPrice: 380000,
      stockQuantity: 2, // LOW STOCK ALERT
      image: "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=800&auto=format&fit=crop&q=80",
      status: "active",
      salesCount: 56,
      rating: 4.9,
      description: "Chiết xuất ép lạnh từ vỏ bưởi hồng tươi, dưỡng nang tóc chắc khỏe, giảm gãy rụng và tạo cảm giác tươi mới sảng khoái."
    }
  ];

  // Product Categories (4 items)
  const productCategories = [
    {
      id: "skincare",
      name: "Chăm Sóc Da Mặt",
      description: "Serum, kem dưỡng ẩm và toner tế bào gốc thảo mộc hữu cơ phục hồi da chuyên sâu.",
      productCount: 4,
      status: "active"
    },
    {
      id: "essential-oils",
      name: "Tinh Dầu Hữu Cơ",
      description: "Tinh dầu nguyên chất ép lạnh 100% tự nhiên không pha hương liệu nhân tạo.",
      productCount: 2,
      status: "active"
    },
    {
      id: "body-care",
      name: "Chăm Sóc Cơ Thể",
      description: "Muối khoáng ngâm chân, dầu massage thư giãn cơ bắp và scrub tẩy tế bào chết thảo mộc.",
      productCount: 3,
      status: "active"
    },
    {
      id: "aromatherapy",
      name: "Hương Thơm Thư Giãn",
      description: "Nến thơm thảo dược sáp đậu nành và xịt phòng tinh dầu thanh lọc không gian sống.",
      productCount: 1,
      status: "active"
    }
  ];

  // Services (6 items - unified with demo-data.js)
  const services = [
    {
      id: 1,
      code: "SRV-001",
      name: "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      slug: "massage-tri-lieu-da-nong-thao-moc",
      categoryId: "body-massage",
      categoryName: "Massage Trị Liệu",
      duration: 60,
      price: 650000,
      image: "https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=800&auto=format&fit=crop&q=80",
      status: "active",
      bookingsCount: 86,
      rating: 5.0,
      description: "Liệu trình kết hợp giữa nhiệt lượng êm dịu từ đá núi lửa bazan tự nhiên và tinh dầu thảo mộc hữu cơ nguyên chất.",
      steps: [
        { step: 1, name: "Ngâm chân thảo dược & Khởi động kinh lạc", desc: "Nước ngâm gừng gió và muối hồng 10 phút." },
        { step: 2, name: "Thoa tinh dầu & Khai mở huyệt đạo", desc: "Massage vuốt miết toàn thân thư giãn." },
        { step: 3, name: "Trị liệu nhiệt đá nóng Bazan", desc: "Đặt đá nóng dọc cột sống giải tỏa ứ tắc." },
        { step: 4, name: "Chườm mắt thảo dược & Thưởng trà ấm", desc: "Trà hoa cúc mật ong tại sảnh tiếp đón." }
      ],
      contraindications: "Không áp dụng cho người đang sốt cao hoặc có vết thương hở ngoài da."
    },
    {
      id: 2,
      code: "SRV-002",
      name: "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
      slug: "cham-soc-tai-sinh-da-mat-hoa-sen",
      categoryId: "facial-care",
      categoryName: "Chăm Sóc Da Mặt",
      duration: 75,
      price: 790000,
      image: "https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80",
      status: "active",
      bookingsCount: 64,
      rating: 4.9,
      description: "Liệu trình phục hồi da mặt mệt mỏi, thiếu sức sống bằng tế bào gốc hoa sen tuyết kết hợp massage nâng cơ chuẩn Nhật Bản.",
      steps: [
        { step: 1, name: "Tẩy trang & Rửa mặt sinh học", desc: "Làm sạch sâu bụi mịn dịu nhẹ." },
        { step: 2, name: "Xông hơi tinh dầu & Hút bã nhờn", desc: "Làm thông thoáng nang lông." },
        { step: 3, name: "Điện di tinh chất hoa sen tuyết", desc: "Thẩm thấu dưỡng chất tầng trung bì." },
        { step: 4, name: "Đắp mặt nạ ngọc trai làm dịu", desc: "Khóa ẩm và tăng cường hàng rào bảo vệ da." }
      ],
      contraindications: "Người vừa can thiệp phẫu thuật xâm lấn trong vòng 3 tuần."
    },
    {
      id: 3,
      code: "SRV-003",
      name: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy (Head & Shoulder)",
      slug: "massage-tri-lieu-co-vai-gay",
      categoryId: "body-massage",
      categoryName: "Massage Trị Liệu",
      duration: 45,
      price: 450000,
      image: "https://images.unsplash.com/photo-1519823551278-64ac92734fb1?w=800&auto=format&fit=crop&q=80",
      status: "active",
      bookingsCount: 112,
      rating: 5.0,
      description: "Giải pháp hoàn hảo cho dân văn phòng bị căng cơ cổ, nhức mỏi bả vai và đau đầu mạn tính do ngồi làm việc sai tư thế.",
      steps: [
        { step: 1, name: "Chườm túi thảo dược ấm", desc: "Làm mềm cơ và giãn nở mạch máu." },
        { step: 2, name: "Bấm huyệt Phong Trì, Kiên Tỉnh", desc: "Giải tỏa điểm xoắn cơ và kích thích tuần hoàn não." },
        { step: 3, name: "Massage đầu & Miết cơ cổ", desc: "Xua tan cơn đau đầu và căng thẳng thần kinh." }
      ],
      contraindications: "Thoát vị đĩa đệm cổ nặng cần chỉ định bác sĩ."
    },
    {
      id: 4,
      code: "SRV-004",
      name: "Liệu Trình Tẩy Tế Bào Chết & Tắm Dưỡng Thảo Mộc Toàn Thân",
      slug: "tay-te-bao-chet-tam-duong-thao-moc",
      categoryId: "body-care",
      categoryName: "Chăm Sóc Toàn Thân",
      duration: 60,
      price: 590000,
      image: "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80",
      status: "active",
      bookingsCount: 43,
      rating: 4.8,
      description: "Tẩy da chết bằng hạt cà phê Đắk Lắk hữu cơ và cám gạo sữa non, ủ dưỡng da mịn màng, sáng khỏe tự nhiên.",
      steps: [
        { step: 1, name: "Xông hơi ướt thảo dược", desc: "Mở lỗ chân lông và đào thải độc tố trong 10 phút." },
        { step: 2, name: "Tẩy tế bào chết toàn thân", desc: "Scrub cà phê hạt mịn nguyên chất." },
        { step: 3, name: "Ủ dưỡng sữa non & mật ong", desc: "Nuôi dưỡng màng ẩm mềm mượt như lụa." }
      ],
      contraindications: "Da đang bị cháy nắng hoặc viêm da dị ứng diện rộng."
    },
    {
      id: 5,
      code: "SRV-005",
      name: "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
      slug: "goi-dau-duong-sinh-thao-duoc",
      categoryId: "wellness",
      categoryName: "Dưỡng Sinh Thư Giãn",
      duration: 60,
      price: 380000,
      image: "https://images.unsplash.com/photo-1519735777090-ec97164dc2a0?w=800&auto=format&fit=crop&q=80",
      status: "active",
      bookingsCount: 95,
      rating: 4.9,
      description: "Nấu nước gội từ bồ kết, vỏ bưởi, sả chanh, hương nhu kết hợp bấm huyệt mặt, cổ và khai thông kinh lạc vùng đầu.",
      steps: [
        { step: 1, name: "Khai thông huyệt đạo vùng đầu", desc: "Ấn huyệt Bách Hội, Thái Dương giải tỏa áp lực." },
        { step: 2, name: "Gội đầu nước thảo dược ấm 2 lần", desc: "Làm sạch sâu da đầu và nuôi dưỡng nang tóc." },
        { step: 3, name: "Massage cổ vai gáy & Đắp mặt nạ", desc: "Thư giãn hoàn toàn trong hương thảo mộc dịu nhẹ." }
      ],
      contraindications: "Không có."
    },
    {
      id: 6,
      code: "SRV-006",
      name: "Liệu Trình Trẻ Hóa Da Ngọc Trai & Oxy Tinh Khiết",
      slug: "tre-hoa-da-ngoc-trai-oxy-tuoi",
      categoryId: "facial-care",
      categoryName: "Chăm Sóc Da Mặt",
      duration: 90,
      price: 1150000,
      image: "https://images.unsplash.com/photo-1512290900672-1f55a1574a00?w=800&auto=format&fit=crop&q=80",
      status: "active",
      bookingsCount: 37,
      rating: 5.0,
      description: "Liệu pháp quý tộc sử dụng bột ngọc trai tinh khiết và công nghệ phun oxy tươi áp lực cao, xóa mờ nếp nhăn.",
      steps: [
        { step: 1, name: "Thanh tẩy tế bào chết kim cương", desc: "Làm mịn bề mặt da không gây trầy xước." },
        { step: 2, name: "Phun Oxy tươi áp lực 98%", desc: "Cung cấp nguồn sinh khí dồi dào cho tế bào da." },
        { step: 3, name: "Đắp mặt nạ ngọc trai hoàng gia", desc: "Bổ sung canxi và khoáng chất quý cho làn da tỏa sáng." }
      ],
      contraindications: "Không áp dụng cho da đang bị mụn viêm nặng mưng mủ."
    }
  ];

  // Service Categories (4 items)
  const serviceCategories = [
    {
      id: "body-massage",
      name: "Massage Trị Liệu",
      description: "Các liệu trình xoa bóp, ấn huyệt, trị liệu đá nóng giải tỏa đau mỏi cơ sâu và giảm căng thẳng toàn diện.",
      serviceCount: 2,
      status: "active"
    },
    {
      id: "facial-care",
      name: "Chăm Sóc Da Mặt",
      description: "Chăm sóc phục hồi da mặt, nâng cơ trẻ hóa và trị liệu tế bào gốc hoa sen tuyết chuẩn spa cao cấp.",
      serviceCount: 2,
      status: "active"
    },
    {
      id: "wellness",
      name: "Dưỡng Sinh Thư Giãn",
      description: "Gội đầu dưỡng sinh bồ kết cổ truyền, bấm huyệt khai thông kinh lạc và ngâm chân khoáng nóng.",
      serviceCount: 1,
      status: "active"
    },
    {
      id: "body-care",
      name: "Chăm Sóc Toàn Thân",
      description: "Tẩy tế bào chết hữu cơ cà phê Đắk Lắk, ủ dưỡng sữa non và thải độc bùn khoáng thiên nhiên.",
      serviceCount: 1,
      status: "active"
    }
  ];

  // Staff / Employees (5 Therapists + 1 Admin/Manager)
  const staff = [
    {
      id: 1,
      code: "STF-001",
      name: "Nguyễn Mai Phương",
      email: "maiphuong@lumierespa.vn",
      phone: "0908 123 451",
      role: "staff",
      title: "Chuyên Viên Massage Trị Liệu Cấp Cao",
      avatar: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80",
      experience: "7 năm kinh nghiệm",
      specialties: ["body-massage", "wellness"],
      specialtyNames: "Massage Trị Liệu, Dưỡng Sinh",
      assignedServices: [1, 3, 5],
      totalAppointments: 142,
      completedAppointments: 138,
      rating: 5.0,
      status: "active"
    },
    {
      id: 2,
      code: "STF-002",
      name: "Trần Thu Hà",
      email: "thuha@lumierespa.vn",
      phone: "0908 123 452",
      role: "staff",
      title: "Chuyên Viên Chăm Sóc Da & Trẻ Hóa",
      avatar: "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&auto=format&fit=crop&q=80",
      experience: "5 năm kinh nghiệm",
      specialties: ["facial-care", "body-care"],
      specialtyNames: "Chăm Sóc Da Mặt, Chăm Sóc Cơ Thể",
      assignedServices: [2, 4, 6],
      totalAppointments: 98,
      completedAppointments: 94,
      rating: 4.9,
      status: "active"
    },
    {
      id: 3,
      code: "STF-003",
      name: "Lê Mỹ Linh",
      email: "mylinh@lumierespa.vn",
      phone: "0908 123 453",
      role: "staff",
      title: "Chuyên Viên Dưỡng Sinh & Thảo Dược",
      avatar: "https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=400&auto=format&fit=crop&q=80",
      experience: "6 năm kinh nghiệm",
      specialties: ["wellness", "body-care"],
      specialtyNames: "Dưỡng Sinh, Toàn Thân",
      assignedServices: [4, 5],
      totalAppointments: 115,
      completedAppointments: 110,
      rating: 4.9,
      status: "active"
    },
    {
      id: 4,
      code: "STF-004",
      name: "Phạm Hoàng Nam",
      email: "hoangnam@lumierespa.vn",
      phone: "0908 123 454",
      role: "staff",
      title: "Chuyên Viên Trị Liệu Cơ Sâu Nam",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80",
      experience: "8 năm kinh nghiệm",
      specialties: ["body-massage"],
      specialtyNames: "Massage Đá Nóng, Trị Liệu Cơ Sâu",
      assignedServices: [1, 3],
      totalAppointments: 88,
      completedAppointments: 85,
      rating: 5.0,
      status: "active"
    },
    {
      id: 5,
      code: "STF-005",
      name: "Đỗ Lan Anh",
      email: "lananh@lumierespa.vn",
      phone: "0908 123 455",
      role: "staff",
      title: "Kỹ Thuật Viên Massage & Dưỡng Thể",
      avatar: "https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?w=400&auto=format&fit=crop&q=80",
      experience: "4 năm kinh nghiệm",
      specialties: ["body-massage", "body-care"],
      specialtyNames: "Massage Thảo Dược, Tắm Khoáng",
      assignedServices: [1, 4],
      totalAppointments: 76,
      completedAppointments: 71,
      rating: 4.8,
      status: "active"
    },
    {
      id: 6,
      code: "ADM-001",
      name: "Trần Gia Bảo",
      email: "admin@lumierespa.vn",
      phone: "0908 888 999",
      role: "admin",
      title: "Quản Trị Viên & Điều Hành Cơ Sở",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&auto=format&fit=crop&q=80",
      experience: "10 năm quản lý Spa",
      specialties: ["all"],
      specialtyNames: "Toàn bộ dịch vụ",
      assignedServices: [1, 2, 3, 4, 5, 6],
      totalAppointments: 0,
      completedAppointments: 0,
      rating: 5.0,
      status: "active"
    }
  ];

  // Appointments (16 records with complete realistic lifecycle)
  const appointments = [
    {
      id: 101,
      code: "LMR-7721",
      customerName: "Nguyễn Thu Thủy",
      customerPhone: "0912 345 678",
      customerEmail: "thuthuy@gmail.com",
      serviceId: 1,
      serviceName: "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      staffId: 1,
      staffName: "Nguyễn Mai Phương",
      date: "2026-11-09", // Today
      time: "14:30 - 15:30",
      duration: 60,
      price: 650000,
      paymentMethod: "COD",
      paymentStatus: "unpaid",
      status: "pending", // Waiting for admin confirmation
      healthNotes: "Vùng vai gáy căng cứng sau chuyến bay dài. Áp lực massage: Trung bình khá.",
      createdAt: "2026-11-09 09:15"
    },
    {
      id: 102,
      code: "LMR-7720",
      customerName: "Trần Hoàng Yến",
      customerPhone: "0987 654 321",
      customerEmail: "hoangyen@gmail.com",
      serviceId: 2,
      serviceName: "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
      staffId: 2,
      staffName: "Trần Thu Hà",
      date: "2026-11-09", // Today
      time: "15:00 - 16:15",
      duration: 75,
      price: 790000,
      paymentMethod: "VietQR",
      paymentStatus: "paid",
      status: "confirmed", // Confirmed by admin
      healthNotes: "Da mặt hơi nhạy cảm vùng cánh mũi. Tránh dùng tinh dầu hương nồng.",
      createdAt: "2026-11-09 08:30"
    },
    {
      id: 103,
      code: "LMR-7719",
      customerName: "Lê Minh Quân",
      customerPhone: "0903 112 233",
      customerEmail: "minhquan@gmail.com",
      serviceId: 3,
      serviceName: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      staffId: 4,
      staffName: "Phạm Hoàng Nam",
      date: "2026-11-09", // Today
      time: "16:00 - 16:45",
      duration: 45,
      price: 450000,
      paymentMethod: "COD",
      paymentStatus: "unpaid",
      status: "in_progress", // Therapist currently executing
      healthNotes: "Đau mỏi cổ bên phải do dùng máy tính nhiều. Yêu cầu ấn mạnh huyệt Kiên Tỉnh.",
      createdAt: "2026-11-09 07:45"
    },
    {
      id: 104,
      code: "LMR-7718",
      customerName: "Vũ Bảo Ngọc",
      customerPhone: "0938 776 554",
      customerEmail: "baongoc@gmail.com",
      serviceId: 5,
      serviceName: "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
      staffId: 3,
      staffName: "Lê Mỹ Linh",
      date: "2026-11-09", // Today
      time: "10:00 - 11:00",
      duration: 60,
      price: 380000,
      paymentMethod: "VietQR",
      paymentStatus: "paid",
      status: "completed", // Done today
      healthNotes: "Thích nước gội ấm nóng vừa phải, hương bưởi tự nhiên.",
      createdAt: "2026-11-08 19:20"
    },
    {
      id: 105,
      code: "LMR-7717",
      customerName: "Đặng Khánh Linh",
      customerPhone: "0971 889 900",
      customerEmail: "khanhlinh@gmail.com",
      serviceId: 6,
      serviceName: "Liệu Trình Trẻ Hóa Da Ngọc Trai & Oxy Tinh Khiết",
      staffId: 2,
      staffName: "Trần Thu Hà",
      date: "2026-11-09", // Today
      time: "17:00 - 18:30",
      duration: 90,
      price: 1150000,
      paymentMethod: "VietQR",
      paymentStatus: "paid",
      status: "confirmed",
      healthNotes: "Chuẩn bị đi tiệc cuối tuần, muốn làn da sáng mịn căng bóng.",
      createdAt: "2026-11-08 14:10"
    },
    {
      id: 106,
      code: "LMR-7716",
      customerName: "Phạm Thúy Hằng",
      customerPhone: "0918 554 433",
      customerEmail: "thuyhang@gmail.com",
      serviceId: 1,
      serviceName: "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      staffId: 5,
      staffName: "Đỗ Lan Anh",
      date: "2026-11-09", // Today
      time: "18:00 - 19:00",
      duration: 60,
      price: 650000,
      paymentMethod: "COD",
      paymentStatus: "unpaid",
      status: "pending",
      healthNotes: "Lần đầu đi spa, da bình thường, muốn thư giãn nhẹ nhàng.",
      createdAt: "2026-11-09 11:40"
    },
    {
      id: 107,
      code: "LMR-7715",
      customerName: "Hoàng Đức Anh",
      customerPhone: "0909 667 889",
      customerEmail: "ducanh@gmail.com",
      serviceId: 3,
      serviceName: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      staffId: 4,
      staffName: "Phạm Hoàng Nam",
      date: "2026-11-09", // Today
      time: "11:30 - 12:15",
      duration: 45,
      price: 450000,
      paymentMethod: "COD",
      paymentStatus: "unpaid",
      status: "no_show", // Admin marked no_show after 30 mins grace period!
      healthNotes: "Khách không đến và điện thoại không liên lạc được sau 30 phút.",
      createdAt: "2026-11-08 16:30"
    },
    {
      id: 108,
      code: "LMR-7714",
      customerName: "Nguyễn Quỳnh Anh",
      customerPhone: "0945 123 789",
      customerEmail: "quynhanh@gmail.com",
      serviceId: 4,
      serviceName: "Liệu Trình Tẩy Tế Bào Chết & Tắm Dưỡng Thảo Mộc Toàn Thân",
      staffId: 3,
      staffName: "Lê Mỹ Linh",
      date: "2026-11-10", // Tomorrow
      time: "09:30 - 10:30",
      duration: 60,
      price: 590000,
      paymentMethod: "VietQR",
      paymentStatus: "paid",
      status: "confirmed",
      healthNotes: "Da hơi khô vào mùa lạnh. Thích dùng thêm sữa non nguyên chất.",
      createdAt: "2026-11-08 21:00"
    },
    {
      id: 109,
      code: "LMR-7713",
      customerName: "Lý Gia Hân",
      customerPhone: "0966 887 722",
      customerEmail: "giahan@gmail.com",
      serviceId: 2,
      serviceName: "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
      staffId: 1,
      staffName: "Nguyễn Mai Phương",
      date: "2026-11-10", // Tomorrow
      time: "14:00 - 15:15",
      duration: 75,
      price: 790000,
      paymentMethod: "COD",
      paymentStatus: "unpaid",
      status: "pending",
      healthNotes: "Muốn tư vấn thêm serum tế bào gốc sau khi chăm sóc mặt.",
      createdAt: "2026-11-09 10:05"
    },
    {
      id: 110,
      code: "LMR-7712",
      customerName: "Bùi Thị Phương Thảo",
      customerPhone: "0934 990 011",
      customerEmail: "phuongthao@gmail.com",
      serviceId: 5,
      serviceName: "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
      staffId: 3,
      staffName: "Lê Mỹ Linh",
      date: "2026-11-08", // Yesterday
      time: "15:00 - 16:00",
      duration: 60,
      price: 380000,
      paymentMethod: "VietQR",
      paymentStatus: "paid",
      status: "completed",
      healthNotes: "Hài lòng và đã đánh giá 5 sao.",
      createdAt: "2026-11-07 15:30"
    },
    {
      id: 111,
      code: "LMR-7711",
      customerName: "Trương Vĩnh Kỳ",
      customerPhone: "0902 445 667",
      customerEmail: "vinhky@gmail.com",
      serviceId: 1,
      serviceName: "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      staffId: 1,
      staffName: "Nguyễn Mai Phương",
      date: "2026-11-08",
      time: "17:30 - 18:30",
      duration: 60,
      price: 650000,
      paymentMethod: "COD",
      paymentStatus: "paid",
      status: "completed",
      healthNotes: "Khách quen hàng tuần của bạn Phương.",
      createdAt: "2026-11-07 11:20"
    },
    {
      id: 112,
      code: "LMR-7710",
      customerName: "Phan Ái Linh",
      customerPhone: "0919 223 344",
      customerEmail: "ailinh@gmail.com",
      serviceId: 6,
      serviceName: "Liệu Trình Trẻ Hóa Da Ngọc Trai & Oxy Tinh Khiết",
      staffId: 2,
      staffName: "Trần Thu Hà",
      date: "2026-11-08",
      time: "09:00 - 10:30",
      duration: 90,
      price: 1150000,
      paymentMethod: "COD",
      paymentStatus: "unpaid",
      status: "cancelled", // Cancelled by customer
      healthNotes: "Báo bận việc đột xuất trước 4 giờ.",
      createdAt: "2026-11-06 18:40"
    },
    {
      id: 113,
      code: "LMR-7709",
      customerName: "Cao Minh Nhật",
      customerPhone: "0982 334 556",
      customerEmail: "minhnhat@gmail.com",
      serviceId: 3,
      serviceName: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      staffId: 4,
      staffName: "Phạm Hoàng Nam",
      date: "2026-11-07",
      time: "14:00 - 14:45",
      duration: 45,
      price: 450000,
      paymentMethod: "VietQR",
      paymentStatus: "paid",
      status: "completed",
      healthNotes: "Cải thiện rõ rệt chứng đau nửa đầu.",
      createdAt: "2026-11-06 10:15"
    },
    {
      id: 114,
      code: "LMR-7708",
      customerName: "Nguyễn Thị Diệu Huyền",
      customerPhone: "0977 112 889",
      customerEmail: "dieuhuyen@gmail.com",
      serviceId: 1,
      serviceName: "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      staffId: 5,
      staffName: "Đỗ Lan Anh",
      date: "2026-11-06",
      time: "16:00 - 17:00",
      duration: 60,
      price: 650000,
      paymentMethod: "COD",
      paymentStatus: "paid",
      status: "completed",
      healthNotes: "Hài lòng với thái độ phục vụ của nhân viên.",
      createdAt: "2026-11-05 08:30"
    },
    {
      id: 115,
      code: "LMR-7707",
      customerName: "Đỗ Thanh Trúc",
      customerPhone: "0908 776 112",
      customerEmail: "thanhtruc@gmail.com",
      serviceId: 2,
      serviceName: "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
      staffId: 2,
      staffName: "Trần Thu Hà",
      date: "2026-11-05",
      time: "10:30 - 11:45",
      duration: 75,
      price: 790000,
      paymentMethod: "VietQR",
      paymentStatus: "paid",
      status: "completed",
      healthNotes: "Làn da sáng mịn tự nhiên.",
      createdAt: "2026-11-04 14:20"
    },
    {
      id: 116,
      code: "LMR-7706",
      customerName: "Vũ Hải Đăng",
      customerPhone: "0933 665 544",
      customerEmail: "haidang@gmail.com",
      serviceId: 3,
      serviceName: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      staffId: 4,
      staffName: "Phạm Hoàng Nam",
      date: "2026-11-05",
      time: "18:00 - 18:45",
      duration: 45,
      price: 450000,
      paymentMethod: "COD",
      paymentStatus: "unpaid",
      status: "cancelled",
      healthNotes: "Hủy ca vì bận công tác.",
      createdAt: "2026-11-04 09:10"
    }
  ];

  // Orders (12 records spanning 14 days with full e-commerce details)
  const orders = [
    {
      id: 201,
      code: "ORD-8825",
      customerName: "Trần Hoàng Yến",
      customerPhone: "0987 654 321",
      customerEmail: "hoangyen@gmail.com",
      shippingAddress: "Số 45 Lê Duẩn, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh",
      date: "2026-11-09", // Today
      createdAt: "2026-11-09 10:25",
      paymentMethod: "bank_transfer",
      paymentMethodName: "Chuyển khoản VietQR",
      paymentStatus: "unpaid", // WAITING FOR ADMIN BANK RECONCILIATION
      status: "pending",
      subtotal: 1340000,
      voucherCode: "WELCOME20",
      discountAmount: 150000,
      shippingFee: 30000,
      total: 1220000,
      notes: "Giao giờ hành chính, gọi trước 15 phút.",
      items: [
        {
          productId: 1,
          name: "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
          image: "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80",
          price: 450000,
          quantity: 1,
          subtotal: 450000
        },
        {
          productId: 2,
          name: "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          image: "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80",
          price: 890000,
          quantity: 1,
          subtotal: 890000
        }
      ]
    },
    {
      id: 202,
      code: "ORD-8824",
      customerName: "Nguyễn Thu Thủy",
      customerPhone: "0912 345 678",
      customerEmail: "thuthuy@gmail.com",
      shippingAddress: "128 Nguyễn Đình Chiểu, Phường Võ Thị Sáu, Quận 3, TP. Hồ Chí Minh",
      date: "2026-11-09", // Today
      createdAt: "2026-11-09 08:15",
      paymentMethod: "cod",
      paymentMethodName: "Thanh toán khi nhận hàng (COD)",
      paymentStatus: "unpaid",
      status: "pending", // Waiting for admin packaging
      subtotal: 680000,
      voucherCode: null,
      discountAmount: 0,
      shippingFee: 30000,
      total: 710000,
      notes: "Bọc hàng cẩn thận giúp mình nhé.",
      items: [
        {
          productId: 3,
          name: "Kem Dưỡng Ẩm Trắng Mịn Ngọc Trai & Tơ Tằm",
          image: "https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80",
          price: 680000,
          quantity: 1,
          subtotal: 680000
        }
      ]
    },
    {
      id: 203,
      code: "ORD-8823",
      customerName: "Lê Minh Quân",
      customerPhone: "0903 112 233",
      customerEmail: "minhquan@gmail.com",
      shippingAddress: "Toà nhà Bitexco, 2 Hải Triều, Bến Nghé, Quận 1, TP. Hồ Chí Minh",
      date: "2026-11-09", // Today
      createdAt: "2026-11-09 07:40",
      paymentMethod: "bank_transfer",
      paymentMethodName: "Chuyển khoản VietQR",
      paymentStatus: "paid", // Verified by Admin!
      status: "confirmed",
      subtotal: 610000,
      voucherCode: "LUMIERE50K",
      discountAmount: 50000,
      shippingFee: 0, // Freeship
      total: 560000,
      notes: "Để ở quầy lễ tân tầng 1 nếu mình bận họp.",
      items: [
        {
          productId: 4,
          name: "Dầu Massage Thư Giãn Toàn Thân Oải Hương & Hoàng Đàn",
          image: "https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80",
          price: 390000,
          quantity: 1,
          subtotal: 390000
        },
        {
          productId: 5,
          name: "Muối Khoáng Ngâm Chân Thảo Dược Cổ Truyền",
          image: "https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&auto=format&fit=crop&q=80",
          price: 220000,
          quantity: 1,
          subtotal: 220000
        }
      ]
    },
    {
      id: 204,
      code: "ORD-8822",
      customerName: "Vũ Bảo Ngọc",
      customerPhone: "0938 776 554",
      customerEmail: "baongoc@gmail.com",
      shippingAddress: "72/4 Pasteur, Bến Nghé, Quận 1, TP. Hồ Chí Minh",
      date: "2026-11-08",
      createdAt: "2026-11-08 16:30",
      paymentMethod: "cod",
      paymentMethodName: "Thanh toán khi nhận hàng (COD)",
      paymentStatus: "unpaid",
      status: "processing", // Warehouse is packaging
      subtotal: 1040000,
      voucherCode: "WELCOME20",
      discountAmount: 150000,
      shippingFee: 30000,
      total: 920000,
      notes: "Giao chiều từ 14h - 17h.",
      items: [
        {
          productId: 2,
          name: "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          image: "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80",
          price: 890000,
          quantity: 1,
          subtotal: 890000
        },
        {
          productId: 7,
          name: "Nến Thơm Trị Liệu Sáp Đậu Nành Hương Rừng Thông & Xô Thơm",
          image: "https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop&q=80",
          price: 320000,
          quantity: 1,
          subtotal: 320000
        }
      ]
    },
    {
      id: 205,
      code: "ORD-8821",
      customerName: "Đặng Khánh Linh",
      customerPhone: "0971 889 900",
      customerEmail: "khanhlinh@gmail.com",
      shippingAddress: "15 Thảo Điền, Phường Thảo Điền, TP. Thủ Đức, TP. Hồ Chí Minh",
      date: "2026-11-08",
      createdAt: "2026-11-08 11:20",
      paymentMethod: "bank_transfer",
      paymentMethodName: "Chuyển khoản VietQR",
      paymentStatus: "paid",
      status: "shipping", // Out for delivery
      subtotal: 1780000,
      voucherCode: "VIPSPA100",
      discountAmount: 100000,
      shippingFee: 0,
      total: 1680000,
      notes: "Gọi bảo vệ nhận giúp nếu đi vắng.",
      items: [
        {
          productId: 2,
          name: "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          image: "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80",
          price: 890000,
          quantity: 2,
          subtotal: 1780000
        }
      ]
    },
    {
      id: 206,
      code: "ORD-8820",
      customerName: "Phạm Thúy Hằng",
      customerPhone: "0918 554 433",
      customerEmail: "thuyhang@gmail.com",
      shippingAddress: "88 Nam Kỳ Khởi Nghĩa, Phường 7, Quận 3, TP. Hồ Chí Minh",
      date: "2026-11-07",
      createdAt: "2026-11-07 14:15",
      paymentMethod: "cod",
      paymentMethodName: "Thanh toán khi nhận hàng (COD)",
      paymentStatus: "paid",
      status: "delivered", // Delivered & paid!
      subtotal: 710000,
      voucherCode: "LUMIERE50K",
      discountAmount: 50000,
      shippingFee: 30000,
      total: 690000,
      notes: "Giao thành công, khách rất khen sản phẩm.",
      items: [
        {
          productId: 1,
          name: "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
          image: "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80",
          price: 450000,
          quantity: 1,
          subtotal: 450000
        },
        {
          productId: 9,
          name: "Tẩy Tế Bào Chết Cơ Thể Hạt Cà Phê & Dừa Bến Tre",
          image: "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80",
          price: 250000,
          quantity: 1,
          subtotal: 250000
        }
      ]
    },
    {
      id: 207,
      code: "ORD-8819",
      customerName: "Hoàng Đức Anh",
      customerPhone: "0909 667 889",
      customerEmail: "ducanh@gmail.com",
      shippingAddress: "230 Nguyễn Thị Minh Khai, Phường 6, Quận 3, TP. Hồ Chí Minh",
      date: "2026-11-07",
      createdAt: "2026-11-07 09:30",
      paymentMethod: "bank_transfer",
      paymentMethodName: "Chuyển khoản VietQR",
      paymentStatus: "paid",
      status: "delivered",
      subtotal: 1040000,
      voucherCode: null,
      discountAmount: 0,
      shippingFee: 30000,
      total: 1070000,
      notes: "Đơn mua tặng sinh nhật đối tác.",
      items: [
        {
          productId: 3,
          name: "Kem Dưỡng Ẩm Trắng Mịn Ngọc Trai & Tơ Tằm",
          image: "https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80",
          price: 680000,
          quantity: 1,
          subtotal: 680000
        },
        {
          productId: 6,
          name: "Mặt Nạ Đất Sét Khoáng Thải Độc & Se Khít Lỗ Chân Lông",
          image: "https://images.unsplash.com/photo-1567928805162-f673f8a4cb5e?w=800&auto=format&fit=crop&q=80",
          price: 360000,
          quantity: 1,
          subtotal: 360000
        }
      ]
    },
    {
      id: 208,
      code: "ORD-8818",
      customerName: "Nguyễn Quỳnh Anh",
      customerPhone: "0945 123 789",
      customerEmail: "quynhanh@gmail.com",
      shippingAddress: "51 Trần Quang Diệu, Phường 13, Quận 3, TP. Hồ Chí Minh",
      date: "2026-11-06",
      createdAt: "2026-11-06 17:00",
      paymentMethod: "cod",
      paymentMethodName: "Thanh toán khi nhận hàng (COD)",
      paymentStatus: "unpaid",
      status: "cancelled", // Cancelled
      subtotal: 600000,
      voucherCode: null,
      discountAmount: 0,
      shippingFee: 30000,
      total: 630000,
      notes: "Khách gọi hủy do đặt nhầm sản phẩm.",
      items: [
        {
          productId: 10,
          name: "Tinh Dầu Vỏ Bưởi Hồng Kích Thích Mọc Tóc & Thư Giãn",
          image: "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=800&auto=format&fit=crop&q=80",
          price: 310000,
          quantity: 2,
          subtotal: 620000
        }
      ]
    },
    {
      id: 209,
      code: "ORD-8817",
      customerName: "Lý Gia Hân",
      customerPhone: "0966 887 722",
      customerEmail: "giahan@gmail.com",
      shippingAddress: "144 Hai Bà Trưng, Phường Đa Kao, Quận 1, TP. Hồ Chí Minh",
      date: "2026-11-05",
      createdAt: "2026-11-05 13:45",
      paymentMethod: "bank_transfer",
      paymentMethodName: "Chuyển khoản VietQR",
      paymentStatus: "paid",
      status: "delivered",
      subtotal: 890000,
      voucherCode: "WELCOME20",
      discountAmount: 150000,
      shippingFee: 30000,
      total: 770000,
      notes: "Sản phẩm đóng gói rất sang trọng.",
      items: [
        {
          productId: 2,
          name: "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          image: "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80",
          price: 890000,
          quantity: 1,
          subtotal: 890000
        }
      ]
    },
    {
      id: 210,
      code: "ORD-8816",
      customerName: "Bùi Thị Phương Thảo",
      customerPhone: "0934 990 011",
      customerEmail: "phuongthao@gmail.com",
      shippingAddress: "68 Nguyễn Cơ Thạch, Phường An Lợi Đông, TP. Thủ Đức, TP. Hồ Chí Minh",
      date: "2026-11-04",
      createdAt: "2026-11-04 10:10",
      paymentMethod: "cod",
      paymentMethodName: "Thanh toán khi nhận hàng (COD)",
      paymentStatus: "paid",
      status: "delivered",
      subtotal: 570000,
      voucherCode: null,
      discountAmount: 0,
      shippingFee: 30000,
      total: 600000,
      notes: "Khách nhận hàng đúng hẹn.",
      items: [
        {
          productId: 7,
          name: "Nến Thơm Trị Liệu Sáp Đậu Nành Hương Rừng Thông & Xô Thơm",
          image: "https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop&q=80",
          price: 320000,
          quantity: 1,
          subtotal: 320000
        },
        {
          productId: 9,
          name: "Tẩy Tế Bào Chết Cơ Thể Hạt Cà Phê & Dừa Bến Tre",
          image: "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80",
          price: 250000,
          quantity: 1,
          subtotal: 250000
        }
      ]
    },
    {
      id: 211,
      code: "ORD-8815",
      customerName: "Cao Minh Nhật",
      customerPhone: "0982 334 556",
      customerEmail: "minhnhat@gmail.com",
      shippingAddress: "Villa 12 Chateau, Phú Mỹ Hưng, Quận 7, TP. Hồ Chí Minh",
      date: "2026-11-03",
      createdAt: "2026-11-03 15:20",
      paymentMethod: "bank_transfer",
      paymentMethodName: "Chuyển khoản VietQR",
      paymentStatus: "paid",
      status: "delivered",
      subtotal: 1370000,
      voucherCode: "VIPSPA100",
      discountAmount: 100000,
      shippingFee: 0,
      total: 1270000,
      notes: "Tặng kèm mẫu thử nước hoa hồng.",
      items: [
        {
          productId: 2,
          name: "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          image: "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80",
          price: 890000,
          quantity: 1,
          subtotal: 890000
        },
        {
          productId: 1,
          name: "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
          image: "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80",
          price: 450000,
          quantity: 1,
          subtotal: 450000
        }
      ]
    },
    {
      id: 212,
      code: "ORD-8814",
      customerName: "Phan Ái Linh",
      customerPhone: "0919 223 344",
      customerEmail: "ailinh@gmail.com",
      shippingAddress: "99 Lý Tự Trọng, Bến Thành, Quận 1, TP. Hồ Chí Minh",
      date: "2026-11-02",
      createdAt: "2026-11-02 11:00",
      paymentMethod: "cod",
      paymentMethodName: "Thanh toán khi nhận hàng (COD)",
      paymentStatus: "paid",
      status: "delivered",
      subtotal: 610000,
      voucherCode: "LUMIERE50K",
      discountAmount: 50000,
      shippingFee: 30000,
      total: 590000,
      notes: "Khách rất hài lòng với chất lượng đóng gói.",
      items: [
        {
          productId: 4,
          name: "Dầu Massage Thư Giãn Toàn Thân Oải Hương & Hoàng Đàn",
          image: "https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80",
          price: 390000,
          quantity: 1,
          subtotal: 390000
        },
        {
          productId: 5,
          name: "Muối Khoáng Ngâm Chân Thảo Dược Cổ Truyền",
          image: "https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&auto=format&fit=crop&q=80",
          price: 220000,
          quantity: 1,
          subtotal: 220000
        }
      ]
    }
  ];

  // Vouchers (4 items)
  const vouchers = [
    {
      id: 1,
      code: "WELCOME20",
      name: "Ưu Đãi Chào Mừng Thành Viên Mới 20%",
      type: "percentage", // percentage or fixed
      discountValue: 20,
      maxDiscountAmount: 150000,
      minOrderAmount: 500000,
      startDate: "2026-11-01",
      endDate: "2026-12-31",
      usageLimit: 100,
      usageCount: 45,
      status: "active",
      description: "Giảm 20% tối đa 150.000 đ cho khách hàng lần đầu trải nghiệm mua sắm hoặc đặt lịch."
    },
    {
      id: 2,
      code: "LUMIERE50K",
      name: "Tri Ân Khách Hàng Thân Thiết 50K",
      type: "fixed",
      discountValue: 50000,
      maxDiscountAmount: 50000,
      minOrderAmount: 300000,
      startDate: "2026-11-01",
      endDate: "2026-11-30",
      usageLimit: 200,
      usageCount: 82,
      status: "active",
      description: "Tặng ngay 50.000 đ cho đơn hàng mỹ phẩm hoặc liệu trình spa bất kỳ từ 300.000 đ."
    },
    {
      id: 3,
      code: "VIPSPA100",
      name: "Đặc Quyền Thành Viên VIP 100K",
      type: "fixed",
      discountValue: 100000,
      maxDiscountAmount: 100000,
      minOrderAmount: 1000000,
      startDate: "2026-10-15",
      endDate: "2026-12-31",
      usageLimit: 50,
      usageCount: 28,
      status: "active",
      description: "Giảm 100.000 đ cho giỏ hàng cao cấp hoặc gói trị liệu từ 1.000.000 đ trở lên."
    },
    {
      id: 4,
      code: "AUTUMN15",
      name: "Thu Quyến Rũ - Khuyến Mãi Tháng 10",
      type: "percentage",
      discountValue: 15,
      maxDiscountAmount: 200000,
      minOrderAmount: 700000,
      startDate: "2026-10-01",
      endDate: "2026-10-31",
      usageLimit: 60,
      usageCount: 60,
      status: "expired", // Expired
      description: "Chương trình ưu đãi mùa thu đã hoàn tất đủ số lượt áp dụng."
    }
  ];

  // Reviews (6 items)
  const reviews = [
    {
      id: 1,
      targetType: "service",
      targetName: "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      customerName: "Trần Hoàng Yến",
      customerAvatar: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&auto=format&fit=crop&q=80",
      rating: 5,
      content: "Không gian spa yên tĩnh tuyệt vời, mùi tinh dầu sả chanh rất dễ chịu. Bạn Mai Phương làm đá nóng rất đều tay, cơ vai của mình đỡ nhức hẳn sau 1 buổi.",
      date: "2026-11-08",
      status: "approved"
    },
    {
      id: 2,
      targetType: "product",
      targetName: "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
      customerName: "Nguyễn Thu Thủy",
      customerAvatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80",
      rating: 5,
      content: "Serum thấm rất nhanh không hề bết rít. Dùng được 1 tuần thấy da ẩm mọng và căng bóng hơn. Đóng gói hộp rất sang xịn mịn!",
      date: "2026-11-07",
      status: "approved"
    },
    {
      id: 3,
      targetType: "service",
      targetName: "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
      customerName: "Vũ Bảo Ngọc",
      customerAvatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80",
      rating: 5,
      content: "Nước gội bồ kết nấu thơm lừng vị mộc mạc ngày xưa, bạn Mỹ Linh bấm huyệt cực kỳ êm làm mình ngủ quên lúc nào không hay.",
      date: "2026-11-06",
      status: "approved"
    },
    {
      id: 4,
      targetType: "product",
      targetName: "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
      customerName: "Đặng Khánh Linh",
      customerAvatar: "https://images.unsplash.com/photo-1517841905240-472988babdf9?w=100&auto=format&fit=crop&q=80",
      rating: 4,
      content: "Chấm mụn qua đêm xẹp khá tốt, mùi tràm trà tự nhiên chứ không bị hắc nồng như các loại tinh dầu trôi nổi. Giá hơi cao xíu nhưng đáng tiền.",
      date: "2026-11-05",
      status: "approved"
    },
    {
      id: 5,
      targetType: "service",
      targetName: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      customerName: "Lê Minh Quân",
      customerAvatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&auto=format&fit=crop&q=80",
      rating: 5,
      content: "Bạn Hoàng Nam kỹ thuật rất chắc, lực ấn sâu đúng điểm xoắn cơ. Dân IT ngồi máy tính nhiều rất nên trải nghiệm gói này định kỳ.",
      date: "2026-11-04",
      status: "approved"
    },
    {
      id: 6,
      targetType: "product",
      targetName: "Muối Khoáng Ngâm Chân Thảo Dược Cổ Truyền",
      customerName: "Khách ẩn danh",
      customerAvatar: "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80",
      rating: 2,
      content: "Giao hàng hơi trễ 1 ngày so với hẹn ban đầu. Bình luận có chứa từ ngữ khiếm nhã cần rà soát lại trước khi hiển thị công khai.",
      date: "2026-11-02",
      status: "hidden" // Hidden by admin moderation
    }
  ];

  // Chatbot Conversations (4 sessions with simulated dialogues)
  const chatbotSessions = [
    {
      id: "CONV-901",
      customerName: "Trần Hoàng Yến (Customer)",
      topic: "Tư vấn liệu trình massage giảm mỏi vai gáy",
      startTime: "2026-11-09 09:20",
      messageCount: 4,
      status: "completed",
      intent: "booking_lead",
      recommendedServiceId: 3,
      messages: [
        { sender: "user", text: "Chào em, chị làm văn phòng ngồi nhiều bị mỏi bả vai và gáy, có gói nào phù hợp không?", time: "09:20" },
        { sender: "bot", text: "Dạ em chào chị Hoàng Yến! Bên em có gói **Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy** (Thời lượng 45 phút - Giá 450.000 đ) chuyên trị liệu giải tỏa căng cơ thắt lưng và vai gáy bằng nhiệt túi thảo dược kết hợp bấm huyệt Đông y rất thích hợp cho mình ạ.", time: "09:21", attachedCard: { title: "Massage Trị Liệu Cổ Vai Gáy", price: "450.000 đ", duration: "45 phút", link: "../customer/booking.html?service_id=3" } },
        { sender: "user", text: "Liệu trình này có KTV nào làm cứng tay không em?", time: "09:22" },
        { sender: "bot", text: "Dạ bên em có chuyên viên Phạm Hoàng Nam và Nguyễn Mai Phương với hơn 7 năm kinh nghiệm trị liệu cơ sâu, kỹ thuật lực ấn chuẩn xác được rất nhiều khách hàng văn phòng tin chọn ạ. Chị có thể bấm vào thẻ bên trên để chọn chuyên viên yêu thích và đặt lịch ngay nhé!", time: "09:23" }
      ]
    },
    {
      id: "CONV-902",
      customerName: "Khách vãng lai (Guest-8812)",
      topic: "Hỏi giá và công dụng Serum Tế Bào Gốc Hoa Sen",
      startTime: "2026-11-09 11:05",
      messageCount: 3,
      status: "completed",
      intent: "product_inquiry",
      recommendedServiceId: null,
      messages: [
        { sender: "user", text: "Serum hoa sen tuyết giá bao nhiêu vậy shop, da dầu mụn có dùng được không?", time: "11:05" },
        { sender: "bot", text: "Dạ chào bạn! Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen bên em có giá ưu đãi là **890.000 đ** (Giá gốc 1.050.000 đ). Serum chứa Niacinamide 5% và dịch chiết sen tuyết kết cấu mỏng nhẹ, cấp nước tầng sâu và kiềm dầu rất tốt cho da dầu mụn mà không gây bít tắc chân lông ạ.", time: "11:06" },
        { sender: "user", text: "Cảm ơn bạn, để mình xem thêm giỏ hàng.", time: "11:07" }
      ]
    },
    {
      id: "CONV-903",
      customerName: "Lê Minh Quân (Customer)",
      topic: "Hỏi chính sách hủy lịch và dời giờ hẹn",
      startTime: "2026-11-08 14:15",
      messageCount: 2,
      status: "completed",
      intent: "support",
      recommendedServiceId: null,
      messages: [
        { sender: "user", text: "Nếu chiều mai mình bận việc đột xuất thì có thể dời giờ lịch hẹn trước bao lâu?", time: "14:15" },
        { sender: "bot", text: "Dạ chào anh Quân! Theo quy chế của TranLoc SPA, quý khách có thể chủ động hủy hoặc liên hệ hotline 0778591167 để dời giờ hẹn trước tối thiểu **02 giờ** so với giờ hẹn đã đặt mà không phát sinh bất kỳ khoản phí nào ạ. Chịu khó thông báo sớm để Spa kịp sắp xếp phục vụ chu đáo nhất cho anh nhé!", time: "14:16" }
      ]
    },
    {
      id: "CONV-904",
      customerName: "Khách vãng lai (Guest-4439)",
      topic: "Hỏi tư vấn điều trị sẹo rỗ lâu năm (Medical Disclaimer Test)",
      startTime: "2026-11-07 19:30",
      messageCount: 2,
      status: "completed",
      intent: "medical_disclaimer",
      recommendedServiceId: null,
      messages: [
        { sender: "user", text: "Spa có cam kết chữa khỏi 100% sẹo rỗ và sẹo lồi lâu năm trên mặt không?", time: "19:30" },
        { sender: "bot", text: "Dạ chào bạn! TranLoc SPA là cơ sở thư giãn và chăm sóc sắc đẹp hữu cơ, trợ lý ảo và kỹ thuật viên **không đưa ra kết luận chẩn đoán y tế hoặc cam kết điều trị y khoa**. Đối với các tình trạng sẹo rỗ hoặc sẹo lồi xơ cứng lâu năm, TranLoc SPA khuyến nghị bạn nên thăm khám tại các bệnh viện hoặc phòng khám chuyên khoa da liễu để được bác sĩ chỉ định phác đồ can thiệp chuyên sâu an toàn nhất ạ.", time: "19:31" }
      ]
    }
  ];

  // Employee Schedules (Weekly shift assignment for all 5 therapists)
  // Shifts: Ca Sáng (08:30 - 14:30), Ca Chiều (14:30 - 20:30), Cả Ngày (08:30 - 17:30 / 11:30 - 20:30), Nghỉ Phép (Day Off)
  const schedules = [
    {
      staffId: 1,
      staffName: "Nguyễn Mai Phương",
      weekDays: [
        { day: "Thứ 2", date: "2026-11-09", shift: "Ca Sáng (08:30 - 14:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 3", date: "2026-11-10", shift: "Cả Ngày (08:30 - 17:30)", appointmentsCount: 3, isOff: false },
        { day: "Thứ 4", date: "2026-11-11", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 5", date: "2026-11-12", shift: "Cả Ngày (11:30 - 20:30)", appointmentsCount: 4, isOff: false },
        { day: "Thứ 6", date: "2026-11-13", shift: "Nghỉ Phép Tuần (Day Off)", appointmentsCount: 0, isOff: true },
        { day: "Thứ 7", date: "2026-11-14", shift: "Cả Ngày (08:30 - 20:30)", appointmentsCount: 5, isOff: false },
        { day: "Chủ Nhật", date: "2026-11-15", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 3, isOff: false }
      ]
    },
    {
      staffId: 2,
      staffName: "Trần Thu Hà",
      weekDays: [
        { day: "Thứ 2", date: "2026-11-09", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 3", date: "2026-11-10", shift: "Ca Sáng (08:30 - 14:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 4", date: "2026-11-11", shift: "Nghỉ Phép Tuần (Day Off)", appointmentsCount: 0, isOff: true },
        { day: "Thứ 5", date: "2026-11-12", shift: "Cả Ngày (08:30 - 17:30)", appointmentsCount: 3, isOff: false },
        { day: "Thứ 6", date: "2026-11-13", shift: "Cả Ngày (11:30 - 20:30)", appointmentsCount: 3, isOff: false },
        { day: "Thứ 7", date: "2026-11-14", shift: "Cả Ngày (08:30 - 20:30)", appointmentsCount: 4, isOff: false },
        { day: "Chủ Nhật", date: "2026-11-15", shift: "Ca Sáng (08:30 - 14:30)", appointmentsCount: 2, isOff: false }
      ]
    },
    {
      staffId: 3,
      staffName: "Lê Mỹ Linh",
      weekDays: [
        { day: "Thứ 2", date: "2026-11-09", shift: "Ca Sáng (08:30 - 14:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 3", date: "2026-11-10", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 4", date: "2026-11-11", shift: "Cả Ngày (08:30 - 17:30)", appointmentsCount: 3, isOff: false },
        { day: "Thứ 5", date: "2026-11-12", shift: "Nghỉ Phép Tuần (Day Off)", appointmentsCount: 0, isOff: true },
        { day: "Thứ 6", date: "2026-11-13", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 3, isOff: false },
        { day: "Thứ 7", date: "2026-11-14", shift: "Cả Ngày (08:30 - 20:30)", appointmentsCount: 4, isOff: false },
        { day: "Chủ Nhật", date: "2026-11-15", shift: "Cả Ngày (08:30 - 17:30)", appointmentsCount: 3, isOff: false }
      ]
    },
    {
      staffId: 4,
      staffName: "Phạm Hoàng Nam",
      weekDays: [
        { day: "Thứ 2", date: "2026-11-09", shift: "Cả Ngày (11:30 - 20:30)", appointmentsCount: 3, isOff: false },
        { day: "Thứ 3", date: "2026-11-10", shift: "Nghỉ Phép Tuần (Day Off)", appointmentsCount: 0, isOff: true },
        { day: "Thứ 4", date: "2026-11-11", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 5", date: "2026-11-12", shift: "Ca Sáng (08:30 - 14:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 6", date: "2026-11-13", shift: "Cả Ngày (08:30 - 17:30)", appointmentsCount: 3, isOff: false },
        { day: "Thứ 7", date: "2026-11-14", shift: "Cả Ngày (08:30 - 20:30)", appointmentsCount: 4, isOff: false },
        { day: "Chủ Nhật", date: "2026-11-15", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 2, isOff: false }
      ]
    },
    {
      staffId: 5,
      staffName: "Đỗ Lan Anh",
      weekDays: [
        { day: "Thứ 2", date: "2026-11-09", shift: "Cả Ngày (08:30 - 17:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 3", date: "2026-11-10", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 4", date: "2026-11-11", shift: "Ca Sáng (08:30 - 14:30)", appointmentsCount: 2, isOff: false },
        { day: "Thứ 5", date: "2026-11-12", shift: "Ca Chiều (14:30 - 20:30)", appointmentsCount: 3, isOff: false },
        { day: "Thứ 6", date: "2026-11-13", shift: "Nghỉ Phép Tuần (Day Off)", appointmentsCount: 0, isOff: true },
        { day: "Thứ 7", date: "2026-11-14", shift: "Cả Ngày (08:30 - 20:30)", appointmentsCount: 4, isOff: false },
        { day: "Chủ Nhật", date: "2026-11-15", shift: "Cả Ngày (08:30 - 17:30)", appointmentsCount: 3, isOff: false }
      ]
    }
  ];

  // Activity Logs (8 items - Audit trail)
  const activityLogs = [
    {
      id: 1,
      timestamp: "2026-11-09 11:30:15",
      userName: "Trần Gia Bảo",
      userRole: "admin",
      action: "MARK_NO_SHOW",
      entity: "Lịch hẹn #LMR-7715",
      ipAddress: "192.168.1.10",
      description: "Đánh dấu No-Show đối với khách hàng Hoàng Đức Anh sau 30 phút vắng mặt."
    },
    {
      id: 2,
      timestamp: "2026-11-09 09:45:00",
      userName: "Trần Gia Bảo",
      userRole: "admin",
      action: "CONFIRM_PAYMENT",
      entity: "Đơn hàng #ORD-8823",
      ipAddress: "192.168.1.10",
      description: "Đối soát giao dịch VietQR 560.000 đ thành công, chuyển payment_status sang 'paid'."
    },
    {
      id: 3,
      timestamp: "2026-11-09 08:35:10",
      userName: "Trần Gia Bảo",
      userRole: "admin",
      action: "APPROVE_APPOINTMENT",
      entity: "Lịch hẹn #LMR-7720",
      ipAddress: "192.168.1.10",
      description: "Phê duyệt lịch hẹn chăm sóc da của khách Trần Hoàng Yến với KTV Thu Hà."
    },
    {
      id: 4,
      timestamp: "2026-11-08 17:20:44",
      userName: "Trần Gia Bảo",
      userRole: "admin",
      action: "UPDATE_STOCK",
      entity: "Sản phẩm #PRD-008",
      ipAddress: "192.168.1.10",
      description: "Cập nhật số lượng tồn kho Nước Cân Bằng Hoa Hồng Cổ Huế còn 3 chai (Cảnh báo hết hàng)."
    },
    {
      id: 5,
      timestamp: "2026-11-08 14:10:22",
      userName: "Trần Gia Bảo",
      userRole: "admin",
      action: "REASSIGN_THERAPIST",
      entity: "Lịch hẹn #LMR-7717",
      ipAddress: "192.168.1.10",
      description: "Điều phối lại KTV phụ trách từ Mai Phương sang Trần Thu Hà do trùng ca trực."
    },
    {
      id: 6,
      timestamp: "2026-11-07 16:50:18",
      userName: "Trần Gia Bảo",
      userRole: "admin",
      action: "MODERATE_REVIEW",
      entity: "Đánh giá #6",
      ipAddress: "192.168.1.10",
      description: "Chuyển trạng thái bình luận khiếm nhã của Khách ẩn danh sang 'hidden'."
    },
    {
      id: 7,
      timestamp: "2026-11-06 10:15:00",
      userName: "Trần Gia Bảo",
      userRole: "admin",
      action: "CREATE_VOUCHER",
      entity: "Voucher WELCOME20",
      ipAddress: "192.168.1.10",
      description: "Khởi tạo mã giảm giá 20% chào mừng thành viên mới áp dụng đến hết 31/12/2026."
    },
    {
      id: 8,
      timestamp: "2026-11-05 08:30:11",
      userName: "Trần Gia Bảo",
      userRole: "admin",
      action: "UPDATE_SCHEDULE",
      entity: "Phân ca KTV Tuần 45",
      ipAddress: "192.168.1.10",
      description: "Chốt lịch phân ca tuần và duyệt lịch nghỉ phép cho KTV Hoàng Nam và Mỹ Linh."
    }
  ];

  // Admin Topbar Notifications (5 items)
  const notifications = [
    {
      id: 1,
      title: "Lịch hẹn mới cần duyệt",
      message: "Khách hàng Nguyễn Thu Thủy vừa đặt lịch Massage Đá Nóng lúc 14:30 hôm nay (#LMR-7721).",
      timeAgo: "25 phút trước",
      type: "appointment",
      unread: true,
      link: "appointments.html"
    },
    {
      id: 2,
      title: "Đơn hàng chuyển khoản mới",
      message: "Đơn #ORD-8825 (1.220.000 đ) đang chờ đối soát sao kê tài khoản ngân hàng.",
      timeAgo: "1 giờ trước",
      type: "order",
      unread: true,
      link: "orders.html"
    },
    {
      id: 3,
      title: "Cảnh báo tồn kho sắp hết",
      message: "Tinh Dầu Vỏ Bưởi Hồng chỉ còn 2 chai trong kho, cần nhập thêm.",
      timeAgo: "2 giờ trước",
      type: "stock",
      unread: true,
      link: "products.html"
    },
    {
      id: 4,
      title: "Đánh giá 5 sao mới",
      message: "Khách hàng Trần Hoàng Yến vừa để lại đánh giá 5 sao cho KTV Mai Phương.",
      timeAgo: "Hôm qua",
      type: "review",
      unread: false,
      link: "reviews.html"
    },
    {
      id: 5,
      title: "Hoàn tất ca trị liệu",
      message: "KTV Hoàng Nam vừa hoàn thành ca bấm huyệt cổ vai gáy cho anh Quân (#LMR-7709).",
      timeAgo: "Hôm qua",
      type: "appointment",
      unread: false,
      link: "appointments.html"
    }
  ];

  // 14-day Revenue Series for Charts (Product vs Service revenue)
  const revenue14Days = [
    { date: "27/10", serviceRevenue: 2850000, productRevenue: 1540000, total: 4390000 },
    { date: "28/10", serviceRevenue: 3450000, productRevenue: 1820000, total: 5270000 },
    { date: "29/10", serviceRevenue: 2150000, productRevenue: 1250000, total: 3400000 },
    { date: "30/10", serviceRevenue: 4100000, productRevenue: 2100000, total: 6200000 },
    { date: "31/10", serviceRevenue: 4800000, productRevenue: 2650000, total: 7450000 },
    { date: "01/11", serviceRevenue: 5900000, productRevenue: 3100000, total: 9000000 },
    { date: "02/11", serviceRevenue: 5200000, productRevenue: 2750000, total: 7950000 },
    { date: "03/11", serviceRevenue: 3600000, productRevenue: 1890000, total: 5490000 },
    { date: "04/11", serviceRevenue: 3200000, productRevenue: 1450000, total: 4650000 },
    { date: "05/11", serviceRevenue: 3890000, productRevenue: 2150000, total: 6040000 },
    { date: "06/11", serviceRevenue: 4650000, productRevenue: 2480000, total: 7130000 },
    { date: "07/11", serviceRevenue: 5400000, productRevenue: 3120000, total: 8520000 },
    { date: "08/11", serviceRevenue: 6100000, productRevenue: 3560000, total: 9660000 },
    { date: "09/11", serviceRevenue: 4070000, productRevenue: 2490000, total: 6560000 } // Today
  ];

  // Helper Calculations
  function getKPIs() {
    // Today
    const today = "2026-11-09";
    const todayAppointments = appointments.filter(a => a.date === today && a.status !== 'cancelled');
    const todayServiceRevenue = todayAppointments.reduce((acc, cur) => acc + cur.price, 0);

    const todayOrders = orders.filter(o => o.date === today && o.status !== 'cancelled');
    const todayProductRevenue = todayOrders.reduce((acc, cur) => acc + cur.total, 0);

    const pendingAppointments = appointments.filter(a => a.status === 'pending').length;
    const pendingOrders = orders.filter(o => o.status === 'pending').length;
    const lowStockProducts = products.filter(p => p.stockQuantity <= 5).length;

    // Week total (simulated 7 days)
    const weekServiceRevenue = 30810000;
    const weekProductRevenue = 17100000;
    const weekTotalRevenue = weekServiceRevenue + weekProductRevenue;

    // Month total (simulated November MTD)
    const monthServiceRevenue = 52310000;
    const monthProductRevenue = 28600000;
    const monthTotalRevenue = monthServiceRevenue + monthProductRevenue;

    return {
      today: {
        total: todayServiceRevenue + todayProductRevenue,
        service: todayServiceRevenue,
        product: todayProductRevenue
      },
      week: {
        total: weekTotalRevenue,
        service: weekServiceRevenue,
        product: weekProductRevenue
      },
      month: {
        total: monthTotalRevenue,
        service: monthServiceRevenue,
        product: monthProductRevenue
      },
      pendingAppointments,
      pendingOrders,
      lowStockProducts
    };
  }

  // Format currency VNĐ
  function formatVND(amount) {
    if (typeof amount !== 'number') return '0 đ';
    return new Intl.NumberFormat('vi-VN').format(amount) + ' đ';
  }

  return {
    products,
    productCategories,
    services,
    serviceCategories,
    staff,
    appointments,
    orders,
    vouchers,
    reviews,
    chatbotSessions,
    schedules,
    activityLogs,
    notifications,
    revenue14Days,
    getKPIs,
    formatVND
  };
})();
