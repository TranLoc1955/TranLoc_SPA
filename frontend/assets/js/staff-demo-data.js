/**
 * ==========================================================================
 * LUMIÈRE SPA — STAFF PORTAL DEMO DATA
 * Strict adherence to docs/01_REQUIREMENTS.md & docs/03_SITEMAP_WIREFRAME.md
 * ==========================================================================
 */

window.LumiereStaffData = window.LumiereStaffData || {
  // Current logged in Staff Persona
  currentStaff: {
    id: 1,
    name: "Nguyễn Mai Phương",
    title: "Chuyên Viên Massage Trị Liệu Cấp Cao",
    role: "staff",
    avatar: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80",
    phone: "0903 123 456",
    email: "maiphuong@lumiere.vn",
    experience: "7 năm kinh nghiệm",
    bio: "Chuyên gia về trị liệu đau mỏi cơ sâu, kỹ thuật bấm huyệt Đông y chuẩn xác kết hợp năng lượng chữa lành nhẹ nhàng.",
    specialties: [
      "Massage Trị Liệu Đá Nóng",
      "Massage Cổ Vai Gáy Chuyên Sâu",
      "Gội Đầu Dưỡng Sinh Thảo Mộc",
      "Liệu Pháp Hương Thơm (Aromatherapy)"
    ],
    rating: 5.0,
    reviewCount: 142,
    todayShift: {
      date: "Thứ Tư, 11/11/2026",
      shiftName: "Ca Sáng Tiêu Chuẩn",
      time: "08:30 – 17:30",
      status: "active",
      statusText: "Đang trong ca trực",
      room: "Phòng VIP 02 (Trị Liệu Thảo Mộc)",
      assignedStation: "Tầng 2 - Khu Trị Liệu Thân Thể"
    }
  },

  // 7-day Working Schedule (Weekly View)
  weeklySchedule: [
    {
      date: "2026-11-09",
      dayName: "Thứ Hai",
      displayDate: "09/11",
      isWorking: true,
      shift: "08:30 – 17:30 (Ca Sáng)",
      room: "Phòng VIP 02",
      appointmentCount: 3,
      isToday: false
    },
    {
      date: "2026-11-10",
      dayName: "Thứ Ba",
      displayDate: "10/11",
      isWorking: true,
      shift: "08:30 – 17:30 (Ca Sáng)",
      room: "Phòng VIP 02",
      appointmentCount: 4,
      isToday: false
    },
    {
      date: "2026-11-11",
      dayName: "Thứ Tư",
      displayDate: "11/11",
      isWorking: true,
      shift: "08:30 – 17:30 (Ca Sáng)",
      room: "Phòng VIP 02",
      appointmentCount: 3,
      isToday: true
    },
    {
      date: "2026-11-12",
      dayName: "Thứ Năm",
      displayDate: "12/11",
      isWorking: true,
      shift: "11:30 – 20:30 (Ca Chiều)",
      room: "Phòng VIP 03",
      appointmentCount: 2,
      isToday: false
    },
    {
      date: "2026-11-13",
      dayName: "Thứ Sáu",
      displayDate: "13/11",
      isWorking: true,
      shift: "08:30 – 17:30 (Ca Sáng)",
      room: "Phòng VIP 02",
      appointmentCount: 2,
      isToday: false
    },
    {
      date: "2026-11-14",
      dayName: "Thứ Bảy",
      displayDate: "14/11",
      isWorking: true,
      shift: "09:00 – 18:00 (Cuối Tuần)",
      room: "Phòng VIP 01",
      appointmentCount: 2,
      isToday: false
    },
    {
      date: "2026-11-15",
      dayName: "Chủ Nhật",
      displayDate: "15/11",
      isWorking: false,
      shift: "Nghỉ phép định kỳ (Approved Day-off)",
      room: "-",
      appointmentCount: 0,
      isToday: false
    }
  ],

  // 13 Staff Assigned Appointments
  appointments: [
    {
      appointmentCode: "BK-20261111-041",
      date: "11/11/2026",
      rawDate: "2026-11-11",
      timeSlot: "14:30 - 15:45",
      startTime: "14:30",
      endTime: "15:45",
      isToday: true,
      isFocalNext: true,
      customerName: "Chị Hoàng Yến",
      customerPhone: "0912 345 678",
      customerEmail: "hoangyen@example.com",
      services: [
        { name: "Massage Trị Liệu Đá Nóng Thảo Dược Toàn Thân", duration: 60, price: 650000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 650000,
      healthNotes: "Khách hay bị mỏi nhiều ở thắt lưng và bả vai. Mong muốn lực massage vừa phải, giảm lực ấn bắp chân.",
      room: "Phòng VIP 02",
      status: "confirmed",
      statusLabel: "Đã Xác Nhận",
      statusClass: "badge-confirmed"
    },
    {
      appointmentCode: "BK-20261111-012",
      date: "11/11/2026",
      rawDate: "2026-11-11",
      timeSlot: "09:30 - 10:45",
      startTime: "09:30",
      endTime: "10:45",
      isToday: true,
      isFocalNext: false,
      customerName: "Chị Thanh Trúc",
      customerPhone: "0988 112 233",
      customerEmail: "thanhtruc@example.com",
      services: [
        { name: "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu", duration: 60, price: 380000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 380000,
      healthNotes: "Khách thích nước ấm và dầu gội hương bồ kết dịu nhẹ.",
      room: "Phòng Dưỡng Sinh 01",
      status: "completed",
      statusLabel: "Đã Hoàn Thành",
      statusClass: "badge-completed"
    },
    {
      appointmentCode: "BK-20261111-088",
      date: "11/11/2026",
      rawDate: "2026-11-11",
      timeSlot: "16:15 - 17:15",
      startTime: "16:15",
      endTime: "17:15",
      isToday: true,
      isFocalNext: false,
      customerName: "Anh Minh Quân",
      customerPhone: "0977 445 566",
      customerEmail: "minhquan@example.com",
      services: [
        { name: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy (Head & Shoulder)", duration: 45, price: 450000 }
      ],
      totalDuration: 45,
      bufferDuration: 15,
      totalPrice: 450000,
      healthNotes: "Khách làm việc văn phòng máy tính nhiều, cơ cổ cứng, căng thẳng thần kinh.",
      room: "Phòng VIP 02",
      status: "confirmed",
      statusLabel: "Đã Xác Nhận",
      statusClass: "badge-confirmed"
    },
    {
      appointmentCode: "BK-20261112-023",
      date: "12/11/2026",
      rawDate: "2026-11-12",
      timeSlot: "13:30 - 14:45",
      startTime: "13:30",
      endTime: "14:45",
      isToday: false,
      customerName: "Chị Bích Ngọc",
      customerPhone: "0933 556 677",
      customerEmail: "bichngoc@example.com",
      services: [
        { name: "Massage Trị Liệu Đá Nóng Thảo Dược Toàn Thân", duration: 60, price: 650000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 650000,
      healthNotes: "Không có lưu ý đặc biệt.",
      room: "Phòng VIP 03",
      status: "confirmed",
      statusLabel: "Đã Xác Nhận",
      statusClass: "badge-confirmed"
    },
    {
      appointmentCode: "BK-20261112-067",
      date: "12/11/2026",
      rawDate: "2026-11-12",
      timeSlot: "15:30 - 16:45",
      startTime: "15:30",
      endTime: "16:45",
      isToday: false,
      customerName: "Chị Mai Hương",
      customerPhone: "0918 778 899",
      customerEmail: "maihuong@example.com",
      services: [
        { name: "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu", duration: 60, price: 380000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 380000,
      healthNotes: "Khách đang mang thai tháng thứ 5 (đã qua 3 tháng đầu), thao tác êm ái nhẹ nhàng.",
      room: "Phòng Dưỡng Sinh 02",
      status: "confirmed",
      statusLabel: "Đã Xác Nhận",
      statusClass: "badge-confirmed"
    },
    {
      appointmentCode: "BK-20261113-034",
      date: "13/11/2026",
      rawDate: "2026-11-13",
      timeSlot: "10:00 - 11:15",
      startTime: "10:00",
      endTime: "11:15",
      isToday: false,
      customerName: "Cô Thu Thủy",
      customerPhone: "0902 334 455",
      customerEmail: "thuthuy@example.com",
      services: [
        { name: "Massage Trị Liệu Đá Nóng Thảo Dược Toàn Thân", duration: 60, price: 650000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 650000,
      healthNotes: "Khách lớn tuổi, thích chườm ấm lưng.",
      room: "Phòng VIP 02",
      status: "confirmed",
      statusLabel: "Đã Xác Nhận",
      statusClass: "badge-confirmed"
    },
    {
      appointmentCode: "BK-20261113-090",
      date: "13/11/2026",
      rawDate: "2026-11-13",
      timeSlot: "14:00 - 15:00",
      startTime: "14:00",
      endTime: "15:00",
      isToday: false,
      customerName: "Chị Phương Thảo",
      customerPhone: "0945 667 788",
      customerEmail: "phuongthao@example.com",
      services: [
        { name: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy", duration: 45, price: 450000 }
      ],
      totalDuration: 45,
      bufferDuration: 15,
      totalPrice: 450000,
      healthNotes: "Khách yêu cầu KTV Mai Phương phục vụ.",
      room: "Phòng VIP 02",
      status: "pending",
      statusLabel: "Chờ Quản Lý Duyệt",
      statusClass: "badge-pending"
    },
    {
      appointmentCode: "BK-20261114-019",
      date: "14/11/2026",
      rawDate: "2026-11-14",
      timeSlot: "09:30 - 10:45",
      startTime: "09:30",
      endTime: "10:45",
      isToday: false,
      customerName: "Chị Lan Anh",
      customerPhone: "0982 998 877",
      customerEmail: "lananh@example.com",
      services: [
        { name: "Massage Trị Liệu Đá Nóng Thảo Dược Toàn Thân", duration: 60, price: 650000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 650000,
      healthNotes: "Không có lưu ý đặc biệt.",
      room: "Phòng VIP 01",
      status: "confirmed",
      statusLabel: "Đã Xác Nhận",
      statusClass: "badge-confirmed"
    },
    {
      appointmentCode: "BK-20261114-055",
      date: "14/11/2026",
      rawDate: "2026-11-14",
      timeSlot: "11:00 - 12:15",
      startTime: "11:00",
      endTime: "12:15",
      isToday: false,
      customerName: "Anh Tuấn Kiệt",
      customerPhone: "0911 223 344",
      customerEmail: "tuankiet@example.com",
      services: [
        { name: "Gội Đầu Dưỡng Sinh Thảo Dược & Massage Bấm Huyệt Đầu", duration: 60, price: 380000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 380000,
      healthNotes: "Yêu cầu bấm huyệt vùng thái dương.",
      room: "Phòng Dưỡng Sinh 01",
      status: "confirmed",
      statusLabel: "Đã Xác Nhận",
      statusClass: "badge-confirmed"
    },
    {
      appointmentCode: "BK-20261110-008",
      date: "10/11/2026",
      rawDate: "2026-11-10",
      timeSlot: "10:00 - 11:15",
      startTime: "10:00",
      endTime: "11:15",
      isToday: false,
      customerName: "Chị Khánh Linh",
      customerPhone: "0938 123 789",
      customerEmail: "khanhlinh@example.com",
      services: [
        { name: "Massage Trị Liệu Đá Nóng Thảo Dược Toàn Thân", duration: 60, price: 650000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 650000,
      healthNotes: "Đã phục vụ tốt, khách khen lực tay êm.",
      room: "Phòng VIP 02",
      status: "completed",
      statusLabel: "Đã Hoàn Thành",
      statusClass: "badge-completed"
    },
    {
      appointmentCode: "BK-20261110-045",
      date: "10/11/2026",
      rawDate: "2026-11-10",
      timeSlot: "14:30 - 15:45",
      startTime: "14:30",
      endTime: "15:45",
      isToday: false,
      customerName: "Chị Mỹ Duyên",
      customerPhone: "0971 234 567",
      customerEmail: "myduyen@example.com",
      services: [
        { name: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy", duration: 45, price: 450000 }
      ],
      totalDuration: 45,
      bufferDuration: 15,
      totalPrice: 450000,
      healthNotes: "Khách rất hài lòng.",
      room: "Phòng VIP 02",
      status: "completed",
      statusLabel: "Đã Hoàn Thành",
      statusClass: "badge-completed"
    },
    {
      appointmentCode: "BK-20261109-021",
      date: "09/11/2026",
      rawDate: "2026-11-09",
      timeSlot: "15:00 - 16:15",
      startTime: "15:00",
      endTime: "16:15",
      isToday: false,
      customerName: "Chị Thảo My",
      customerPhone: "0963 889 900",
      customerEmail: "thaomy@example.com",
      services: [
        { name: "Massage Trị Liệu Đá Nóng Thảo Dược Toàn Thân", duration: 60, price: 650000 }
      ],
      totalDuration: 60,
      bufferDuration: 15,
      totalPrice: 650000,
      healthNotes: "Khách bận việc đột xuất hủy trước 3 tiếng.",
      room: "Phòng VIP 02",
      status: "cancelled",
      statusLabel: "Khách Hủy Lịch",
      statusClass: "badge-cancelled"
    },
    {
      appointmentCode: "BK-20261108-017",
      date: "08/11/2026",
      rawDate: "2026-11-08",
      timeSlot: "16:00 - 17:15",
      startTime: "16:00",
      endTime: "17:15",
      isToday: false,
      customerName: "Anh Hoàng Long",
      customerPhone: "0915 667 788",
      customerEmail: "hoanglong@example.com",
      services: [
        { name: "Massage Trị Liệu Chuyên Sâu Cổ Vai Gáy", duration: 45, price: 450000 }
      ],
      totalDuration: 45,
      bufferDuration: 15,
      totalPrice: 450000,
      healthNotes: "Khách không đến sau 30 phút, Lễ tân đã liên hệ không nghe máy.",
      room: "Phòng VIP 02",
      status: "no_show",
      statusLabel: "Khách Vắng Mặt (No-show)",
      statusClass: "badge-cancelled"
    }
  ],

  // Notifications for Staff
  notifications: [
    {
      id: 1,
      title: "Lịch hẹn mới được xác nhận",
      message: "Khách hàng Chị Hoàng Yến đã đặt lịch hẹn lúc 14:30 hôm nay (Phòng VIP 02).",
      time: "10 phút trước",
      isRead: false
    },
    {
      id: 2,
      title: "Nhắc nhở ca phục vụ",
      message: "Ca phục vụ tiếp theo của bạn sắp bắt đầu trong 30 phút nữa.",
      time: "25 phút trước",
      isRead: false
    },
    {
      id: 3,
      title: "Ca trực sáng bắt đầu",
      message: "Chào buổi sáng Mai Phương! Ca trực của bạn bắt đầu từ 08:30 – 17:30.",
      time: "4 giờ trước",
      isRead: true
    },
    {
      id: 4,
      title: "Cập nhật lịch làm việc tuần tới",
      message: "Lịch làm việc tuần 16/11 – 22/11 đã được Quản trị viên duyệt và phát hành.",
      time: "Hôm qua",
      isRead: true
    }
  ]
};
