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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:equipment,serial_number',
            'status' => 'nullable|in:available,assigned,maintenance,archived'
        ]);

        \App\Models\Equipment::create($validated);
        
        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Created Equipment',
            'description' => "Added {$validated['name']} to inventory."
        ]);
        
        return back()->with('success', 'Equipment added successfully.');
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Equipment $equipment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:equipment,serial_number,' . $equipment->id,
            'status' => 'nullable|in:available,assigned,maintenance,archived'
        ]);

        $equipment->update($validated);
        
        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Updated Equipment',
            'description' => "Modified details for {$equipment->name}."
        ]);
        
        return back()->with('success', 'Equipment updated successfully.');
    }

    public function archive(\App\Models\Equipment $equipment)
    {
        $equipment->update(['status' => 'archived']);
        
        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Archived Equipment',
            'description' => "Archived {$equipment->name}."
        ]);
        
        return back()->with('success', 'Equipment archived successfully.');
    }

    public function archived()
    {
        $equipment = \App\Models\Equipment::where('status', 'archived')->latest()->get();
        return view('equipment.archived', compact('equipment'));
    }

    public function restore(\App\Models\Equipment $equipment)
    {
        $equipment->update(['status' => 'available']); // default back to available or assigned
        
        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Restored Equipment',
            'description' => "Restored {$equipment->name} to available status."
        ]);
        
        return back()->with('success', 'Equipment restored successfully.');
    }
}
