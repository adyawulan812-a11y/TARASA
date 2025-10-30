<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index() {
        $keranjang = session('keranjang', []);
        return view('checkout', compact('keranjang'));
    }

    public function simpan(Request $request) {
        // Simulasi buat pesanan
        return redirect()->route('pembayaran')->with('success', 'Lanjutkan ke pembayaran!');
    }
}
