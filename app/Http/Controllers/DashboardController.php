<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show a simple dashboard.
     */
    public function index()
    {
        $stats = [
            'total_employees' => \App\Models\Employee::count(),
            'total_equipment' => \App\Models\Equipment::count(),
            'pending_requests' => \App\Models\RequestItem::where('status', 'pending')->count(),
            'approved_requests' => \App\Models\RequestItem::where('status', 'approved')->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
