<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Admin\StoreInvoiceRequest;

class InvoicesBillingController extends Controller
{
    /**
     * Display Invoices & Billing management.
     */
    public function index(Request $request): View
    {
        $clients = Client::latest()->get();
        $query = Invoice::with('client');

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('date_range')) {
            match ($request->date_range) {
                'today' => $query->whereDate('created_at', today()),
                'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
                'month' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
                '3months' => $query->where('created_at', '>=', now()->subMonths(3)),
                'year' => $query->whereYear('created_at', now()->year),
                default => null,
            };
        }

        $invoices = $query->latest()->get();

        return view('admin.invoices-billing', compact('clients', 'invoices'));
    }

    /**
     * Store a newly created invoice.
     */
    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        Invoice::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Invoice Created Successfully'
        ]);
    }

    /**
     * Update the specified invoice.
     */
    public function update(StoreInvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        $invoice->update($request->validated());
        $invoice->load('client');

        return response()->json([
            'success' => true,
            'message' => 'Invoice Updated Successfully',
            'invoice' => $invoice
        ]);
    }

    /**
     * Remove the specified invoice.
     */
    public function destroy(Invoice $invoice): JsonResponse
    {
        $invoice->delete();

        return response()->json([
            'success' => true,
            'message' => 'Invoice Deleted Successfully'
        ]);
    }
}
