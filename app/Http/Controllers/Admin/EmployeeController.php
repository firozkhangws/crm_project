<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Display the employee management page.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.employee');
    }
}
