<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        return view('cart.index', compact('cart'));
    }

    // Fungsi bantuan untuk menghitung total harga keranjang saat dipanggil AJAX
    private function getCartResponse($cartId, $quantity, $deleted = false) 
    {
        $cart = Cart::with('items.product')->find($cartId);
        $total = 0;
        
        if ($cart) {
            foreach ($cart->items as $i) {
                if ($i->product) {
                    $total += $i->product->price * $i->quantity;
                }
            }
        }

        return [
            'success' => true,
            'quantity' => $quantity,
            'deleted' => $deleted,
            'total_price' => $total
        ];
    }

    public function increase(Request $request, $id)
    {
        $item = CartItem::with('product')->findOrFail($id);
        
        // CEK STOK: Jika qty di keranjang sudah sama atau lebih dari stok gudang
        if ($item->quantity >= $item->product->stock) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Maaf, stok tidak mencukupi (Maks: ' . $item->product->stock . ')'
                ], 400);
            }
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $item->quantity += 1;
        $item->save();

        if ($request->wantsJson()) {
            return response()->json($this->getCartResponse($item->cart_id, $item->quantity));
        }

        return back();
    }

    public function decrease(Request $request, $id)
    {
        $item = CartItem::findOrFail($id);
        $cartId = $item->cart_id;
        $deleted = false;

        if ($item->quantity > 1) {
            $item->quantity -= 1;
            $item->save();
        } else {
            $item->delete();
            $deleted = true;
        }

        if ($request->wantsJson()) {
            return response()->json($this->getCartResponse($cartId, $deleted ? 0 : $item->quantity, $deleted));
        }

        return back();
    }

    // 🔥 FUNGSI ADD YANG SUDAH DIPERBAIKI (Mendukung Dynamic Quantity)
    public function add(Request $request)
    {
        // 1. Ambil quantity dari form. Jika tidak ada, otomatis anggap 1.
        $quantity = $request->input('quantity', 1);
        $productId = $request->product_id;

        // 2. Pastikan keranjang user sudah ada
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        // 3. Cari apakah produk tersebut sudah ada di keranjang
        $item = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $productId)
                        ->first();

        if ($item) {
            // 4. Jika sudah ada, tambahkan quantity lama dengan yang baru dikirim
            $item->quantity += $quantity;
            $item->save();
        } else {
            // 5. Jika barang baru, simpan dengan jumlah quantity yang dikirim
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $quantity 
            ]);
        }

        // 6. Setelah berhasil, arahkan ke halaman keranjang agar user bisa langsung lihat hasilnya
        return redirect('/cart')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function remove(Request $request, $id)
    {
        $item = CartItem::find($id);
        
        if ($item) {
            $cartId = $item->cart_id;
            $item->delete();

            if ($request->wantsJson()) {
                return response()->json($this->getCartResponse($cartId, 0, true));
            }
        }

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}