<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ReportsController extends Controller
{
    /**
     * Display all reports.
     *
     * @return View
     */
    public function index(): View
    {
        return view('super_admin.all-reports');
    }
}
