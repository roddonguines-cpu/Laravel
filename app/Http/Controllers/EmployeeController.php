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
        $requests = \App\Models\RequestItem::where('type', 'request')->latest()->get();
        return view('employees.requests', compact('requests'));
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
}
