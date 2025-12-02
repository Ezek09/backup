<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockRequest;
use App\Models\StockingLog;
use App\Models\Net;
use Illuminate\Support\Facades\DB;

class StockRequestController extends Controller
{
    // List all stock requests (optionally filter by worker)
    public function index(Request $request)
    {
        $workerId = $request->query('user_id');
        $query = StockRequest::with(['worker', 'pond', 'net'])->orderByDesc('created_at');

        if ($workerId) {
            $query->where('user_id', $workerId);
        }

        return response()->json($query->get());
    }

    // Store a new stock request
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'  => 'required|integer|exists:users,id',
            'pond_id'  => 'required|integer|exists:ponds,id',
            'species'  => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'net_id'   => 'nullable|integer|exists:nets,id',
            'note'     => 'nullable|string|max:500',
        ]);

        try {
            // Set default status to 'pending'
            $validated['status'] = 'pending';

            $requestObj = StockRequest::create($validated);

            return response()->json([
                'message' => 'Stock request created successfully',
                'request' => $requestObj
            ], 201);
        } catch (\Exception $e) {
            \Log::error('StockRequest creation failed: '.$e->getMessage());
            return response()->json([
                'message' => 'Server error creating stock request'
            ], 500);
        }
    }

    // Show a specific request
    public function show($id)
    {
        $requestObj = StockRequest::with(['worker', 'pond', 'net'])->find($id);
        if (!$requestObj) {
            return response()->json(['message' => 'Request not found'], 404);
        }

        return response()->json($requestObj);
    }

    // Approve or reject a request
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $stockRequest = StockRequest::findOrFail($id);
        $stockRequest->update(['status' => $validated['status']]);

        // If approved, create StockingLog and update net quantity
        if ($validated['status'] === 'approved') {
            DB::transaction(function () use ($stockRequest) {
                $netId = $stockRequest->net_id;

                // If no net specified, create one automatically
                if (!$netId) {
                    $net = Net::create([
                        'pond_id' => $stockRequest->pond_id,
                        'identifier' => 'Auto Net '.$stockRequest->id,
                        'quantity' => 0,
                    ]);
                    $netId = $net->id;
                }

                // Update net quantity
                $net = Net::find($netId);
                $net->quantity += $stockRequest->quantity;
                $net->save();

                // Create StockingLog
                StockingLog::create([
                    'user_id'     => $stockRequest->user_id,
                    'pond_id'     => $stockRequest->pond_id,
                    'net_id'      => $netId,
                    'species'     => $stockRequest->species,
                    'quantity'    => $stockRequest->quantity,
                    'action_type' => 'stock_request_approved',
                    'action_date' => now(),
                ]);
            });
        }

        return response()->json(['message' => 'Stock request updated successfully']);
    }

    // Delete a request
    public function destroy($id)
    {
        $requestObj = StockRequest::find($id);
        if (!$requestObj) {
            return response()->json(['message' => 'Request not found'], 404);
        }

        $requestObj->delete();
        return response()->json(['message' => 'Stock request deleted']);
    }
}
