<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index() {
        $keranjang = session()->get('keranjang', []);
        return view('cart', compact('keranjang'));
    }

    // Menambahkan produk ke keranjang
    public function tambah(Request $request, $id) {
        $keranjang = session()->get('keranjang', []);

        $keranjang[$id] = [
            'nama' => $request->nama,
            'harga' => $request->harga,
            'jumlah' => $request->jumlah,
            'gambar' => $request->gambar
        ];

        session()->put('keranjang', $keranjang);
        return redirect()->route('cart')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Menghapus produk dari keranjang
    public function hapus($id) {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$id]);
        session()->put('keranjang', $keranjang);
        return back()->with('success','Produk berhasil dihapus!');
    }
}
