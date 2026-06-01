<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\WhatsappSetting;
use App\Models\WhatsappTrigger;
use App\Models\WhatsappTemplate;
use App\Http\Requests\Admin\StoreWhatsappTriggerRequest;
use App\Http\Requests\Admin\StoreWhatsappTemplateRequest;

class WhatsappSettingsController extends Controller
{
    /**
     * Display Whatsapp Settings.
     *
     * @return View
     */
    public function index(): View
    {
        $setting = WhatsappSetting::first();

        $triggers = WhatsappTrigger::latest()->get();

        $templates = WhatsappTemplate::latest()->get();

        return view('admin.whatsapp-settings', compact('triggers','templates','setting'));
    }

    public function storeTrigger(StoreWhatsappTriggerRequest $request)
    {
        WhatsappTrigger::create($request->validated());

        return response()->json([

            'success' => true,
            'message' => 'Trigger Created Successfully'

        ]);
    }

    public function storeTemplate(StoreWhatsappTemplateRequest $request)
    {
        WhatsappTemplate::create($request->validated());

        return response()->json([

            'success' => true,
            'message' => 'Template Created Successfully'

        ]);
    }
}
