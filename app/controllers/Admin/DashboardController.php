<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Services\AdminDashboardService;

/**
 * Controller DashboardController - Quản lý Bảng điều khiển Trung tâm Chỉ huy Vận hành của Admin
 */
class DashboardController extends Controller
{
    protected AdminDashboardService $dashboardService;

    public function __construct()
    {
        $this->dashboardService = new AdminDashboardService();
    }

    /**
     * Hiển thị Dashboard tổng quan
     * Tuyến đường: GET /admin/dashboard
     */
    public function index(): void
    {
        $stats = $this->dashboardService->getStats();

        $this->render('admin/dashboard', [
            'pageTitle' => 'Trung Tâm Chỉ Huy Vận Hành — Admin Portal | ' . config('app.name', 'TranLoc SPA'),
            'stats'     => $stats
        ], 'admin');
    }
}
