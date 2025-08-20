@extends('layouts.app')

@section('content')
<style>
    .bg-custom-primary {
        background-color: #3D90D7 !important;
    }
    .text-custom-primary {
        color: #3D90D7 !important;
    }
    .btn-outline-custom-primary {
        border-color: #3D90D7 !important;
        color: #3D90D7 !important;
    }
    .btn-outline-custom-primary:hover {
        background-color: #3D90D7 !important;
        color: #fff !important;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-custom-primary">Dashboard Admin</h1>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <p class="lead mb-4">Selamat datang kembali, <span class="fw-bold text-custom-primary">{{ Auth::user()->name }}</span> (Admin)!</p>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
        {{-- Card: Total Surat --}}
        <div class="col">
            <div class="card text-white bg-custom-primary h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i data-feather="mail" class="me-2"></i> Total Surat</h5>
                        <span class="badge bg-light text-custom-primary rounded-pill fs-6">{{ $totalSurat ?? 0 }}</span>
                    </div>
                    <p class="card-text fs-1 fw-bold text-center mt-3">{{ $totalSurat ?? 0 }}</p>
                    <small class="card-text text-center mt-auto">Keseluruhan surat yang terdaftar.</small>
                </div>
                <div class="card-footer bg-transparent border-top text-center">
                    <a href="{{ route('admin.surats.index') }}" class="text-white text-decoration-none small">Lihat Detail <i data-feather="arrow-right" class="ms-1"></i></a>
                </div>
            </div>
        </div>

        {{-- Card: Surat Pending --}}
        <div class="col">
            <div class="card text-white bg-warning h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i data-feather="clock" class="me-2"></i> Surat Pending</h5>
                        <span class="badge bg-light text-warning rounded-pill fs-6">{{ $pendingSurat ?? 0 }}</span>
                    </div>
                    <p class="card-text fs-1 fw-bold text-center mt-3">{{ $pendingSurat ?? 0 }}</p>
                    <small class="card-text text-center mt-auto">Surat menunggu persetujuan admin.</small>
                </div>
                <div class="card-footer bg-transparent border-top text-center">
                    <a href="{{ route('admin.surats.index', ['status' => 'pending']) }}" class="text-white text-decoration-none small">Lihat Detail <i data-feather="arrow-right" class="ms-1"></i></a>
                </div>
            </div>
        </div>

        {{-- Card: Surat Disetujui --}}
        <div class="col">
            <div class="card text-white bg-success h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i data-feather="check-circle" class="me-2"></i> Surat Disetujui</h5>
                        <span class="badge bg-light text-success rounded-pill fs-6">{{ $approvedSurat ?? 0 }}</span>
                    </div>
                    <p class="card-text fs-1 fw-bold text-center mt-3">{{ $approvedSurat ?? 0 }}</p>
                    <small class="card-text text-center mt-auto">Surat yang sudah disetujui.</small>
                </div>
                <div class="card-footer bg-transparent border-top text-center">
                    <a href="{{ route('admin.surats.index', ['status' => 'approved']) }}" class="text-white text-decoration-none small">Lihat Detail <i data-feather="arrow-right" class="ms-1"></i></a>
                </div>
            </div>
        </div>

        {{-- Card: Surat Selesai --}}
        <div class="col">
            <div class="card text-white bg-info h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i data-feather="send" class="me-2"></i> Surat Selesai</h5>
                        <span class="badge bg-light text-info rounded-pill fs-6">{{ $completedSurat ?? 0 }}</span>
                    </div>
                    <p class="card-text fs-1 fw-bold text-center mt-3">{{ $completedSurat ?? 0 }}</p>
                    <small class="card-text text-center mt-auto">Surat yang telah selesai diproses.</small>
                </div>
                <div class="card-footer bg-transparent border-top text-center">
                    <a href="{{ route('admin.surats.index', ['status' => 'completed']) }}" class="text-white text-decoration-none small">Lihat Detail <i data-feather="arrow-right" class="ms-1"></i></a>
                </div>
            </div>
        </div>

        {{-- Card: Surat Ditolak --}}
        <div class="col">
            <div class="card text-white bg-danger h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i data-feather="x-circle" class="me-2"></i> Surat Ditolak</h5>
                        <span class="badge bg-light text-danger rounded-pill fs-6">{{ $rejectedSurat ?? 0 }}</span>
                    </div>
                    <p class="card-text fs-1 fw-bold text-center mt-3">{{ $rejectedSurat ?? 0 }}</p>
                    <small class="card-text text-center mt-auto">Surat yang ditolak oleh admin.</small>
                </div>
                <div class="card-footer bg-transparent border-top text-center">
                    <a href="{{ route('admin.surats.index', ['status' => 'rejected']) }}" class="text-white text-decoration-none small">Lihat Detail <i data-feather="arrow-right" class="ms-1"></i></a>
                </div>
            </div>
        </div>

        {{-- Card: Total Pengguna --}}
        <div class="col">
            <div class="card text-white bg-secondary h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i data-feather="users" class="me-2"></i> Total Pengguna</h5>
                        <span class="badge bg-light text-secondary rounded-pill fs-6">{{ $totalUsers ?? 0 }}</span>
                    </div>
                    <p class="card-text fs-1 fw-bold text-center mt-3">{{ $totalUsers ?? 0 }}</p>
                    <small class="card-text text-center mt-auto">Jumlah total pengguna terdaftar.</small>
                </div>
                <div class="card-footer bg-transparent border-top text-center">
                    <a href="{{ route('admin.penduduk.index') }}" class="text-white text-decoration-none small">Lihat Detail <i data-feather="arrow-right" class="ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 text-custom-primary">Aktivitas Terbaru Surat</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Tampilkan beberapa aktivitas surat terbaru di sini, misalnya 5 surat terakhir yang diproses.</p>
                    {{-- Tabel surat bisa ditambahkan di sini --}}
                    <a href="{{ route('admin.surats.index') }}" class="btn btn-outline-custom-primary btn-sm mt-3">Lihat Semua Surat</a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // feather.replace(); // Sudah di layout utama
</script>
@endpush
@endsection
