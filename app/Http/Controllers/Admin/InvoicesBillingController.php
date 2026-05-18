<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class InvoicesBillingController extends Controller
{
    /**
     * Display Invoices & Billing management.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.invoices-billing');
    }
}
