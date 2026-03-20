<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use App\Models\TableReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = TableReservation::with(['restaurantTable'])
            ->where('user_id', Auth::id())
            ->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'desc')
            ->paginate(10);

        return view('user.reservations.index', compact('reservations'));
    }
    /**
     * Show the form for creating a new reservation.
     */
    public function create()
    {
        // Get all active tables ordered by table number
        $tables = RestaurantTable::where('is_active', true)
            ->where('status', 'available')
            ->orderBy('table_number')
            ->get();

        return view('user.reservations.create', compact('tables'));
    }

    /**
     * Store a newly created reservation in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_table_id' => 'required|exists:restaurant_tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'number_of_guests' => 'required|integer|min:1|max:20',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'special_requests' => 'nullable|string|max:500'
        ]);

        // Check if table capacity is sufficient
        $table = RestaurantTable::findOrFail($validated['restaurant_table_id']);
        
        if ($table->seating_capacity < $validated['number_of_guests']) {
            return back()->withErrors([
                'restaurant_table_id' => 'Selected table cannot accommodate ' . $validated['number_of_guests'] . ' guests.'
            ])->withInput();
        }

        // Check for existing reservations at the same time (optional)
        $existingReservation = TableReservation::where('restaurant_table_id', $validated['restaurant_table_id'])
            ->where('reservation_date', $validated['reservation_date'])
            ->where('reservation_time', $validated['reservation_time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingReservation) {
            return back()->withErrors([
                'reservation_time' => 'This table is already reserved at the selected time. Please choose a different time or table.'
            ])->withInput();
        }

        // Create reservation
        $reservation = TableReservation::create([
            'user_id' => auth()->id(),
            'restaurant_table_id' => $validated['restaurant_table_id'],
            'reservation_number' => 'RES-' . strtoupper(uniqid()),
            'reservation_date' => $validated['reservation_date'],
            'reservation_time' => $validated['reservation_time'],
            'number_of_guests' => $validated['number_of_guests'],
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'special_requests' => $validated['special_requests'],
            'status' => 'pending', // or 'confirmed' if auto-confirming
        ]);

        // Optional: Send confirmation email
        // Mail::to($reservation->customer_email)->send(new ReservationConfirmation($reservation));

        return redirect()->route('user.reservations.index', $reservation)
            ->with('success', 'Your reservation has been confirmed! Reservation number: ' . $reservation->reservation_number);
    }

    /**
     * Display the specified reservation.
     */
    public function show(TableReservation $reservation)
    {
        // Make sure user can only see their own reservations
        if ($reservation->user_id !== auth()->id()) {
            abort(403);
        }

        $reservation->load('restaurantTable');
        
        return view('user.reservations.show', compact('reservation'));
    }

    /**
     * Show the form for editing the specified reservation.
     */
    public function edit(TableReservation $reservation)
    {
        // Make sure user can only edit their own reservations
        if ($reservation->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow editing if reservation is pending or confirmed
        if (!in_array($reservation->status, ['pending', 'confirmed'])) {
            return redirect()->route('user.reservations.show', $reservation)
                ->with('error', 'This reservation cannot be modified.');
        }

        // Get available tables
        $tables = RestaurantTable::where('is_active', true)
            ->where('status', 'available')
            ->orderBy('table_number')
            ->get();

        return view('user.reservations.edit', compact('reservation', 'tables'));
    }

    /**
     * Update the specified reservation in storage.
     */
    public function update(Request $request, TableReservation $reservation)
    {
        // Make sure user can only update their own reservations
        if ($reservation->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow updating if reservation is pending or confirmed
        if (!in_array($reservation->status, ['pending', 'confirmed'])) {
            return redirect()->route('user.reservations.show', $reservation)
                ->with('error', 'This reservation cannot be modified.');
        }

        $validated = $request->validate([
            'restaurant_table_id' => 'required|exists:restaurant_tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'number_of_guests' => 'required|integer|min:1|max:20',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'special_requests' => 'nullable|string|max:500'
        ]);

        // Check table capacity
        $table = RestaurantTable::findOrFail($validated['restaurant_table_id']);
        
        if ($table->seating_capacity < $validated['number_of_guests']) {
            return back()->withErrors([
                'restaurant_table_id' => 'Selected table cannot accommodate ' . $validated['number_of_guests'] . ' guests.'
            ])->withInput();
        }

        // Check for conflicts (excluding current reservation)
        $existingReservation = TableReservation::where('restaurant_table_id', $validated['restaurant_table_id'])
            ->where('reservation_date', $validated['reservation_date'])
            ->where('reservation_time', $validated['reservation_time'])
            ->where('id', '!=', $reservation->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingReservation) {
            return back()->withErrors([
                'reservation_time' => 'This table is already reserved at the selected time.'
            ])->withInput();
        }

        // Update reservation
        $reservation->update($validated);

        return redirect()->route('user.reservations.show', $reservation)
            ->with('success', 'Your reservation has been updated successfully!');
    }

    /**
     * Cancel the specified reservation.
     */
    public function cancel(TableReservation $reservation)
    {
        // Make sure user can only cancel their own reservations
        if ($reservation->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow canceling if reservation is pending or confirmed
        if (!in_array($reservation->status, ['pending', 'confirmed'])) {
            return redirect()->route('user.reservations.show', $reservation)
                ->with('error', 'This reservation cannot be cancelled.');
        }

        $reservation->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => 'Cancelled by customer'
        ]);

        return redirect()->route('user.reservations.index')
            ->with('success', 'Your reservation has been cancelled.');
    }
   public function history()
    {
        $reservations = TableReservation::with('restaurantTable')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['completed', 'cancelled', 'no_show'])
            ->orderBy('reservation_date', 'desc')
            ->paginate(10); // IMPORTANT: use paginate, not get()

        return view('user.reservations.history', compact('reservations'));
    }

    public function upcoming()
    {
        $today = Carbon::today();

        $reservations = TableReservation::with('restaurantTable')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('reservation_date', '>=', $today)
            ->orderBy('reservation_date', 'asc')
            ->orderBy('reservation_time', 'asc')
            ->paginate(6); // adjust per page if needed

        return view('user.reservations.upcoming', compact('reservations'));
    }
}