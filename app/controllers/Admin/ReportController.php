<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Services\AdminReportService;

/**
 * Controller ReportController - Báo cáo doanh thu & Hiệu suất hoạt động kinh doanh Admin
 */
class ReportController extends Controller
{
    protected AdminReportService $reportService;

    public function __construct()
    {
        $this->reportService = new AdminReportService();
    }

    /**
     * Giao diện Báo cáo Chiến lược
     * Tuyến đường: GET /admin/reports
     */
    public function index(): void
    {
        $range = trim($_GET['range'] ?? '14days');
        $fromDate = trim($_GET['from_date'] ?? '');
        $toDate = trim($_GET['to_date'] ?? '');

        $resolved = $this->reportService->resolveDateRange($range, $fromDate, $toDate);
        $startDate = $resolved['from_date'];
        $endDate = $resolved['to_date'];

        $summary = $this->reportService->getRevenueSummary($startDate, $endDate);
        $chartData = $this->reportService->getDailyRevenueBreakdown($startDate, $endDate);
        $topProducts = $this->reportService->getTopProducts($startDate, $endDate, 5);
        $topServices = $this->reportService->getTopServices($startDate, $endDate, 5);
        $statusDistribution = $this->reportService->getAppointmentStatusDistribution($startDate, $endDate);
        $employeePerformance = $this->reportService->getEmployeePerformance($startDate, $endDate);

        $this->render('admin/reports/index', [
            'pageTitle'           => 'Báo Cáo Doanh Thu & Hiệu Suất Chiến Lược | ' . config('app.name', 'TranLoc SPA'),
            'rangeInfo'           => $resolved,
            'summary'             => $summary,
            'chartData'           => $chartData,
            'topProducts'         => $topProducts,
            'topServices'         => $topServices,
            'statusDistribution'  => $statusDistribution,
            'employeePerformance' => $employeePerformance
        ], 'admin');
    }

    /**
     * Xuất tệp tin Báo cáo dạng CSV
     * Tuyến đường: GET /admin/reports/export
     */
    public function export(): void
    {
        $range = trim($_GET['range'] ?? '14days');
        $fromDate = trim($_GET['from_date'] ?? '');
        $toDate = trim($_GET['to_date'] ?? '');

        $resolved = $this->reportService->resolveDateRange($range, $fromDate, $toDate);
        $startDate = $resolved['from_date'];
        $endDate = $resolved['to_date'];

        $csv = $this->reportService->exportCsv($startDate, $endDate);

        $filename = "Lumiere_BaoCao_{$startDate}_{$endDate}.csv";

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo $csv;
        exit;
    }
}
