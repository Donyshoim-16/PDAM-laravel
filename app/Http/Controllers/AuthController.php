<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register()
    {
        return view('pembayaran.register');
    }

    public function registerProses(Request $request)
    {
        // Validasi sederhana
        $request->validate([
            'nama' => 'required',
            'nomor_pelanggan' => 'required',
            'password' => 'required|min:4',
        ]);

        // Contoh simpan ke session (karena kamu belum pakai database)
        session([
            'nama' => $request->nama,
            'nomor_pelanggan' => $request->nomor_pelanggan,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil!');
    }
}
