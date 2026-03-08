<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Speaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SpeakerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $speakers = Auth::user()->speakers()->latest()->get();
        return view('speakers.index', compact('speakers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('speakers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('icons', 'public');
        }

        Auth::user()->speakers()->create([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'icon_path' => $iconPath,
        ]);

        return redirect()->route('speakers.index')->with('status', 'Speaker created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Speaker $speaker)
    {
        if ($speaker->user_id !== Auth::id()) {
            abort(403);
        }
        return view('speakers.show', compact('speaker'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Speaker $speaker)
    {
        if ($speaker->user_id !== Auth::id()) {
            abort(403);
        }
        return view('speakers.edit', compact('speaker'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Speaker $speaker)
    {
        if ($speaker->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $iconPath = $speaker->icon_path;
        if ($request->hasFile('icon')) {
            if ($iconPath) {
                Storage::disk('public')->delete($iconPath);
            }
            $iconPath = $request->file('icon')->store('icons', 'public');
        }

        $speaker->update([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'icon_path' => $iconPath,
        ]);

        return redirect()->route('speakers.index')->with('status', 'Speaker updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Speaker $speaker)
    {
        if ($speaker->user_id !== Auth::id()) {
            abort(403);
        }

        if ($speaker->icon_path) {
            Storage::disk('public')->delete($speaker->icon_path);
        }

        $speaker->delete();

        return redirect()->route('speakers.index')->with('status', 'Speaker deleted successfully.');
    }
}
