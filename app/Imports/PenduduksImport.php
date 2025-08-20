<?php

namespace App\Imports;

use App\Models\Penduduk;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;

class PenduduksImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    WithMapping,
    WithChunkReading,
    WithBatchInserts,
    SkipsOnError,
    SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    /**
     * Normalisasi & parsing data dari Excel.
     */
    public function map($row): array
    {
        return [
            'nik'                 => trim((string) ($row['nik'] ?? '')),
            'no_kk'               => trim((string) ($row['no_kk'] ?? '')),
            'nama_lengkap'        => trim((string) ($row['nama_lengkap'] ?? '')),
            'tempat_lahir'        => trim((string) ($row['tempat_lahir'] ?? '')),
            'tanggal_lahir'       => $this->parseTanggalLahir($row['tanggal_lahir'] ?? null),
            'jenis_kelamin'       => ucfirst(strtolower(trim((string) ($row['jenis_kelamin'] ?? '')))),
            'alamat'              => trim((string) ($row['alamat'] ?? '')),
            'rt'                  => trim((string) ($row['rt'] ?? '')),
            'rw'                  => trim((string) ($row['rw'] ?? '')),
            'agama'               => trim((string) ($row['agama'] ?? '')),
            'pendidikan_terakhir' => trim((string) ($row['pendidikan_terakhir'] ?? '')),
            'pekerjaan'           => trim((string) ($row['pekerjaan'] ?? '')),
            'status_perkawinan'   => ucwords(strtolower(trim((string) ($row['status_perkawinan'] ?? '')))),
            'kewarganegaraan'     => strtoupper(trim((string) ($row['kewarganegaraan'] ?? 'WNI'))),
        ];
    }

    public function model(array $row)
    {
        return new Penduduk($row);
    }

    public function rules(): array
    {
        return [
            'nik'                 => 'required|string|digits:16|unique:penduduks,nik',
            'no_kk'               => 'nullable|string|digits:16',
            'nama_lengkap'        => 'required|string|max:255',
            'tempat_lahir'        => 'required|string|max:255',
            'tanggal_lahir'       => 'required|date',
            'jenis_kelamin'       => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'alamat'              => 'required|string|max:500',
            'rt'                  => 'nullable|string|max:10',
            'rw'                  => 'nullable|string|max:10',
            'agama'               => 'nullable|string|max:50',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'pekerjaan'           => 'nullable|string|max:100',
            'status_perkawinan'   => ['nullable', Rule::in(['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'])],
            'kewarganegaraan'     => ['nullable', Rule::in(['WNI', 'WNA'])],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nik.required'            => 'NIK wajib diisi.',
            'nik.digits'              => 'NIK harus 16 digit angka.',
            'nik.unique'              => 'NIK ini sudah terdaftar di database.',
            'nama_lengkap.required'   => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required'   => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required'  => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date'      => 'Format tanggal lahir tidak valid.',
            'jenis_kelamin.required'  => 'Jenis kelamin wajib diisi.',
            'jenis_kelamin.in'        => 'Jenis kelamin harus "Laki-laki" atau "Perempuan".',
            'alamat.required'         => 'Alamat wajib diisi.',
            'status_perkawinan.in'    => 'Status perkawinan tidak valid.',
            'kewarganegaraan.in'      => 'Kewarganegaraan harus WNI atau WNA.',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        $errors = [];

        foreach ($failures as $failure) {
            $errors[] = [
                'row'       => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors'    => $failure->errors(),
                'values'    => $failure->values(),
            ];

            Log::warning("Import gagal - Baris: {$failure->row()}, Kolom: '{$failure->attribute()}', Error: " . implode(', ', $failure->errors()));
        }

        session()->flash('import_failures', $errors);
    }

    private function parseTanggalLahir($value)
    {
        if (!$value) {
            return null;
        }

        try {
            if (is_numeric($value) && $value > 20000) {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
            } else {
                return Carbon::parse($value)->format('Y-m-d');
            }
        } catch (\Exception $e) {
            Log::warning("Gagal parsing tanggal_lahir: {$value} - {$e->getMessage()}");
            return null;
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
    }
}
