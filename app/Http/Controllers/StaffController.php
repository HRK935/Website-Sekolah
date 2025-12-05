<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $staff = Staff::with('user')->get();
        return response()->json($staff);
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
            'user_id' => 'required|exists:users,id',
            'nama_lengkap' => 'required|string',
            'jabatan' => 'nullable|string',
        ]);

        $staff = Staff::create($validated);
        return response()->json($staff, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Staff $staff)
    {
        return response()->json($staff->load('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Staff $staff)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'sometimes|string',
            'jabatan' => 'nullable|string',
        ]);

        $staff->update($validated);
        return response()->json($staff);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Staff $staff)
    {
        $staff->delete();
        return response()->json(['message' => 'Staff deleted']);
    }
}
