<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Setting::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string|unique:settings,key',
            'value' => 'nullable',
        ]);

        $setting = Setting::create([
            'key' => $validated['key'],
            'value' => $validated['value'] ?? null,
        ]);

        return response()->json($setting, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($key)
    {
        $setting = Setting::where('key', $key)->firstOrFail();
        return response()->json($setting, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $key)
    {
        $setting = Setting::where('key', $key)->findOrFail();
        $validated = $request->validate([
            'value' => 'nullable',
        ]);
        
        $setting->update($validated);
        return response()->json($setting, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $key)
    {
        $setting = Setting::where('key', $key)->findOrFail();
        $setting->delete();
        return response()->json([
            'message' => 'Setting deleted successfully.'
        ], 200);
    }
}
