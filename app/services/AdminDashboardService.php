<?php

namespace App\Services;

use App\Core\Database;
use PDO;

/**
 * Service AdminDashboardService - Tổng hợp số liệu vận hành và chỉ số KPI cho Admin Dashboard
 * 
 * Đảm bảo:
 * - Dữ liệu thực tế 100% từ CSDL, không dùng số liệu demo hay hardcode.
 * - Doanh thu chỉ ghi nhận từ đơn hàng/lịch hẹn đã thanh toán (payment_status = 'paid').
 * - Loại trừ hoàn toàn các đơn chưa thanh toán, đơn hủy (status = 'cancelled') và đơn đã hoàn tiền (payment_status = 'refunded').
 * - Tách biệt rõ ràng Product Revenue, Service Revenue và Total Revenue.
 * - Không JOIN chéo gây nhân đôi doanh thu.
 */
class AdminDashboardService
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy toàn bộ số liệu tổng hợp cho Admin Dashboard
     */
    public function getStats(): array
    {
        return [
            'revenue'         => $this->getRevenueStats(),
            'orders'          => $this->getOrderStats(),
            'appointments'    => $this->getAppointmentStats(),
            'products'        => $this->getProductInventoryStats(),
            'employees'       => $this->getEmployeeStats(),
            'recent_activity' => [
                'upcoming_appointments' => $this->getUpcomingAppointments(5),
                'recent_orders'         => $this->getRecentOrders(5)
            ],
            'chart_14days'    => $this->get14DayRevenueChart()
        ];
    }

    /**
     * Thống kê doanh thu (Hôm nay, Tuần này, Tháng này)
     */
    public function getRevenueStats(): array
    {
        // 1. Hôm nay
        $pToday = (float) $this->fetchVal(
            "SELECT COALESCE(SUM(total_price), 0) FROM orders 
             WHERE payment_status = 'paid' AND status != 'cancelled' AND DATE(created_at) = CURDATE()"
        );
        $sToday = (float) $this->fetchVal(
            "SELECT COALESCE(SUM(total_price), 0) FROM appointments 
             WHERE payment_status = 'paid' AND status != 'cancelled' AND appointment_date = CURDATE()"
        );

        // 2. Tuần này (ISO tuần, thứ 2 -> CN)
        $pWeek = (float) $this->fetchVal(
            "SELECT COALESCE(SUM(total_price), 0) FROM orders 
             WHERE payment_status = 'paid' AND status != 'cancelled' AND YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)"
        );
        $sWeek = (float) $this->fetchVal(
            "SELECT COALESCE(SUM(total_price), 0) FROM appointments 
             WHERE payment_status = 'paid' AND status != 'cancelled' AND YEARWEEK(appointment_date, 1) = YEARWEEK(CURDATE(), 1)"
        );

        // 3. Tháng này
        $pMonth = (float) $this->fetchVal(
            "SELECT COALESCE(SUM(total_price), 0) FROM orders 
             WHERE payment_status = 'paid' AND status != 'cancelled' AND YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())"
        );
        $sMonth = (float) $this->fetchVal(
            "SELECT COALESCE(SUM(total_price), 0) FROM appointments 
             WHERE payment_status = 'paid' AND status != 'cancelled' AND YEAR(appointment_date) = YEAR(CURDATE()) AND MONTH(appointment_date) = MONTH(CURDATE())"
        );

        return [
            'today' => [
                'product' => $pToday,
                'service' => $sToday,
                'total'   => $pToday + $sToday
            ],
            'week' => [
                'product' => $pWeek,
                'service' => $sWeek,
                'total'   => $pWeek + $sWeek
            ],
            'month' => [
                'product' => $pMonth,
                'service' => $sMonth,
                'total'   => $pMonth + $sMonth
            ]
        ];
    }

    /**
     * Thống kê đơn hàng mỹ phẩm
     */
    public function getOrderStats(): array
    {
        $todayTotal = (int) $this->fetchVal("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()");
        $pending    = (int) $this->fetchVal("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
        $processing = (int) $this->fetchVal("SELECT COUNT(*) FROM orders WHERE status IN ('confirmed', 'processing', 'shipping')");
        $delivered  = (int) $this->fetchVal("SELECT COUNT(*) FROM orders WHERE status = 'delivered'");
        $cancelled  = (int) $this->fetchVal("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'");

        return [
            'today_total' => $todayTotal,
            'pending'     => $pending,
            'processing'  => $processing,
            'delivered'   => $delivered,
            'cancelled'   => $cancelled
        ];
    }

    /**
     * Thống kê lịch hẹn Spa
     */
    public function getAppointmentStats(): array
    {
        $todayTotal = (int) $this->fetchVal("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()");
        $pending    = (int) $this->fetchVal("SELECT COUNT(*) FROM appointments WHERE status = 'pending'");
        $confirmed  = (int) $this->fetchVal("SELECT COUNT(*) FROM appointments WHERE status = 'confirmed'");
        $inProgress = (int) $this->fetchVal("SELECT COUNT(*) FROM appointments WHERE status = 'in_progress'");
        $completed  = (int) $this->fetchVal("SELECT COUNT(*) FROM appointments WHERE status = 'completed'");
        $cancelled  = (int) $this->fetchVal("SELECT COUNT(*) FROM appointments WHERE status = 'cancelled'");
        $noShow     = (int) $this->fetchVal("SELECT COUNT(*) FROM appointments WHERE status = 'no_show'");

        return [
            'today_total' => $todayTotal,
            'pending'     => $pending,
            'confirmed'   => $confirmed,
            'in_progress' => $inProgress,
            'completed'   => $completed,
            'cancelled'   => $cancelled,
            'no_show'     => $noShow
        ];
    }

    /**
     * Thống kê tồn kho sản phẩm
     */
    public function getProductInventoryStats(): array
    {
        $active     = (int) $this->fetchVal("SELECT COUNT(*) FROM products WHERE status = 'active'");
        $lowStock   = (int) $this->fetchVal("SELECT COUNT(*) FROM products WHERE status = 'active' AND stock_quantity > 0 AND stock_quantity <= 5");
        $outOfStock = (int) $this->fetchVal("SELECT COUNT(*) FROM products WHERE stock_quantity = 0");

        return [
            'active'       => $active,
            'low_stock'    => $lowStock,
            'out_of_stock' => $outOfStock
        ];
    }

    /**
     * Thống kê nhân sự KTV
     */
    public function getEmployeeStats(): array
    {
        $dayOfWeek = (int) date('N'); // 1 (Mon) -> 7 (Sun)
        $todayStr = date('Y-m-d');

        // Tổng nhân viên active
        $active = (int) $this->fetchVal("SELECT COUNT(*) FROM employees WHERE status = 'active'");

        // Số KTV có lịch làm việc hôm nay và không có đơn nghỉ phép được duyệt
        $sqlWorking = "SELECT COUNT(DISTINCT e.id) 
                       FROM employees e
                       JOIN employee_schedules es ON e.id = es.employee_id
                       WHERE e.status = 'active' 
                         AND es.day_of_week = :dow 
                         AND es.is_working = 1
                         AND NOT EXISTS (
                             SELECT 1 FROM employee_time_off eto 
                             WHERE eto.employee_id = e.id 
                               AND eto.status = 'approved' 
                               AND :today BETWEEN eto.start_date AND eto.end_date
                         )";
        $stmtW = $this->db->prepare($sqlWorking);
        $stmtW->execute(['dow' => $dayOfWeek, 'today' => $todayStr]);
        $workingToday = (int) $stmtW->fetchColumn();

        // Số KTV có lịch hẹn hôm nay (không tính lịch hủy)
        $sqlApptEmp = "SELECT COUNT(DISTINCT employee_id) FROM appointments 
                       WHERE appointment_date = CURDATE() AND status != 'cancelled'";
        $withApptsToday = (int) $this->fetchVal($sqlApptEmp);

        return [
            'active'                  => $active,
            'working_today'           => $workingToday,
            'with_appointments_today' => $withApptsToday
        ];
    }

    /**
     * Lấy 5 lịch hẹn sắp tới
     */
    public function getUpcomingAppointments(int $limit = 5): array
    {
        $sql = "SELECT a.*, 
                       e.employee_code, u.full_name AS employee_name,
                       (SELECT GROUP_CONCAT(CONCAT(s.name, ' (', aps.duration_minutes, 'p)') SEPARATOR ', ')
                        FROM appointment_services aps
                        LEFT JOIN services s ON aps.service_id = s.id
                        WHERE aps.appointment_id = a.id) AS services_summary
                FROM appointments a
                LEFT JOIN employees e ON a.employee_id = e.id
                LEFT JOIN users u ON e.user_id = u.id
                WHERE (a.appointment_date > CURDATE() OR (a.appointment_date = CURDATE() AND a.end_time >= CURTIME()))
                  AND a.status IN ('pending', 'confirmed', 'in_progress')
                ORDER BY a.appointment_date ASC, a.start_time ASC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy 5 đơn hàng mới nhất
     */
    public function getRecentOrders(int $limit = 5): array
    {
        $sql = "SELECT o.*, u.full_name AS customer_user_name 
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                ORDER BY o.id DESC 
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Biểu đồ doanh thu 14 ngày gần nhất
     */
    public function get14DayRevenueChart(): array
    {
        $chart = [];
        $startDate = date('Y-m-d', strtotime('-13 days'));
        $endDate = date('Y-m-d');

        // Lấy doanh thu sản phẩm theo ngày
        $sqlProd = "SELECT DATE(created_at) AS order_date, COALESCE(SUM(total_price), 0) AS rev
                    FROM orders
                    WHERE payment_status = 'paid' AND status != 'cancelled'
                      AND DATE(created_at) BETWEEN :s_date AND :e_date
                    GROUP BY DATE(created_at)";
        $stmtP = $this->db->prepare($sqlProd);
        $stmtP->execute(['s_date' => $startDate, 'e_date' => $endDate]);
        $prodByDate = [];
        while ($row = $stmtP->fetch(PDO::FETCH_ASSOC)) {
            $prodByDate[$row['order_date']] = (float) $row['rev'];
        }

        // Lấy doanh thu dịch vụ theo ngày
        $sqlServ = "SELECT appointment_date, COALESCE(SUM(total_price), 0) AS rev
                    FROM appointments
                    WHERE payment_status = 'paid' AND status != 'cancelled'
                      AND appointment_date BETWEEN :s_date AND :e_date
                    GROUP BY appointment_date";
        $stmtS = $this->db->prepare($sqlServ);
        $stmtS->execute(['s_date' => $startDate, 'e_date' => $endDate]);
        $servByDate = [];
        while ($row = $stmtS->fetch(PDO::FETCH_ASSOC)) {
            $servByDate[$row['appointment_date']] = (float) $row['rev'];
        }

        // Tạo mảng 14 ngày liên tục
        for ($i = 13; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $pRev = $prodByDate[$d] ?? 0.0;
            $sRev = $servByDate[$d] ?? 0.0;
            $total = $pRev + $sRev;

            $chart[] = [
                'date'           => $d,
                'formatted_date' => date('d/m', strtotime($d)),
                'productRevenue' => $pRev,
                'serviceRevenue' => $sRev,
                'total'          => $total
            ];
        }

        return $chart;
    }

    /**
     * Helper truy vấn giá trị đơn lẻ
     */
    protected function fetchVal(string $sql, array $params = []): mixed
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
}
