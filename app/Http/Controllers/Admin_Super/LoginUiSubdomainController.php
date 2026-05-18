<?php

namespace App\Http\Controllers\Admin_Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class LoginUiSubdomainController extends Controller
{
    /**
     * Display Login UI & Subdomain settings.
     *
     * @return View
     */
    public function index(): View
    {
        return view('super_admin.login-ui-subdomain');
    }
}
