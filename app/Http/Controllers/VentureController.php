<?php

namespace App\Http\Controllers;

use App\Models\Venture;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class VentureController extends Controller
{
    public function index()
    {
        $ventures = Venture::where('user_id', auth()->id())->latest()->get();
        
        $activities = \App\Models\ActivityLog::where('user_id', auth()->id())
                    ->latest()
                    ->take(5)
                    ->get();
    
        return view('startup.index', compact('ventures'));
    }

    public function create()
    {
        return view('startup.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'target_date' => 'nullable|date',
            'description' => 'required|string|min:10',
        ]);

        $venture = Venture::create([
            'user_id' => auth()->id(), 
            'name' => $request->name,
            'industry' => $request->category,
            'target_date' => $request->target_date ? $request->target_date . '-01' : null, 
            'description' => $request->description,
            'status' => 'active',
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'venture_id' => $venture->id,
            'action_type' => 'created_venture',
            'description' => 'Created a new venture: ' . $venture->name,
        ]);

        return redirect()->route('startup.index')->with('success', 'Venture created successfully!');
    }

    public function show(Venture $venture)
    {
        if ($venture->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('startup.show', compact('venture'));
    }

    public function edit(Venture $venture)
    {
        if ($venture->user_id !== auth()->id()) abort(403);

        return view('startup.create', compact('venture'));
    }

    public function update(Request $request, Venture $venture)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string|min:10',
        ]);

        $venture->update([
            'name' => $request->name,
            'industry' => $request->category,
            'description' => $request->description,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'venture_id' => $venture->id,
            'action_type' => 'updated_venture',
            'description' => 'Memperbarui detail startup: ' . $venture->name,
        ]);

        return redirect()->route('startup.show', $venture->id)->with('success', 'Update berhasil!');
    }
}