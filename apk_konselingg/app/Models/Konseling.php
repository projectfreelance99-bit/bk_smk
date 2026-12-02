<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konseling extends Model
{
    use HasFactory;

    protected $table = 'konseling_siswa';

    protected $primaryKey = 'id_konseling';

    protected $fillable = [

        'id_siswa',
        'id_user_bk',
        'id_guru_bk',
        'id_kategori',
        'tanggal',
        'hasil_konseling',
        'status_kasus',

    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa',
            'id_siswa'
        );
    }

    public function kategori()
    {
        return $this->belongsTo(
            JenisPelanggaran::class,
            'id_kategori',
            'id'
        );
    }

    public function guruBk()
    {
        return $this->belongsTo(
            User::class,
            'id_guru_bk',
            'id'
        );
    }

    public function tindakLanjut()
    {
        return $this->hasMany(
            TindakLanjut::class,
            'id_konseling',
            'id_konseling'
        );
    }
}
