<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LetterType; // Asumsi model LetterType adalah nama yang benar
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache; // Menggunakan facade Cache

class LetterTypeController extends Controller
{
    /**
     * Display a listing of the letter types.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            // Ambil semua jenis surat dari database
            // Gunakan Cache untuk menyimpan hasil query selama 60 menit
            $letterTypes = Cache::remember('letter_types', 60, function () {
                return LetterType::all();
            });

            // Jika koleksi jenis surat kosong
            if ($letterTypes->isEmpty()) {
                return response()->json([
                    'message' => 'Tidak ada jenis surat yang ditemukan',
                    'data' => [],
                    'success' => true,
                ], 200);
            }

            // Kembalikan respons dalam format JSON
            return response()->json([
                'message' => 'Jenis surat berhasil diambil',
                'data' => $letterTypes,
                'success' => true,
            ], 200);
        } catch (\Exception $e) {
            // Tangani error jika terjadi masalah saat mengambil data
            Log::error('Error fetching letter types: ', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Terjadi kesalahan server saat mengambil jenis surat: ' . $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }
}