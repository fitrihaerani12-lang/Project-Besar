<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function checkout()
    {
        $userId = Auth::id();
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->harga;
        });

        return view('user.checkout.index', compact('cartItems', 'total'));
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:500',
        ]);

        $userId = Auth::id();
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->harga;
        });

        try {
            DB::beginTransaction();

            // Create Order
            $order = Order::create([
                'user_id' => $userId,
                'total_price' => $total,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
            ]);

            // Create Order Items
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->harga,
                ]);
            }

            // Clear Cart
            Cart::where('user_id', $userId)->delete();

            // Create initial status history
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'notes' => 'Order placed successfully',
            ]);

            DB::commit();

            // Send email notification
            try {
                $order->user->notify(new \App\Notifications\OrderPlaced($order));
            } catch (\Exception $e) {
                // Log error but don't fail the order
                \Log::error('Failed to send order notification: ' . $e->getMessage());
            }

            return redirect()->route('user.orders.index')->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to place order. Please try again. ' . $e->getMessage());
        }
    }

    /**
     * Display a listing of the resource (Order History).
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->paginate(10);
        return view('user.orders.index', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $order = Order::with(['items.product', 'statusHistory'])->where('user_id', Auth::id())->findOrFail($id);
        return view('user.orders.show', compact('order'));
    }
}
