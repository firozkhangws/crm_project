<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class KnowledgeBaseController extends Controller
{
    /**
     * Display the Knowledge Base management page.
     *
     * @return View
     */
    public function index(): View
    {
        return view('super_admin.knowledge-base');
    }
}
