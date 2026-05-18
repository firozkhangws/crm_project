<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TallyReportsController extends Controller
{
    /**
     * Display Tally Reports.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.tally-reports');
    }
}
