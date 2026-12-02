<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPelanggaran extends Model
{
    use HasFactory;

    protected $table = 'jenis_pelanggaran';

    protected $primaryKey = 'id';

    protected $fillable = [

        'nama_pelanggaran',

        'poin',

        'kategori',

        'keterangan',

    ];

    public function pelanggaran()
    {
        return $this->hasMany(
            Pelanggaran::class,
            'id_jenis_pelanggaran',
            'id'
        );
    }

    public function konseling()
    {
        return $this->hasMany(
            Konseling::class,
            'id_kategori',
            'id'
        );
    }
}
