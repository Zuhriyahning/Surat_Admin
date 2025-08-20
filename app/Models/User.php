<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Surat;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang boleh diisi secara massal (fillable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // pastikan field 'role' ada di tabel users jika digunakan
    ];

    /**
     * Atribut yang harus disembunyikan saat serialisasi (misalnya untuk API).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang otomatis dikonversi ke tipe tertentu.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi: User memiliki banyak surat (hasMany).
     *
     * Digunakan oleh warga untuk mengakses surat yang dia buat.
     */
    public function surats()
    {
        return $this->hasMany(Surat::class);
    }
}
