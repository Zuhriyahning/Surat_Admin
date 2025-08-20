<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Surat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon; // Tambahkan ini jika belum ada

class UserSubmissionController extends Controller
{
    // ... Metode index ...

    /**
     * Menyimpan pengajuan surat baru.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'message' => 'Unauthenticated. Please log in.',
                    'success' => false
                ], 401);
            }

            // 1. Validasi data
            $validator = Validator::make($request->all(), [
                'jenis_surat' => 'required|string|max:255',
                'kode_surat' => 'required|string|max:255',
                'perihal' => 'required|string|max:500',
                'nik' => 'required|string|max:255',
                'nama_lengkap' => 'required|string|max:255',
                'alamat_lengkap' => 'required|string|max:500',
                'nomor_telepon' => 'nullable|string|max:255',
                'nomor_surat' => 'nullable|string|max:255',
                'nama_usaha' => 'nullable|string|max:255',
                'jenis_usaha' => 'nullable|string|max:255',
                'lokasi_usaha' => 'nullable|string|max:500',
                'nama_alm' => 'nullable|string|max:255',
                'tanggal_kematian' => 'nullable|date_format:d-m-Y', // Sesuaikan format tanggal
                'file_ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'file_kk' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'file_pendukung' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                    'success' => false
                ], 422);
            }
            
            // 2. Ambil data yang sudah divalidasi
            $validatedData = $validator->validated();
            
            // 3. Simpan file ke storage
            $ktpPath = $request->file('file_ktp')->store('surat_files', 'public');
            $kkPath = $request->file('file_kk')->store('surat_files', 'public');
            $pendukungPath = $request->hasFile('file_pendukung') 
                ? $request->file('file_pendukung')->store('surat_files', 'public') 
                : null;
            
            // 4. Kumpulkan semua data ke dalam satu array untuk disimpan
            $submissionData = array_merge($validatedData, [
                'user_id' => $user->id,
                'status' => 'pending',
                'file_ktp' => $ktpPath,
                'file_kk' => $kkPath,
                'file_pendukung' => $pendukungPath,
            ]);

            // Perbaikan: Konversi format tanggal jika ada, karena database butuh YYYY-MM-DD
            if (isset($submissionData['tanggal_kematian'])) {
                $submissionData['tanggal_kematian'] = Carbon::createFromFormat('d-m-Y', $submissionData['tanggal_kematian'])->format('Y-m-d');
            }

            // 5. Buat objek Surat baru dan simpan ke database dengan Mass Assignment
            $surat = Surat::create($submissionData);

            return response()->json([
                'message' => 'Pengajuan surat berhasil dibuat',
                'data' => $surat,
                'success' => true,
            ], 201);
            
        } catch (\Exception $e) {
            Log::error('Error creating new user submission for user ID ' . (Auth::id() ?? 'N/A') . ': ' . $e->getMessage(), [
                'exception' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan internal server: ' . $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }
}