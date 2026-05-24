<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'bulan_ini');
        $startDate = null;
        $endDate = now();

        switch ($period) {
            case 'hari_ini':
                $startDate = today();
                break;
            case 'minggu_ini':
                $startDate = now()->startOfWeek();
                break;
            case 'bulan_ini':
                $startDate = now()->startOfMonth();
                break;
            case 'custom':
                $startDate = $request->get('start_date') ? \Carbon\Carbon::parse($request->start_date) : now()->startOfMonth();
                $endDate = $request->get('end_date') ? \Carbon\Carbon::parse($request->end_date)->endOfDay() : now();
                break;
            default:
                $startDate = now()->startOfMonth();
        }

        // Statistik utama
        $totalPendapatan = Order::where('status', 'selesai')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_price');

        $totalPesanan = Order::whereBetween('created_at', [$startDate, $endDate])->count();

        $pesananSelesai = Order::where('status', 'selesai')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $totalPelanggan = User::where('role', 'pelanggan')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Produk terlaris
        $produkTerlaris = Product::select('products.*', DB::raw('SUM(order_items.quantity) as total_terjual'))
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'selesai')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->groupBy('products.id')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Transaksi terbaru
        $transaksi = Order::with('user', 'items')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        return view('admin.reports.index', compact(
            'totalPendapatan',
            'totalPesanan',
            'pesananSelesai',
            'totalPelanggan',
            'produkTerlaris',
            'transaksi',
            'period',
            'startDate',
            'endDate'
        ));
    }
}
