<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaporanKeuangan extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'laporan_keuangan';
    protected $fillable = [
        'total_pendapatan',
        'total_pengeluaran',
        'laba_bersih',
        'tanggal_mulai',
        'tanggal_akhir',
        'periode',
        // Hapus kolom `tanggal` dari sini
    ];
}