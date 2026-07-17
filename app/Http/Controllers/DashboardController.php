<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        $activities = ActivityLog::where('user_id', auth()->id())
                        ->latest()
                        ->take(5)
                        ->get();

        return view('dashboard', compact('activities'));
    }
}