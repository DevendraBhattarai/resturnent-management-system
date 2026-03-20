<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.menuItem']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by order type
        if ($request->filled('order_type')) {
            $query->where('order_type', $request->order_type);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by order number or customer name
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get statistics
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'today_revenue' => Order::whereDate('created_at', today())
                ->where('payment_status', 'paid')
                ->sum('total'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.menuItem', 'tableReservation.restaurantTable']);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,out_for_delivery,delivered,completed,cancelled'
        ]);

        $order->update($validated);

        // Set confirmed_at timestamp
        if ($validated['status'] === 'confirmed' && !$order->confirmed_at) {
            $order->update(['confirmed_at' => now()]);
        }

        // Set completed_at timestamp
        if ($validated['status'] === 'completed' && !$order->completed_at) {
            $order->update(['completed_at' => now()]);
        }

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Update payment status.
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded'
        ]);

        $order->update($validated);

        return back()->with('success', 'Payment status updated successfully.');
    }

    /**
     * Cancel an order.
     */
    public function cancel(Request $request, Order $order)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:500'
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $validated['cancellation_reason']
        ]);

        return back()->with('success', 'Order cancelled successfully.');
    }

    /**
     * Print order receipt.
     */
    public function printReceipt(Order $order)
    {
        $order->load(['user', 'items.menuItem', 'tableReservation.restaurantTable']);
        
        return view('admin.orders.receipt', compact('order'));
    }

    /**
     * Get order statistics.
     */
    public function statistics(Request $request)
    {
        $period = $request->input('period', 'today'); // today, week, month, year

        $query = Order::where('payment_status', 'paid');

        switch ($period) {
            case 'today':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'year':
                $query->whereYear('created_at', now()->year);
                break;
        }

        $stats = [
            'total_orders' => $query->count(),
            'total_revenue' => $query->sum('total'),
            'average_order_value' => $query->avg('total'),
            'delivery_orders' => $query->where('order_type', 'delivery')->count(),
            'dine_in_orders' => $query->where('order_type', 'dine_in')->count(),
            'takeaway_orders' => $query->where('order_type', 'takeaway')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Get today's orders (for dashboard).
     */
    public function todayOrders()
    {
        $orders = Order::with(['user', 'items.menuItem'])
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.orders.today', compact('orders'));
    }

    /**
     * Assign delivery person (if you have delivery system).
     */
    public function assignDelivery(Request $request, Order $order)
    {
        $validated = $request->validate([
            'delivery_person_id' => 'required|exists:users,id'
        ]);

        // You can add a delivery_person_id column to orders table
        // $order->update($validated);

        return back()->with('success', 'Delivery person assigned successfully.');
    }
}
