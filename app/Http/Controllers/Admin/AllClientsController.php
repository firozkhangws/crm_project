<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Http\Requests\Admin\StoreClientRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\View\View;

class AllClientsController extends Controller
{
    /**
     * Display a listing of the clients.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Client::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('date_added')) {
            $dateFilter = $request->date_added;
            switch ($dateFilter) {
                case 'Today':
                    $query->whereDate('created_at', Carbon::today());
                    break;
                case 'Yesterday':
                    $query->whereDate('created_at', Carbon::yesterday());
                    break;
                case 'Last 7 Days':
                    $query->where('created_at', '>=', Carbon::now()->subDays(7));
                    break;
                case 'Last 30 Days':
                    $query->where('created_at', '>=', Carbon::now()->subDays(30));
                    break;
            }
        }

        $clients = $query->latest()->get();

        $totalClients     = Client::count();
        $activeClients    = Client::where('status', 'Active')->count();
        $prospects        = Client::where('status', 'Pending')->count();
        $revenueThisMonth = "₹0"; // Placeholder

        return view('admin.all-clients', compact(
            'clients', 
            'totalClients', 
            'activeClients', 
            'prospects', 
            'revenueThisMonth'
        ));
    }

    /**
     * Store a newly created client in storage.
     *
     * @param StoreClientRequest $request
     * @return JsonResponse
     */
    public function store(StoreClientRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            
            $latestClient = Client::orderBy('id', 'desc')->first();
            $nextId = $latestClient ? $latestClient->id + 1 : 1;
            $data['client_id'] = 'CLI-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

            $client = Client::create($data);

            return response()->json([
                'status'  => 'success',
                'message' => 'Client created successfully.',
                'data'    => $client
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to create client: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified client.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function edit(int $id): JsonResponse
    {
        $client = Client::findOrFail($id);
        return response()->json($client);
    }

    /**
     * Update the specified client in storage.
     *
     * @param StoreClientRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(StoreClientRequest $request, int $id): JsonResponse
    {
        try {
            $client = Client::findOrFail($id);
            $client->update($request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'Client updated successfully.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to update client: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified client from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $client = Client::findOrFail($id);
            $client->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Client deleted successfully.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to delete client: ' . $e->getMessage()
            ], 500);
        }
    }
}
