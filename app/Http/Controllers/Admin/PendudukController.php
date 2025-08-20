<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PenduduksImport;

class PendudukController extends Controller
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
        $penduduks = Penduduk::latest()->paginate(10);
        $importFailures = session('import_failures', []);

        return view('admin.penduduk.index', compact('penduduks', 'importFailures'));
    }

    public function create()
    {
        return view('admin.penduduk.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nik' => 'required|string|digits:16|unique:penduduks,nik',
            'no_kk' => 'nullable|string|digits:16',
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string|max:255',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'agama' => 'required|string|max:50',
            'pendidikan_terakhir' => 'required|string|max:100',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'pekerjaan' => 'required|string|max:100',
            'kewarganegaraan' => 'required|in:WNI,WNA',
        ]);

        Penduduk::create($validatedData);

        return redirect()->route('admin.penduduk.index')->with('success', 'Data penduduk berhasil ditambahkan!');
    }

    public function show(Penduduk $penduduk)
    {
        return view('admin.penduduk.show', compact('penduduk'));
    }

    public function edit(Penduduk $penduduk)
    {
        return view('admin.penduduk.edit', compact('penduduk'));
    }

    public function update(Request $request, Penduduk $penduduk)
    {
        $validatedData = $request->validate([
            'nik' => ['required', 'string', 'digits:16', Rule::unique('penduduks')->ignore($penduduk->id)],
            'no_kk' => 'nullable|string|digits:16',
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string|max:255',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'agama' => 'required|string|max:50',
            'pendidikan_terakhir' => 'required|string|max:100',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'pekerjaan' => 'required|string|max:100',
            'kewarganegaraan' => 'required|in:WNI,WNA',
        ]);

        $penduduk->update($validatedData);

        return redirect()->route('admin.penduduk.index')->with('success', 'Data penduduk berhasil diperbarui!');
    }

    public function destroy(Penduduk $penduduk)
    {
        $penduduk->delete();

        return redirect()->route('admin.penduduk.index')->with('success', 'Data penduduk berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Format file tidak valid atau ukuran melebihi batas (Max 2MB).');
        }

        try {
            Excel::import(new PenduduksImport, $request->file('file'));

            $importFailures = session('import_failures', []);

            if (empty($importFailures)) {
                return redirect()->back()->with('success', 'Data penduduk berhasil diimport!');
            }

            return redirect()->back()
                ->with('warning', 'Beberapa data penduduk gagal diimport karena masalah validasi. Silakan periksa detail di bawah.')
                ->withErrors($importFailures, 'import_failures');

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $errors = [];
            foreach ($e->failures() as $failure) {
                $errors[] = "Baris {$failure->row()}: " .
                            implode(', ', $failure->errors()) .
                            " (Nilai: " . implode(', ', $failure->values()) . ")";
            }

            return redirect()->back()
                ->with('error', 'Gagal mengimport data karena validasi. Silakan perbaiki file Excel Anda.')
                ->withErrors($errors, 'import_failures');

        } catch (\Exception $e) {
            Log::error('Error during Excel import: ' . $e->getMessage(), ['exception' => $e]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengimport data: ' . $e->getMessage());
        }
    }
}
