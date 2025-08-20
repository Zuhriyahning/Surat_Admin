<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan ini ada
use App\Models\Surat; // Pastikan ini ada
use App\Models\User;   // Pastikan ini ada

class DashboardController extends Controller
{
    /**
     * Create a new DashboardController instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Middleware 'auth' memastikan user sudah login.
        // Ini akan memicu redirect ke halaman login jika user belum login.
        $this->middleware('auth');

        // Middleware kustom untuk memeriksa role 'admin'.
        // Ini akan dijalankan setelah middleware 'auth'.
        $this->middleware(function ($request, $next) {
            // Memastikan user sudah login DAN memiliki role 'admin'
            if (Auth::check() && Auth::user()->role === 'admin') {
                return $next($request);
            }
            // Jika user tidak login atau bukan admin, tampilkan 403 Forbidden
            abort(403, 'Unauthorized. You do not have admin access.');
        });
    }

    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // Mengambil statistik untuk dashboard
        $totalSurat = Surat::count();
        $pendingSurat = Surat::where('status', 'pending')->count();
        $approvedSurat = Surat::where('status', 'approved')->count();
        $rejectedSurat = Surat::where('status', 'rejected')->count();
        $completedSurat = Surat::where('status', 'completed')->count();
        $totalUsers = User::where('role', 'user')->count(); // Hanya menghitung user biasa

        // Mengirim data statistik ke view 'admin.dashboard'
        return view('admin.dashboard', compact(
            'totalSurat',
            'pendingSurat',
            'approvedSurat',
            'rejectedSurat',
            'completedSurat',
            'totalUsers'
        ));
    }

    /**
     * Display the list of Surats for admin.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function manageSurats()
    {
        // Mengambil semua surat terbaru untuk ditampilkan di halaman manajemen surat
        $surats = Surat::latest()->get();
        return view('admin.surats.index', compact('surats'));
    }

    // Anda dapat menambahkan metode lain di sini jika diperlukan,
    // seperti untuk melihat detail surat, mengedit, menghapus, atau mengubah status.
    // Contoh:
    // public function showSurat(Surat $surat) {
    //     return view('admin.surats.show', compact('surat'));
    // }

    // public function editSurat(Surat $surat) {
    //     return view('admin.surats.edit', compact('surat'));
    // }

    // public function updateSurat(Request $request, Surat $surat) {
    //     // Validasi dan update logika
    // }

    // public function destroySurat(Surat $surat) {
    //     // Logika penghapusan
    // }
}