<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PembayaranPDAMController;
use App\Http\Controllers\AuthController;


// === Halaman Login ===
Route::get('/', function () {
    return redirect('/pembayaranPDAM');
});

Route::get('/pembayaranPDAM', function () {
    return view('pembayaran.login');
})->name('login');

Route::post('/pembayaranPDAM/login', function (Request $request) {
    $pelanggan = [
        '701240068' => 'Dony Shoim',
        '701240067' => 'Farhan Mardhotillah',
        '701240069' => 'Layasi Attaqi Fillah',
    ];
    
    $nomor = $request->input('nomor_pelanggan');
    
    if (array_key_exists($nomor, $pelanggan)) {
        session(['nama' => $pelanggan[$nomor]]);
        // setelah login -> masuk ke HOME (bukan dashboard)
        return redirect()->route('home');
    } else {
        return back()->with('error', 'Nomor pelanggan tidak ditemukan!');
    }
})->name('login.proses');

// Halaman utama (Home PDAM)
Route::get('/pembayaranPDAM/home', function () {
    return view('home');
})->name('home');
// === Halaman Dashboard ===
Route::get('/pembayaranPDAM/dashboard', function () {
    $nama = session('nama');
    if (!$nama) return redirect()->route('login');
    return view('pembayaran.dashboard', compact('nama'));
})->name('dashboard');

Route::get('/pembayaranPDAM/contact', function(){
    $nama = session('nama');
    return view('pembayaran.contact', compact('nama'));
})->name('contact');

Route::get('/pembayaranPDAM/help', function(){
    $nama = session('nama');
    return view('pembayaran.help', compact('nama'));
})->name('help');

// === Halaman Cek Status ===
Route::get('/pembayaranPDAM/status', function () {
    $nama = session('nama');
    if (!$nama) return redirect()->route('login');

    $tagihan = [
        ['bulan' => 'Oktober 2025', 'jumlah' => 'Rp 120.000', 'status' => 'Belum Dibayar'],
        ['bulan' => 'September 2025', 'jumlah' => 'Rp 118.000', 'status' => 'Sudah Dibayar'],
    ];

    return view('pembayaran.status', compact('nama', 'tagihan'));
})->name('status');

// === Logout ===
Route::get('/pembayaranPDAM/logout', function () {
    session()->forget('nama');
    return redirect()->route('login');
})->name('logout');

// === Halaman Hitung Tagihan (form) ===
Route::get('/pembayaranPDAM/hitung', function () {
    $nama = session('nama');
    if (!$nama) return redirect()->route('login');
    return view('pembayaran.hitung', compact('nama'));
})->name('hitung');

// === Proses Hitung (via POST) ===
Route::post('/pembayaranPDAM/hitung', function (Request $request) {
    $nama = session('nama');
    if (!$nama) return redirect()->route('login');

    $meter_awal = (int)$request->input('meter_awal');
    $meter_akhir = (int)$request->input('meter_akhir');
    $pakai = $meter_akhir - $meter_awal;
    $pakai = $pakai < 0 ? 0 : $pakai;

    $tarif_per_m3 = 2500;
    $total = $pakai * $tarif_per_m3;

    return view('pembayaran.hasil', compact('nama', 'meter_awal', 'meter_akhir', 'pakai', 'total'));
})->name('hitung.proses');

// Optional controller routes (jika mau pakai controller)
Route::get('/pembayaran/pdam', [PembayaranPDAMController::class, 'index'])->name('pdam.form');
Route::post('/pembayaran/pdam/hitung', [PembayaranPDAMController::class, 'hitung'])->name('pdam.hitung');
Route::post('/pembayaran/pdam/hasil', [PembayaranPDAMController::class, 'hasil'])->name('pdam.hasil');

// === Proses Hitung Langsung ke Halaman Hasil (alternate) ===
Route::post('/pembayaranPDAM/hasil', function (Request $request) {
    $nama = session('nama');
    if (!$nama) return redirect()->route('login');

    $meter_awal = (int)$request->input('meter_awal');
    $meter_akhir = (int)$request->input('meter_akhir');
    $pakai = max(0, $meter_akhir - $meter_awal);
    $tarif_per_m3 = 2500;
    $total = $pakai * $tarif_per_m3;

    return view('pembayaran.hasil', compact('nama', 'meter_awal', 'meter_akhir', 'pakai', 'total'));
})->name('hasil.proses');

// === Halaman Riwayat Pembayaran ===
Route::get('/pembayaranPDAM/riwayat', function () {
    $nama = session('nama');
    if (!$nama) return redirect()->route('login');

    $riwayat = [
        ['bulan' => 'September 2025', 'jumlah' => 'Rp 118.000', 'tanggal' => '10 September 2025'],
        ['bulan' => 'Agustus 2025', 'jumlah' => 'Rp 115.000', 'tanggal' => '12 Agustus 2025'],
        ['bulan' => 'Juli 2025', 'jumlah' => 'Rp 117.000', 'tanggal' => '9 Juli 2025'],
    ];

    return view('pembayaran.riwayat', compact('nama', 'riwayat'));
})->name('riwayat');

// Halaman Register (simple stub)
Route::get('/register', [AuthController::class, 'register'])->name('register');

// Proses Register (stub)
Route::post('/register/proses', [AuthController::class, 'registerProses'])->name('register.proses');
