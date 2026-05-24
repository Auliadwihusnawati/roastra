<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(15)->appends($request->query());

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,dibayar,diproses,selesai,dibatalkan',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diubah!');
    }

    public function confirmPayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_action' => 'required|in:confirm,reject',
        ]);

        if ($request->payment_action === 'confirm') {
            $order->update([
                'payment_status' => 'dikonfirmasi',
                'status' => 'dibayar',
            ]);
            $message = 'Pembayaran berhasil dikonfirmasi!';
        } else {
            $order->update([
                'payment_status' => 'ditolak',
            ]);
            $message = 'Pembayaran ditolak.';
        }

        return redirect()->back()->with('success', $message);
    }
}
