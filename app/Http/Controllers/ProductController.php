<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;
        $category = $request->category;

        // Mulai Query pencarian
        $query = Product::query();

        // 1. Jika ada pencarian kata kunci
        if ($keyword) {
            $query->where('name', 'like', '%' . $keyword . '%');
        }

        // 2. Jika tombol kategori di-klik
        if ($category) {
            $query->where('category', $category);
        }

        // Ambil hasilnya
        $products = $query->get();

        return view('home', compact('products'));
    }

    // 🔥 FUNGSI ADMIN
    public function adminIndex() {
        // 🔥 Pengecekan Keamanan
        if (auth()->user()->email !== 'admin@gmail.com') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses sebagai admin!');
        }

        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required', 
            'price' => 'required|numeric',
            'category' => 'required'
        ]);
        
        Product::create($request->all());
        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function destroy($id) {
        Product::destroy($id);
        return back()->with('success', 'Produk berhasil dihapus!');
    }

    // 🔥 FUNGSI EDIT & UPDATE 
    public function edit($id) {
        $product = Product::findOrFail($id);
        return view('admin.edit', compact('product'));
    }

    // INI ADALAH FUNGSI UPDATE YANG SUDAH DITAMBAH LOGIKA GAMBAR
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // 1. Siapkan data dasar yang akan di-update
        $data = [
            'name'        => $request->name,
            'price'       => $request->price,
            'category'    => $request->category,
            'description' => $request->description,
            'stock'       => $request->stock,      
        ];

        // 2. Cek apakah admin mengupload gambar baru
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            
            // Buat nama file unik (gabungan waktu saat ini dan nama asli file)
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Pindahkan file ke dalam folder public/uploads
            $file->move(public_path('uploads'), $filename);
            
            // Simpan nama filenya ke dalam array data untuk dimasukkan ke database
            $data['image'] = $filename;
        }

        // 3. Update database
        $product->update($data);

        return redirect('/admin/products')->with('success', 'Produk berhasil diupdate!');
    }
}