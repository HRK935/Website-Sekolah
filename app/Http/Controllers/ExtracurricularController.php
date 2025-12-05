<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use Illuminate\Http\Request;

class ExtracurricularController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $extracurriculars = Extracurricular::all();
        return response()->json($extracurriculars);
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
            'nama_ekskul' => 'required|string',
            'pembina' => 'nullable|string',
            'hari' => 'nullable|string',
            'jam' => 'nullable|date_format:H:i',
        ]);

        $extracurricular = Extracurricular::create($validated);
        return response()->json($extracurricular, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Extracurricular $extracurricular)
    {
        return response()->json($extracurricular);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Extracurricular $extracurricular)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'nama_ekskul' => 'sometimes|string',
            'pembina' => 'nullable|string',
            'hari' => 'nullable|string',
            'jam' => 'nullable|date_format:H:i',
        ]);

        $extracurricular->update($validated);
        return response()->json($extracurricular);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();
        return response()->json(['message' => 'Extracurricular deleted']);
    }
}
