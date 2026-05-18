<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class InventoryManagementController extends Controller
{
    /**
     * Display Inventory Management page.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.inventory-management');
    }
}
