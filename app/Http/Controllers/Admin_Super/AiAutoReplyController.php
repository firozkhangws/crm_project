<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AiAutoReplyController extends Controller
{
    /**
     * Display AI & Auto Reply settings.
     *
     * @return View
     */
    public function index(): View
    {
        return view('super_admin.ai-auto-reply');
    }
}
