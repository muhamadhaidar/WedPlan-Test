<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // AMBIL DATA (Pengganti mockClients)
    public function index()
    {
        return response()->json(Client::orderBy('created_at', 'desc')->get());
    }

    // TAMBAH KLIEN BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'partner' => 'nullable|string',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'required|string',
            'event_date' => 'required|date',
            'venue' => 'nullable|string',
            'budget' => 'numeric',
            'preferences' => 'array' // Pastikan dikirim sebagai array
        ]);

        // Set default status jika tidak dikirim
        $validated['status'] = 'planning';

        $client = Client::create($validated);

        return response()->json([
            'message' => 'Client created successfully',
            'data' => $client
        ], 201);
    }
}