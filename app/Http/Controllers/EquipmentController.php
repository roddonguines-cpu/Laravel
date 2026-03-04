<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipment = \App\Models\Equipment::where('status', '!=', 'archived')->latest()->get();
        return view('equipment.index', compact('equipment'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        \App\Models\Equipment::create($request->all());
        return back()->with('success', 'Equipment added successfully.');
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Equipment $equipment)
    {
        $equipment->update($request->all());
        return back()->with('success', 'Equipment updated successfully.');
    }

    public function archive(\App\Models\Equipment $equipment)
    {
        $equipment->update(['status' => 'archived']);
        return back()->with('success', 'Equipment archived successfully.');
    }
}
