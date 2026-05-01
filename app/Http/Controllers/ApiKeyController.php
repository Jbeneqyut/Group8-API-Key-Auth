<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApiKeyController extends Controller
{
    public function index()
    {
        return response()->json(ApiKey::all());
    }

    public function store(Request $request)
    {
        $apiKey = ApiKey::create([
            'name' => $request->name,
            'key' => Str::random(32),
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'API Key created',
            'data' => $apiKey
        ], 201);
    }

    public function destroy($id)
    {
        $apiKey = ApiKey::find($id);
        if (!$apiKey) {
            return response()->json(['message' => 'API Key not found'], 404);
        }
        $apiKey->delete();
        return response()->json(['message' => 'API Key deleted']);
    }

    public function toggleStatus($id)
    {
        $apiKey = ApiKey::find($id);
        if (!$apiKey) {
            return response()->json(['message' => 'API Key not found'], 404);
        }
        $apiKey->is_active = !$apiKey->is_active;
        $apiKey->save();
        return response()->json([
            'message' => 'API Key status updated',
            'is_active' => $apiKey->is_active
        ]);
    }
}