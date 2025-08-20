<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\User; // Pastikan model User di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; // Tambahkan ini jika Anda menangani upload file di sini

class SuratController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            // Eager load relasi 'user' untuk memastikan data pemohon tersedia
            $query = $user->surats()->with('user');

            $validStatuses = ['pending', 'approved', 'rejected', 'completed'];
            if ($request->has('status') && in_array($request->status, $validStatuses)) {
                $query->where('status', $request->status);
            }

            $surats = $query->latest()->get()->map(function ($surat) {
                // Pastikan file_path di sini mengacu ke kolom yang benar di DB
                $surat->file_url = $surat->file_path ? Storage::url($surat->file_path) : null;
                // Jika Anda juga mengupload file_ktp, file_kk, file_pendukung dari sini,
                // maka perlu juga ditambahkan logika untuk URL-nya.
                $surat->file_ktp_url = $surat->file_ktp ? Storage::url($surat->file_ktp) : null;
                $surat->file_kk_url = $surat->file_kk ? Storage::url($surat->file_kk) : null;
                $surat->file_pendukung_url = $surat->file_pendukung ? Storage::url($surat->file_pendukung) : null;
                return $surat;
            });

            return response()->json([
                'message' => 'Surats retrieved successfully',
                'data' => $surats,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve surats',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            // Validator untuk data dasar surat
            $validator = Validator::make($request->all(), [
                'jenis_surat' => 'required|string|max:255',
                'perihal' => 'required|string|max:500',
                'data_tambahan' => 'nullable|json', // Jika data_tambahan dikirim sebagai string JSON
                // Jika file diupload melalui API ini (multipart/form-data), validasinya akan berbeda:
                'file_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
                'file_kk' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
                'file_pendukung' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation Error',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $user = Auth::user();

            // Siapkan data untuk pembuatan surat
            $suratData = [
                'jenis_surat' => $request->jenis_surat,
                'perihal' => $request->perihal,
                // Pastikan data_tambahan disimpan sebagai array, bukan string JSON
                'data_tambahan' => $request->has('data_tambahan') ? json_decode($request->data_tambahan, true) : null,
                'status' => 'pending',
                'user_id' => $user->id, // Pastikan user_id terisi otomatis dari user yang login
            ];

            // Proses upload file jika ada
            if ($request->hasFile('file_ktp')) {
                $suratData['file_ktp'] = $request->file('file_ktp')->store('public/surat_files/ktp');
                $suratData['file_ktp'] = str_replace('public/', '', $suratData['file_ktp']); // Hapus 'public/'
            }
            if ($request->hasFile('file_kk')) {
                $suratData['file_kk'] = $request->file('file_kk')->store('public/surat_files/kk');
                $suratData['file_kk'] = str_replace('public/', '', $suratData['file_kk']); // Hapus 'public/'
            }
            if ($request->hasFile('file_pendukung')) {
                $suratData['file_pendukung'] = $request->file('file_pendukung')->store('public/surat_files/pendukung');
                $suratData['file_pendukung'] = str_replace('public/', '', $suratData['file_pendukung']); // Hapus 'public/'
            }

            $surat = Surat::create($suratData);

            // Tambahkan URL file untuk respons JSON
            $surat->file_url = $surat->file_path ? Storage::url($surat->file_path) : null;
            $surat->file_ktp_url = $surat->file_ktp ? Storage::url($surat->file_ktp) : null;
            $surat->file_kk_url = $surat->file_kk ? Storage::url($surat->file_kk) : null;
            $surat->file_pendukung_url = $surat->file_pendukung ? Storage::url($surat->file_pendukung) : null;

            return response()->json([
                'message' => 'Surat created successfully',
                'data' => $surat,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create surat',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(Surat $surat)
    {
        if ($surat->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized. You do not own this surat.'
            ], 403);
        }

        // Pastikan relasi 'user' di-load jika data pemohon dibutuhkan di sini
        $surat->load('user');

        $surat->file_url = $surat->file_path ? Storage::url($surat->file_path) : null;
        $surat->file_ktp_url = $surat->file_ktp ? Storage::url($surat->file_ktp) : null;
        $surat->file_kk_url = $surat->file_kk ? Storage::url($surat->file_kk) : null;
        $surat->file_pendukung_url = $surat->file_pendukung ? Storage::url($surat->file_pendukung) : null;

        return response()->json([
            'message' => 'Surat retrieved successfully',
            'data' => $surat,
        ], 200);
    }

    public function update(Request $request, Surat $surat)
    {
        if ($surat->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized. You do not own this surat.'
            ], 403);
        }

        // Hanya izinkan update jika statusnya 'pending' atau 'rejected'
        if (!in_array($surat->status, ['pending', 'rejected'])) {
            return response()->json([
                'message' => 'Surat cannot be updated in its current status (' . $surat->status . ').'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'jenis_surat' => 'sometimes|required|string|max:255',
            'perihal' => 'sometimes|required|string|max:500',
            'data_tambahan' => 'nullable|json',
            // Validasi untuk upload file jika user bisa update lampiran
            'file_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'file_kk' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'file_pendukung' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $surat->jenis_surat = $request->jenis_surat ?? $surat->jenis_surat;
        $surat->perihal = $request->perihal ?? $surat->perihal;

        // Pastikan data_tambahan disimpan sebagai array
        if ($request->has('data_tambahan')) {
            $surat->data_tambahan = json_decode($request->data_tambahan, true);
        }

        // Proses update file jika ada
        if ($request->hasFile('file_ktp')) {
            // Hapus file lama jika ada
            if ($surat->file_ktp && Storage::exists('public/' . $surat->file_ktp)) {
                Storage::delete('public/' . $surat->file_ktp);
            }
            $surat->file_ktp = $request->file('file_ktp')->store('public/surat_files/ktp');
            $surat->file_ktp = str_replace('public/', '', $surat->file_ktp);
        }
        if ($request->hasFile('file_kk')) {
            if ($surat->file_kk && Storage::exists('public/' . $surat->file_kk)) {
                Storage::delete('public/' . $surat->file_kk);
            }
            $surat->file_kk = $request->file('file_kk')->store('public/surat_files/kk');
            $surat->file_kk = str_replace('public/', '', $surat->file_kk);
        }
        if ($request->hasFile('file_pendukung')) {
            if ($surat->file_pendukung && Storage::exists('public/' . $surat->file_pendukung)) {
                Storage::delete('public/' . $surat->file_pendukung);
            }
            $surat->file_pendukung = $request->file('file_pendukung')->store('public/surat_files/pendukung');
            $surat->file_pendukung = str_replace('public/', '', $surat->file_pendukung);
        }

        $surat->save();

        // Tambahkan URL file untuk respons JSON
        $surat->file_url = $surat->file_path ? Storage::url($surat->file_path) : null;
        $surat->file_ktp_url = $surat->file_ktp ? Storage::url($surat->file_ktp) : null;
        $surat->file_kk_url = $surat->file_kk ? Storage::url($surat->file_kk) : null;
        $surat->file_pendukung_url = $surat->file_pendukung ? Storage::url($surat->file_pendukung) : null;

        return response()->json([
            'message' => 'Surat updated successfully',
            'data' => $surat,
        ], 200);
    }

    public function destroy(Surat $surat)
    {
        if ($surat->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized. You do not own this surat.'
            ], 403);
        }

        if (!in_array($surat->status, ['pending', 'rejected'])) {
            return response()->json([
                'message' => 'Surat cannot be deleted in its current status (' . $surat->status . ').'
            ], 403);
        }

        // Hapus file terkait sebelum menghapus record surat
        if ($surat->file_path && Storage::exists('public/' . $surat->file_path)) {
            Storage::delete('public/' . $surat->file_path);
        }
        if ($surat->file_ktp && Storage::exists('public/' . $surat->file_ktp)) {
            Storage::delete('public/' . $surat->file_ktp);
        }
        if ($surat->file_kk && Storage::exists('public/' . $surat->file_kk)) {
            Storage::delete('public/' . $surat->file_kk);
        }
        if ($surat->file_pendukung && Storage::exists('public/' . $surat->file_pendukung)) {
            Storage::delete('public/' . $surat->file_pendukung);
        }

        $surat->delete();

        return response()->json([
            'message' => 'Surat deleted successfully'
        ], 200);
    }

    /**
     * Metode ini kemungkinan besar digunakan oleh admin atau internal,
     * karena memperbarui status surat dan nomor surat.
     * Pastikan rute ke metode ini dilindungi dengan middleware admin.
     */
    public function updateStatus(Request $request, Surat $surat)
    {
        // Pemeriksaan role admin harus tetap ada
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Forbidden: You are not authorized to perform this action.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected', 'completed'])],
            'nomor_surat' => 'nullable|string|max:255|unique:surats,nomor_surat,' . $surat->id,
            'catatan_admin' => 'nullable|string',
            // 'file_path' tidak lagi diisi langsung dari request untuk PDF yang digenerate.
            // Jika ada upload file PDF dari admin, gunakan 'file_path_upload' seperti di Admin/SuratController
            'file_path_upload' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if ($validator->fails()) {
            // ... (logika error jika validator gagal) ...
            if ($request->expectsJson() === false) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            return response()->json([
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $surat->status = $request->status;
        $surat->nomor_surat = $request->nomor_surat;
        $surat->catatan_admin = $request->catatan_admin;

        // Logika untuk upload file PDF dari admin
        if ($request->hasFile('file_path_upload')) {
            // Hapus file lama jika ada
            if ($surat->file_path && Storage::exists('public/' . $surat->file_path)) {
                Storage::delete('public/' . $surat->file_path);
            }
            $uploadedFile = $request->file('file_path_upload');
            // Simpan file di direktori 'public/surat_selesai' dan update file_path
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->storeAs('public/surat_selesai', $fileName);
            $surat->file_path = str_replace('public/', '', $filePath); // Simpan path relatif
        }
        // Catatan: Generate PDF otomatis (menggunakan Dompdf) biasanya ada di Admin/SuratController
        // karena itu adalah tugas backend yang lebih berat dan terpicu oleh admin.
        // Jika Anda ingin generate PDF otomatis di sini, Anda perlu mengimpor PDF, dan memiliki data pemohon
        // lengkap di $surat->user.

        $surat->save();

        // Tambahkan URL untuk file_path juga
        $surat->file_url = $surat->file_path ? Storage::url($surat->file_path) : null;
        $surat->file_ktp_url = $surat->file_ktp ? Storage::url($surat->file_ktp) : null;
        $surat->file_kk_url = $surat->file_kk ? Storage::url($surat->file_kk) : null;
        $surat->file_pendukung_url = $surat->file_pendukung ? Storage::url($surat->file_pendukung) : null;


        if ($request->expectsJson() === false) {
            return redirect()->back()->with('success', 'Status surat berhasil diperbarui.');
        }

        return response()->json([
            'message' => 'Surat status updated successfully',
            'data' => $surat,
        ], 200);
    }
}