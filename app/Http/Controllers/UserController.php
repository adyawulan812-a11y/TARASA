<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Menampilkan profil user yang sedang login
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    // Update profil user
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
        ]);

        $user->update($request->only('nama', 'email', 'alamat', 'no_hp'));

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    // Menampilkan riwayat pesanan user
    public function orderHistory()
    {
        $pesanan = Auth::user()->orders()->latest()->get();
        return view('user.riwayat', compact('pesanan'));
    }

    // Menampilkan detail pesanan tertentu
    public function orderDetail($id)
    {
        $pesanan = Auth::user()->orders()->findOrFail($id);
        return view('user.detail_pesanan', compact('pesanan'));
    }
}
