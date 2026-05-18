<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SalesReportsController extends Controller
{
    /**
     * Display Sales Reports.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.sales-reports');
    }
}
