<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class WhatsappSettingsController extends Controller
{
    /**
     * Display Whatsapp Settings.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.whatsapp-settings');
    }
}
