<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class RestaurantTableController extends Controller
{
    /**
     * Display a listing of restaurant tables.
     */
    public function index(Request $request)
    {
        $query = RestaurantTable::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        $tables = $query->orderBy('table_number')
            ->paginate(20);

        return view('admin.tables.index', compact('tables'));
    }

    /**
     * Show the form for creating a new restaurant table.
     */
    public function create()
    {
        return view('admin.tables.create');
    }

    /**
     * Store a newly created restaurant table in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|unique:restaurant_tables,table_number',
            'seating_capacity' => 'required|integer|min:1',
            'location' => 'required|in:indoor,outdoor,terrace,private_room',
            'status' => 'required|in:available,occupied,reserved,maintenance',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
            'minimum_order' => 'nullable|numeric|min:0'
        ]);

        $table = RestaurantTable::create($validated);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table created successfully.');
    }

    /**
     * Display the specified restaurant table.
     */
    public function show(RestaurantTable $table)
    {
        $table->load(['reservations' => function($query) {
            $query->latest()->take(10);
        }]);
        
        return view('admin.tables.show', compact('table'));
    }

    /**
     * Show the form for editing the specified restaurant table.
     */
    public function edit(RestaurantTable $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    /**
     * Update the specified restaurant table in storage.
     */
    public function update(Request $request, RestaurantTable $table)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|unique:restaurant_tables,table_number,' . $table->id,
            'seating_capacity' => 'required|integer|min:1',
            'location' => 'required|in:indoor,outdoor,terrace,private_room',
            'status' => 'required|in:available,occupied,reserved,maintenance',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
            'minimum_order' => 'nullable|numeric|min:0'
        ]);

        $table->update($validated);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table updated successfully.');
    }

    /**
     * Remove the specified restaurant table from storage.
     */
    public function destroy(RestaurantTable $table)
    {
        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table deleted successfully.');
    }

    /**
     * Update table status.
     */
    public function updateStatus(Request $request, RestaurantTable $table)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,occupied,reserved,maintenance'
        ]);

        $table->update($validated);

        return back()->with('success', 'Table status updated successfully.');
    }

    /**
     * Toggle table active status.
     */
    public function toggleActive(RestaurantTable $table)
    {
        $table->update(['is_active' => !$table->is_active]);

        return back()->with('success', 'Table active status updated successfully.');
    }

    /**
     * Get available tables for a specific date and time.
     */
    public function getAvailableTables(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'required',
            'guests' => 'required|integer|min:1'
        ]);

        $tables = RestaurantTable::where('is_active', true)
            ->where('seating_capacity', '>=', $validated['guests'])
            ->where('status', '!=', 'maintenance')
            ->whereDoesntHave('reservations', function($query) use ($validated) {
                $query->where('reservation_date', $validated['date'])
                      ->whereIn('status', ['pending', 'confirmed'])
                      ->whereRaw("ABS(TIME_TO_SEC(TIMEDIFF(reservation_time, ?))) < 7200", [$validated['time']]);
            })
            ->orderBy('seating_capacity')
            ->get();

        return response()->json($tables);
    }
}
