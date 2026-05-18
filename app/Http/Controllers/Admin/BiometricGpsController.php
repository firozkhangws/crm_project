<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class BiometricGpsController extends Controller
{
    /**
     * Display Biometric & GPS management.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.biometric-gps');
    }
}
