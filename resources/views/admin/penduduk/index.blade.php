@extends('layouts.app')

@section('title', 'Data Penduduk')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h5 class="m-0 font-weight-bold text-primary">Daftar Data Penduduk</h5>
                    <div>
                        <a href="{{ route('admin.penduduk.create') }}" class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-plus"></i> Tambah Penduduk
                        </a>
                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="collapse" data-bs-target="#importFormCollapse" aria-expanded="false" aria-controls="importFormCollapse">
                            <i class="fas fa-file-excel"></i> Import Excel
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="collapse mb-4" id="importFormCollapse">
                        <div class="card card-body bg-light">
                            <h6 class="text-secondary mb-3">Unggah Data Penduduk dari Excel/CSV</h6>
                            <form action="{{ route('admin.penduduk.import') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="importFile" class="form-label">Pilih File Excel/CSV (.xlsx, .xls, .csv)</label>
                                    <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" id="importFile" accept=".xlsx, .xls, .csv" required>
                                    @error('file')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text mt-2">
                                        <small class="text-muted">
                                            Ukuran maksimal: 2MB. Pastikan
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#formatKolomModal">struktur kolom</a> sesuai.
                                        </small>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-upload"></i> Unggah & Import
                                </button>
                            </form>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->has('file'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $errors->first('file') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('import_errors'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Gagal mengimport beberapa baris data:</strong>
                            <ul>
                                @foreach (session('import_errors') as $failure)
                                    <li>Baris {{ $failure->row() }}:
                                        @foreach ($failure->errors() as $error)
                                            {{ $error }}@if (!$loop->last), @endif
                                        @endforeach
                                        (Nilai: {{ json_encode($failure->values()) }})
                                    </li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>NIK</th>
                                    <th>No. KK</th>
                                    <th>Nama Lengkap</th>
                                    <th>Tempat, Tgl. Lahir</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Alamat</th>
                                    <th>RT/RW</th>
                                    <th>Agama</th>
                                    <th>Pendidikan</th>
                                    <th>Pekerjaan</th>
                                    <th>Status Kawin</th>
                                    <th style="width: 200px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($penduduks as $penduduk)
                                    <tr>
                                        <td>{{ $loop->iteration + ($penduduks->currentPage() - 1) * $penduduks->perPage() }}</td>
                                        <td>{{ $penduduk->nik }}</td>
                                        <td>{{ $penduduk->no_kk ?? '-' }}</td>
                                        <td>{{ $penduduk->nama_lengkap }}</td>
                                        <td>{{ $penduduk->tempat_lahir }}, {{ \Carbon\Carbon::parse($penduduk->tanggal_lahir)->translatedFormat('d F Y') }}</td>
                                        <td>{{ $penduduk->jenis_kelamin }}</td>
                                        <td>{{ Str::limit($penduduk->alamat, 50, '...') }}</td>
                                        <td>{{ $penduduk->rt ?? '-' }}/{{ $penduduk->rw ?? '-' }}</td>
                                        <td>{{ $penduduk->agama ?? '-' }}</td>
                                        <td>{{ $penduduk->pendidikan_terakhir ?? '-' }}</td>
                                        <td>{{ $penduduk->pekerjaan ?? '-' }}</td>
                                        <td>{{ $penduduk->status_perkawinan ?? '-' }}</td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Aksi">
                                                <a href="{{ route('admin.penduduk.show', $penduduk->id) }}" class="btn btn-info btn-sm" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                                <a href="{{ route('admin.penduduk.edit', $penduduk->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.penduduk.destroy', $penduduk->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" class="text-center">Tidak ada data penduduk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    {{ $penduduks->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Format Kolom --}}
<div class="modal fade" id="formatKolomModal" tabindex="-1" aria-labelledby="formatKolomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formatKolomModalLabel">Struktur Kolom Excel/CSV yang Diharapkan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Pastikan baris pertama (header) file Excel/CSV Anda memiliki nama kolom yang <strong>persis sama</strong> dengan daftar berikut:</p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Nama Kolom</th>
                                <th>Deskripsi</th>
                                <th>Contoh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td><code>nik</code></td><td>Nomor Induk Kependudukan</td><td>1234567890123456</td></tr>
                            <tr><td><code>no_kk</code></td><td>Nomor Kartu Keluarga</td><td>9876543210987654</td></tr>
                            <tr><td><code>nama_lengkap</code></td><td>Nama Lengkap</td><td>Budi Santoso</td></tr>
                            <tr><td><code>tempat_lahir</code></td><td>Tempat Lahir</td><td>Jakarta</td></tr>
                            <tr><td><code>tanggal_lahir</code></td><td>Tanggal Lahir</td><td>1990-05-15</td></tr>
                            <tr><td><code>jenis_kelamin</code></td><td>Laki-laki/Perempuan</td><td>Laki-laki</td></tr>
                            <tr><td><code>alamat</code></td><td>Alamat Lengkap</td><td>Jl. Merdeka No. 12</td></tr>
                            <tr><td><code>rt</code></td><td>RT</td><td>001</td></tr>
                            <tr><td><code>rw</code></td><td>RW</td><td>002</td></tr>
                            <tr><td><code>agama</code></td><td>Agama</td><td>Islam</td></tr>
                            <tr><td><code>pendidikan_terakhir</code></td><td>Pendidikan</td><td>SMA</td></tr>
                            <tr><td><code>pekerjaan</code></td><td>Pekerjaan</td><td>Karyawan Swasta</td></tr>
                            <tr><td><code>status_perkawinan</code></td><td>Status Kawin</td><td>Kawin</td></tr>
                            <tr><td><code>kewarganegaraan</code></td><td>Kewarganegaraan</td><td>WNI</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('importFile').addEventListener('change', function(e) {
        var fileName = e.target.files[0].name;
        var label = e.target.nextElementSibling;
        label.innerText = fileName;
    });
</script>
@endpush
@endsection
