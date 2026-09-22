<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $user->name = $validated['name'];

        if ($request->hasFile('photo')) {

            // Hapus foto lama
            if ($user->photo) {
                Storage::disk('public')->delete(
                    str_replace('storage/', '', $user->photo)
                );
            }

            // Simpan foto baru
            $path = $request->file('photo')->store(
                'profile',
                'public'
            );

            $user->photo = 'storage/' . $path;
        }

        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}