<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'jenis_surat',
        'kode_surat',
        'perihal',
        'nik',
        'nama_lengkap',
        'alamat_lengkap',
        'data_tambahan',
        'file_path',
        'status',
        'nomor_surat',
        'catatan_admin',
        
        // PERBAIKAN PENTING: Tambahkan kolom-kolom file di sini
        'file_ktp',
        'file_kk',
        'file_pendukung',

        // Tambahan lain sesuai kebutuhan (contoh: untuk SKK, SKU)
        'nama_usaha',
        'jenis_usaha',
        'lokasi_usaha',
        'nama_alm',
        'tanggal_kematian',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'data_tambahan' => 'array',
        // PERBAIKAN PENTING: Hapus cast array untuk 'file_path'
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke user (akun pengguna) yang mengajukan surat.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}