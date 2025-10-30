<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // Menampilkan semua pesanan milik user yang sedang login
    public function index()
    {
        $pesanan = Order::where('user_id', auth()->id())->latest()->get();
        return view('order.index', compact('pesanan'));
    }

    // Menampilkan detail dari satu pesanan tertentu
    public function detail($id)
    {
        $pesanan = Order::where('id', $id)
                        ->where('user_id', auth()->id())
                        ->with('orderItems.product')
                        ->firstOrFail();

        return view('order.detail', compact('pesanan'));
    }

    // (Opsional) Membatalkan pesanan sebelum dikonfirmasi admin
    public function batal($id)
    {
        $pesanan = Order::where('id', $id)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();

        if ($pesanan->status == 'menunggu') {
            $pesanan->status = 'dibatalkan';
            $pesanan->save();
            return back()->with('success', 'Pesanan berhasil dibatalkan.');
        }

        return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
    }
}
