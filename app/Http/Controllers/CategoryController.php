<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Kategori;
use App\Models\Product;
use App\Models\Produk;

class CategoryController extends Controller
{
    // Menampilkan semua kategori
    public function index()
    {
        $kategori = Kategori::all();
        return view('category', compact('kategori'));
    }

    // Menampilkan produk berdasarkan kategori
    public function show($id)
    {
        $kategori = Kategori::findOrFail($id);
        $produk = Produk::where('category_id', $kategori->id)->get();

        return view('category-detail', compact('kategori', 'produk'));
    }
}
