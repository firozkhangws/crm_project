<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Super Admin Dashboard.
     *
     * @return View
     */
    public function index(): View
    {
        return view('super_admin.dashboard');
    }
}
