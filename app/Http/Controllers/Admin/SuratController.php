<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SuratController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->role === 'admin') {
                return $next($request);
            }
            abort(403, 'Forbidden: Anda tidak memiliki izin untuk mengakses bagian ini.');
        });
    }

    public function index()
    {
        $surats = Surat::with('user')->latest()->paginate(10);
        return view('admin.surats.index', compact('surats'));
    }

    public function create()
    {
        $penduduks = Penduduk::all();
        return view('admin.surats.create', compact('penduduks'));
    }

    public function store(Request $request)
    {
        Log::info('DATA MASUK KE SURAT STORE:', $request->all());

        $validatedData = $request->validate([
            'jenis_surat' => 'required|string|max:255',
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
            'tanggal_kematian' => 'nullable|date_format:Y-m-d',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if (isset($validatedData['tanggal_kematian'])) {
            $validatedData['tanggal_kematian'] = Carbon::parse($validatedData['tanggal_kematian'])->format('Y-m-d');
        }

        $surat = Surat::create(array_merge($validatedData, [
            'user_id' => $validatedData['user_id'] ?? Auth::id(),
            'status' => 'pending',
        ]));

        return redirect()->route('admin.surats.index')->with('success', 'Surat berhasil dibuat.');
    }

    public function show(Surat $surat)
    {
        $surat->loadMissing('user');
        return view('admin.surats.detail', compact('surat'));
    }

    public function edit(Surat $surat)
    {
        $surat->loadMissing('user');
        $penduduks = Penduduk::all();
        return view('admin.surats.edit', compact('surat', 'penduduks'));
    }

    public function update(Request $request, Surat $surat)
    {
        Log::info('DATA MASUK KE SURAT UPDATE:', $request->all());

        $validatedData = $request->validate([
            'jenis_surat' => 'required|string|max:255',
            'perihal' => 'required|string|max:500',
            'nik' => 'required|string|max:255',
            'nama_lengkap' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string|max:500',
            'nomor_telepon' => 'nullable|string|max:255',
            'nomor_surat' => 'nullable|string|max:255|unique:surats,nomor_surat,' . $surat->id,
            'nama_usaha' => 'nullable|string|max:255',
            'jenis_usaha' => 'nullable|string|max:255',
            'lokasi_usaha' => 'nullable|string|max:500',
            'nama_alm' => 'nullable|string|max:255',
            'tanggal_kematian' => 'nullable|date_format:Y-m-d',
            'user_id' => 'nullable|exists:users,id',
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected', 'completed'])],
            'catatan_admin' => 'nullable|string',
        ]);

        if (isset($validatedData['tanggal_kematian'])) {
            $validatedData['tanggal_kematian'] = Carbon::parse($validatedData['tanggal_kematian'])->format('Y-m-d');
        }

        $oldStatus = $surat->status;

        $surat->fill($validatedData);
        $surat->loadMissing('user');

        if ($oldStatus !== 'approved' && $surat->status === 'approved' && empty($surat->file_path)) {
            $this->generatePdf($surat);
        }

        $surat->save();

        return redirect()->back()->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Surat $surat)
    {
        if ($surat->file_path && Storage::disk('public')->exists($surat->file_path)) {
            Storage::disk('public')->delete($surat->file_path);
        }
        $surat->delete();
        return redirect()->route('admin.surats.index')->with('success', 'Surat berhasil dihapus oleh admin.');
    }

    public function updateStatus(Request $request, $id)
    {
        $validatedData = $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed',
            'nomor_surat' => 'nullable|string|max:255|unique:surats,nomor_surat,' . $id,
            'catatan_admin' => 'nullable|string',
        ]);

        $surat = Surat::findOrFail($id);
        $oldStatus = $surat->status;

        $surat->fill($validatedData);
        $surat->loadMissing('user');

        if ($oldStatus !== 'approved' && $surat->status === 'approved' && empty($surat->file_path)) {
            $this->generatePdf($surat);
        }

        $surat->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Surat berhasil diperbarui',
                'surat' => $surat,
            ]);
        }

        return redirect()->back()->with('success', 'Status surat berhasil diperbarui.');
    }

    /**
     * Generate PDF dan simpan ke storage
     */
    protected function generatePdf(Surat $surat)
    {
        try {
            $templateMap = [
                'Surat Keterangan Usaha' => 'pdf.usaha',
                'Surat Keterangan Domisili' => 'pdf.domisili',
                'Surat Keterangan Kematian' => 'pdf.kematian',
                'Surat Keterangan Tidak Mampu (SKTM)' => 'pdf.sktm',
                'Surat Izin Keramaian' => 'pdf.izin_keramaian',
                'Surat Pengantar Nikah' => 'pdf.pengantar_nikah',
            ];
            $templateView = $templateMap[$surat->jenis_surat] ?? 'pdf.surat_template';

            if (!view()->exists($templateView)) {
                throw new \Exception("Template view '{$templateView}' tidak ditemukan.");
            }

            $pdf = Pdf::loadView($templateView, [
                'surat' => $surat,
                'nama' => 'DARMINTO', // Nama kepala desa disisipkan ke PDF
            ]);

            $pdf->setPaper('A4', 'portrait');

            $fileName = 'surat_' . Str::slug($surat->jenis_surat) . '_' . $surat->id . '_' . time() . '.pdf';
            $path = 'surat_generated/' . $fileName;

            Storage::disk('public')->put($path, $pdf->output());
            $surat->file_path = $path;
        } catch (\Exception $e) {
            Log::error('Gagal membuat PDF untuk surat ID ' . $surat->id . ': ' . $e->getMessage());
            throw $e;
        }
    }
}
