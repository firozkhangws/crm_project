<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PackagesBillingController extends Controller
{
    /**
     * Display Packages & Billing management.
     *
     * @return View
     */
    public function index(): View
    {
        return view('super_admin.packages-billing');
    }
}
