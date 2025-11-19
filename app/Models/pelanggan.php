<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nomor_pelanggan',
        'alamat',
        'status',
    ];

    // relasi contoh jika nanti butuh:
    // public function tagihans() {
    //     return $this->hasMany(Tagihan::class);
    // }
}
