@extends('layouts.app')

@section('content')
<style>
    .text-primary-custom {
        color: #3D90D7 !important;
    }

    .bg-primary-custom {
        background-color: #3D90D7 !important;
        color: white;
    }

    .btn-primary-custom {
        background-color: #3D90D7;
        border-color: #3D90D7;
        color: white;
    }

    .btn-primary-custom:hover {
        background-color: #2c78b8;
        border-color: #2c78b8;
    }

    .badge-status {
        padding: 0.5em 0.75em;
        font-size: 0.9em;
        border-radius: 0.5rem;
    }

    .card-header-custom {
        background: #3D90D7;
        color: white;
        font-weight: bold;
    }
</style>

<div class="container">
    <h3 class="text-primary-custom mb-3">Detail Surat #{{ $surat->id }}</h3>
    <a href="{{ route('admin.surats.index') }}" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left me-1"></i> Kembali</a>

    @if (session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        {{-- Informasi Surat --}}
        <div class="col-md-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header card-header-custom">
                    <h5 class="mb-0">Informasi Surat</h5>
                </div>
                <div class="card-body">
                    <p><strong>Pemohon:</strong> {{ $surat->user->name ?? 'N/A' }}</p>
                    <p><strong>Jenis Surat:</strong> {{ $surat->jenis_surat }}</p>
                    <p><strong>Perihal:</strong> {{ $surat->perihal }}</p>

                    <hr>

                    <h5 class="text-primary-custom">Detail Pemohon</h5>
                    {{-- PERBAIKAN: Tampilkan data dari kolom-kolom baru --}}
                    <p><strong>Nama Lengkap:</strong> {{ $surat->nama_lengkap ?? '-' }}</p>
                    <p><strong>NIK:</strong> {{ $surat->nik ?? '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $surat->alamat_lengkap ?? '-' }}</p>

                    <hr>

                    <p><strong>Nomor Surat:</strong> {{ $surat->nomor_surat ?? '-' }}</p>
                    <p><strong>Status:</strong>
                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'completed' => 'info'
                            ];
                        @endphp
                        <span class="badge badge-status bg-{{ $statusColors[$surat->status] ?? 'secondary' }}">
                            {{ ucfirst($surat->status) }}
                        </span>
                    </p>
                    <p><strong>Catatan Admin:</strong> {{ $surat->catatan_admin ?? '-' }}</p>
                    <p><strong>Tanggal Dibuat:</strong> {{ $surat->created_at->format('d M Y H:i') }}</p>

                    {{-- HAPUS: Blok ini tidak lagi diperlukan karena kita sudah punya kolom khusus --}}
                    {{-- @if ($surat->data_tambahan)
                        <hr>
                        <h5 class="text-primary-custom">Data Tambahan Pemohon</h5>
                        <ul>
                            @foreach (json_decode($surat->data_tambahan, true) as $key => $value)
                                <li><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}</li>
                            @endforeach
                        </ul>
                    @endif --}}

                    @if ($surat->file_path && $surat->status == 'approved')
                        <hr>
                        <a href="{{ asset('storage/' . $surat->file_path) }}" class="btn btn-primary-custom" target="_blank">
                            <i class="fas fa-file-pdf me-1"></i> Lihat File Surat (PDF)
                        </a>
                        <p class="mt-2 text-muted"><small>File surat ini digenerate otomatis oleh sistem.</small></p>
                    @elseif ($surat->status != 'approved')
                        <hr>
                        <p class="text-muted">File surat akan tersedia setelah status diubah menjadi <strong>"Disetujui"</strong>.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form Update Status --}}
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header card-header-custom">
                    <h5 class="mb-0">Perbarui Status Surat</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.surats.update', $surat->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label">Status:</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" {{ $surat->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $surat->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ $surat->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="nomor_surat" class="form-label">Nomor Surat:</label>
                            <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="{{ $surat->nomor_surat }}">
                        </div>

                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label">Catatan Admin:</label>
                            <textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="3">{{ $surat->catatan_admin }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection