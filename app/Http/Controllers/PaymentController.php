<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index() {
        return view('payment');
    }

    public function proses(Request $request) {
        // Simulasi pembayaran berhasil
        return redirect()->route('tracking')->with('success', 'Pembayaran berhasil, pesanan sedang diproses!');
    }
}
