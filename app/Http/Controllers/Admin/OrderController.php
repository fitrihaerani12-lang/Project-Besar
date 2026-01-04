<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }

        // Search by order ID or user name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product', 'statusHistory'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'notes' => 'nullable|string|max:500',
            'tracking_number' => 'nullable|string|max:100',
            'payment_status' => 'nullable|in:unpaid,paid,failed',
        ]);

        try {
            DB::beginTransaction();

            $order = Order::findOrFail($id);

            // Update order
            $order->status = $request->status;

            if ($request->has('tracking_number')) {
                $order->tracking_number = $request->tracking_number;
            }

            if ($request->has('payment_status')) {
                $order->payment_status = $request->payment_status;
            }

            $order->save();

            // Create status history
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $request->status,
                'notes' => $request->notes,
            ]);

            DB::commit();

            // Send notification to customer
            try {
                $order->user->notify(new \App\Notifications\OrderStatusUpdated($order, $request->notes));
            } catch (\Exception $e) {
                \Log::error('Failed to send status update notification: ' . $e->getMessage());
            }

            return redirect()->back()->with('success', 'Order status updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to update order: ' . $e->getMessage());
        }
    }
}
