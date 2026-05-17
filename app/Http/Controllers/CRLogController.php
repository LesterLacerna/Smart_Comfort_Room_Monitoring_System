<?php

namespace App\Http\Controllers;

use App\Models\CRLog;
use Illuminate\Http\Request;

class CRLogController extends Controller
{
    // Receive data from ESP
    public function store(Request $request)
    {
        $request->validate([
            'cr'     => 'required|string',
            'status' => 'required|string',
        ]);

        CRLog::create([
            'cr_number' => $request->cr,
            'status'    => $request->status,
            'logged_at' => now(),
        ]);

        return response()->json([
            'message' => 'CR status logged successfully',
            'cr'      => $request->cr,
            'status'  => $request->status,
        ], 201);
    }

    // Get all logs
    public function index()
    {
        $logs = CRLog::orderBy('logged_at', 'desc')
                     ->take(50)
                     ->get();

        return response()->json($logs);
    }

    // Get current status
    public function currentStatus()
    {
        $cr1 = CRLog::where('cr_number', 'CR1')
                    ->latest('logged_at')
                    ->first();

        $cr2 = CRLog::where('cr_number', 'CR2')
                    ->latest('logged_at')
                    ->first();

        return response()->json([
            'CR1' => $cr1 ? $cr1->status : 'AVAILABLE',
            'CR2' => $cr2 ? $cr2->status : 'AVAILABLE',
        ]);
    }

    // Monitor page
    public function monitor()
    {
        $cr1 = CRLog::where('cr_number', 'CR1')
                    ->latest('logged_at')
                    ->first();

        $cr2 = CRLog::where('cr_number', 'CR2')
                    ->latest('logged_at')
                    ->first();

        $status = [
            'CR1' => $cr1 ? $cr1->status : 'AVAILABLE',
            'CR2' => $cr2 ? $cr2->status : 'AVAILABLE',
        ];

        return view('cr-monitor', compact('status'));
    }
}