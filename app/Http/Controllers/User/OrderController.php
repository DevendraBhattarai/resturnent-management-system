<?php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Display a listing of the user's orders.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order (checkout).
     */
    public function create()
    {
        $cartItems = session()->get('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('user.cart.index')
                ->with('error', 'Your cart is empty. Add some items before checkout.');
        }
        
        $subtotal = collect($cartItems)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
        
        $tax = $subtotal * 0.10;
        
        return view('user.orders.create', compact('cartItems', 'subtotal', 'tax'));
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        
        $cartItems = session()->get('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('user.cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'order_type' => 'required|in:delivery,takeaway,dine_in',
            'delivery_address' => 'required_if:order_type,delivery|nullable|string|max:255',
            'delivery_city' => 'required_if:order_type,delivery|nullable|string|max:100',
            'delivery_state' => 'required_if:order_type,delivery|nullable|string|max:100',
            'delivery_zip' => 'required_if:order_type,delivery|nullable|string|max:20',
            'delivery_phone' => 'required_if:order_type,delivery|nullable|string|max:20',
            'special_instructions' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cash,card,online,wallet',
        ]);

        // Calculate totals
        $subtotal = collect($cartItems)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
        
        $tax = $subtotal * 0.10;
        $deliveryFee = $validated['order_type'] === 'delivery' ? 5.00 : 0.00;
        $discount = 0.00; // Apply promo codes here if implemented
        $total = $subtotal + $tax + $deliveryFee - $discount;

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'order_type' => $validated['order_type'],
            'status' => 'pending',
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_method'] === 'cash' ? 'pending' : 'pending',
            'customer_name' => auth()->user()->name,
            'customer_phone' => auth()->user()->phone,
            'customer_email' => auth()->user()->email,
            'delivery_address' => $validated['delivery_address'] ?? null,
            'delivery_city' => $validated['delivery_city'] ?? null,
            'delivery_state' => $validated['delivery_state'] ?? null,
            'delivery_zip' => $validated['delivery_zip'] ?? null,
            'delivery_phone' => $validated['delivery_phone'] ?? null,
            'special_instructions' => $validated['special_instructions'] ?? null,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'delivery_fee' => $deliveryFee,
            'discount' => $discount,
            'total' => $total,
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $item['id'],
                'item_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'total_price' => $item['price'] * $item['quantity'],
            ]);
        }

        if ($validated['payment_method'] === 'online') {

        return redirect()->route('esewa.pay', [
            'order_id' => $order->id
        ]);
}

// Cash / others
session()->forget('cart');

return redirect()
    ->route('user.orders.show', $order)
    ->with('success', 'Order placed successfully!');
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        // Make sure user can only view their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.menuItem');

        return view('user.orders.show', compact('order'));
    }

    /**
     * Cancel the specified order.
     */
    public function cancel(Order $order)
    {
        // Make sure user can only cancel their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow canceling pending or confirmed orders
        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return redirect()->route('user.orders.show', $order)
                ->with('error', 'This order cannot be cancelled.');
        }

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return redirect()->route('user.orders.show', $order)
            ->with('success', 'Your order has been cancelled.');
    }

    /**
     * Track order status.
     */
    public function track(Order $order)
    {
        // Make sure user can only track their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.orders.track', compact('order'));
    }
        public function active()
    {
        $orders = Order::with([
                'items.menuItem' // eager load items + menu item relation
            ])
            //->where('user_id', Auth::id())
            ->whereIn('status', [
                'pending',
                'confirmed',
                'preparing',
                'ready',
                'out_for_delivery'
            ])
            ->latest()
            ->paginate(10);

        return view('user.orders.active', compact('orders'));
    }
        public function history()
    {
        // Get user's completed, delivered, or cancelled orders
        $orders = Order::with(['items.menuItem']) // eager load items and menu items
            //->where('user_id', Auth::id())
            ->whereIn('status', ['delivered', 'completed', 'cancelled'])
            ->latest()
            ->paginate(10); // adjust pagination as needed

        return view('user.orders.history', compact('orders'));
    }
}