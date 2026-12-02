<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    use HasFactory;

    protected $table = 'pelanggaran_siswa';

    protected $primaryKey = 'id_pelanggaran';

    protected $fillable = [
        'id_siswa',
        'id_jenis_pelanggaran',
        'tanggal',
        'poin',
        'catatan',
        'status_notifikasi',
        'jadwal_kirim',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function jenisPelanggaran()
    {
        return $this->belongsTo(JenisPelanggaran::class, 'id_jenis_pelanggaran', 'id');
    }

    public function notifikasi()
    {
        return $this->hasOne(Notifikasi::class, 'id_pelanggaran', 'id_pelanggaran');
    }
}
