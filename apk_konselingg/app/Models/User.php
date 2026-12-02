<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'no_hp',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function konseling()
    {
        return $this->hasMany(Konseling::class, 'guru_bk_id');
    }

    public function tindakLanjut()
    {
        return $this->hasMany(TindakLanjut::class, 'guru_bk_id');
    }

    public function templateWhatsapp()
    {
        return $this->hasMany(TemplateWhatsapp::class, 'id_guru_bk');
    }

    public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'id_wali_kelas', 'id');
    }
}
