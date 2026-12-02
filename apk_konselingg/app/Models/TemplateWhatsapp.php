<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateWhatsapp extends Model
{
    use HasFactory;

    protected $table = 'template_whatsapp';

    protected $primaryKey = 'id_template';

    protected $fillable = [
        'id_guru_bk',
        'nama_template',
        'isi_pesan',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function guruBk()
    {
        return $this->belongsTo(User::class, 'id_guru_bk');
    }
}
