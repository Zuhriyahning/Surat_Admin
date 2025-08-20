<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Untuk mendapatkan pengguna yang sedang login
use Illuminate\Support\Facades\Log;   // Opsional: Untuk debugging
use Illuminate\Validation\Rule;       // Untuk validasi unik pada email

class UserController extends Controller
{
    /**
     * Get the authenticated user's profile information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProfile(Request $request)
    {
        try {
            // Dapatkan pengguna yang sedang login
            $user = $request->user(); // atau Auth::user()

            if (!$user) {
                return response()->json([
                    'message' => 'Pengguna tidak terautentikasi.',
                    'success' => false,
                ], 401); // 401 Unauthorized
            }

            // Kembalikan data profil dalam format JSON
            return response()->json([
                'message' => 'Profil pengguna berhasil diambil',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    // Tambahkan atribut lain dari model User yang ingin Anda kirim ke frontend
                    // Contoh: 'phone' => $user->phone, 'address' => $user->address,
                ],
                'success' => true,
            ], 200); // 200 OK
        } catch (\Exception $e) {
            Log::error('Error fetching user profile: ', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Terjadi kesalahan server saat mengambil profil: ' . $e->getMessage(),
                'success' => false,
            ], 500); // 500 Internal Server Error
        }
    }

    /**
     * Update the authenticated user's profile information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'message' => 'Pengguna tidak terautentikasi.',
                    'success' => false,
                ], 401); // 401 Unauthorized
            }

            // Validasi data yang masuk
            $request->validate([
                'name' => 'nullable|string|max:255', // Nama bisa null atau string
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    // Memastikan email unik, kecuali untuk email pengguna saat ini
                    Rule::unique('users')->ignore($user->id),
                ],
                // Tambahkan validasi untuk field lain jika Anda mengizinkan pengubahan password, dll.
                // 'password' => 'nullable|string|min:8|confirmed', // Jika mengizinkan update password
            ]);

            // Perbarui atribut pengguna
            $user->name = $request->input('name', $user->name); // Gunakan input() dengan default agar tidak mengubah jika tidak ada di request
            $user->email = $request->input('email', $user->email);

            // Jika Anda mengizinkan perubahan password
            // if ($request->filled('password')) {
            //     $user->password = Hash::make($request->password);
            // }

            $user->save(); // Simpan perubahan ke database

            return response()->json([
                'message' => 'Profil berhasil diperbarui!',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'success' => true,
            ], 200); // 200 OK
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error for User Profile Update: ', $e->errors());
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
                'success' => false,
            ], 422); // 422 Unprocessable Entity
        } catch (\Exception $e) {
            Log::error('Error updating user profile: ', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Terjadi kesalahan server saat memperbarui profil: ' . $e->getMessage(),
                'success' => false,
            ], 500); // 500 Internal Server Error
        }
    }
}