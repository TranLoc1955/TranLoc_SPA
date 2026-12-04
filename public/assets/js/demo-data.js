/**
 * ==========================================================================
 * LUMIÈRE SPA — UNIFIED MASTER DEMO DATA ENGINE (PHASE 04F)
 * Single Source of Truth for Customer, Staff & Admin Portals
 * All data strictly labeled as DEMO / ILLUSTRATIVE
 * ==========================================================================
 */

window.LumiereData = window.LumiereData || {};

Object.assign(window.LumiereData, {
  "products": [
    {
      "id": 1,
      "code": "PRD-001",
      "name": "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
      "slug": "tinh-dau-thao-moc-tram-tra",
      "category": "essential-oils",
      "categoryId": "essential-oils",
      "categoryName": "Tinh Dầu Hữu Cơ",
      "price": 450000,
      "originalPrice": 520000,
      "stockQuantity": 14,
      "image": "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80",
        "https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=800&auto=format&fit=crop&q=80",
        "https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Chiết xuất 100% từ tràm trà hữu cơ vùng cao nguyên, giúp kháng viêm, làm dịu nốt mụn sưng đỏ.",
      "ingredients": "Melaleuca Alternifolia (Tea Tree) Leaf Oil, Simmondsia Chinensis (Jojoba) Seed Oil, Lavandula Angustifolia Oil, Tocopherol (Vitamin E).",
      "usage": "Nhỏ 2-3 giọt vào lòng bàn tay, xoa ấm và áp nhẹ lên da mặt sau bước cân bằng toner. Sử dụng mỗi tối trước khi đi ngủ.",
      "rating": 5,
      "reviewCount": 38,
      "salesCount": 48,
      "featured": true,
      "status": "active"
    },
    {
      "id": 2,
      "code": "PRD-002",
      "name": "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
      "slug": "serum-tai-tao-te-bao-goc-hoa-sen",
      "category": "skincare",
      "categoryId": "skincare",
      "categoryName": "Chăm Sóc Da Mặt",
      "price": 890000,
      "originalPrice": 1050000,
      "stockQuantity": 8,
      "image": "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80",
        "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Công thức đột phá từ dịch chiết tế bào hoa sen tuyết và Hyaluronic Acid đa phân tử.",
      "ingredients": "Nelumbo Nucifera (Lotus) Extract, Niacinamide 5%, Sodium Hyaluronate, Panthenol (Vitamin B5), Centella Asiatica Extract.",
      "usage": "Thoa 1 ống serum đều khắp mặt và cổ vào mỗi sáng và tối. Vỗ nhẹ để dưỡng chất thẩm thấu tối đa.",
      "rating": 4.9,
      "reviewCount": 52,
      "salesCount": 65,
      "featured": true,
      "status": "active"
    },
    {
      "id": 3,
      "code": "PRD-003",
      "name": "Kem Dưỡng Ẩm Trắng Mịn Ngọc Trai & Tơ Tằm",
      "slug": "kem-duong-am-ngoc-trai-to-tam",
      "category": "skincare",
      "categoryId": "skincare",
      "categoryName": "Chăm Sóc Da Mặt",
      "price": 680000,
      "originalPrice": 750000,
      "stockQuantity": 20,
      "image": "https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Bột ngọc trai nguyên chất thủy phân kết hợp protein tơ tằm đem lại làn da sáng mịn.",
      "ingredients": "Hydrolyzed Pearl Powder, Hydrolyzed Silk, Squalane, Butyrospermum Parkii (Shea) Butter, Ceramide NP.",
      "usage": "Lấy lượng kem vừa đủ chấm 5 điểm trên mặt, massage theo chuyển động tròn hướng lên trên.",
      "rating": 4.8,
      "reviewCount": 29,
      "salesCount": 38,
      "featured": true,
      "status": "active"
    },
    {
      "id": 4,
      "code": "PRD-004",
      "name": "Dầu Massage Thư Giãn Toàn Thân Oải Hương & Hoàng Đàn",
      "slug": "dau-massage-thu-gian-oai-huong",
      "category": "body-care",
      "categoryId": "body-care",
      "categoryName": "Chăm Sóc Cơ Thể",
      "price": 390000,
      "originalPrice": 450000,
      "stockQuantity": 12,
      "image": "https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Hòa quyện giữa tinh dầu oải hương Pháp dịu êm và gỗ hoàng đàn ấm áp.",
      "ingredients": "Prunus Amygdalus Dulcis (Sweet Almond) Oil, Lavandula Hybrida Oil, Cedrus Atlantica Bark Oil, Citrus Aurantium Dulcis Peel Oil.",
      "usage": "Thoa trực tiếp lên cơ thể sau khi tắm ấm hoặc dùng trong liệu trình massage thư giãn.",
      "rating": 5,
      "reviewCount": 45,
      "salesCount": 52,
      "featured": true,
      "status": "active"
    },
    {
      "id": 5,
      "code": "PRD-005",
      "name": "Muối Khoáng Ngâm Chân Thảo Dược Cổ Truyền",
      "slug": "muoi-khoang-ngam-chan-thao-duoc",
      "category": "body-care",
      "categoryId": "body-care",
      "categoryName": "Chăm Sóc Cơ Thể",
      "price": 220000,
      "originalPrice": null,
      "stockQuantity": 25,
      "image": "https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1519735777090-ec97164dc2a0?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Muối hồng Himalaya kết hợp gừng gió, quế khâu và ngải cứu khô giúp lưu thông khí huyết.",
      "ingredients": "Sea Salt, Zingiber Officinale (Ginger) Root Powder, Cinnamomum Cassia Bark, Artemisia Vulgaris Extract.",
      "usage": "Hòa 2-3 thìa muối vào chậu nước ấm khoảng 40°C, ngâm chân thư giãn trong 15-20 phút mỗi tối.",
      "rating": 4.9,
      "reviewCount": 64,
      "salesCount": 74,
      "featured": false,
      "status": "active"
    },
    {
      "id": 6,
      "code": "PRD-006",
      "name": "Mặt Nạ Đất Sét Khoáng Thải Độc & Se Khít Lỗ Chân Lông",
      "slug": "mat-na-dat-set-khoang-thai-doc",
      "category": "skincare",
      "categoryId": "skincare",
      "categoryName": "Chăm Sóc Da Mặt",
      "price": 360000,
      "originalPrice": 420000,
      "stockQuantity": 18,
      "image": "https://images.unsplash.com/photo-1567928805162-f673f8a4cb5e?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1567928815116-2f161836171b?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Đất sét xanh Pháp tự nhiên hút sạch tạp chất, kim loại nặng và cặn bã nhờn tích tụ.",
      "ingredients": "Volcanic Ash, Kaolin, Bentonite, Camellia Sinensis (Green Tea) Leaf Extract, Allantoin.",
      "usage": "Đắp một lớp mỏng lên da sạch trong 10-15 phút, sau đó rửa lại nhẹ nhàng bằng nước ấm. Sử dụng 1-2 lần/tuần.",
      "rating": 4.7,
      "reviewCount": 31,
      "salesCount": 30,
      "featured": false,
      "status": "active"
    },
    {
      "id": 7,
      "code": "PRD-007",
      "name": "Nến Thơm Trị Liệu Sáp Đậu Nành Hương Rừng Thông & Xô Thơm",
      "slug": "nen-thom-sap-dau-nanh-huong-rung-thong",
      "category": "aromatherapy",
      "categoryId": "aromatherapy",
      "categoryName": "Hương Thơm Thư Giãn",
      "price": 320000,
      "originalPrice": null,
      "stockQuantity": 15,
      "image": "https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Sáp đậu nành 100% tự nhiên cháy sạch không khói độc, tinh dầu thông tuyết và xô thơm thanh lọc không khí.",
      "ingredients": "100% Natural Soy Wax, Salvia Officinalis Oil, Citrus Paradisi (Grapefruit) Peel Oil, Cotton Wick.",
      "usage": "Thắp nến trong phòng kín từ 1-2 giờ để hương thơm lan tỏa đều khắp không gian.",
      "rating": 5,
      "reviewCount": 19,
      "salesCount": 26,
      "featured": false,
      "status": "active"
    },
    {
      "id": 8,
      "code": "PRD-008",
      "name": "Nước Cân Bằng Hoa Hồng Cổ Huế Chưng Cất Nguyên Chất",
      "slug": "nuoc-can-bang-hoa-hong-co-hue",
      "category": "skincare",
      "categoryId": "skincare",
      "categoryName": "Chăm Sóc Da Mặt",
      "price": 290000,
      "originalPrice": 340000,
      "stockQuantity": 3,
      "image": "https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Hydrosol hoa hồng cổ xứ Huế thu hái sáng sớm, cấp ẩm thanh khiết và cân bằng pH tức thì.",
      "ingredients": "Rosa Damascena Flower Water, Aloe Barbadensis Leaf Juice, Glycerin, Rosa Centifolia Flower Extract.",
      "usage": "Cầm chai xịt cách mặt 20cm, xịt đều khắp mặt bất kỳ lúc nào cảm thấy da căng khô hoặc mệt mỏi.",
      "rating": 4.9,
      "reviewCount": 42,
      "salesCount": 62,
      "featured": false,
      "status": "active"
    },
    {
      "id": 9,
      "code": "PRD-009",
      "name": "Tẩy Tế Bào Chết Cơ Thể Hạt Cà Phê & Dừa Bến Tre",
      "slug": "tay-te-bao-chet-ca-phe-dua-ben-tre",
      "category": "aromatherapy",
      "categoryId": "body-care",
      "categoryName": "Chăm Sóc Cơ Thể",
      "price": 250000,
      "originalPrice": null,
      "stockQuantity": 19,
      "image": "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Bột cà phê Robusta rang mộc xay mịn hòa cùng dầu dừa tinh khiết, nhẹ nhàng làm sạch lớp sừng sần sùi.",
      "ingredients": "Thành phần hữu cơ thiên nhiên 100%, không paraben, không hương liệu tổng hợp, an toàn cho mọi loại da.",
      "usage": "Sử dụng hàng ngày vào buổi sáng và tối sau bước làm sạch cơ bản.",
      "rating": 4.8,
      "reviewCount": 24,
      "salesCount": 41,
      "featured": false,
      "status": "active"
    },
    {
      "id": 10,
      "code": "PRD-010",
      "name": "Tinh Dầu Vỏ Bưởi Hồng Kích Thích Mọc Tóc & Thư Giãn",
      "slug": "tinh-dau-vo-buoi-hong",
      "category": "aromatherapy",
      "categoryId": "essential-oils",
      "categoryName": "Tinh Dầu Hữu Cơ",
      "price": 310000,
      "originalPrice": 380000,
      "stockQuantity": 2,
      "image": "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=800&auto=format&fit=crop&q=80",
      "gallery": [
        "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=800&auto=format&fit=crop&q=80"
      ],
      "description": "Chiết xuất ép lạnh từ vỏ bưởi hồng tươi, dưỡng nang tóc chắc khỏe, giảm gãy rụng và tạo cảm giác tươi mới sảng khoái.",
      "ingredients": "Thành phần hữu cơ thiên nhiên 100%, không paraben, không hương liệu tổng hợp, an toàn cho mọi loại da.",
      "usage": "Sử dụng hàng ngày vào buổi sáng và tối sau bước làm sạch cơ bản.",
      "rating": 4.9,
      "reviewCount": 24,
      "salesCount": 56,
      "featured": false,
      "status": "active"
    }
  ],
  "productCategories": [
    {
      "id": "skincare",
      "name": "Chăm Sóc Da Mặt",
      "description": "Serum, kem dưỡng ẩm và toner tế bào gốc thảo mộc hữu cơ phục hồi da chuyên sâu.",
      "productCount": 4,
      "status": "active"
    },
    {
      "id": "essential-oils",
      "name": "Tinh Dầu Hữu Cơ",
      "description": "Tinh dầu nguyên chất ép lạnh 100% tự nhiên không pha hương liệu nhân tạo.",
      "productCount": 2,
      "status": "active"
    },
    {
      "id": "body-care",
      "name": "Chăm Sóc Cơ Thể",
      "description": "Muối khoáng ngâm chân, dầu massage thư giãn cơ bắp và scrub tẩy tế bào chết thảo mộc.",
      "productCount": 3,
      "status": "active"
    },
    {
      "id": "aromatherapy",
      "name": "Hương Thơm Thư Giãn",
      "description": "Nến thơm thảo dược sáp đậu nành và xịt phòng tinh dầu thanh lọc không gian sống.",
      "productCount": 1,
      "status": "active"
    }
  ],
  "services": [
    {
      "id": 1,
      "code": "SRV-001",
      "name": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      "slug": "massage-tri-lieu-da-nong-thao-moc",
      "category": "body-massage",
      "categoryId": "body-massage",
      "categoryName": "Massage Trị Liệu",
      "duration": 60,
      "price": 650000,
      "image": "https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=800&auto=format&fit=crop&q=80",
      "description": "Liệu trình kết hợp giữa nhiệt lượng êm dịu từ đá núi lửa bazan tự nhiên và tinh dầu thảo mộc hữu cơ nguyên chất.",
      "steps": [
        {
          "step": 1,
          "name": "Ngâm chân thảo dược & Khởi động kinh lạc",
          "desc": "Nước ngâm gừng gió và muối hồng 10 phút."
        },
        {
          "step": 2,
          "name": "Thoa tinh dầu & Khai mở huyệt đạo",
          "desc": "Massage vuốt miết toàn thân thư giãn."
        },
        {
          "step": 3,
          "name": "Trị liệu nhiệt đá nóng Bazan",
          "desc": "Đặt đá nóng dọc cột sống giải tỏa ứ tắc."
        },
        {
          "step": 4,
          "name": "Chườm mắt thảo dược & Thưởng trà ấm",
          "desc": "Trà hoa cúc mật ong tại sảnh tiếp đón."
        }
      ],
      "benefits": "Giảm đau mỏi cơ bắp, hỗ trợ giấc ngủ sâu, đào thải độc tố qua hệ bạch huyết.",
      "contraindications": "Không áp dụng cho người đang sốt cao hoặc có vết thương hở ngoài da.",
      "rating": 5,
      "reviewCount": 86,
      "bookingsCount": 86,
      "featured": true,
      "status": "active"
    },
    {
      "id": 2,
      "code": "SRV-002",
      "name": "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
      "slug": "cham-soc-tai-sinh-da-mat-hoa-sen",
      "category": "facial-care",
      "categoryId": "facial-care",
      "categoryName": "Chăm Sóc Da Mặt",
      "duration": 75,
      "price": 790000,
      "image": "https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80",
      "description": "Liệu trình phục hồi da mặt mệt mỏi, thiếu sức sống bằng tế bào gốc hoa sen tuyết kết hợp massage nâng cơ chuẩn Nhật Bản.",
      "steps": [
        {
          "step": 1,
          "name": "Tẩy trang & Rửa mặt sinh học",
          "desc": "Làm sạch sâu bụi mịn dịu nhẹ."
        },
        {
          "step": 2,
          "name": "Xông hơi tinh dầu & Hút bã nhờn",
          "desc": "Làm thông thoáng nang lông."
        },
        {
          "step": 3,
          "name": "Điện di tinh chất hoa sen tuyết",
          "desc": "Thẩm thấu dưỡng chất tầng trung bì."
        },
        {
          "step": 4,
          "name": "Đắp mặt nạ ngọc trai làm dịu",
          "desc": "Khóa ẩm và tăng cường hàng rào bảo vệ da."
        }
      ],
      "benefits": "Cấp ẩm căng bóng, se khít lỗ chân lông, làm mờ vết thâm sạm và nâng cơ mặt tự nhiên.",
      "contraindications": "Người vừa can thiệp phẫu thuật xâm lấn trong vòng 3 tuần.",
      "rating": 4.9,
      "reviewCount": 64,
      "bookingsCount": 64,
      "featured": true,
      "status": "active"
    },
    {
      "id": 3,
      "code": "SRV-003",
      "name": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy (Head & Shoulder)",
      "slug": "massage-tri-lieu-co-vai-gay",
      "category": "body-massage",
      "categoryId": "body-massage",
      "categoryName": "Massage Trị Liệu",
      "duration": 45,
      "price": 450000,
      "image": "https://images.unsplash.com/photo-1519823551278-64ac92734fb1?w=800&auto=format&fit=crop&q=80",
      "description": "Giải pháp hoàn hảo cho dân văn phòng bị căng cơ cổ, nhức mỏi bả vai và đau đầu mạn tính do ngồi làm việc sai tư thế.",
      "steps": [
        {
          "step": 1,
          "name": "Chườm túi thảo dược ấm",
          "desc": "Làm mềm cơ và giãn nở mạch máu."
        },
        {
          "step": 2,
          "name": "Bấm huyệt Phong Trì, Kiên Tỉnh",
          "desc": "Giải tỏa điểm xoắn cơ và kích thích tuần hoàn não."
        },
        {
          "step": 3,
          "name": "Massage đầu & Miết cơ cổ",
          "desc": "Xua tan cơn đau đầu và căng thẳng thần kinh."
        }
      ],
      "benefits": "Dứt điểm cơn đau mỏi tức thì, tăng cường tuần hoàn máu lên não, giảm stress hiệu quả.",
      "contraindications": "Thoát vị đĩa đệm cổ nặng cần chỉ định bác sĩ.",
      "rating": 5,
      "reviewCount": 112,
      "bookingsCount": 112,
      "featured": true,
      "status": "active"
    },
    {
      "id": 4,
      "code": "SRV-004",
      "name": "Liệu Trình Tẩy Tế Bào Chết & Tắm Dưỡng Thảo Mộc Toàn Thân",
      "slug": "tay-te-bao-chet-tam-duong-thao-moc",
      "category": "body-care",
      "categoryId": "body-care",
      "categoryName": "Chăm Sóc Toàn Thân",
      "duration": 60,
      "price": 590000,
      "image": "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80",
      "description": "Tẩy da chết bằng hạt cà phê Đắk Lắk hữu cơ và cám gạo sữa non, ủ dưỡng da mịn màng, sáng khỏe tự nhiên.",
      "steps": [
        {
          "step": 1,
          "name": "Xông hơi ướt thảo dược",
          "desc": "Mở lỗ chân lông và đào thải độc tố trong 10 phút."
        },
        {
          "step": 2,
          "name": "Tẩy tế bào chết toàn thân",
          "desc": "Scrub cà phê hạt mịn nguyên chất."
        },
        {
          "step": 3,
          "name": "Ủ dưỡng sữa non & mật ong",
          "desc": "Nuôi dưỡng màng ẩm mềm mượt như lụa."
        }
      ],
      "benefits": "Loại bỏ lớp sừng xỉn màu, kích thích tái tạo da mới, giảm tình trạng viêm nang lông.",
      "contraindications": "Da đang bị cháy nắng hoặc viêm da dị ứng diện rộng.",
      "rating": 4.8,
      "reviewCount": 43,
      "bookingsCount": 43,
      "featured": false,
      "status": "active"
    },
    {
      "id": 5,
      "code": "SRV-005",
      "name": "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
      "slug": "goi-dau-duong-sinh-thao-duoc",
      "category": "wellness",
      "categoryId": "wellness",
      "categoryName": "Dưỡng Sinh Thư Giãn",
      "duration": 60,
      "price": 380000,
      "image": "https://images.unsplash.com/photo-1519735777090-ec97164dc2a0?w=800&auto=format&fit=crop&q=80",
      "description": "Nấu nước gội từ bồ kết, vỏ bưởi, sả chanh, hương nhu kết hợp bấm huyệt mặt, cổ và khai thông kinh lạc vùng đầu.",
      "steps": [
        {
          "step": 1,
          "name": "Khai thông huyệt đạo vùng đầu",
          "desc": "Ấn huyệt Bách Hội, Thái Dương giải tỏa áp lực."
        },
        {
          "step": 2,
          "name": "Gội đầu nước thảo dược ấm 2 lần",
          "desc": "Làm sạch sâu da đầu và nuôi dưỡng nang tóc."
        },
        {
          "step": 3,
          "name": "Massage cổ vai gáy & Đắp mặt nạ",
          "desc": "Thư giãn hoàn toàn trong hương thảo mộc dịu nhẹ."
        }
      ],
      "benefits": "Ngủ ngon giấc, giảm rụng tóc, giảm đau nửa đầu và tinh thần sảng khoái.",
      "contraindications": "Không có.",
      "rating": 4.9,
      "reviewCount": 95,
      "bookingsCount": 95,
      "featured": true,
      "status": "active"
    },
    {
      "id": 6,
      "code": "SRV-006",
      "name": "Liệu Trình Trẻ Hóa Da Ngọc Trai & Oxy Tinh Khiết",
      "slug": "tre-hoa-da-ngoc-trai-oxy-tuoi",
      "category": "facial-care",
      "categoryId": "facial-care",
      "categoryName": "Chăm Sóc Da Mặt",
      "duration": 90,
      "price": 1150000,
      "image": "https://images.unsplash.com/photo-1512290900672-1f55a1574a00?w=800&auto=format&fit=crop&q=80",
      "description": "Liệu pháp quý tộc sử dụng bột ngọc trai tinh khiết và công nghệ phun oxy tươi áp lực cao, xóa mờ nếp nhăn.",
      "steps": [
        {
          "step": 1,
          "name": "Thanh tẩy tế bào chết kim cương",
          "desc": "Làm mịn bề mặt da không gây trầy xước."
        },
        {
          "step": 2,
          "name": "Phun Oxy tươi áp lực 98%",
          "desc": "Cung cấp nguồn sinh khí dồi dào cho tế bào da."
        },
        {
          "step": 3,
          "name": "Đắp mặt nạ ngọc trai hoàng gia",
          "desc": "Bổ sung canxi và khoáng chất quý cho làn da tỏa sáng."
        }
      ],
      "benefits": "Làn da sáng bật tông, mờ nếp nhăn khóe mắt và rãnh cười, tăng sinh collagen tự nhiên.",
      "contraindications": "Không áp dụng cho da đang bị mụn viêm nặng mưng mủ.",
      "rating": 5,
      "reviewCount": 37,
      "bookingsCount": 37,
      "featured": false,
      "status": "active"
    }
  ],
  "serviceCategories": [
    {
      "id": "body-massage",
      "name": "Massage Trị Liệu",
      "description": "Các liệu trình xoa bóp, ấn huyệt, trị liệu đá nóng giải tỏa đau mỏi cơ sâu và giảm căng thẳng toàn diện.",
      "serviceCount": 2,
      "status": "active"
    },
    {
      "id": "facial-care",
      "name": "Chăm Sóc Da Mặt",
      "description": "Chăm sóc phục hồi da mặt, nâng cơ trẻ hóa và trị liệu tế bào gốc hoa sen tuyết chuẩn spa cao cấp.",
      "serviceCount": 2,
      "status": "active"
    },
    {
      "id": "wellness",
      "name": "Dưỡng Sinh Thư Giãn",
      "description": "Gội đầu dưỡng sinh bồ kết cổ truyền, bấm huyệt khai thông kinh lạc và ngâm chân khoáng nóng.",
      "serviceCount": 1,
      "status": "active"
    },
    {
      "id": "body-care",
      "name": "Chăm Sóc Toàn Thân",
      "description": "Tẩy tế bào chết hữu cơ cà phê Đắk Lắk, ủ dưỡng sữa non và thải độc bùn khoáng thiên nhiên.",
      "serviceCount": 1,
      "status": "active"
    }
  ],
  "staff": [
    {
      "id": 1,
      "code": "STF-001",
      "name": "Nguyễn Mai Phương",
      "email": "maiphuong@lumierespa.vn",
      "phone": "0908 123 451",
      "role": "staff",
      "title": "Chuyên Viên Massage Trị Liệu Cấp Cao",
      "avatar": "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80",
      "experience": "7 năm kinh nghiệm",
      "bio": "Chuyên gia về trị liệu đau mỏi cơ sâu, kỹ thuật bấm huyệt Đông y chuẩn xác kết hợp năng lượng chữa lành nhẹ nhàng.",
      "specialties": [
        "body-massage",
        "wellness"
      ],
      "specialtyNames": "Massage Trị Liệu, Dưỡng Sinh",
      "assignedServices": [
        1,
        3,
        5
      ],
      "totalAppointments": 142,
      "completedAppointments": 138,
      "rating": 5,
      "reviewCount": 142,
      "status": "active"
    },
    {
      "id": 2,
      "code": "STF-002",
      "name": "Trần Thu Hà",
      "email": "thuha@lumierespa.vn",
      "phone": "0908 123 452",
      "role": "staff",
      "title": "Chuyên Viên Chăm Sóc Da & Trẻ Hóa",
      "avatar": "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&auto=format&fit=crop&q=80",
      "experience": "5 năm kinh nghiệm",
      "bio": "Am hiểu chuyên sâu về giải phẫu biểu bì da, chuyên gia phục hồi da tổn thương và liệu pháp massage nâng cơ mặt.",
      "specialties": [
        "facial-care",
        "body-care"
      ],
      "specialtyNames": "Chăm Sóc Da Mặt, Chăm Sóc Cơ Thể",
      "assignedServices": [
        2,
        4,
        6
      ],
      "totalAppointments": 98,
      "completedAppointments": 94,
      "rating": 4.9,
      "reviewCount": 98,
      "status": "active"
    },
    {
      "id": 3,
      "code": "STF-003",
      "name": "Lê Mỹ Linh",
      "email": "mylinh@lumierespa.vn",
      "phone": "0908 123 453",
      "role": "staff",
      "title": "Chuyên Viên Dưỡng Sinh & Thảo Dược",
      "avatar": "https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=400&auto=format&fit=crop&q=80",
      "experience": "6 năm kinh nghiệm",
      "bio": "Bàn tay êm dịu, chuyên phụ trách các liệu trình gội đầu dưỡng sinh khai thông kinh lạc và ngâm khoáng trị liệu.",
      "specialties": [
        "wellness",
        "body-care"
      ],
      "specialtyNames": "Dưỡng Sinh, Toàn Thân",
      "assignedServices": [
        4,
        5
      ],
      "totalAppointments": 115,
      "completedAppointments": 110,
      "rating": 4.9,
      "reviewCount": 85,
      "status": "active"
    },
    {
      "id": 4,
      "code": "STF-004",
      "name": "Phạm Hoàng Nam",
      "email": "hoangnam@lumierespa.vn",
      "phone": "0908 123 454",
      "role": "staff",
      "title": "Chuyên Viên Trị Liệu Cơ Sâu Nam",
      "avatar": "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80",
      "experience": "8 năm kinh nghiệm",
      "bio": "Nhiệt tình, chu đáo, kiểm soát nhiệt độ đá nóng hoàn hảo và lực massage linh hoạt theo thể trạng khách hàng.",
      "specialties": [
        "body-massage"
      ],
      "specialtyNames": "Massage Đá Nóng, Trị Liệu Cơ Sâu",
      "assignedServices": [
        1,
        3
      ],
      "totalAppointments": 88,
      "completedAppointments": 85,
      "rating": 5,
      "reviewCount": 76,
      "status": "active"
    },
    {
      "id": 5,
      "code": "STF-005",
      "name": "Đỗ Lan Anh",
      "email": "lananh@lumierespa.vn",
      "phone": "0908 123 455",
      "role": "staff",
      "title": "Kỹ Thuật Viên Massage & Dưỡng Thể",
      "avatar": "https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?w=400&auto=format&fit=crop&q=80",
      "experience": "4 năm kinh nghiệm",
      "bio": "Tận tâm, có chứng chỉ trị liệu mùi hương quốc tế (Aromatherapy), mang đến cảm giác an yên tuyệt đối cho khách hàng.",
      "specialties": [
        "body-massage",
        "body-care"
      ],
      "specialtyNames": "Massage Thảo Dược, Tắm Khoáng",
      "assignedServices": [
        1,
        4
      ],
      "totalAppointments": 76,
      "completedAppointments": 71,
      "rating": 4.8,
      "reviewCount": 64,
      "status": "active"
    },
    {
      "id": 6,
      "code": "ADM-001",
      "name": "Trần Gia Bảo",
      "email": "admin@lumierespa.vn",
      "phone": "0908 888 999",
      "role": "admin",
      "title": "Quản Trị Viên & Điều Hành Cơ Sở",
      "avatar": "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&auto=format&fit=crop&q=80",
      "experience": "10 năm quản lý Spa",
      "bio": "Trần Gia Bảo có hơn 10 năm quản lý Spa kinh nghiệm chuyên sâu trong ngành trị liệu cao cấp. Tận tâm và chuyên nghiệp.",
      "specialties": [
        "all"
      ],
      "specialtyNames": "Toàn bộ dịch vụ",
      "assignedServices": [
        1,
        2,
        3,
        4,
        5,
        6
      ],
      "totalAppointments": 0,
      "completedAppointments": 0,
      "rating": 5,
      "reviewCount": 56,
      "status": "active"
    }
  ],
  "appointments": [
    {
      "id": 100,
      "code": "BK-20261111-041",
      "appointmentCode": "BK-20261111-041",
      "customerName": "Chị Hoàng Yến",
      "customerPhone": "0912 345 678",
      "customerEmail": "hoangyen@gmail.com",
      "serviceId": 1,
      "serviceName": "Massage Trị Liệu Đá Nóng Thảo Dược Toàn Thân",
      "services": [
        {
          "name": "Massage Trị Liệu Đá Nóng Thảo Dược Toàn Thân",
          "duration": 60,
          "price": 650000
        }
      ],
      "staffId": 1,
      "staffName": "Nguyễn Mai Phương",
      "therapistName": "Nguyễn Mai Phương",
      "therapistAvatar": "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80",
      "date": "11/11/2026",
      "rawDate": "2026-11-11T14:30:00",
      "time": "14:30 - 15:45",
      "timeSlot": "14:30 - 15:45",
      "duration": 60,
      "totalDuration": 60,
      "bufferDuration": 15,
      "price": 650000,
      "totalPrice": 650000,
      "paymentMethod": "COD",
      "paymentStatus": "unpaid",
      "status": "confirmed",
      "statusLabel": "Đã Xác Nhận",
      "statusClass": "badge-confirmed",
      "canCancel": true,
      "healthNotes": "Khách hay bị mỏi nhiều ở vùng thắt lưng và vai gáy, mong muốn dùng lực massage vừa phải.",
      "room": "Phòng VIP 02",
      "createdAt": "2026-11-08 10:15"
    },
    {
      "id": 99,
      "code": "BK-20261115-089",
      "appointmentCode": "BK-20261115-089",
      "customerName": "Chị Hoàng Yến",
      "customerPhone": "0912 345 678",
      "customerEmail": "hoangyen@gmail.com",
      "serviceId": 3,
      "serviceName": "Trị Liệu Thải Độc & Trẻ Hóa Da Toàn Thân",
      "services": [
        {
          "name": "Trị Liệu Thải Độc & Trẻ Hóa Da Toàn Thân",
          "duration": 90,
          "price": 1200000
        }
      ],
      "staffId": 2,
      "staffName": "Trần Thu Hà",
      "therapistName": "Trần Thu Hà",
      "therapistAvatar": "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&auto=format&fit=crop&q=80",
      "date": "15/11/2026",
      "rawDate": "2026-11-15T09:00:00",
      "time": "09:00 - 10:45",
      "timeSlot": "09:00 - 10:45",
      "duration": 90,
      "totalDuration": 90,
      "bufferDuration": 15,
      "price": 1200000,
      "totalPrice": 1200000,
      "paymentMethod": "bank_transfer",
      "paymentStatus": "paid",
      "status": "pending",
      "statusLabel": "Chờ Xác Nhận",
      "statusClass": "badge-pending",
      "canCancel": true,
      "healthNotes": "Khách có tiền sử dị ứng nhẹ phấn hoa, ưu tiên dùng tinh dầu tràm trà.",
      "room": "Phòng Thư Giãn 01",
      "createdAt": "2026-11-09 08:30"
    },
    {
      "id": 98,
      "code": "BK-20261025-014",
      "appointmentCode": "BK-20261025-014",
      "customerName": "Chị Hoàng Yến",
      "customerPhone": "0912 345 678",
      "customerEmail": "hoangyen@gmail.com",
      "serviceId": 2,
      "serviceName": "Chăm Sóc Da Mặt Chuyên Sâu Tế Bào Gốc Hoa Sen",
      "services": [
        {
          "name": "Chăm Sóc Da Mặt Chuyên Sâu Tế Bào Gốc Hoa Sen",
          "duration": 75,
          "price": 850000
        }
      ],
      "staffId": 3,
      "staffName": "Lê Mỹ Linh",
      "therapistName": "Lê Mỹ Linh",
      "therapistAvatar": "https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=400&auto=format&fit=crop&q=80",
      "date": "25/10/2026",
      "rawDate": "2026-10-25T15:00:00",
      "time": "15:00 - 16:30",
      "timeSlot": "15:00 - 16:30",
      "duration": 75,
      "totalDuration": 75,
      "bufferDuration": 15,
      "price": 850000,
      "totalPrice": 850000,
      "paymentMethod": "momo",
      "paymentStatus": "paid",
      "status": "completed",
      "statusLabel": "Hoàn Tất",
      "statusClass": "badge-completed",
      "canCancel": false,
      "healthNotes": "Liệu trình hoàn tất hoàn hảo, khách rất hài lòng với chuyên viên Mỹ Linh.",
      "room": "Phòng Thẩm Mỹ 03",
      "createdAt": "2026-10-20 14:00"
    },
    {
      "id": 101,
      "code": "LMR-7721",
      "appointmentCode": "LMR-7721",
      "customerName": "Nguyễn Thu Thủy",
      "customerPhone": "0912 345 678",
      "customerEmail": "thuthuy@gmail.com",
      "serviceId": 1,
      "serviceName": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      "services": [
        {
          "name": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
          "duration": 60,
          "price": 650000
        }
      ],
      "staffId": 1,
      "staffName": "Nguyễn Mai Phương",
      "therapistName": "Nguyễn Mai Phương",
      "therapistAvatar": "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-09",
      "rawDate": "2026-11-09T14:30:00",
      "time": "14:30 - 15:30",
      "timeSlot": "14:30 - 15:30",
      "duration": 60,
      "totalDuration": 60,
      "bufferDuration": 15,
      "price": 650000,
      "totalPrice": 650000,
      "paymentMethod": "COD",
      "paymentStatus": "unpaid",
      "status": "pending",
      "statusLabel": "Chờ Xác Nhận",
      "statusClass": "badge-pending",
      "canCancel": true,
      "healthNotes": "Vùng vai gáy căng cứng sau chuyến bay dài. Áp lực massage: Trung bình khá.",
      "room": "Phòng VIP 01",
      "createdAt": "2026-11-09 09:15"
    },
    {
      "id": 102,
      "code": "LMR-7720",
      "appointmentCode": "LMR-7720",
      "customerName": "Trần Hoàng Yến",
      "customerPhone": "0987 654 321",
      "customerEmail": "hoangyen@gmail.com",
      "serviceId": 2,
      "serviceName": "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
      "services": [
        {
          "name": "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
          "duration": 75,
          "price": 790000
        }
      ],
      "staffId": 2,
      "staffName": "Trần Thu Hà",
      "therapistName": "Trần Thu Hà",
      "therapistAvatar": "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-09",
      "rawDate": "2026-11-09T15:00:00",
      "time": "15:00 - 16:15",
      "timeSlot": "15:00 - 16:15",
      "duration": 75,
      "totalDuration": 75,
      "bufferDuration": 15,
      "price": 790000,
      "totalPrice": 790000,
      "paymentMethod": "VietQR",
      "paymentStatus": "paid",
      "status": "confirmed",
      "statusLabel": "Đã Xác Nhận",
      "statusClass": "badge-confirmed",
      "canCancel": true,
      "healthNotes": "Da mặt hơi nhạy cảm vùng cánh mũi. Tránh dùng tinh dầu hương nồng.",
      "room": "Phòng VIP 02",
      "createdAt": "2026-11-09 08:30"
    },
    {
      "id": 103,
      "code": "LMR-7719",
      "appointmentCode": "LMR-7719",
      "customerName": "Lê Minh Quân",
      "customerPhone": "0903 112 233",
      "customerEmail": "minhquan@gmail.com",
      "serviceId": 3,
      "serviceName": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      "services": [
        {
          "name": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
          "duration": 45,
          "price": 450000
        }
      ],
      "staffId": 4,
      "staffName": "Phạm Hoàng Nam",
      "therapistName": "Phạm Hoàng Nam",
      "therapistAvatar": "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-09",
      "rawDate": "2026-11-09T16:00:00",
      "time": "16:00 - 16:45",
      "timeSlot": "16:00 - 16:45",
      "duration": 45,
      "totalDuration": 45,
      "bufferDuration": 15,
      "price": 450000,
      "totalPrice": 450000,
      "paymentMethod": "COD",
      "paymentStatus": "unpaid",
      "status": "in_progress",
      "statusLabel": "Đã Xác Nhận",
      "statusClass": "badge-in_progress",
      "canCancel": false,
      "healthNotes": "Đau mỏi cổ bên phải do dùng máy tính nhiều. Yêu cầu ấn mạnh huyệt Kiên Tỉnh.",
      "room": "Phòng Trị Liệu 04",
      "createdAt": "2026-11-09 07:45"
    },
    {
      "id": 104,
      "code": "LMR-7718",
      "appointmentCode": "LMR-7718",
      "customerName": "Vũ Bảo Ngọc",
      "customerPhone": "0938 776 554",
      "customerEmail": "baongoc@gmail.com",
      "serviceId": 5,
      "serviceName": "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
      "services": [
        {
          "name": "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
          "duration": 60,
          "price": 380000
        }
      ],
      "staffId": 3,
      "staffName": "Lê Mỹ Linh",
      "therapistName": "Lê Mỹ Linh",
      "therapistAvatar": "https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-09",
      "rawDate": "2026-11-09T10:00:00",
      "time": "10:00 - 11:00",
      "timeSlot": "10:00 - 11:00",
      "duration": 60,
      "totalDuration": 60,
      "bufferDuration": 15,
      "price": 380000,
      "totalPrice": 380000,
      "paymentMethod": "VietQR",
      "paymentStatus": "paid",
      "status": "completed",
      "statusLabel": "Hoàn Tất",
      "statusClass": "badge-completed",
      "canCancel": false,
      "healthNotes": "Thích nước gội ấm nóng vừa phải, hương bưởi tự nhiên.",
      "room": "Phòng VIP 03",
      "createdAt": "2026-11-08 19:20"
    },
    {
      "id": 105,
      "code": "LMR-7717",
      "appointmentCode": "LMR-7717",
      "customerName": "Đặng Khánh Linh",
      "customerPhone": "0971 889 900",
      "customerEmail": "khanhlinh@gmail.com",
      "serviceId": 6,
      "serviceName": "Liệu Trình Trẻ Hóa Da Ngọc Trai & Oxy Tinh Khiết",
      "services": [
        {
          "name": "Liệu Trình Trẻ Hóa Da Ngọc Trai & Oxy Tinh Khiết",
          "duration": 90,
          "price": 1150000
        }
      ],
      "staffId": 2,
      "staffName": "Trần Thu Hà",
      "therapistName": "Trần Thu Hà",
      "therapistAvatar": "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-09",
      "rawDate": "2026-11-09T17:00:00",
      "time": "17:00 - 18:30",
      "timeSlot": "17:00 - 18:30",
      "duration": 90,
      "totalDuration": 90,
      "bufferDuration": 15,
      "price": 1150000,
      "totalPrice": 1150000,
      "paymentMethod": "VietQR",
      "paymentStatus": "paid",
      "status": "confirmed",
      "statusLabel": "Đã Xác Nhận",
      "statusClass": "badge-confirmed",
      "canCancel": true,
      "healthNotes": "Chuẩn bị đi tiệc cuối tuần, muốn làn da sáng mịn căng bóng.",
      "room": "Phòng VIP 02",
      "createdAt": "2026-11-08 14:10"
    },
    {
      "id": 106,
      "code": "LMR-7716",
      "appointmentCode": "LMR-7716",
      "customerName": "Phạm Thúy Hằng",
      "customerPhone": "0918 554 433",
      "customerEmail": "thuyhang@gmail.com",
      "serviceId": 1,
      "serviceName": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      "services": [
        {
          "name": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
          "duration": 60,
          "price": 650000
        }
      ],
      "staffId": 5,
      "staffName": "Đỗ Lan Anh",
      "therapistName": "Đỗ Lan Anh",
      "therapistAvatar": "https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-09",
      "rawDate": "2026-11-09T18:00:00",
      "time": "18:00 - 19:00",
      "timeSlot": "18:00 - 19:00",
      "duration": 60,
      "totalDuration": 60,
      "bufferDuration": 15,
      "price": 650000,
      "totalPrice": 650000,
      "paymentMethod": "COD",
      "paymentStatus": "unpaid",
      "status": "pending",
      "statusLabel": "Chờ Xác Nhận",
      "statusClass": "badge-pending",
      "canCancel": true,
      "healthNotes": "Lần đầu đi spa, da bình thường, muốn thư giãn nhẹ nhàng.",
      "room": "Phòng Trị Liệu 05",
      "createdAt": "2026-11-09 11:40"
    },
    {
      "id": 107,
      "code": "LMR-7715",
      "appointmentCode": "LMR-7715",
      "customerName": "Hoàng Đức Anh",
      "customerPhone": "0909 667 889",
      "customerEmail": "ducanh@gmail.com",
      "serviceId": 3,
      "serviceName": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      "services": [
        {
          "name": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
          "duration": 45,
          "price": 450000
        }
      ],
      "staffId": 4,
      "staffName": "Phạm Hoàng Nam",
      "therapistName": "Phạm Hoàng Nam",
      "therapistAvatar": "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-09",
      "rawDate": "2026-11-09T11:30:00",
      "time": "11:30 - 12:15",
      "timeSlot": "11:30 - 12:15",
      "duration": 45,
      "totalDuration": 45,
      "bufferDuration": 15,
      "price": 450000,
      "totalPrice": 450000,
      "paymentMethod": "COD",
      "paymentStatus": "unpaid",
      "status": "no_show",
      "statusLabel": "Đã Xác Nhận",
      "statusClass": "badge-no_show",
      "canCancel": false,
      "healthNotes": "Khách không đến và điện thoại không liên lạc được sau 30 phút.",
      "room": "Phòng Trị Liệu 04",
      "createdAt": "2026-11-08 16:30"
    },
    {
      "id": 108,
      "code": "LMR-7714",
      "appointmentCode": "LMR-7714",
      "customerName": "Nguyễn Quỳnh Anh",
      "customerPhone": "0945 123 789",
      "customerEmail": "quynhanh@gmail.com",
      "serviceId": 4,
      "serviceName": "Liệu Trình Tẩy Tế Bào Chết & Tắm Dưỡng Thảo Mộc Toàn Thân",
      "services": [
        {
          "name": "Liệu Trình Tẩy Tế Bào Chết & Tắm Dưỡng Thảo Mộc Toàn Thân",
          "duration": 60,
          "price": 590000
        }
      ],
      "staffId": 3,
      "staffName": "Lê Mỹ Linh",
      "therapistName": "Lê Mỹ Linh",
      "therapistAvatar": "https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-10",
      "rawDate": "2026-11-10T09:30:00",
      "time": "09:30 - 10:30",
      "timeSlot": "09:30 - 10:30",
      "duration": 60,
      "totalDuration": 60,
      "bufferDuration": 15,
      "price": 590000,
      "totalPrice": 590000,
      "paymentMethod": "VietQR",
      "paymentStatus": "paid",
      "status": "confirmed",
      "statusLabel": "Đã Xác Nhận",
      "statusClass": "badge-confirmed",
      "canCancel": true,
      "healthNotes": "Da hơi khô vào mùa lạnh. Thích dùng thêm sữa non nguyên chất.",
      "room": "Phòng VIP 03",
      "createdAt": "2026-11-08 21:00"
    },
    {
      "id": 109,
      "code": "LMR-7713",
      "appointmentCode": "LMR-7713",
      "customerName": "Lý Gia Hân",
      "customerPhone": "0966 887 722",
      "customerEmail": "giahan@gmail.com",
      "serviceId": 2,
      "serviceName": "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
      "services": [
        {
          "name": "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
          "duration": 75,
          "price": 790000
        }
      ],
      "staffId": 1,
      "staffName": "Nguyễn Mai Phương",
      "therapistName": "Nguyễn Mai Phương",
      "therapistAvatar": "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-10",
      "rawDate": "2026-11-10T14:00:00",
      "time": "14:00 - 15:15",
      "timeSlot": "14:00 - 15:15",
      "duration": 75,
      "totalDuration": 75,
      "bufferDuration": 15,
      "price": 790000,
      "totalPrice": 790000,
      "paymentMethod": "COD",
      "paymentStatus": "unpaid",
      "status": "pending",
      "statusLabel": "Chờ Xác Nhận",
      "statusClass": "badge-pending",
      "canCancel": true,
      "healthNotes": "Muốn tư vấn thêm serum tế bào gốc sau khi chăm sóc mặt.",
      "room": "Phòng VIP 01",
      "createdAt": "2026-11-09 10:05"
    },
    {
      "id": 110,
      "code": "LMR-7712",
      "appointmentCode": "LMR-7712",
      "customerName": "Bùi Thị Phương Thảo",
      "customerPhone": "0934 990 011",
      "customerEmail": "phuongthao@gmail.com",
      "serviceId": 5,
      "serviceName": "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
      "services": [
        {
          "name": "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
          "duration": 60,
          "price": 380000
        }
      ],
      "staffId": 3,
      "staffName": "Lê Mỹ Linh",
      "therapistName": "Lê Mỹ Linh",
      "therapistAvatar": "https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-08",
      "rawDate": "2026-11-08T15:00:00",
      "time": "15:00 - 16:00",
      "timeSlot": "15:00 - 16:00",
      "duration": 60,
      "totalDuration": 60,
      "bufferDuration": 15,
      "price": 380000,
      "totalPrice": 380000,
      "paymentMethod": "VietQR",
      "paymentStatus": "paid",
      "status": "completed",
      "statusLabel": "Hoàn Tất",
      "statusClass": "badge-completed",
      "canCancel": false,
      "healthNotes": "Hài lòng và đã đánh giá 5 sao.",
      "room": "Phòng VIP 03",
      "createdAt": "2026-11-07 15:30"
    },
    {
      "id": 111,
      "code": "LMR-7711",
      "appointmentCode": "LMR-7711",
      "customerName": "Trương Vĩnh Kỳ",
      "customerPhone": "0902 445 667",
      "customerEmail": "vinhky@gmail.com",
      "serviceId": 1,
      "serviceName": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      "services": [
        {
          "name": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
          "duration": 60,
          "price": 650000
        }
      ],
      "staffId": 1,
      "staffName": "Nguyễn Mai Phương",
      "therapistName": "Nguyễn Mai Phương",
      "therapistAvatar": "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-08",
      "rawDate": "2026-11-08T17:30:00",
      "time": "17:30 - 18:30",
      "timeSlot": "17:30 - 18:30",
      "duration": 60,
      "totalDuration": 60,
      "bufferDuration": 15,
      "price": 650000,
      "totalPrice": 650000,
      "paymentMethod": "COD",
      "paymentStatus": "paid",
      "status": "completed",
      "statusLabel": "Hoàn Tất",
      "statusClass": "badge-completed",
      "canCancel": false,
      "healthNotes": "Khách quen hàng tuần của bạn Phương.",
      "room": "Phòng VIP 01",
      "createdAt": "2026-11-07 11:20"
    },
    {
      "id": 112,
      "code": "LMR-7710",
      "appointmentCode": "LMR-7710",
      "customerName": "Phan Ái Linh",
      "customerPhone": "0919 223 344",
      "customerEmail": "ailinh@gmail.com",
      "serviceId": 6,
      "serviceName": "Liệu Trình Trẻ Hóa Da Ngọc Trai & Oxy Tinh Khiết",
      "services": [
        {
          "name": "Liệu Trình Trẻ Hóa Da Ngọc Trai & Oxy Tinh Khiết",
          "duration": 90,
          "price": 1150000
        }
      ],
      "staffId": 2,
      "staffName": "Trần Thu Hà",
      "therapistName": "Trần Thu Hà",
      "therapistAvatar": "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-08",
      "rawDate": "2026-11-08T09:00:00",
      "time": "09:00 - 10:30",
      "timeSlot": "09:00 - 10:30",
      "duration": 90,
      "totalDuration": 90,
      "bufferDuration": 15,
      "price": 1150000,
      "totalPrice": 1150000,
      "paymentMethod": "COD",
      "paymentStatus": "unpaid",
      "status": "cancelled",
      "statusLabel": "Đã Hủy",
      "statusClass": "badge-cancelled",
      "canCancel": false,
      "healthNotes": "Báo bận việc đột xuất trước 4 giờ.",
      "room": "Phòng VIP 02",
      "createdAt": "2026-11-06 18:40"
    },
    {
      "id": 113,
      "code": "LMR-7709",
      "appointmentCode": "LMR-7709",
      "customerName": "Cao Minh Nhật",
      "customerPhone": "0982 334 556",
      "customerEmail": "minhnhat@gmail.com",
      "serviceId": 3,
      "serviceName": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      "services": [
        {
          "name": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
          "duration": 45,
          "price": 450000
        }
      ],
      "staffId": 4,
      "staffName": "Phạm Hoàng Nam",
      "therapistName": "Phạm Hoàng Nam",
      "therapistAvatar": "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-07",
      "rawDate": "2026-11-07T14:00:00",
      "time": "14:00 - 14:45",
      "timeSlot": "14:00 - 14:45",
      "duration": 45,
      "totalDuration": 45,
      "bufferDuration": 15,
      "price": 450000,
      "totalPrice": 450000,
      "paymentMethod": "VietQR",
      "paymentStatus": "paid",
      "status": "completed",
      "statusLabel": "Hoàn Tất",
      "statusClass": "badge-completed",
      "canCancel": false,
      "healthNotes": "Cải thiện rõ rệt chứng đau nửa đầu.",
      "room": "Phòng Trị Liệu 04",
      "createdAt": "2026-11-06 10:15"
    },
    {
      "id": 114,
      "code": "LMR-7708",
      "appointmentCode": "LMR-7708",
      "customerName": "Nguyễn Thị Diệu Huyền",
      "customerPhone": "0977 112 889",
      "customerEmail": "dieuhuyen@gmail.com",
      "serviceId": 1,
      "serviceName": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      "services": [
        {
          "name": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
          "duration": 60,
          "price": 650000
        }
      ],
      "staffId": 5,
      "staffName": "Đỗ Lan Anh",
      "therapistName": "Đỗ Lan Anh",
      "therapistAvatar": "https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-06",
      "rawDate": "2026-11-06T16:00:00",
      "time": "16:00 - 17:00",
      "timeSlot": "16:00 - 17:00",
      "duration": 60,
      "totalDuration": 60,
      "bufferDuration": 15,
      "price": 650000,
      "totalPrice": 650000,
      "paymentMethod": "COD",
      "paymentStatus": "paid",
      "status": "completed",
      "statusLabel": "Hoàn Tất",
      "statusClass": "badge-completed",
      "canCancel": false,
      "healthNotes": "Hài lòng với thái độ phục vụ của nhân viên.",
      "room": "Phòng Trị Liệu 05",
      "createdAt": "2026-11-05 08:30"
    },
    {
      "id": 115,
      "code": "LMR-7707",
      "appointmentCode": "LMR-7707",
      "customerName": "Đỗ Thanh Trúc",
      "customerPhone": "0908 776 112",
      "customerEmail": "thanhtruc@gmail.com",
      "serviceId": 2,
      "serviceName": "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
      "services": [
        {
          "name": "Chăm Sóc & Tái Sinh Da Mặt Chuyên Sâu Tinh Chất Hoa Sen",
          "duration": 75,
          "price": 790000
        }
      ],
      "staffId": 2,
      "staffName": "Trần Thu Hà",
      "therapistName": "Trần Thu Hà",
      "therapistAvatar": "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-05",
      "rawDate": "2026-11-05T10:30:00",
      "time": "10:30 - 11:45",
      "timeSlot": "10:30 - 11:45",
      "duration": 75,
      "totalDuration": 75,
      "bufferDuration": 15,
      "price": 790000,
      "totalPrice": 790000,
      "paymentMethod": "VietQR",
      "paymentStatus": "paid",
      "status": "completed",
      "statusLabel": "Hoàn Tất",
      "statusClass": "badge-completed",
      "canCancel": false,
      "healthNotes": "Làn da sáng mịn tự nhiên.",
      "room": "Phòng VIP 02",
      "createdAt": "2026-11-04 14:20"
    },
    {
      "id": 116,
      "code": "LMR-7706",
      "appointmentCode": "LMR-7706",
      "customerName": "Vũ Hải Đăng",
      "customerPhone": "0933 665 544",
      "customerEmail": "haidang@gmail.com",
      "serviceId": 3,
      "serviceName": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      "services": [
        {
          "name": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
          "duration": 45,
          "price": 450000
        }
      ],
      "staffId": 4,
      "staffName": "Phạm Hoàng Nam",
      "therapistName": "Phạm Hoàng Nam",
      "therapistAvatar": "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80",
      "date": "2026-11-05",
      "rawDate": "2026-11-05T18:00:00",
      "time": "18:00 - 18:45",
      "timeSlot": "18:00 - 18:45",
      "duration": 45,
      "totalDuration": 45,
      "bufferDuration": 15,
      "price": 450000,
      "totalPrice": 450000,
      "paymentMethod": "COD",
      "paymentStatus": "unpaid",
      "status": "cancelled",
      "statusLabel": "Đã Hủy",
      "statusClass": "badge-cancelled",
      "canCancel": false,
      "healthNotes": "Hủy ca vì bận công tác.",
      "room": "Phòng Trị Liệu 04",
      "createdAt": "2026-11-04 09:10"
    }
  ],
  "orders": [
    {
      "id": 200,
      "code": "ORD-20261109-082",
      "orderCode": "ORD-20261109-082",
      "customerName": "Chị Hoàng Yến",
      "recipientName": "Chị Hoàng Yến",
      "customerPhone": "0912 345 678",
      "recipientPhone": "0912 345 678",
      "customerEmail": "hoangyen@gmail.com",
      "shippingAddress": "Số 18 Phố Huế, Hoàn Kiếm, Hà Nội",
      "date": "2026-11-09",
      "createdAt": "09/11/2026 10:30",
      "paymentMethod": "bank_transfer",
      "paymentMethodName": "Chuyển khoản VietQR",
      "paymentMethodLabel": "Chuyển khoản VietQR",
      "paymentStatus": "unpaid",
      "paymentStatusLabel": "Chưa thanh toán",
      "status": "pending",
      "statusLabel": "Chờ Xử Lý",
      "statusClass": "badge-pending",
      "subtotal": 900000,
      "voucherCode": "WELCOME20",
      "discountAmount": 180000,
      "discount": 180000,
      "shippingFee": 0,
      "total": 720000,
      "totalPrice": 720000,
      "notes": "Giao giờ hành chính, gọi trước 15 phút.",
      "items": [
        {
          "productId": 1,
          "name": "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
          "price": 450000,
          "quantity": 2,
          "subtotal": 900000,
          "image": "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=400&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 199,
      "code": "ORD-20261105-045",
      "orderCode": "ORD-20261105-045",
      "customerName": "Chị Hoàng Yến",
      "recipientName": "Chị Hoàng Yến",
      "customerPhone": "0912 345 678",
      "recipientPhone": "0912 345 678",
      "customerEmail": "hoangyen@gmail.com",
      "shippingAddress": "Số 18 Phố Huế, Hoàn Kiếm, Hà Nội",
      "date": "2026-11-05",
      "createdAt": "05/11/2026 14:15",
      "paymentMethod": "momo",
      "paymentMethodName": "Ví điện tử MoMo",
      "paymentMethodLabel": "Ví điện tử MoMo",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "processing",
      "statusLabel": "Đang Vận Chuyển",
      "statusClass": "badge-processing",
      "subtotal": 1340000,
      "voucherCode": "LUMIERE20",
      "discountAmount": 268000,
      "discount": 268000,
      "shippingFee": 30000,
      "total": 1102000,
      "totalPrice": 1102000,
      "notes": "Đóng gói cẩn thận giúp mình nhé.",
      "items": [
        {
          "productId": 1,
          "name": "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
          "price": 450000,
          "quantity": 1,
          "subtotal": 450000,
          "image": "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=400&auto=format&fit=crop&q=80"
        },
        {
          "productId": 2,
          "name": "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          "price": 890000,
          "quantity": 1,
          "subtotal": 890000,
          "image": "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=400&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 198,
      "code": "ORD-20261028-019",
      "orderCode": "ORD-20261028-019",
      "customerName": "Chị Hoàng Yến",
      "recipientName": "Chị Hoàng Yến",
      "customerPhone": "0912 345 678",
      "recipientPhone": "0912 345 678",
      "customerEmail": "hoangyen@gmail.com",
      "shippingAddress": "Số 18 Phố Huế, Hoàn Kiếm, Hà Nội",
      "date": "2026-10-28",
      "createdAt": "28/10/2026 09:20",
      "paymentMethod": "COD",
      "paymentMethodName": "Thanh toán khi nhận hàng (COD)",
      "paymentMethodLabel": "Thanh toán khi nhận hàng (COD)",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "completed",
      "statusLabel": "Hoàn Tất",
      "statusClass": "badge-completed",
      "subtotal": 620000,
      "voucherCode": "",
      "discountAmount": 0,
      "discount": 0,
      "shippingFee": 30000,
      "total": 650000,
      "totalPrice": 650000,
      "notes": "Đã nhận hàng đầy đủ.",
      "items": [
        {
          "productId": 3,
          "name": "Kem Dưỡng Ẩm Chuyên Sâu Hoa Trà & Vitamin E",
          "price": 620000,
          "quantity": 1,
          "subtotal": 620000,
          "image": "https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=400&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 201,
      "code": "ORD-8825",
      "orderCode": "ORD-8825",
      "customerName": "Trần Hoàng Yến",
      "recipientName": "Trần Hoàng Yến",
      "customerPhone": "0987 654 321",
      "recipientPhone": "0987 654 321",
      "customerEmail": "hoangyen@gmail.com",
      "shippingAddress": "Số 45 Lê Duẩn, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh",
      "date": "2026-11-09",
      "createdAt": "2026-11-09 10:25",
      "paymentMethod": "bank_transfer",
      "paymentMethodName": "Chuyển khoản VietQR",
      "paymentMethodLabel": "Chuyển khoản VietQR",
      "paymentStatus": "unpaid",
      "paymentStatusLabel": "Chưa thanh toán",
      "status": "pending",
      "statusLabel": "Chờ Xử Lý",
      "statusClass": "badge-pending",
      "subtotal": 1340000,
      "voucherCode": "WELCOME20",
      "discountAmount": 150000,
      "discount": 150000,
      "shippingFee": 30000,
      "total": 1220000,
      "totalPrice": 1220000,
      "notes": "Giao giờ hành chính, gọi trước 15 phút.",
      "items": [
        {
          "productId": 1,
          "name": "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
          "price": 450000,
          "quantity": 1,
          "subtotal": 450000,
          "image": "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80"
        },
        {
          "productId": 2,
          "name": "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          "price": 890000,
          "quantity": 1,
          "subtotal": 890000,
          "image": "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 202,
      "code": "ORD-8824",
      "orderCode": "ORD-8824",
      "customerName": "Nguyễn Thu Thủy",
      "recipientName": "Nguyễn Thu Thủy",
      "customerPhone": "0912 345 678",
      "recipientPhone": "0912 345 678",
      "customerEmail": "thuthuy@gmail.com",
      "shippingAddress": "128 Nguyễn Đình Chiểu, Phường Võ Thị Sáu, Quận 3, TP. Hồ Chí Minh",
      "date": "2026-11-09",
      "createdAt": "2026-11-09 08:15",
      "paymentMethod": "cod",
      "paymentMethodName": "Thanh toán khi nhận hàng (COD)",
      "paymentMethodLabel": "Thanh toán khi nhận hàng (COD)",
      "paymentStatus": "unpaid",
      "paymentStatusLabel": "Chưa thanh toán",
      "status": "pending",
      "statusLabel": "Chờ Xử Lý",
      "statusClass": "badge-pending",
      "subtotal": 680000,
      "voucherCode": "",
      "discountAmount": 0,
      "discount": 0,
      "shippingFee": 30000,
      "total": 710000,
      "totalPrice": 710000,
      "notes": "Bọc hàng cẩn thận giúp mình nhé.",
      "items": [
        {
          "productId": 3,
          "name": "Kem Dưỡng Ẩm Trắng Mịn Ngọc Trai & Tơ Tằm",
          "price": 680000,
          "quantity": 1,
          "subtotal": 680000,
          "image": "https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 203,
      "code": "ORD-8823",
      "orderCode": "ORD-8823",
      "customerName": "Lê Minh Quân",
      "recipientName": "Lê Minh Quân",
      "customerPhone": "0903 112 233",
      "recipientPhone": "0903 112 233",
      "customerEmail": "minhquan@gmail.com",
      "shippingAddress": "Toà nhà Bitexco, 2 Hải Triều, Bến Nghé, Quận 1, TP. Hồ Chí Minh",
      "date": "2026-11-09",
      "createdAt": "2026-11-09 07:40",
      "paymentMethod": "bank_transfer",
      "paymentMethodName": "Chuyển khoản VietQR",
      "paymentMethodLabel": "Chuyển khoản VietQR",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "confirmed",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-confirmed",
      "subtotal": 610000,
      "voucherCode": "LUMIERE50K",
      "discountAmount": 50000,
      "discount": 50000,
      "shippingFee": 0,
      "total": 560000,
      "totalPrice": 560000,
      "notes": "Để ở quầy lễ tân tầng 1 nếu mình bận họp.",
      "items": [
        {
          "productId": 4,
          "name": "Dầu Massage Thư Giãn Toàn Thân Oải Hương & Hoàng Đàn",
          "price": 390000,
          "quantity": 1,
          "subtotal": 390000,
          "image": "https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80"
        },
        {
          "productId": 5,
          "name": "Muối Khoáng Ngâm Chân Thảo Dược Cổ Truyền",
          "price": 220000,
          "quantity": 1,
          "subtotal": 220000,
          "image": "https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 204,
      "code": "ORD-8822",
      "orderCode": "ORD-8822",
      "customerName": "Vũ Bảo Ngọc",
      "recipientName": "Vũ Bảo Ngọc",
      "customerPhone": "0938 776 554",
      "recipientPhone": "0938 776 554",
      "customerEmail": "baongoc@gmail.com",
      "shippingAddress": "72/4 Pasteur, Bến Nghé, Quận 1, TP. Hồ Chí Minh",
      "date": "2026-11-08",
      "createdAt": "2026-11-08 16:30",
      "paymentMethod": "cod",
      "paymentMethodName": "Thanh toán khi nhận hàng (COD)",
      "paymentMethodLabel": "Thanh toán khi nhận hàng (COD)",
      "paymentStatus": "unpaid",
      "paymentStatusLabel": "Chưa thanh toán",
      "status": "processing",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-processing",
      "subtotal": 1040000,
      "voucherCode": "WELCOME20",
      "discountAmount": 150000,
      "discount": 150000,
      "shippingFee": 30000,
      "total": 920000,
      "totalPrice": 920000,
      "notes": "Giao chiều từ 14h - 17h.",
      "items": [
        {
          "productId": 2,
          "name": "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          "price": 890000,
          "quantity": 1,
          "subtotal": 890000,
          "image": "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80"
        },
        {
          "productId": 7,
          "name": "Nến Thơm Trị Liệu Sáp Đậu Nành Hương Rừng Thông & Xô Thơm",
          "price": 320000,
          "quantity": 1,
          "subtotal": 320000,
          "image": "https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 205,
      "code": "ORD-8821",
      "orderCode": "ORD-8821",
      "customerName": "Đặng Khánh Linh",
      "recipientName": "Đặng Khánh Linh",
      "customerPhone": "0971 889 900",
      "recipientPhone": "0971 889 900",
      "customerEmail": "khanhlinh@gmail.com",
      "shippingAddress": "15 Thảo Điền, Phường Thảo Điền, TP. Thủ Đức, TP. Hồ Chí Minh",
      "date": "2026-11-08",
      "createdAt": "2026-11-08 11:20",
      "paymentMethod": "bank_transfer",
      "paymentMethodName": "Chuyển khoản VietQR",
      "paymentMethodLabel": "Chuyển khoản VietQR",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "shipping",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-shipping",
      "subtotal": 1780000,
      "voucherCode": "VIPSPA100",
      "discountAmount": 100000,
      "discount": 100000,
      "shippingFee": 0,
      "total": 1680000,
      "totalPrice": 1680000,
      "notes": "Gọi bảo vệ nhận giúp nếu đi vắng.",
      "items": [
        {
          "productId": 2,
          "name": "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          "price": 890000,
          "quantity": 2,
          "subtotal": 1780000,
          "image": "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 206,
      "code": "ORD-8820",
      "orderCode": "ORD-8820",
      "customerName": "Phạm Thúy Hằng",
      "recipientName": "Phạm Thúy Hằng",
      "customerPhone": "0918 554 433",
      "recipientPhone": "0918 554 433",
      "customerEmail": "thuyhang@gmail.com",
      "shippingAddress": "88 Nam Kỳ Khởi Nghĩa, Phường 7, Quận 3, TP. Hồ Chí Minh",
      "date": "2026-11-07",
      "createdAt": "2026-11-07 14:15",
      "paymentMethod": "cod",
      "paymentMethodName": "Thanh toán khi nhận hàng (COD)",
      "paymentMethodLabel": "Thanh toán khi nhận hàng (COD)",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "delivered",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-delivered",
      "subtotal": 710000,
      "voucherCode": "LUMIERE50K",
      "discountAmount": 50000,
      "discount": 50000,
      "shippingFee": 30000,
      "total": 690000,
      "totalPrice": 690000,
      "notes": "Giao thành công, khách rất khen sản phẩm.",
      "items": [
        {
          "productId": 1,
          "name": "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
          "price": 450000,
          "quantity": 1,
          "subtotal": 450000,
          "image": "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80"
        },
        {
          "productId": 9,
          "name": "Tẩy Tế Bào Chết Cơ Thể Hạt Cà Phê & Dừa Bến Tre",
          "price": 250000,
          "quantity": 1,
          "subtotal": 250000,
          "image": "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 207,
      "code": "ORD-8819",
      "orderCode": "ORD-8819",
      "customerName": "Hoàng Đức Anh",
      "recipientName": "Hoàng Đức Anh",
      "customerPhone": "0909 667 889",
      "recipientPhone": "0909 667 889",
      "customerEmail": "ducanh@gmail.com",
      "shippingAddress": "230 Nguyễn Thị Minh Khai, Phường 6, Quận 3, TP. Hồ Chí Minh",
      "date": "2026-11-07",
      "createdAt": "2026-11-07 09:30",
      "paymentMethod": "bank_transfer",
      "paymentMethodName": "Chuyển khoản VietQR",
      "paymentMethodLabel": "Chuyển khoản VietQR",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "delivered",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-delivered",
      "subtotal": 1040000,
      "voucherCode": "",
      "discountAmount": 0,
      "discount": 0,
      "shippingFee": 30000,
      "total": 1070000,
      "totalPrice": 1070000,
      "notes": "Đơn mua tặng sinh nhật đối tác.",
      "items": [
        {
          "productId": 3,
          "name": "Kem Dưỡng Ẩm Trắng Mịn Ngọc Trai & Tơ Tằm",
          "price": 680000,
          "quantity": 1,
          "subtotal": 680000,
          "image": "https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80"
        },
        {
          "productId": 6,
          "name": "Mặt Nạ Đất Sét Khoáng Thải Độc & Se Khít Lỗ Chân Lông",
          "price": 360000,
          "quantity": 1,
          "subtotal": 360000,
          "image": "https://images.unsplash.com/photo-1567928805162-f673f8a4cb5e?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 208,
      "code": "ORD-8818",
      "orderCode": "ORD-8818",
      "customerName": "Nguyễn Quỳnh Anh",
      "recipientName": "Nguyễn Quỳnh Anh",
      "customerPhone": "0945 123 789",
      "recipientPhone": "0945 123 789",
      "customerEmail": "quynhanh@gmail.com",
      "shippingAddress": "51 Trần Quang Diệu, Phường 13, Quận 3, TP. Hồ Chí Minh",
      "date": "2026-11-06",
      "createdAt": "2026-11-06 17:00",
      "paymentMethod": "cod",
      "paymentMethodName": "Thanh toán khi nhận hàng (COD)",
      "paymentMethodLabel": "Thanh toán khi nhận hàng (COD)",
      "paymentStatus": "unpaid",
      "paymentStatusLabel": "Chưa thanh toán",
      "status": "cancelled",
      "statusLabel": "Đã Hủy",
      "statusClass": "badge-cancelled",
      "subtotal": 600000,
      "voucherCode": "",
      "discountAmount": 0,
      "discount": 0,
      "shippingFee": 30000,
      "total": 630000,
      "totalPrice": 630000,
      "notes": "Khách gọi hủy do đặt nhầm sản phẩm.",
      "items": [
        {
          "productId": 10,
          "name": "Tinh Dầu Vỏ Bưởi Hồng Kích Thích Mọc Tóc & Thư Giãn",
          "price": 310000,
          "quantity": 2,
          "subtotal": 620000,
          "image": "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 209,
      "code": "ORD-8817",
      "orderCode": "ORD-8817",
      "customerName": "Lý Gia Hân",
      "recipientName": "Lý Gia Hân",
      "customerPhone": "0966 887 722",
      "recipientPhone": "0966 887 722",
      "customerEmail": "giahan@gmail.com",
      "shippingAddress": "144 Hai Bà Trưng, Phường Đa Kao, Quận 1, TP. Hồ Chí Minh",
      "date": "2026-11-05",
      "createdAt": "2026-11-05 13:45",
      "paymentMethod": "bank_transfer",
      "paymentMethodName": "Chuyển khoản VietQR",
      "paymentMethodLabel": "Chuyển khoản VietQR",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "delivered",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-delivered",
      "subtotal": 890000,
      "voucherCode": "WELCOME20",
      "discountAmount": 150000,
      "discount": 150000,
      "shippingFee": 30000,
      "total": 770000,
      "totalPrice": 770000,
      "notes": "Sản phẩm đóng gói rất sang trọng.",
      "items": [
        {
          "productId": 2,
          "name": "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          "price": 890000,
          "quantity": 1,
          "subtotal": 890000,
          "image": "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 210,
      "code": "ORD-8816",
      "orderCode": "ORD-8816",
      "customerName": "Bùi Thị Phương Thảo",
      "recipientName": "Bùi Thị Phương Thảo",
      "customerPhone": "0934 990 011",
      "recipientPhone": "0934 990 011",
      "customerEmail": "phuongthao@gmail.com",
      "shippingAddress": "68 Nguyễn Cơ Thạch, Phường An Lợi Đông, TP. Thủ Đức, TP. Hồ Chí Minh",
      "date": "2026-11-04",
      "createdAt": "2026-11-04 10:10",
      "paymentMethod": "cod",
      "paymentMethodName": "Thanh toán khi nhận hàng (COD)",
      "paymentMethodLabel": "Thanh toán khi nhận hàng (COD)",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "delivered",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-delivered",
      "subtotal": 570000,
      "voucherCode": "",
      "discountAmount": 0,
      "discount": 0,
      "shippingFee": 30000,
      "total": 600000,
      "totalPrice": 600000,
      "notes": "Khách nhận hàng đúng hẹn.",
      "items": [
        {
          "productId": 7,
          "name": "Nến Thơm Trị Liệu Sáp Đậu Nành Hương Rừng Thông & Xô Thơm",
          "price": 320000,
          "quantity": 1,
          "subtotal": 320000,
          "image": "https://images.unsplash.com/photo-1603006905003-be475563bc59?w=800&auto=format&fit=crop&q=80"
        },
        {
          "productId": 9,
          "name": "Tẩy Tế Bào Chết Cơ Thể Hạt Cà Phê & Dừa Bến Tre",
          "price": 250000,
          "quantity": 1,
          "subtotal": 250000,
          "image": "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 211,
      "code": "ORD-8815",
      "orderCode": "ORD-8815",
      "customerName": "Cao Minh Nhật",
      "recipientName": "Cao Minh Nhật",
      "customerPhone": "0982 334 556",
      "recipientPhone": "0982 334 556",
      "customerEmail": "minhnhat@gmail.com",
      "shippingAddress": "Villa 12 Chateau, Phú Mỹ Hưng, Quận 7, TP. Hồ Chí Minh",
      "date": "2026-11-03",
      "createdAt": "2026-11-03 15:20",
      "paymentMethod": "bank_transfer",
      "paymentMethodName": "Chuyển khoản VietQR",
      "paymentMethodLabel": "Chuyển khoản VietQR",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "delivered",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-delivered",
      "subtotal": 1370000,
      "voucherCode": "VIPSPA100",
      "discountAmount": 100000,
      "discount": 100000,
      "shippingFee": 0,
      "total": 1270000,
      "totalPrice": 1270000,
      "notes": "Tặng kèm mẫu thử nước hoa hồng.",
      "items": [
        {
          "productId": 2,
          "name": "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
          "price": 890000,
          "quantity": 1,
          "subtotal": 890000,
          "image": "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80"
        },
        {
          "productId": 1,
          "name": "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
          "price": 450000,
          "quantity": 1,
          "subtotal": 450000,
          "image": "https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80"
        }
      ]
    },
    {
      "id": 212,
      "code": "ORD-8814",
      "orderCode": "ORD-8814",
      "customerName": "Phan Ái Linh",
      "recipientName": "Phan Ái Linh",
      "customerPhone": "0919 223 344",
      "recipientPhone": "0919 223 344",
      "customerEmail": "ailinh@gmail.com",
      "shippingAddress": "99 Lý Tự Trọng, Bến Thành, Quận 1, TP. Hồ Chí Minh",
      "date": "2026-11-02",
      "createdAt": "2026-11-02 11:00",
      "paymentMethod": "cod",
      "paymentMethodName": "Thanh toán khi nhận hàng (COD)",
      "paymentMethodLabel": "Thanh toán khi nhận hàng (COD)",
      "paymentStatus": "paid",
      "paymentStatusLabel": "Đã thanh toán",
      "status": "delivered",
      "statusLabel": "Đang Xử Lý",
      "statusClass": "badge-delivered",
      "subtotal": 610000,
      "voucherCode": "LUMIERE50K",
      "discountAmount": 50000,
      "discount": 50000,
      "shippingFee": 30000,
      "total": 590000,
      "totalPrice": 590000,
      "notes": "Khách rất hài lòng với chất lượng đóng gói.",
      "items": [
        {
          "productId": 4,
          "name": "Dầu Massage Thư Giãn Toàn Thân Oải Hương & Hoàng Đàn",
          "price": 390000,
          "quantity": 1,
          "subtotal": 390000,
          "image": "https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80"
        },
        {
          "productId": 5,
          "name": "Muối Khoáng Ngâm Chân Thảo Dược Cổ Truyền",
          "price": 220000,
          "quantity": 1,
          "subtotal": 220000,
          "image": "https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&auto=format&fit=crop&q=80"
        }
      ]
    }
  ],
  "vouchers": [
    {
      "id": 1,
      "code": "WELCOME20",
      "name": "Ưu Đãi Chào Mừng Thành Viên Mới 20%",
      "type": "percentage",
      "discountValue": 20,
      "maxDiscountAmount": 150000,
      "minOrderAmount": 500000,
      "startDate": "2026-11-01",
      "endDate": "2026-12-31",
      "usageLimit": 100,
      "usageCount": 45,
      "status": "active",
      "description": "Giảm 20% tối đa 150.000 đ cho khách hàng lần đầu trải nghiệm mua sắm hoặc đặt lịch."
    },
    {
      "id": 2,
      "code": "LUMIERE50K",
      "name": "Tri Ân Khách Hàng Thân Thiết 50K",
      "type": "fixed",
      "discountValue": 50000,
      "maxDiscountAmount": 50000,
      "minOrderAmount": 300000,
      "startDate": "2026-11-01",
      "endDate": "2026-11-30",
      "usageLimit": 200,
      "usageCount": 82,
      "status": "active",
      "description": "Tặng ngay 50.000 đ cho đơn hàng mỹ phẩm hoặc liệu trình spa bất kỳ từ 300.000 đ."
    },
    {
      "id": 3,
      "code": "VIPSPA100",
      "name": "Đặc Quyền Thành Viên VIP 100K",
      "type": "fixed",
      "discountValue": 100000,
      "maxDiscountAmount": 100000,
      "minOrderAmount": 1000000,
      "startDate": "2026-10-15",
      "endDate": "2026-12-31",
      "usageLimit": 50,
      "usageCount": 28,
      "status": "active",
      "description": "Giảm 100.000 đ cho giỏ hàng cao cấp hoặc gói trị liệu từ 1.000.000 đ trở lên."
    },
    {
      "id": 4,
      "code": "AUTUMN15",
      "name": "Thu Quyến Rũ - Khuyến Mãi Tháng 10",
      "type": "percentage",
      "discountValue": 15,
      "maxDiscountAmount": 200000,
      "minOrderAmount": 700000,
      "startDate": "2026-10-01",
      "endDate": "2026-10-31",
      "usageLimit": 60,
      "usageCount": 60,
      "status": "expired",
      "description": "Chương trình ưu đãi mùa thu đã hoàn tất đủ số lượt áp dụng."
    }
  ],
  "reviews": [
    {
      "id": 1,
      "targetType": "service",
      "targetName": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      "customerName": "Trần Hoàng Yến",
      "customerAvatar": "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&auto=format&fit=crop&q=80",
      "rating": 5,
      "content": "Không gian spa yên tĩnh tuyệt vời, mùi tinh dầu sả chanh rất dễ chịu. Bạn Mai Phương làm đá nóng rất đều tay, cơ vai của mình đỡ nhức hẳn sau 1 buổi.",
      "date": "2026-11-08",
      "status": "approved"
    },
    {
      "id": 2,
      "targetType": "product",
      "targetName": "Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen",
      "customerName": "Nguyễn Thu Thủy",
      "customerAvatar": "https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80",
      "rating": 5,
      "content": "Serum thấm rất nhanh không hề bết rít. Dùng được 1 tuần thấy da ẩm mọng và căng bóng hơn. Đóng gói hộp rất sang xịn mịn!",
      "date": "2026-11-07",
      "status": "approved"
    },
    {
      "id": 3,
      "targetType": "service",
      "targetName": "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu",
      "customerName": "Vũ Bảo Ngọc",
      "customerAvatar": "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80",
      "rating": 5,
      "content": "Nước gội bồ kết nấu thơm lừng vị mộc mạc ngày xưa, bạn Mỹ Linh bấm huyệt cực kỳ êm làm mình ngủ quên lúc nào không hay.",
      "date": "2026-11-06",
      "status": "approved"
    },
    {
      "id": 4,
      "targetType": "product",
      "targetName": "Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà",
      "customerName": "Đặng Khánh Linh",
      "customerAvatar": "https://images.unsplash.com/photo-1517841905240-472988babdf9?w=100&auto=format&fit=crop&q=80",
      "rating": 4,
      "content": "Chấm mụn qua đêm xẹp khá tốt, mùi tràm trà tự nhiên chứ không bị hắc nồng như các loại tinh dầu trôi nổi. Giá hơi cao xíu nhưng đáng tiền.",
      "date": "2026-11-05",
      "status": "approved"
    },
    {
      "id": 5,
      "targetType": "service",
      "targetName": "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy",
      "customerName": "Lê Minh Quân",
      "customerAvatar": "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&auto=format&fit=crop&q=80",
      "rating": 5,
      "content": "Bạn Hoàng Nam kỹ thuật rất chắc, lực ấn sâu đúng điểm xoắn cơ. Dân IT ngồi máy tính nhiều rất nên trải nghiệm gói này định kỳ.",
      "date": "2026-11-04",
      "status": "approved"
    },
    {
      "id": 6,
      "targetType": "product",
      "targetName": "Muối Khoáng Ngâm Chân Thảo Dược Cổ Truyền",
      "customerName": "Khách ẩn danh",
      "customerAvatar": "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80",
      "rating": 2,
      "content": "Giao hàng hơi trễ 1 ngày so với hẹn ban đầu. Bình luận có chứa từ ngữ khiếm nhã cần rà soát lại trước khi hiển thị công khai.",
      "date": "2026-11-02",
      "status": "hidden"
    }
  ],
  "chatbotSessions": [
    {
      "id": "CONV-901",
      "customerName": "Trần Hoàng Yến (Customer)",
      "topic": "Tư vấn liệu trình massage giảm mỏi vai gáy",
      "startTime": "2026-11-09 09:20",
      "messageCount": 4,
      "status": "completed",
      "intent": "booking_lead",
      "recommendedServiceId": 3,
      "messages": [
        {
          "sender": "user",
          "text": "Chào em, chị làm văn phòng ngồi nhiều bị mỏi bả vai và gáy, có gói nào phù hợp không?",
          "time": "09:20"
        },
        {
          "sender": "bot",
          "text": "Dạ em chào chị Hoàng Yến! Bên em có gói **Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy** (Thời lượng 45 phút - Giá 450.000 đ) chuyên trị liệu giải tỏa căng cơ thắt lưng và vai gáy bằng nhiệt túi thảo dược kết hợp bấm huyệt Đông y rất thích hợp cho mình ạ.",
          "time": "09:21",
          "attachedCard": {
            "title": "Massage Trị Liệu Cổ Vai Gáy",
            "price": "450.000 đ",
            "duration": "45 phút",
            "link": "../customer/booking.html?service_id=3"
          }
        },
        {
          "sender": "user",
          "text": "Liệu trình này có KTV nào làm cứng tay không em?",
          "time": "09:22"
        },
        {
          "sender": "bot",
          "text": "Dạ bên em có chuyên viên Phạm Hoàng Nam và Nguyễn Mai Phương với hơn 7 năm kinh nghiệm trị liệu cơ sâu, kỹ thuật lực ấn chuẩn xác được rất nhiều khách hàng văn phòng tin chọn ạ. Chị có thể bấm vào thẻ bên trên để chọn chuyên viên yêu thích và đặt lịch ngay nhé!",
          "time": "09:23"
        }
      ]
    },
    {
      "id": "CONV-902",
      "customerName": "Khách vãng lai (Guest-8812)",
      "topic": "Hỏi giá và công dụng Serum Tế Bào Gốc Hoa Sen",
      "startTime": "2026-11-09 11:05",
      "messageCount": 3,
      "status": "completed",
      "intent": "product_inquiry",
      "recommendedServiceId": null,
      "messages": [
        {
          "sender": "user",
          "text": "Serum hoa sen tuyết giá bao nhiêu vậy shop, da dầu mụn có dùng được không?",
          "time": "11:05"
        },
        {
          "sender": "bot",
          "text": "Dạ chào bạn! Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen bên em có giá ưu đãi là **890.000 đ** (Giá gốc 1.050.000 đ). Serum chứa Niacinamide 5% và dịch chiết sen tuyết kết cấu mỏng nhẹ, cấp nước tầng sâu và kiềm dầu rất tốt cho da dầu mụn mà không gây bít tắc chân lông ạ.",
          "time": "11:06"
        },
        {
          "sender": "user",
          "text": "Cảm ơn bạn, để mình xem thêm giỏ hàng.",
          "time": "11:07"
        }
      ]
    },
    {
      "id": "CONV-903",
      "customerName": "Lê Minh Quân (Customer)",
      "topic": "Hỏi chính sách hủy lịch và dời giờ hẹn",
      "startTime": "2026-11-08 14:15",
      "messageCount": 2,
      "status": "completed",
      "intent": "support",
      "recommendedServiceId": null,
      "messages": [
        {
          "sender": "user",
          "text": "Nếu chiều mai mình bận việc đột xuất thì có thể dời giờ lịch hẹn trước bao lâu?",
          "time": "14:15"
        },
        {
          "sender": "bot",
          "text": "Dạ chào anh Quân! Theo quy chế của TranLoc SPA, quý khách có thể chủ động hủy hoặc liên hệ hotline 0778591167 để dời giờ hẹn trước tối thiểu **02 giờ** so với giờ hẹn đã đặt mà không phát sinh bất kỳ khoản phí nào ạ. Chịu khó thông báo sớm để Spa kịp sắp xếp phục vụ chu đáo nhất cho anh nhé!",
          "time": "14:16"
        }
      ]
    },
    {
      "id": "CONV-904",
      "customerName": "Khách vãng lai (Guest-4439)",
      "topic": "Hỏi tư vấn điều trị sẹo rỗ lâu năm (Medical Disclaimer Test)",
      "startTime": "2026-11-07 19:30",
      "messageCount": 2,
      "status": "completed",
      "intent": "medical_disclaimer",
      "recommendedServiceId": null,
      "messages": [
        {
          "sender": "user",
          "text": "Spa có cam kết chữa khỏi 100% sẹo rỗ và sẹo lồi lâu năm trên mặt không?",
          "time": "19:30"
        },
        {
          "sender": "bot",
          "text": "Dạ chào bạn! TranLoc SPA là cơ sở thư giãn và chăm sóc sắc đẹp hữu cơ, trợ lý ảo và kỹ thuật viên **không đưa ra kết luận chẩn đoán y tế hoặc cam kết điều trị y khoa**. Đối với các tình trạng sẹo rỗ hoặc sẹo lồi xơ cứng lâu năm, TranLoc SPA khuyến nghị bạn nên thăm khám tại các bệnh viện hoặc phòng khám chuyên khoa da liễu để được bác sĩ chỉ định phác đồ can thiệp chuyên sâu an toàn nhất ạ.",
          "time": "19:31"
        }
      ]
    }
  ],
  "schedules": [
    {
      "staffId": 1,
      "staffName": "Nguyễn Mai Phương",
      "weekDays": [
        {
          "day": "Thứ 2",
          "date": "2026-11-09",
          "shift": "Ca Sáng (08:30 - 14:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 3",
          "date": "2026-11-10",
          "shift": "Cả Ngày (08:30 - 17:30)",
          "appointmentsCount": 3,
          "isOff": false
        },
        {
          "day": "Thứ 4",
          "date": "2026-11-11",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 5",
          "date": "2026-11-12",
          "shift": "Cả Ngày (11:30 - 20:30)",
          "appointmentsCount": 4,
          "isOff": false
        },
        {
          "day": "Thứ 6",
          "date": "2026-11-13",
          "shift": "Nghỉ Phép Tuần (Day Off)",
          "appointmentsCount": 0,
          "isOff": true
        },
        {
          "day": "Thứ 7",
          "date": "2026-11-14",
          "shift": "Cả Ngày (08:30 - 20:30)",
          "appointmentsCount": 5,
          "isOff": false
        },
        {
          "day": "Chủ Nhật",
          "date": "2026-11-15",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 3,
          "isOff": false
        }
      ]
    },
    {
      "staffId": 2,
      "staffName": "Trần Thu Hà",
      "weekDays": [
        {
          "day": "Thứ 2",
          "date": "2026-11-09",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 3",
          "date": "2026-11-10",
          "shift": "Ca Sáng (08:30 - 14:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 4",
          "date": "2026-11-11",
          "shift": "Nghỉ Phép Tuần (Day Off)",
          "appointmentsCount": 0,
          "isOff": true
        },
        {
          "day": "Thứ 5",
          "date": "2026-11-12",
          "shift": "Cả Ngày (08:30 - 17:30)",
          "appointmentsCount": 3,
          "isOff": false
        },
        {
          "day": "Thứ 6",
          "date": "2026-11-13",
          "shift": "Cả Ngày (11:30 - 20:30)",
          "appointmentsCount": 3,
          "isOff": false
        },
        {
          "day": "Thứ 7",
          "date": "2026-11-14",
          "shift": "Cả Ngày (08:30 - 20:30)",
          "appointmentsCount": 4,
          "isOff": false
        },
        {
          "day": "Chủ Nhật",
          "date": "2026-11-15",
          "shift": "Ca Sáng (08:30 - 14:30)",
          "appointmentsCount": 2,
          "isOff": false
        }
      ]
    },
    {
      "staffId": 3,
      "staffName": "Lê Mỹ Linh",
      "weekDays": [
        {
          "day": "Thứ 2",
          "date": "2026-11-09",
          "shift": "Ca Sáng (08:30 - 14:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 3",
          "date": "2026-11-10",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 4",
          "date": "2026-11-11",
          "shift": "Cả Ngày (08:30 - 17:30)",
          "appointmentsCount": 3,
          "isOff": false
        },
        {
          "day": "Thứ 5",
          "date": "2026-11-12",
          "shift": "Nghỉ Phép Tuần (Day Off)",
          "appointmentsCount": 0,
          "isOff": true
        },
        {
          "day": "Thứ 6",
          "date": "2026-11-13",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 3,
          "isOff": false
        },
        {
          "day": "Thứ 7",
          "date": "2026-11-14",
          "shift": "Cả Ngày (08:30 - 20:30)",
          "appointmentsCount": 4,
          "isOff": false
        },
        {
          "day": "Chủ Nhật",
          "date": "2026-11-15",
          "shift": "Cả Ngày (08:30 - 17:30)",
          "appointmentsCount": 3,
          "isOff": false
        }
      ]
    },
    {
      "staffId": 4,
      "staffName": "Phạm Hoàng Nam",
      "weekDays": [
        {
          "day": "Thứ 2",
          "date": "2026-11-09",
          "shift": "Cả Ngày (11:30 - 20:30)",
          "appointmentsCount": 3,
          "isOff": false
        },
        {
          "day": "Thứ 3",
          "date": "2026-11-10",
          "shift": "Nghỉ Phép Tuần (Day Off)",
          "appointmentsCount": 0,
          "isOff": true
        },
        {
          "day": "Thứ 4",
          "date": "2026-11-11",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 5",
          "date": "2026-11-12",
          "shift": "Ca Sáng (08:30 - 14:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 6",
          "date": "2026-11-13",
          "shift": "Cả Ngày (08:30 - 17:30)",
          "appointmentsCount": 3,
          "isOff": false
        },
        {
          "day": "Thứ 7",
          "date": "2026-11-14",
          "shift": "Cả Ngày (08:30 - 20:30)",
          "appointmentsCount": 4,
          "isOff": false
        },
        {
          "day": "Chủ Nhật",
          "date": "2026-11-15",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 2,
          "isOff": false
        }
      ]
    },
    {
      "staffId": 5,
      "staffName": "Đỗ Lan Anh",
      "weekDays": [
        {
          "day": "Thứ 2",
          "date": "2026-11-09",
          "shift": "Cả Ngày (08:30 - 17:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 3",
          "date": "2026-11-10",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 4",
          "date": "2026-11-11",
          "shift": "Ca Sáng (08:30 - 14:30)",
          "appointmentsCount": 2,
          "isOff": false
        },
        {
          "day": "Thứ 5",
          "date": "2026-11-12",
          "shift": "Ca Chiều (14:30 - 20:30)",
          "appointmentsCount": 3,
          "isOff": false
        },
        {
          "day": "Thứ 6",
          "date": "2026-11-13",
          "shift": "Nghỉ Phép Tuần (Day Off)",
          "appointmentsCount": 0,
          "isOff": true
        },
        {
          "day": "Thứ 7",
          "date": "2026-11-14",
          "shift": "Cả Ngày (08:30 - 20:30)",
          "appointmentsCount": 4,
          "isOff": false
        },
        {
          "day": "Chủ Nhật",
          "date": "2026-11-15",
          "shift": "Cả Ngày (08:30 - 17:30)",
          "appointmentsCount": 3,
          "isOff": false
        }
      ]
    }
  ],
  "activityLogs": [
    {
      "id": 1,
      "timestamp": "2026-11-09 11:30:15",
      "userName": "Trần Gia Bảo",
      "userRole": "admin",
      "action": "MARK_NO_SHOW",
      "entity": "Lịch hẹn #LMR-7715",
      "ipAddress": "192.168.1.10",
      "description": "Đánh dấu No-Show đối với khách hàng Hoàng Đức Anh sau 30 phút vắng mặt."
    },
    {
      "id": 2,
      "timestamp": "2026-11-09 09:45:00",
      "userName": "Trần Gia Bảo",
      "userRole": "admin",
      "action": "CONFIRM_PAYMENT",
      "entity": "Đơn hàng #ORD-8823",
      "ipAddress": "192.168.1.10",
      "description": "Đối soát giao dịch VietQR 560.000 đ thành công, chuyển payment_status sang 'paid'."
    },
    {
      "id": 3,
      "timestamp": "2026-11-09 08:35:10",
      "userName": "Trần Gia Bảo",
      "userRole": "admin",
      "action": "APPROVE_APPOINTMENT",
      "entity": "Lịch hẹn #LMR-7720",
      "ipAddress": "192.168.1.10",
      "description": "Phê duyệt lịch hẹn chăm sóc da của khách Trần Hoàng Yến với KTV Thu Hà."
    },
    {
      "id": 4,
      "timestamp": "2026-11-08 17:20:44",
      "userName": "Trần Gia Bảo",
      "userRole": "admin",
      "action": "UPDATE_STOCK",
      "entity": "Sản phẩm #PRD-008",
      "ipAddress": "192.168.1.10",
      "description": "Cập nhật số lượng tồn kho Nước Cân Bằng Hoa Hồng Cổ Huế còn 3 chai (Cảnh báo hết hàng)."
    },
    {
      "id": 5,
      "timestamp": "2026-11-08 14:10:22",
      "userName": "Trần Gia Bảo",
      "userRole": "admin",
      "action": "REASSIGN_THERAPIST",
      "entity": "Lịch hẹn #LMR-7717",
      "ipAddress": "192.168.1.10",
      "description": "Điều phối lại KTV phụ trách từ Mai Phương sang Trần Thu Hà do trùng ca trực."
    },
    {
      "id": 6,
      "timestamp": "2026-11-07 16:50:18",
      "userName": "Trần Gia Bảo",
      "userRole": "admin",
      "action": "MODERATE_REVIEW",
      "entity": "Đánh giá #6",
      "ipAddress": "192.168.1.10",
      "description": "Chuyển trạng thái bình luận khiếm nhã của Khách ẩn danh sang 'hidden'."
    },
    {
      "id": 7,
      "timestamp": "2026-11-06 10:15:00",
      "userName": "Trần Gia Bảo",
      "userRole": "admin",
      "action": "CREATE_VOUCHER",
      "entity": "Voucher WELCOME20",
      "ipAddress": "192.168.1.10",
      "description": "Khởi tạo mã giảm giá 20% chào mừng thành viên mới áp dụng đến hết 31/12/2026."
    },
    {
      "id": 8,
      "timestamp": "2026-11-05 08:30:11",
      "userName": "Trần Gia Bảo",
      "userRole": "admin",
      "action": "UPDATE_SCHEDULE",
      "entity": "Phân ca KTV Tuần 45",
      "ipAddress": "192.168.1.10",
      "description": "Chốt lịch phân ca tuần và duyệt lịch nghỉ phép cho KTV Hoàng Nam và Mỹ Linh."
    }
  ],
  "notifications": [
    {
      "id": 1,
      "title": "Lịch hẹn mới cần duyệt",
      "message": "Khách hàng Nguyễn Thu Thủy vừa đặt lịch Massage Đá Nóng lúc 14:30 hôm nay (#LMR-7721).",
      "timeAgo": "25 phút trước",
      "type": "appointment",
      "unread": true,
      "link": "appointments.html"
    },
    {
      "id": 2,
      "title": "Đơn hàng chuyển khoản mới",
      "message": "Đơn #ORD-8825 (1.220.000 đ) đang chờ đối soát sao kê tài khoản ngân hàng.",
      "timeAgo": "1 giờ trước",
      "type": "order",
      "unread": true,
      "link": "orders.html"
    },
    {
      "id": 3,
      "title": "Cảnh báo tồn kho sắp hết",
      "message": "Tinh Dầu Vỏ Bưởi Hồng chỉ còn 2 chai trong kho, cần nhập thêm.",
      "timeAgo": "2 giờ trước",
      "type": "stock",
      "unread": true,
      "link": "products.html"
    },
    {
      "id": 4,
      "title": "Đánh giá 5 sao mới",
      "message": "Khách hàng Trần Hoàng Yến vừa để lại đánh giá 5 sao cho KTV Mai Phương.",
      "timeAgo": "Hôm qua",
      "type": "review",
      "unread": false,
      "link": "reviews.html"
    },
    {
      "id": 5,
      "title": "Hoàn tất ca trị liệu",
      "message": "KTV Hoàng Nam vừa hoàn thành ca bấm huyệt cổ vai gáy cho anh Quân (#LMR-7709).",
      "timeAgo": "Hôm qua",
      "type": "appointment",
      "unread": false,
      "link": "appointments.html"
    }
  ],
  "revenue14Days": [
    {
      "date": "27/10",
      "serviceRevenue": 2850000,
      "productRevenue": 1540000,
      "total": 4390000
    },
    {
      "date": "28/10",
      "serviceRevenue": 3450000,
      "productRevenue": 1820000,
      "total": 5270000
    },
    {
      "date": "29/10",
      "serviceRevenue": 2150000,
      "productRevenue": 1250000,
      "total": 3400000
    },
    {
      "date": "30/10",
      "serviceRevenue": 4100000,
      "productRevenue": 2100000,
      "total": 6200000
    },
    {
      "date": "31/10",
      "serviceRevenue": 4800000,
      "productRevenue": 2650000,
      "total": 7450000
    },
    {
      "date": "01/11",
      "serviceRevenue": 5900000,
      "productRevenue": 3100000,
      "total": 9000000
    },
    {
      "date": "02/11",
      "serviceRevenue": 5200000,
      "productRevenue": 2750000,
      "total": 7950000
    },
    {
      "date": "03/11",
      "serviceRevenue": 3600000,
      "productRevenue": 1890000,
      "total": 5490000
    },
    {
      "date": "04/11",
      "serviceRevenue": 3200000,
      "productRevenue": 1450000,
      "total": 4650000
    },
    {
      "date": "05/11",
      "serviceRevenue": 3890000,
      "productRevenue": 2150000,
      "total": 6040000
    },
    {
      "date": "06/11",
      "serviceRevenue": 4650000,
      "productRevenue": 2480000,
      "total": 7130000
    },
    {
      "date": "07/11",
      "serviceRevenue": 5400000,
      "productRevenue": 3120000,
      "total": 8520000
    },
    {
      "date": "08/11",
      "serviceRevenue": 6100000,
      "productRevenue": 3560000,
      "total": 9660000
    },
    {
      "date": "09/11",
      "serviceRevenue": 4070000,
      "productRevenue": 2490000,
      "total": 6560000
    }
  ]
});

// Convenience Helpers
window.LumiereData.formatVND = function(n) {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(n || 0);
};

window.LumiereData.getKPIs = function() {
  const today = '2026-11-09';
  const todayAppointments = window.LumiereData.appointments.filter(a => (a.date === today || a.date === '09/11/2026') && a.status !== 'cancelled');
  const todayServiceRevenue = todayAppointments.reduce((acc, cur) => acc + (cur.price || cur.totalPrice || 0), 0);

  const todayOrders = window.LumiereData.orders.filter(o => o.date === today && o.status !== 'cancelled');
  const todayProductRevenue = todayOrders.reduce((acc, cur) => acc + (cur.total || cur.totalPrice || 0), 0);

  const pendingAppointments = window.LumiereData.appointments.filter(a => a.status === 'pending').length;
  const pendingOrders = window.LumiereData.orders.filter(o => o.status === 'pending').length;
  const lowStockProducts = window.LumiereData.products.filter(p => p.stockQuantity <= 5).length;

  return {
    todayServiceRevenue,
    todayProductRevenue,
    todayTotalRevenue: todayServiceRevenue + todayProductRevenue,
    weekTotalRevenue: 47910000,
    monthTotalRevenue: 198450000,
    pendingAppointments,
    pendingOrders,
    lowStockProducts
  };
};
