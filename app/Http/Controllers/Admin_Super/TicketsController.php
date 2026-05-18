<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TicketsController extends Controller
{
    /**
     * Display all tickets.
     *
     * @return View
     */
    public function index(): View
    {
      return view('super_admin.all-tickets');
    }
}
