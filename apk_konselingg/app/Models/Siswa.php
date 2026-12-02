<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'nama_siswa',
        'id_kelas',
        'jenis_kelamin',
        'no_ortu',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class, 'id_siswa', 'id_siswa');
    }

    public function konseling()
    {
        return $this->hasMany(Konseling::class, 'id_siswa', 'id_siswa');
    }

    public function scopeWithTotalSkor(Builder $query): Builder
    {
        return $query->addSelect([
            'total_skor' => Konseling::query()
                ->join('jenis_pelanggaran', 'jenis_pelanggaran.id', '=', 'konseling_siswa.id_kategori')
                ->whereColumn('konseling_siswa.id_siswa', 'siswa.id_siswa')
                ->selectRaw('COALESCE(SUM(jenis_pelanggaran.poin), 0)'),
        ]);
    }
}
