<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SystemManagementController extends Controller
{
    /**
     * Display System Management settings.
     *
     * @return View
     */
    public function index(): View
    {
        return view('super_admin.system-management');
    }
}
