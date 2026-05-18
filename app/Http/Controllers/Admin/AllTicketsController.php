<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Http\Requests\Admin\StoreTicketRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\View\View;

class AllTicketsController extends Controller
{
    /**
     * Display a listing of the tickets.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Ticket::query();

        // Filtering
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('issue_category')) {
            $query->where('issue_category', $request->issue_category);
        }

        $tickets = $query->latest()->get();

        // Statistics
        $totalRaised       = Ticket::count();
        $openTickets       = Ticket::where('status', 'Open')->count();
        $inProgressTickets = Ticket::where('status', 'In Progress')->count();
        $resolvedTickets   = Ticket::where('status', 'Resolved')->count();

        return view('admin.all-tickets', compact(
            'tickets', 
            'totalRaised', 
            'openTickets', 
            'inProgressTickets', 
            'resolvedTickets'
        ));
    }

    /**
     * Store a newly created ticket in storage.
     *
     * @param StoreTicketRequest $request
     * @return JsonResponse
     */
    public function store(StoreTicketRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            
            // Handle File Upload
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/tickets'), $fileName);
                $data['attachment'] = $fileName;
            }

            // Generate Ticket ID
            $data['ticket_id'] = 'TKT-' . rand(1000, 9999);
            $data['status']    = 'Open';

            $ticket = Ticket::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Ticket raised successfully.',
                'data'    => $ticket
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to raise ticket: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified ticket.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function edit(int $id): JsonResponse
    {
        $ticket = Ticket::findOrFail($id);
        return response()->json($ticket);
    }

    /**
     * Update the specified ticket in storage.
     *
     * @param StoreTicketRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(StoreTicketRequest $request, int $id): JsonResponse
    {
        try {
            $ticket = Ticket::findOrFail($id);
            $data   = $request->validated();

            // Handle File Update
            if ($request->hasFile('attachment')) {
                // Delete old file if exists
                if ($ticket->attachment && file_exists(public_path('uploads/tickets/' . $ticket->attachment))) {
                    unlink(public_path('uploads/tickets/' . $ticket->attachment));
                }

                $file = $request->file('attachment');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/tickets'), $fileName);
                $data['attachment'] = $fileName;
            }

            $ticket->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Ticket updated successfully.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update ticket: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified ticket from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $ticket = Ticket::findOrFail($id);

            // Delete attachment
            if ($ticket->attachment && file_exists(public_path('uploads/tickets/' . $ticket->attachment))) {
                unlink(public_path('uploads/tickets/' . $ticket->attachment));
            }

            $ticket->delete();

            return response()->json([
                'success' => true,
                'message' => 'Ticket deleted successfully.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete ticket: ' . $e->getMessage()
            ], 500);
        }
    }
}
