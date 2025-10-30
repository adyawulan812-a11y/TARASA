<?php

namespace App\Http\Controllers;

use App\Models\Order;

class TrackingController extends Controller
{
    public function index() {
        $pesanan = Order::where('user_id', auth()->id())->get();
        return view('tracking', compact('pesanan'));
    }
}
