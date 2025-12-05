<?php

namespace App\Http\Controllers;

use App\Models\Ppdb;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ppdbs = Ppdb::all();
        return response()->json($ppdbs);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string',
            'asal_sekolah' => 'required|string',
            'status' => 'nullable|in:pending,diterima,ditolak',
        ]);

        $ppdb = Ppdb::create($validated);
        return response()->json($ppdb, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ppdb $ppdb)
    {
        return response()->json($ppdb);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ppdb $ppdb)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ppdb $ppdb)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'sometimes|string',
            'asal_sekolah' => 'sometimes|string',
            'status' => 'sometimes|in:pending,diterima,ditolak',
        ]);

        $ppdb->update($validated);
        return response()->json($ppdb);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ppdb $ppdb)
    {
        $ppdb->delete();
        return response()->json(['message' => 'PPDB deleted']);
    }
}
