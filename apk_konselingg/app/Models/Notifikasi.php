<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';

    protected $fillable = [
        'konseling_id',
        'siswa_id',
        'nomor_tujuan',
        'pesan',
        'jenis',
        'status',
        'tanggal_dikirim',
        'response',
    ];

    protected $casts = [
        'tanggal_dikirim' => 'datetime',
    ];

    public function konseling()
    {
        return $this->belongsTo(Konseling::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
