<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        // paginasi 10 per halaman, atau pakai all() kalau mau semua
        $pelanggans = Pelanggan::orderBy('id','desc')->paginate(10);
        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        // kita tidak menggunakan view create terpisah; form ada di modal index
        return redirect()->route('pelanggan.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_pelanggan' => 'required|string|max:100|unique:pelanggans,nomor_pelanggan',
            'alamat' => 'nullable|string|max:500',
            'status' => 'required|in:Aktif,Non-aktif',
        ]);

        Pelanggan::create($request->only(['nama','nomor_pelanggan','alamat','status']));

        return redirect()->route('pelanggan.index')->with('success','Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        // opsional: redirect ke index atau tampilkan detail
        return redirect()->route('pelanggan.index');
    }

    public function edit(Pelanggan $pelanggan)
    {
        // diserahkan ke modal JS; jika butuh route terpisah, bisa implement
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_pelanggan' => 'required|string|max:100|unique:pelanggans,nomor_pelanggan,'.$pelanggan->id,
            'alamat' => 'nullable|string|max:500',
            'status' => 'required|in:Aktif,Non-aktif',
        ]);

        $pelanggan->update($request->only(['nama','nomor_pelanggan','alamat','status']));

        return redirect()->route('pelanggan.index')->with('success','Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success','Pelanggan berhasil dihapus.');
    }
}
