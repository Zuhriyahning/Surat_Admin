<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterSubmission extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',            // ID pengguna yang mengajukan surat
        'letter_type_id',     // ID jenis surat yang diajukan
        'submission_code',    // Kode unik untuk setiap pengajuan (misal: S-20240707-001)
        'submission_data',    // Data spesifik formulir dalam format JSON
        'status',             // Status pengajuan (misal: Menunggu Verifikasi, Diproses, Selesai, Ditolak)
        'admin_notes',        // Catatan atau feedback dari admin
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'submission_data' => 'array', // Menginstruksikan Laravel untuk mengonversi kolom ini ke array/JSON
        // 'created_at' => 'datetime', // created_at dan updated_at biasanya otomatis di-cast
        // 'updated_at' => 'datetime', // oleh Laravel, tapi bisa didefinisikan jika perlu
    ];

    /**
     * Get the user that owns the letter submission.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the letter type associated with the submission.
     */
    public function letterType()
    {
        return $this->belongsTo(LetterType::class);
    }
}