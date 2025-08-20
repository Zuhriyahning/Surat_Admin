<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LetterSubmission;
use App\Models\LetterType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class LetterSubmissionController extends Controller
{
    /**
     * Store a newly created letter submission in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            // 1. Validasi data yang masuk
            $validator = Validator::make($request->all(), [
                'letter_type_code' => 'required|string|exists:letter_types,code',
                // Perbaikan: Validasi langsung field-field yang dikirim dari Flutter
                'nik' => 'required|string|max:255',
                'nama_lengkap' => 'required|string|max:255',
                'alamat_lengkap' => 'required|string|max:500',
                'nomor_telepon' => 'nullable|string|max:255',
                'perihal' => 'required|string|max:500',
                'nomor_surat' => 'nullable|string|max:255',
                // Validasi tambahan untuk SKU
                'nama_usaha' => 'nullable|string|max:255',
                'jenis_usaha' => 'nullable|string|max:255',
                'lokasi_usaha' => 'nullable|string|max:500',
                // Validasi tambahan untuk SKK
                'nama_alm' => 'nullable|string|max:255',
                'tanggal_kematian' => 'nullable|date_format:d-m-Y',
                // Validasi file
                'file_ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'file_kk' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'file_pendukung' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                    'success' => false,
                ], 422);
            }

            // 2. Cari jenis surat berdasarkan kode yang diberikan
            $letterType = LetterType::where('code', $request->letter_type_code)->firstOrFail();

            // 3. Kumpulkan semua data form ke dalam array untuk disimpan di kolom 'submission_data'
            $submissionData = [
                'nik' => $request->nik,
                'nama_lengkap' => $request->nama_lengkap,
                'alamat_lengkap' => $request->alamat_lengkap,
                'nomor_telepon' => $request->nomor_telepon,
                'perihal' => $request->perihal,
                'nomor_surat' => $request->nomor_surat,
            ];

            // Tambahkan data spesifik surat jika ada
            if ($request->letter_type_code == 'SKU') {
                $submissionData['nama_usaha'] = $request->nama_usaha;
                $submissionData['jenis_usaha'] = $request->jenis_usaha;
                $submissionData['lokasi_usaha'] = $request->lokasi_usaha;
            } else if ($request->letter_type_code == 'SKK') {
                $submissionData['nama_alm'] = $request->nama_alm;
                $submissionData['tanggal_kematian'] = $request->tanggal_kematian;
            }

            // 4. Proses upload file
            $filePaths = [];
            if ($request->hasFile('file_ktp')) {
                $filePaths['ktp'] = $request->file('file_ktp')->store('submissions/ktp', 'public');
            }
            if ($request->hasFile('file_kk')) {
                $filePaths['kk'] = $request->file('file_kk')->store('submissions/kk', 'public');
            }
            if ($request->hasFile('file_pendukung')) {
                $filePaths['pendukung'] = $request->file('file_pendukung')->store('submissions/pendukung', 'public');
            }

            // 5. Simpan pengajuan surat baru ke database
            $submission = LetterSubmission::create([
                'user_id' => Auth::id(),
                'letter_type_id' => $letterType->id,
                'submission_data' => $submissionData, // Laravel akan otomatis meng-encode array ini menjadi JSON
                'files' => $filePaths, // Simpan path file dalam bentuk JSON
                'status' => 'pending',
            ]);
            
            // Generate submission_code setelah submission dibuat untuk mendapatkan ID-nya
            $submission->submission_code = 'S-' . date('Ymd') . '-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
            $submission->save();

            return response()->json([
                'message' => 'Pengajuan surat berhasil dikirim!',
                'submission' => $submission,
                'success' => true,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error storing letter submission: ', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Terjadi kesalahan server saat mengajukan surat: ' . $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }

    /**
     * Display a listing of the user's letter submissions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function mySubmissions(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                    'success' => false
                ], 401);
            }

            $submissions = $user->letterSubmissions()
                               ->with('letterType')
                               ->latest()
                               ->get();

            $formattedSubmissions = $submissions->map(function($submission) {
                // Dekode data dari kolom submission_data (JSON)
                $submissionData = json_decode($submission->submission_data, true) ?? [];
                $filePaths = json_decode($submission->files, true) ?? [];

                return [
                    'id' => $submission->id,
                    'letter_type_name' => $submission->letterType->name, // Mengubah key agar konsisten dengan model Submission di Flutter
                    'letter_type_code' => $submission->letterType->code, // Menambahkan key ini
                    'status' => $submission->status,
                    'notes' => $submission->admin_notes, // Mengubah key agar konsisten
                    'created_at' => $submission->created_at->toIso8601String(), // Mengubah key agar konsisten
                    'user_id' => $submission->user_id, // Menambahkan key ini
                    'nomor_surat' => $submissionData['nomor_surat'] ?? null, // Mengambil dari submission_data
                    
                    // Menambahkan URL file untuk ditampilkan
                    'file_ktp_url' => isset($filePaths['ktp']) ? Storage::url($filePaths['ktp']) : null,
                    'file_kk_url' => isset($filePaths['kk']) ? Storage::url($filePaths['kk']) : null,
                    'file_pendukung_url' => isset($filePaths['pendukung']) ? Storage::url($filePaths['pendukung']) : null,
                    
                    // Detail lainnya
                    'nik' => $submissionData['nik'] ?? '-',
                    'nama_lengkap' => $submissionData['nama_lengkap'] ?? '-',
                ];
            });

            return response()->json([
                'message' => 'Riwayat pengajuan berhasil diambil',
                'data' => $formattedSubmissions,
                'success' => true,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error fetching user submissions: ', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Terjadi kesalahan server saat mengambil riwayat pengajuan: ' . $e->getMessage(),
                'success' => false,
            ], 500);
        }
    }
}