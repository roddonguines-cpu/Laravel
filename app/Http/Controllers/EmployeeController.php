<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = \App\Models\Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function requests()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $roleName = optional($user->role)->name;

        if ($roleName === 'Employee') {
            // Employees only see their own requests
            $employee = \App\Models\Employee::where('email', $user->email)->first();
            $requests = \App\Models\RequestItem::where('type', 'request')
                ->where('employee_id', optional($employee)->id)
                ->latest()
                ->get();
        } else {
            // Admins see all pending requests
            $requests = \App\Models\RequestItem::where('type', 'request')
                ->where('status', 'pending')
                ->latest()
                ->get();
        }

        return view('employees.requests', compact('requests'));
    }

    /**
     * Approve a pending equipment request (Admin only)
     */
    public function approveRequest(Request $request, $id)
    {
        $requestItem = \App\Models\RequestItem::findOrFail($id);
        
        // Update request status
        $requestItem->update(['status' => 'approved']);

        // Update equipment status
        if ($requestItem->equipment_id) {
            $equipment = \App\Models\Equipment::find($requestItem->equipment_id);
            if ($equipment) {
                $equipment->update(['status' => 'assigned']);
            }
        }

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Approved Request',
            'description' => "Approved request #{$requestItem->id} for {$requestItem->employee->name}."
        ]);

        return redirect()->back()->with('success', 'Request has been approved successfully.');
    }

    /**
     * Reject a pending equipment request (Admin only)
     */
    public function rejectRequest(Request $request, $id)
    {
        $requestItem = \App\Models\RequestItem::findOrFail($id);
        
        // Update request status
        $requestItem->update(['status' => 'rejected']);

        // Update equipment status
        if ($requestItem->equipment_id) {
            $equipment = \App\Models\Equipment::find($requestItem->equipment_id);
            if ($equipment) {
                $equipment->update(['status' => 'available']);
            }
        }

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Rejected Request',
            'description' => "Rejected request #{$requestItem->id} from {$requestItem->employee->name}."
        ]);

        return redirect()->back()->with('success', 'Request has been rejected.');
    }

    public function approved()
    {
        $approved = \App\Models\RequestItem::where('status', 'approved')->latest()->get();
        return view('employees.approved', compact('approved'));
    }

    public function logs()
    {
        $logs = \App\Models\ActivityLog::with('user')->latest()->get();
        return view('employees.logs', compact('logs'));
    }

    /**
     * Show the form for creating a new equipment request.
     */
    public function createRequest()
    {
        // Only fetch equipment that is available 
        $equipmentList = \App\Models\Equipment::where('status', 'available')->get();
        return view('employees.create_request', compact('equipmentList'));
    }

    /**
     * Store a newly created equipment request in storage.
     */
    public function storeRequest(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'reason' => 'required|string|max:1000',
        ]);

        // Find the Employee profile corresponding to the currently logged in user
        $userEmail = \Illuminate\Support\Facades\Auth::user()->email;
        $employee = \App\Models\Employee::where('email', $userEmail)->firstOrFail();

        \App\Models\RequestItem::create([
            'employee_id' => $employee->id,
            'equipment_id' => $validated['equipment_id'],
            'type' => 'request',
            'status' => 'pending',
            'reason' => $validated['reason'],
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Equipment Requested',
            'description' => "Requested equipment ID {$validated['equipment_id']}."
        ]);

        return redirect()->route('employees.requests')->with('success', 'Equipment request submitted successfully!');
    }
}
