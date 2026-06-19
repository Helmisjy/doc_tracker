<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\PurchaseRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $widgets = [
            'total' => PurchaseRequest::count(),
            'draft' => PurchaseRequest::where('status', 'draft')->count(),
            'waiting_po' => PurchaseRequest::where('status', 'waiting_po')->count(),
            'completed' => PurchaseRequest::where('status', 'completed')->count(),
            'total_amount' => PurchaseRequest::sum('amount')
        ];
        
        $activities = ActivityLog::with('actor')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('activities', 'widgets'));
    }
}
