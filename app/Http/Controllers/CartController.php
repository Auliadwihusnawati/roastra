<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $product->price * $item['quantity'],
                ];
                $total += $product->price * $item['quantity'];
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'integer|min:1',
        ]);

        $quantity = $request->get('quantity', 1);
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = ['quantity' => $quantity];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', "{$product->name} ditambahkan ke keranjang!");
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui!');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang!');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        // Validasi nomor HP dan alamat sebelum checkout
        $user = auth()->user();
        if (empty($user->phone) || empty($user->address)) {
            return redirect()->route('profile.show')->with('error', 'Silakan lengkapi nomor HP dan alamat pengiriman Anda terlebih dahulu sebelum melakukan pemesanan!');
        }

        $totalPrice = 0;
        $orderItems = [];

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || !$product->is_available) {
                continue;
            }

            if ($product->stock < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', "Stok {$product->name} tidak mencukupi!");
            }

            $subtotal = $product->price * $item['quantity'];
            $totalPrice += $subtotal;

            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ];
        }

        if (empty($orderItems)) {
            return redirect()->route('cart.index')->with('error', 'Tidak ada item valid di keranjang!');
        }

        // Buat order dan kurangi stok dalam database transaction untuk keamanan konsistensi data
        try {
            $order = \Illuminate\Support\Facades\DB::transaction(function () use ($orderItems, $totalPrice, $request) {
                $order = \App\Models\Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => \App\Models\Order::generateOrderNumber(),
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'payment_status' => 'belum_bayar',
                    'notes' => $request->notes,
                ]);

                foreach ($orderItems as $item) {
                    $order->items()->create($item);

                    // Kunci baris produk untuk mencegah race condition
                    $product = Product::lockForUpdate()->find($item['product_id']);
                    if (!$product || $product->stock < $item['quantity']) {
                        throw new \Exception("Stok {$product->name} tidak mencukupi!");
                    }
                    
                    $product->decrement('stock', $item['quantity']);
                }

                return $order;
            });
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        // Kosongkan keranjang
        session()->forget('cart');

        return redirect()->route('payment.show', $order)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }
}
