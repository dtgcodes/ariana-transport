<?php

namespace App\Http\Controllers;

use App\Helpers\USData;
use App\Models\Yard;
use Illuminate\Http\Request;

class YardController extends Controller
{
    public function index(Request $request)
    {
        $query = Yard::withCount('recoveryJobs');
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%")
                  ->orWhere('county', 'like', "%{$request->search}%");
            });
        }
        $yards = $query->orderBy('name')->paginate(15)->withQueryString();
        return view('yards.index', compact('yards'));
    }

    public function create()
    {
        $states = USData::states();
        return view('yards.create', compact('states'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string',
            'county'     => 'nullable|string',
            'state'      => 'nullable|string|max:2',
            'zip'        => 'nullable|string|max:10',
            'phone'      => 'nullable|string',
            'daily_rate' => 'nullable|numeric|min:0',
            'status'     => 'required|in:active,inactive',
            'notes'      => 'nullable|string',
        ]);
        Yard::create($validated);
        return redirect()->route('yards.index')->with('success', 'Yard / storage location created.');
    }

    public function show(Yard $yard)
    {
        $yard->load(['recoveryJobs' => function ($q) { $q->latest()->limit(10); }, 'recoveryJobs.customer']);
        return view('yards.show', compact('yard'));
    }

    public function edit(Yard $yard)
    {
        $states = USData::states();
        return view('yards.edit', compact('yard', 'states'));
    }

    public function update(Request $request, Yard $yard)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string',
            'county'     => 'nullable|string',
            'state'      => 'nullable|string|max:2',
            'zip'        => 'nullable|string|max:10',
            'phone'      => 'nullable|string',
            'daily_rate' => 'nullable|numeric|min:0',
            'status'     => 'required|in:active,inactive',
            'notes'      => 'nullable|string',
        ]);
        $yard->update($validated);
        return redirect()->route('yards.index')->with('success', 'Yard updated.');
    }

    public function destroy(Yard $yard)
    {
        $yard->delete();
        return redirect()->route('yards.index')->with('success', 'Yard deleted.');
    }
}
