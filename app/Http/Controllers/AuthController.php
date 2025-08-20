<?php 

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',  // Tambahkan validasi password minimal 6 karakter
        ]);

        // Membuat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Membuat token untuk user yang baru dibuat
        $token = $user->createToken('auth_token')->plainTextToken;

        // Mengembalikan response dengan status code 201 (Created)
        return response()->json([
            'message' => 'Registration successful.',
            'user' => $user,
            'token' => $token
        ], 201); // Status Code 201
    }

    public function login(Request $request)
    {
        // Validasi input login
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Mencari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Memeriksa apakah user ada dan passwordnya cocok
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);  
        }

        // Membuat token setelah login sukses
        $token = $user->createToken('auth_token')->plainTextToken;

        // Mengembalikan response dengan status code 200 (OK)
        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token
        ], 200); 
    }

    public function logout(Request $request)
    {
        // Menghapus token yang aktif
        $request->user()->currentAccessToken()->delete();
        
        // Mengembalikan response dengan status code 200 (OK)
        return response()->json(['message' => 'Logged out'], 200); 
    }
}



