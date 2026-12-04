<?php

namespace App\Controllers;

use App\Controllers\Admin\DashboardController;
use App\Core\Controller;

/**
 * Controller AdminController - Wrapper điều phối về phân hệ Admin Controllers
 */
class AdminController extends Controller
{
    /**
     * Bảng điều khiển tổng quan Admin (Dashboard Vận Hành)
     */
    public function dashboard(): void
    {
        (new DashboardController())->index();
    }
}
