<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LastNameSenderController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'last_name' => 'required|string|max:255',
        ]);

        $response = Http::post('https://project-b-domain.com/api/store-last-name', [
            'last_name' => $validated['last_name'],
        ]);

        return response()->json([
            'sent' => $validated['last_name'],
            'response' => $response->json(),
        ]
    }
}
