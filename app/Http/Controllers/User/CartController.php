<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cartItems = session()->get('cart', []);

        $subtotal = collect($cartItems)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $tax = $subtotal * 0.10; // 10% tax
        $deliveryFee = 5.00; // fixed delivery fee
        $total = $subtotal + $tax + $deliveryFee;

        return view('user.cart.index', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    /**
     * Add item to cart.
     */
    public function add(Request $request, MenuItem $item)
    {
        $cart = session()->get('cart', []);
        $cartKey = 'item_' . $item->id;

        if (isset($cart[$cartKey])) {
            return response()->json([
                'success' => false,
                'message' => 'Item already in cart',
                'cart_count' => count($cart),
            ]);
        }

        $cart[$cartKey] = [
            'id' => $item->id,
            'name' => $item->name,
            'price' => $item->price, // changed from effective_price
            'quantity' => 1,
            'image' => $item->image ? \Storage::url($item->image) : null,
            'category' => $item->category->name ?? null,
        ];

        session()->put('cart', $cart);

        return response()->json([
    'success' => true,
    'message' => 'Item added to cart',
    'cartCount' => count($cart),  // changed from cart_count
]);
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, $key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $quantity = max(1, (int) $request->quantity);
            $cart[$key]['quantity'] = $quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('user.cart.index')->with('success', 'Cart updated');
    }

    /**
     * Remove item from cart.
     */
    public function remove($key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }

        return redirect()->route('user.cart.index')->with('success', 'Item removed from cart');
    }

    /**
     * Clear entire cart.
     */
    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('user.cart.index')->with('success', 'Cart cleared');
    }
}
