<?php

namespace App\Services;

use App\Core\Database;
use PDO;

/**
 * Service AdminReportService - Xử lý tính toán báo cáo doanh thu, sản phẩm, dịch vụ và hiệu suất KTV cho Admin
 * 
 * Đảm bảo:
 * - Tuân thủ chính xác công thức doanh thu: chỉ tính đơn/lịch đã thanh toán (payment_status = 'paid').
 * - Loại trừ đơn hủy và đơn hoàn tiền.
 * - Không cộng trùng doanh thu.
 * - Sử dụng snapshot giá từ order_items và appointment_services cho dữ liệu lịch sử.
 * - Hỗ trợ lọc theo mốc thời gian linh hoạt và xuất CSV chuẩn UTF-8.
 */
class AdminReportService
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Xác định khoảng ngày hợp lệ từ tham số bộ lọc
     */
    public function resolveDateRange(?string $range = '14days', ?string $fromDate = null, ?string $toDate = null): array
    {
        $range = strtolower(trim((string) $range));
        $today = date('Y-m-d');

        switch ($range) {
            case 'today':
                $start = $today;
                $end   = $today;
                $label = 'Hôm nay (' . date('d/m/Y') . ')';
                break;

            case '7days':
                $start = date('Y-m-d', strtotime('-6 days'));
                $end   = $today;
                $label = '7 ngày qua (' . date('d/m', strtotime($start)) . ' – ' . date('d/m/Y', strtotime($end)) . ')';
                break;

            case 'month':
                $start = date('Y-m-01');
                $end   = date('Y-m-t');
                $label = 'Tháng này (' . date('m/Y') . ')';
                break;

            case 'last_month':
                $start = date('Y-m-01', strtotime('first day of last month'));
                $end   = date('Y-m-t', strtotime('last day of last month'));
                $label = 'Tháng trước (' . date('m/Y', strtotime($start)) . ')';
                break;

            case 'custom':
                if (!empty($fromDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate) &&
                    !empty($toDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) {
                    if ($fromDate > $toDate) {
                        $temp = $fromDate;
                        $fromDate = $toDate;
                        $toDate = $temp;
                    }
                    $start = $fromDate;
                    $end   = $toDate;
                    $label = 'Tùy chọn (' . date('d/m/Y', strtotime($start)) . ' – ' . date('d/m/Y', strtotime($end)) . ')';
                    break;
                }
                // Nếu sai định dạng fallback về 14 ngày
                $range = '14days';
                // fall-through

            case '14days':
            default:
                $range = '14days';
                $start = date('Y-m-d', strtotime('-13 days'));
                $end   = $today;
                $label = '14 ngày qua (' . date('d/m', strtotime($start)) . ' – ' . date('d/m/Y', strtotime($end)) . ')';
                break;
        }

        return [
            'range'     => $range,
            'from_date' => $start,
            'to_date'   => $end,
            'label'     => $label
        ];
    }

    /**
     * Tổng hợp doanh thu trong kỳ lọc
     */
    public function getRevenueSummary(string $fromDate, string $toDate): array
    {
        // 1. Doanh thu sản phẩm từ đơn hàng đã thanh toán (payment_status = 'paid' và status != 'cancelled')
        $prodSql = "SELECT COALESCE(SUM(total_price), 0) AS revenue, COUNT(*) AS count 
                    FROM orders 
                    WHERE payment_status = 'paid' 
                      AND status != 'cancelled'
                      AND DATE(created_at) BETWEEN :s_date AND :e_date";
        $pStmt = $this->db->prepare($prodSql);
        $pStmt->execute(['s_date' => $fromDate, 'e_date' => $toDate]);
        $pRes = $pStmt->fetch(PDO::FETCH_ASSOC);

        $productRevenue = (float) ($pRes['revenue'] ?? 0);
        $orderCount = (int) ($pRes['count'] ?? 0);

        // 2. Doanh thu dịch vụ từ lịch hẹn đã thanh toán (payment_status = 'paid' và status != 'cancelled')
        $servSql = "SELECT COALESCE(SUM(total_price), 0) AS revenue, COUNT(*) AS count 
                    FROM appointments 
                    WHERE payment_status = 'paid' 
                      AND status != 'cancelled'
                      AND appointment_date BETWEEN :s_date AND :e_date";
        $sStmt = $this->db->prepare($servSql);
        $sStmt->execute(['s_date' => $fromDate, 'e_date' => $toDate]);
        $sRes = $sStmt->fetch(PDO::FETCH_ASSOC);

        $serviceRevenue = (float) ($sRes['revenue'] ?? 0);
        $appointmentCount = (int) ($sRes['count'] ?? 0);

        $totalRevenue = $productRevenue + $serviceRevenue;

        // Tính tỷ trọng
        $productPercent = $totalRevenue > 0 ? round(($productRevenue / $totalRevenue) * 100, 1) : 0.0;
        $servicePercent = $totalRevenue > 0 ? round(($serviceRevenue / $totalRevenue) * 100, 1) : 0.0;

        return [
            'total_revenue'          => $totalRevenue,
            'product_revenue'        => $productRevenue,
            'service_revenue'        => $serviceRevenue,
            'product_percent'        => $productPercent,
            'service_percent'        => $servicePercent,
            'order_count'            => $orderCount,
            'paid_appointment_count' => $appointmentCount
        ];
    }

    /**
     * Dữ liệu phân bổ doanh thu theo từng ngày trong kỳ lọc (Dùng cho Biểu đồ cột chồng)
     */
    public function getDailyRevenueBreakdown(string $fromDate, string $toDate): array
    {
        // Doanh thu sản phẩm theo ngày
        $sqlP = "SELECT DATE(created_at) AS dt, COALESCE(SUM(total_price), 0) AS rev
                 FROM orders
                 WHERE payment_status = 'paid' AND status != 'cancelled'
                   AND DATE(created_at) BETWEEN :s_date AND :e_date
                 GROUP BY DATE(created_at)";
        $stmtP = $this->db->prepare($sqlP);
        $stmtP->execute(['s_date' => $fromDate, 'e_date' => $toDate]);
        $prodByDate = [];
        while ($r = $stmtP->fetch(PDO::FETCH_ASSOC)) {
            $prodByDate[$r['dt']] = (float) $r['rev'];
        }

        // Doanh thu dịch vụ theo ngày
        $sqlS = "SELECT appointment_date AS dt, COALESCE(SUM(total_price), 0) AS rev
                 FROM appointments
                 WHERE payment_status = 'paid' AND status != 'cancelled'
                   AND appointment_date BETWEEN :s_date AND :e_date
                 GROUP BY appointment_date";
        $stmtS = $this->db->prepare($sqlS);
        $stmtS->execute(['s_date' => $fromDate, 'e_date' => $toDate]);
        $servByDate = [];
        while ($r = $stmtS->fetch(PDO::FETCH_ASSOC)) {
            $servByDate[$r['dt']] = (float) $r['rev'];
        }

        // Khởi tạo danh sách ngày
        $startTs = strtotime($fromDate);
        $endTs = strtotime($toDate);
        $diffDays = (int) floor(($endTs - $startTs) / 86400);

        $days = [];
        for ($i = 0; $i <= $diffDays; $i++) {
            $curr = date('Y-m-d', $startTs + ($i * 86400));
            $pRev = $prodByDate[$curr] ?? 0.0;
            $sRev = $servByDate[$curr] ?? 0.0;
            $total = $pRev + $sRev;

            $days[] = [
                'date'           => $curr,
                'formatted_date' => date('d/m', strtotime($curr)),
                'productRevenue' => $pRev,
                'serviceRevenue' => $sRev,
                'total'          => $total
            ];
        }

        return $days;
    }

    /**
     * Top 5 sản phẩm bán chạy nhất trong kỳ lọc
     */
    public function getTopProducts(string $fromDate, string $toDate, int $limit = 5): array
    {
        $sql = "SELECT oi.product_id, 
                       p.name AS product_name, p.sku, 
                       c.name AS category_name,
                       SUM(oi.quantity) AS total_sold,
                       SUM(oi.subtotal) AS total_revenue,
                       AVG(oi.unit_price) AS avg_unit_price
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                JOIN products p ON oi.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE o.payment_status = 'paid' 
                  AND o.status != 'cancelled'
                  AND DATE(o.created_at) BETWEEN :s_date AND :e_date
                GROUP BY oi.product_id, p.name, p.sku, c.name
                ORDER BY total_sold DESC, total_revenue DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':s_date', $fromDate);
        $stmt->bindValue(':e_date', $toDate);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Top 5 dịch vụ Spa được đặt nhiều nhất trong kỳ lọc
     */
    public function getTopServices(string $fromDate, string $toDate, int $limit = 5): array
    {
        $sql = "SELECT aps.service_id, 
                       s.name AS service_name, s.duration_minutes, s.price AS current_price,
                       sc.name AS category_name,
                       COUNT(aps.id) AS booking_count,
                       SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) AS completed_count,
                       SUM(CASE WHEN a.payment_status = 'paid' AND a.status != 'cancelled' THEN aps.price ELSE 0 END) AS total_revenue
                FROM appointment_services aps
                JOIN appointments a ON aps.appointment_id = a.id
                JOIN services s ON aps.service_id = s.id
                LEFT JOIN service_categories sc ON s.category_id = sc.id
                WHERE a.status != 'cancelled'
                  AND a.appointment_date BETWEEN :s_date AND :e_date
                GROUP BY aps.service_id, s.name, s.duration_minutes, s.price, sc.name
                ORDER BY booking_count DESC, total_revenue DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':s_date', $fromDate);
        $stmt->bindValue(':e_date', $toDate);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Phân bố trạng thái lịch hẹn trong kỳ lọc
     */
    public function getAppointmentStatusDistribution(string $fromDate, string $toDate): array
    {
        $sql = "SELECT a.status, COUNT(*) AS count
                FROM appointments a
                WHERE a.appointment_date BETWEEN :s_date AND :e_date
                GROUP BY a.status";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['s_date' => $fromDate, 'e_date' => $toDate]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $dist = [
            'pending'     => 0,
            'confirmed'   => 0,
            'in_progress' => 0,
            'completed'   => 0,
            'cancelled'   => 0,
            'no_show'     => 0,
            'total'       => 0
        ];

        foreach ($rows as $r) {
            $st = $r['status'];
            if (isset($dist[$st])) {
                $dist[$st] = (int) $r['count'];
            }
            $dist['total'] += (int) $r['count'];
        }

        return $dist;
    }

    /**
     * Báo cáo hiệu suất làm việc của Kỹ thuật viên
     */
    public function getEmployeePerformance(string $fromDate, string $toDate): array
    {
        $sql = "SELECT e.id AS employee_id, e.employee_code, e.title, e.rating, e.review_count,
                       u.full_name AS employee_name,
                       COUNT(a.id) AS total_assigned,
                       SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) AS completed_count,
                       SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_count,
                       SUM(CASE WHEN a.status = 'no_show' THEN 1 ELSE 0 END) AS no_show_count,
                       SUM(CASE WHEN a.payment_status = 'paid' AND a.status != 'cancelled' THEN a.total_price ELSE 0 END) AS total_revenue
                FROM employees e
                JOIN users u ON e.user_id = u.id
                LEFT JOIN appointments a ON e.id = a.employee_id 
                                        AND a.appointment_date BETWEEN :s_date AND :e_date
                WHERE e.status = 'active'
                GROUP BY e.id, e.employee_code, e.title, e.rating, e.review_count, u.full_name
                ORDER BY completed_count DESC, total_revenue DESC, u.full_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['s_date' => $fromDate, 'e_date' => $toDate]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Tính tỷ lệ hoàn thành ca (%)
        foreach ($rows as &$emp) {
            $assigned = (int) $emp['total_assigned'];
            $completed = (int) $emp['completed_count'];
            $emp['completion_rate'] = $assigned > 0 ? round(($completed / $assigned) * 100, 1) : 0.0;
        }
        unset($emp);

        return $rows;
    }

    /**
     * Xuất dữ liệu báo cáo sang định dạng CSV (UTF-8 BOM chuẩn Excel)
     */
    public function exportCsv(string $fromDate, string $toDate): string
    {
        $summary = $this->getRevenueSummary($fromDate, $toDate);
        $topProducts = $this->getTopProducts($fromDate, $toDate, 10);
        $topServices = $this->getTopServices($fromDate, $toDate, 10);
        $empPerf = $this->getEmployeePerformance($fromDate, $toDate);
        $distribution = $this->getAppointmentStatusDistribution($fromDate, $toDate);

        $fp = fopen('php://temp', 'r+');

        // Ghi UTF-8 BOM để Excel hiển thị đúng dấu tiếng Việt
        fwrite($fp, "\xEF\xBB\xBF");

        // 1. Tiêu đề chung
        fputcsv($fp, [mb_strtoupper(config('app.name', 'TranLoc SPA'), 'UTF-8') . ' - BÁO CÁO DOANH THU & HIỆU SUẤT HOẠT ĐỘNG']);
        fputcsv($fp, ['Khoảng thời gian', "Từ {$fromDate} đến {$toDate}"]);
        fputcsv($fp, ['Thời điểm xuất báo cáo', date('d/m/Y H:i:s')]);
        fputcsv($fp, []);

        // 2. Tổng quan doanh thu
        fputcsv($fp, ['=== 1. TỔNG QUAN DOANH THU & ĐƠN HÀNG / LỊCH HẸN ===']);
        fputcsv($fp, ['Chỉ tiêu', 'Giá trị (VNĐ)', 'Số lượng', 'Tỷ trọng (%)']);
        fputcsv($fp, ['Doanh thu Dịch vụ Spa', number_format($summary['service_revenue'], 0, ',', '.'), $summary['paid_appointment_count'] . ' lịch đã thu', $summary['service_percent'] . '%']);
        fputcsv($fp, ['Doanh thu Mỹ phẩm & Kho', number_format($summary['product_revenue'], 0, ',', '.'), $summary['order_count'] . ' đơn đã thu', $summary['product_percent'] . '%']);
        fputcsv($fp, ['TỔNG DOANH THU THỰC NHẬN', number_format($summary['total_revenue'], 0, ',', '.'), '', '100%']);
        fputcsv($fp, []);

        // 3. Phân bố trạng thái lịch hẹn
        fputcsv($fp, ['=== 2. PHÂN BỐ TRẠNG THÁI LỊCH HẸN ===']);
        fputcsv($fp, ['Trạng thái', 'Số lượng ca']);
        fputcsv($fp, ['Chờ duyệt (Pending)', $distribution['pending']]);
        fputcsv($fp, ['Đã xác nhận (Confirmed)', $distribution['confirmed']]);
        fputcsv($fp, ['Đang phục vụ (In Progress)', $distribution['in_progress']]);
        fputcsv($fp, ['Đã hoàn tất (Completed)', $distribution['completed']]);
        fputcsv($fp, ['Vắng mặt (No-Show)', $distribution['no_show']]);
        fputcsv($fp, ['Đã hủy (Cancelled)', $distribution['cancelled']]);
        fputcsv($fp, ['Tổng lịch hẹn phát sinh', $distribution['total']]);
        fputcsv($fp, []);

        // 4. Top sản phẩm
        fputcsv($fp, ['=== 3. TOP SẢN PHẨM BÁN CHẠY NHẤT ===']);
        fputcsv($fp, ['Mã SKU', 'Tên sản phẩm', 'Danh mục', 'Số lượng đã bán', 'Doanh thu (VNĐ)']);
        if (empty($topProducts)) {
            fputcsv($fp, ['Không có dữ liệu đơn hàng trong kỳ lọc']);
        } else {
            foreach ($topProducts as $p) {
                fputcsv($fp, [
                    $p['sku'],
                    $p['product_name'],
                    $p['category_name'] ?? 'Chưa phân loại',
                    $p['total_sold'],
                    number_format((float) $p['total_revenue'], 0, ',', '.')
                ]);
            }
        }
        fputcsv($fp, []);

        // 5. Top dịch vụ
        fputcsv($fp, ['=== 4. TOP DỊCH VỤ SPA ĐƯỢC ĐẶT NHIỀU NHẤT ===']);
        fputcsv($fp, ['Tên dịch vụ', 'Danh mục', 'Thời lượng (phút)', 'Lượt đặt', 'Hoàn tất', 'Doanh thu đã thu (VNĐ)']);
        if (empty($topServices)) {
            fputcsv($fp, ['Không có dữ liệu lịch hẹn trong kỳ lọc']);
        } else {
            foreach ($topServices as $s) {
                fputcsv($fp, [
                    $s['service_name'],
                    $s['category_name'] ?? 'Dịch vụ Spa',
                    $s['duration_minutes'],
                    $s['booking_count'],
                    $s['completed_count'],
                    number_format((float) $s['total_revenue'], 0, ',', '.')
                ]);
            }
        }
        fputcsv($fp, []);

        // 6. Hiệu suất nhân viên
        fputcsv($fp, ['=== 5. BÁO CÁO HIỆU SUẤT KỸ THUẬT VIÊN ===']);
        fputcsv($fp, ['Mã KTV', 'Họ và tên', 'Chức danh', 'Tổng ca phân công', 'Đã hoàn tất', 'Khách vắng mặt', 'Đã hủy', 'Tỷ lệ hoàn thành (%)', 'Doanh thu tạo ra (VNĐ)']);
        if (empty($empPerf)) {
            fputcsv($fp, ['Không có dữ liệu nhân viên']);
        } else {
            foreach ($empPerf as $e) {
                fputcsv($fp, [
                    $e['employee_code'],
                    $e['employee_name'],
                    $e['title'],
                    $e['total_assigned'],
                    $e['completed_count'],
                    $e['no_show_count'],
                    $e['cancelled_count'],
                    $e['completion_rate'] . '%',
                    number_format((float) $e['total_revenue'], 0, ',', '.')
                ]);
            }
        }

        rewind($fp);
        $csvContent = stream_get_contents($fp);
        fclose($fp);

        return $csvContent;
    }
}
