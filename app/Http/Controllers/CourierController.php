<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CourierController extends Controller
{
    public function dashboard(Request $request)
    {
        $courierId = auth()->id();

        // Get orders assigned to courier
        $query = Order::where('courier_id', $courierId)
            ->with(['user', 'items.product'])
            ->latest();

        // Optional status filter
        if ($request->filled('delivery_status')) {
            $query->where('delivery_status', $request->delivery_status);
        }

        $orders = $query->paginate(10)->appends($request->query());

        // Stats
        $todayDeliveriesCount = Order::where('courier_id', $courierId)
            ->where('delivery_status', 'terkirim')
            ->whereDate('delivered_at', Carbon::today())
            ->count();

        $activeDeliveriesCount = Order::where('courier_id', $courierId)
            ->whereIn('delivery_status', ['menunggu_kurir', 'sedang_diantar'])
            ->count();

        return view('courier.dashboard', compact('orders', 'todayDeliveriesCount', 'activeDeliveriesCount'));
    }

    public function updateDeliveryStatus(Request $request, Order $order)
    {
        if ($order->courier_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'delivery_status' => 'required|in:sedang_diantar,terkirim',
        ]);

        $data = [
            'delivery_status' => $request->delivery_status,
        ];

        if ($request->delivery_status === 'terkirim') {
            $data['delivered_at'] = now();
            // Automatically complete the main order status as well
            $order->update([
                'delivery_status' => 'terkirim',
                'delivered_at' => now(),
                'status' => 'selesai',
            ]);
            $message = 'Pesanan berhasil diselesaikan dan diantar!';
        } else {
            $order->update([
                'delivery_status' => 'sedang_diantar',
            ]);
            $message = 'Status pesanan berhasil diubah menjadi sedang diantar!';
        }

        return redirect()->back()->with('success', $message);
    }
}
