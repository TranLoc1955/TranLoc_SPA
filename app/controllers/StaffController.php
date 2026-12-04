<?php

namespace App\Controllers;

use App\Controllers\Staff\DashboardController;
use App\Core\Controller;

/**
 * Controller StaffController - Wrapper chuyển hướng về phân hệ Staff Controllers
 */
class StaffController extends Controller
{
    /**
     * Bảng điều khiển ca trực Kỹ thuật viên
     */
    public function dashboard(): void
    {
        (new DashboardController())->index();
    }
}
