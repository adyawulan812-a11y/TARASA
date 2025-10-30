<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Produk;

class ProductController extends Controller
{
    public function index() {
        $produk = Product::paginate(12);
        return view('produk', compact('produk'));
    }

    public function detail($id) {
        $produk = Product::findOrFail($id);
        return view('produkt-detail', compact('produk'));
    }
}
