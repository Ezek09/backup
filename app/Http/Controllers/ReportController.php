<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    // 🟢 Get all reports
    public function index()
    {
        $reports = Report::join('ponds', 'reports.pond_id', '=', 'ponds.id')
            ->join('users', 'reports.worker_id', '=', 'users.id')
            ->select(
                'reports.*',
                'ponds.name as pond_name',
                'users.fullname as worker_name'
            )
            ->orderBy('reports.created_at', 'desc')
            ->get();

        return response()->json(['data' => $reports])
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

   public function store(Request $request)
{
    try {
        // Validate input
        $validated = $request->validate([
            'pond_id' => 'required|integer|exists:ponds,id',
            'worker_id' => 'required|integer|exists:users,id',
            'reason' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = null;

        // Handle optional image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reports', 'public');
        }

        // Create report
        $report = Report::create([
            'pond_id' => $validated['pond_id'],
            'worker_id' => $validated['worker_id'],
            'reason' => $validated['reason'],
            'image' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Report submitted successfully!',
            'data' => $report
        ], 201);

    } catch (\Illuminate\Validation\ValidationException $ve) {
        // Return validation errors as JSON
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $ve->errors()
        ], 422);
    } catch (\Exception $e) {
        // Log full error
        \Log::error('ReportController@store error: '.$e->getMessage());
        return response()->json([
            'message' => 'Failed to submit report',
            'error' => $e->getMessage()
        ], 500);
    }
}
}