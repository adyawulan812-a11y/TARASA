<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index() {
        $totalUser = User::count();
        $totalPesanan = Order::count();
        $totalProduk = Produk::count();

        return view('admin.dashboard', compact('totalUser','totalPesanan','totalProduk'));
    }
}
