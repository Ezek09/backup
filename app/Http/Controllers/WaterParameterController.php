<?php
namespace App\Http\Controllers;

use App\Models\Pond;
use App\Models\WaterParameter;
use Illuminate\Http\Request;

class WaterParameterController extends Controller
{
    // GET /api/water-parameters
    public function index()
    {
        $ponds = Pond::with('waterParameters')->get();

        $response = $ponds->map(fn($pond) => [
            'pond_id' => $pond->id,
            'pond_name' => $pond->name,
            'parameters' => $pond->waterParameters->map(fn($wp) => [
                'week' => $wp->week,
                'month' => $wp->month,
                'temperature' => $wp->temperature,
                'ph' => $wp->ph,
                'do' => $wp->do,
                'nitrate' => $wp->nitrate,
                'alerts' => $wp->alerts,
                'suggestions' => $wp->suggestions,
            ]),
        ]);

        return response()->json(['data' => $response]);
    }

    // POST /api/water-parameters
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pond_id' => 'required|exists:ponds,id',
            'week' => 'required|integer|min:1|max:5',
            'month' => 'required|integer|min:1|max:12',
            'temperature' => 'required|numeric',
            'ph' => 'required|numeric',
            'do' => 'required|numeric',
            'nitrate' => 'nullable|numeric',
        ]);

        $wp = WaterParameter::create($validated);

        return response()->json([
            'message' => 'Water parameter recorded successfully',
            'data' => [
                'week' => $wp->week,
                'month' => $wp->month,
                'temperature' => $wp->temperature,
                'ph' => $wp->ph,
                'do' => $wp->do,
                'nitrate' => $wp->nitrate,
                'alerts' => $wp->alerts,
                'suggestions' => $wp->suggestions,
            ]
        ], 201);
    }

    // GET /api/water-parameters/{pond_id}
    public function show($pond_id)
    {
        $pond = Pond::with('waterParameters')->find($pond_id);
        if (!$pond) {
            return response()->json(['message' => 'Pond not found'], 404);
        }

        return response()->json([
            'pond_id' => $pond->id,
            'pond_name' => $pond->name,
            'parameters' => $pond->waterParameters->map(fn($wp) => [
                'week' => $wp->week,
                'month' => $wp->month,
                'temperature' => $wp->temperature,
                'ph' => $wp->ph,
                'do' => $wp->do,
                'nitrate' => $wp->nitrate,
                'alerts' => $wp->alerts,
                'suggestions' => $wp->suggestions,
            ]),
        ]);
    }
}
