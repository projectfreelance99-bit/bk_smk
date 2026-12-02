<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TindakLanjut extends Model
{
    use HasFactory;

    protected $table = 'tindak_lanjut';

    protected $primaryKey = 'id_tindak_lanjut';

    protected $fillable = [
        'id_konseling',
        'id_petugas',
        'tanggal_monitoring',
        'tindakan',
        'hasil_monitoring',
        'status',
    ];

    public function konseling()
    {
        return $this->belongsTo(
            Konseling::class,
            'id_konseling',
            'id_konseling'
        );
    }

    public function petugas()
    {
        return $this->belongsTo(
            User::class,
            'id_petugas',
            'id'
        );
    }
}
