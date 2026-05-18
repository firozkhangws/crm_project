<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the companies.
     *
     * @return View
     */
    public function index(): View
    {
        return view('super_admin.companies');
    }
}
