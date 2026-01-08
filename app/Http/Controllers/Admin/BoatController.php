<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Boat;
use Illuminate\Http\Request;

class BoatController extends Controller
{
    /**
     * Display a listing of boats
     */
    public function index()
    {
        $boats = Boat::with('latestPosition')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.boats.index', compact('boats'));
    }

    /**
     * Show the form for creating a new boat
     */
    public function create()
    {
        return view('admin.boats.create');
    }

    /**
     * Store a newly created boat
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|string|unique:boats,device_id|max:255',
            'name' => 'required|string|max:255',
            'owner' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? (bool) $request->is_active : true;

        Boat::create($validated);

        return redirect()->route('admin.boats.index')
            ->with('success', 'Kapal berhasil ditambahkan!');
    }

    /**
     * Display the specified boat
     */
    public function show(Boat $boat)
    {
        $boat->load([
            'positions' => function ($query) {
                $query->latest('recorded_at')->limit(10);
            },
            'tilts' => function ($query) {
                $query->latest('recorded_at')->limit(10);
            }
        ]);

        return view('admin.boats.show', compact('boat'));
    }

    /**
     * Show the form for editing the specified boat
     */
    public function edit(Boat $boat)
    {
        return view('admin.boats.edit', compact('boat'));
    }

    /**
     * Update the specified boat
     */
    public function update(Request $request, Boat $boat)
    {
        $validated = $request->validate([
            'device_id' => 'required|string|max:255|unique:boats,device_id,' . $boat->id,
            'name' => 'required|string|max:255',
            'owner' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? (bool) $request->is_active : false;

        $boat->update($validated);

        return redirect()->route('admin.boats.index')
            ->with('success', 'Data kapal berhasil diupdate!');
    }

    /**
     * Remove the specified boat
     */
    public function destroy(Boat $boat)
    {
        // Delete related positions and tilts
        $boat->positions()->delete();
        $boat->tilts()->delete();

        // Delete boat
        $boat->delete();

        return redirect()->route('admin.boats.index')
            ->with('success', 'Kapal berhasil dihapus!');
    }
}
