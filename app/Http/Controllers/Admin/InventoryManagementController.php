<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Http\Requests\Admin\StoreInventoryRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class InventoryManagementController extends Controller
{
    /**
     * Display Inventory Management page with metrics, search, and filters.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $total_items = Inventory::count();
        $in_stock = Inventory::where('quantity', '>', DB::raw('threshold'))->count();
        $low_stock = Inventory::where('quantity', '>', 0)
            ->where('quantity', '<=', DB::raw('threshold'))
            ->count();
        $out_of_stock = Inventory::where('quantity', 0)->count();

        $categories = Inventory::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        $suppliers = Inventory::whereNotNull('supplier_name')
            ->where('supplier_name', '!=', '')
            ->distinct()
            ->pluck('supplier_name');

        $query = Inventory::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                  ->orWhere('item_name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('supplier_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('supplier_name')) {
            $query->where('supplier_name', $request->supplier_name);
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'in_stock') {
                $query->where('quantity', '>', DB::raw('threshold'));
            } elseif ($status === 'low_stock') {
                $query->where('quantity', '>', 0)
                      ->where('quantity', '<=', DB::raw('threshold'));
            } elseif ($status === 'out_of_stock') {
                $query->where('quantity', 0);
            }
        }

        $inventories = $query->latest()->get();

        return view('admin.inventory-management', compact(
            'inventories',
            'total_items',
            'in_stock',
            'low_stock',
            'out_of_stock',
            'categories',
            'suppliers'
        ));
    }

    /**
     * Store a newly created inventory item.
     *
     * @param StoreInventoryRequest $request
     * @return JsonResponse
     */
    public function store(StoreInventoryRequest $request): JsonResponse
    {
        $latest = Inventory::latest('id')->first();
        $nextId = $latest ? ($latest->id + 1) : 1;
        $sku = 'SKU-' . (1000 + $nextId);

        $purchase = $request->purchase_price;
        $selling = $request->selling_price;
        $margin = 0;
        if ($purchase > 0) {
            $margin = (($selling - $purchase) / $purchase) * 100;
        }

        $data = $request->validated();
        $data['sku'] = $sku;
        $data['profit_margin'] = $margin;
        $data['last_restocked'] = now();

        Inventory::create($data);

        return response()->json([
            'success' => 'Inventory Item Created Successfully!'
        ]);
    }

    /**
     * Show the inventory item data for editing.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function edit(int $id): JsonResponse
    {
        $inventory = Inventory::findOrFail($id);
        return response()->json($inventory);
    }

    /**
     * Update the specified inventory item.
     *
     * @param StoreInventoryRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(StoreInventoryRequest $request, int $id): JsonResponse
    {
        $inventory = Inventory::findOrFail($id);

        $purchase = $request->purchase_price;
        $selling = $request->selling_price;
        $margin = 0;
        if ($purchase > 0) {
            $margin = (($selling - $purchase) / $purchase) * 100;
        }

        $data = $request->validated();
        $data['profit_margin'] = $margin;

        if ($request->quantity > $inventory->quantity) {
            $data['last_restocked'] = now();
        }

        $inventory->update($data);

        return response()->json([
            'success' => 'Inventory Item Updated Successfully!'
        ]);
    }

    /**
     * Delete the specified inventory item.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $inventory = Inventory::findOrFail($id);
        $inventory->delete();

        return response()->json([
            'success' => 'Inventory Item Deleted Successfully!'
        ]);
    }
}
