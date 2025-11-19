<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PembayaranPDAMController extends Controller
{
    public function index()
    {
        return view('pembayaran.pdam'); // ini view form input
    }

    public function hitung(Request $request)
    {
        $nama = $request->nama;
        $meter = $request->meter;
        $bulan = $request->bulan;
        

        // contoh hitungan PDAM sederhana
        $total = $meter * 5000;

        return view('pembayaran.hasil', compact('nama','tagihan','bulan'));
    
    }
}