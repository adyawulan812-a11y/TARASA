<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Kategori;
use App\Models\Produk;

class HomeController extends Controller
{
    public function index() {
        $kategori = Kategori::all();
        $produk = Produk::latest()->take(8)->get();
        return view('home', compact('kategori','produk'));
    }
}
