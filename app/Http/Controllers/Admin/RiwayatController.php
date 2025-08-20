<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Surat; // Pastikan Anda mengimpor model Surat
use App\Models\User; // Pastikan Anda mengimpor model User jika ingin menampilkan nama user yang mengajukan
// use App\Models\Penduduk; // HAPUS ATAU KOMENTARI BARIS INI karena Anda tidak menggunakannya untuk pemohon.

class RiwayatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Ambil surat-surat dengan status 'approved', 'rejected', atau 'completed'
        // Urutkan dari yang terbaru dan tambahkan paginasi
        $riwayats = Surat::whereIn('status', ['approved', 'rejected', 'completed'])
                             ->with('user') // PERBAIKAN: HANYA LOAD 'user', HAPUS 'pemohon' atau 'penduduk'.
                             ->latest() // Urutkan dari yang terbaru
                             ->paginate(10); // Menampilkan 10 data per halaman

        return view('admin.riwayat.index', compact('riwayats'));
    }
}