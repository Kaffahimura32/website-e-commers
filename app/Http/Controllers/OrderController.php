<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product; 

class OrderController extends Controller
{
    // 🔥 FUNGSI CHECKOUT
    public function checkout() {
        if (session()->has('direct_checkout')) {
            $data = session('direct_checkout');
            $cartItems = [
                (object) [
                    'product' => (object) ['name' => $data['name'], 'price' => $data['price']],
                    'quantity' => $data['quantity']
                ]
            ];
            $totalPrice = $data['total'];
            return view('checkout.index', compact('cartItems', 'totalPrice'));
        }

        $userId = auth()->id();
        
        // Optimasi: Gunakan with('items.product') agar loading lebih cepat
        $cart = Cart::with('items.product')->where('user_id', $userId)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect('/cart')->with('error', 'Belum ada barang, silahkan masukkan barang dulu ke keranjang!');
        }

        $cartItems = $cart->items;
        $totalPrice = 0;
        foreach($cartItems as $item) {
            if ($item->product) {
                $totalPrice += ($item->product->price * $item->quantity);
            } else {
                $item->delete(); 
            }
        }

        return view('checkout.index', compact('cartItems', 'totalPrice'));
    }

    public function directCheckout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);
        
        session(['direct_checkout' => [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request->quantity,
            'total' => $product->price * $request->quantity
        ]]);

        return redirect('/checkout');
    }

    // 🔥 FUNGSI PROCESS (PROSES BAYAR)
    public function process(Request $request)
    {
        $request->validate(['payment_method' => 'required|string']);

        // LOGIKA UNTUK BELI SEKARANG (DIRECT)
        if (session()->has('direct_checkout')) {
            $data = session('direct_checkout');
            $product = Product::findOrFail($data['product_id']);

            if ($product->stock < $data['quantity']) {
                return back()->with('error', 'Maaf, stok ' . $product->name . ' tidak mencukupi!');
            }

            // 🔥 DISINI: Menambahkan user_id untuk Direct Checkout
            $order = Order::create([
                'user_id' => auth()->id(), 
                'total_price' => $data['total'],
                'payment_method' => $request->payment_method,
                'status' => 'pending'
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
                'price' => $data['price']
            ]);

            $product->decrement('stock', $data['quantity']);

            session()->forget('direct_checkout');
            return redirect('/invoice/' . $order->id);
        }

        // LOGIKA UNTUK BELI DARI KERANJANG
        $cart = Cart::with('items.product')->where('user_id', auth()->id())->first();
        
        if (!$cart || $cart->items->isEmpty()) {
            return back()->with('error', 'Belum ada barang di keranjang!');
        }

        // Cek stok semua barang di keranjang dulu
        foreach ($cart->items as $item) {
            if ($item->product && $item->product->stock < $item->quantity) {
                return back()->with('error', 'Maaf, stok ' . $item->product->name . ' tidak mencukupi!');
            }
        }

        $total = 0;
        foreach ($cart->items as $item) {
            $total += ($item->product ? $item->product->price * $item->quantity : 0);
        }

        // 🔥 DISINI: Menambahkan user_id untuk Cart Checkout
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $total,
            'payment_method' => $request->payment_method,
            'status' => 'pending'
        ]);

        foreach ($cart->items as $item) {
            if ($item->product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);
                
                $item->product->decrement('stock', $item->quantity);
            }
        }
        
        $cart->items()->delete();
        return redirect('/invoice/' . $order->id);
    }

    // 🔥 FUNGSI UNTUK MENAMPILKAN HALAMAN INVOICE
    public function invoice($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('invoice.index', compact('order'));
    }

    // 🔥 1. RIWAYAT PESANAN (PELANGGAN)
    public function myOrders()
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('orders.my_orders', compact('orders'));
    }

    // 🔥 2. FUNGSI KHUSUS ADMIN
    public function adminOrders()
    {
        $orders = Order::with(['items.product', 'user'])->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,sukses,ditolak'
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Status pesanan #' . $order->id . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->items()->delete();
        $order->delete();

        return back()->with('success', 'Data pesanan berhasil dihapus!');
    }
}