<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TableReservation;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class TableReservationController extends Controller
{
    /**
     * Display a listing of reservations.
     */
    public function index(Request $request)
    {
        $query = TableReservation::with(['user', 'restaurantTable']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('reservation_date', $request->date);
        } else {
            // Default to today and future reservations
            $query->whereDate('reservation_date', '>=', today());
        }

        // Search by reservation number or customer name
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('reservation_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
            });
        }

        $reservations = $query->orderBy('reservation_date')
            ->orderBy('reservation_time')
            ->paginate(20);

        // Get today's stats
        $stats = [
            'total_today' => TableReservation::whereDate('reservation_date', today())->count(),
            'pending_today' => TableReservation::whereDate('reservation_date', today())
                ->where('status', 'pending')->count(),
            'confirmed_today' => TableReservation::whereDate('reservation_date', today())
                ->where('status', 'confirmed')->count(),
        ];

        return view('admin.reservations.index', compact('reservations', 'stats'));
    }

    /**
     * Show the form for creating a new reservation.
     */
    public function create()
    {
        $tables = RestaurantTable::where('is_active', true)
            ->where('status', '!=', 'maintenance')
            ->orderBy('table_number')
            ->get();
        
        return view('admin.reservations.create', compact('tables'));
    }

    /**
     * Store a newly created reservation in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'restaurant_table_id' => 'required|exists:restaurant_tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'number_of_guests' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'special_requests' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,cancelled,completed,no_show'
        ]);

        // Generate reservation number
        $validated['reservation_number'] = 'RES-' . strtoupper(uniqid());

        // Auto-confirm if created by admin
        if ($validated['status'] === 'confirmed') {
            $validated['confirmed_at'] = now();
        }

        $reservation = TableReservation::create($validated);

        // Update table status if confirmed
        if ($reservation->status === 'confirmed') {
            $reservation->restaurantTable->update(['status' => 'reserved']);
        }

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservation created successfully.');
    }

    /**
     * Display the specified reservation.
     */
    public function show(TableReservation $reservation)
    {
        $reservation->load(['user', 'restaurantTable', 'orders']);
        
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Show the form for editing the specified reservation.
     */
    public function edit(TableReservation $reservation)
    {
        $tables = RestaurantTable::where('is_active', true)
            ->where('status', '!=', 'maintenance')
            ->orderBy('table_number')
            ->get();
        
        return view('admin.reservations.edit', compact('reservation', 'tables'));
    }

    /**
     * Update the specified reservation in storage.
     */
    public function update(Request $request, TableReservation $reservation)
    {
        $validated = $request->validate([
            'restaurant_table_id' => 'required|exists:restaurant_tables,id',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required',
            'number_of_guests' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'special_requests' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,cancelled,completed,no_show'
        ]);

        $reservation->update($validated);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservation updated successfully.');
    }

    /**
     * Confirm a reservation.
     */
    public function confirm(TableReservation $reservation)
    {
        $reservation->update([
            'status' => 'confirmed',
            'confirmed_at' => now()
        ]);

        // Update table status
        $reservation->restaurantTable->update(['status' => 'reserved']);

        return back()->with('success', 'Reservation confirmed successfully.');
    }

    /**
     * Cancel a reservation.
     */
    public function cancel(Request $request, TableReservation $reservation)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:500'
        ]);

        $reservation->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $validated['cancellation_reason']
        ]);

        // Update table status to available if it was reserved
        if ($reservation->restaurantTable->status === 'reserved') {
            $reservation->restaurantTable->update(['status' => 'available']);
        }

        return back()->with('success', 'Reservation cancelled successfully.');
    }

    /**
     * Mark reservation as completed.
     */
    public function complete(TableReservation $reservation)
    {
        $reservation->update(['status' => 'completed']);

        // Update table status to available
        $reservation->restaurantTable->update(['status' => 'available']);

        return back()->with('success', 'Reservation marked as completed.');
    }

    /**
     * Mark reservation as no-show.
     */
    public function noShow(TableReservation $reservation)
    {
        $reservation->update(['status' => 'no_show']);

        // Update table status to available
        $reservation->restaurantTable->update(['status' => 'available']);

        return back()->with('success', 'Reservation marked as no-show.');
    }

    /**
     * Get reservations calendar view.
     */
    public function calendar(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $reservations = TableReservation::with(['restaurantTable'])
            ->whereMonth('reservation_date', $month)
            ->whereYear('reservation_date', $year)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        return view('admin.reservations.calendar', compact('reservations', 'month', 'year'));
    }

    /**
     * Get today's reservations.
     */
    public function today()
    {
        $reservations = TableReservation::with(['user', 'restaurantTable'])
            ->whereDate('reservation_date', today())
            ->orderBy('reservation_time')
            ->get();

        return view('admin.reservations.today', compact('reservations'));
    }
}
