@extends('layouts.app')

@section('content')
<style>
    .table thead {
        background-color: #3D90D7;
        color: white;
    }

    .badge-status {
        font-size: 0.9rem;
        padding: 5px 10px;
        border-radius: 12px;
    }

    .badge-pending {
        background-color: #ffc107;
        color: #212529;
    }

    .badge-approved {
        background-color: #198754;
    }

    .badge-rejected {
        background-color: #dc3545;
    }

    .badge-completed {
        background-color: #0dcaf0;
        color: #000;
    }

    .badge-secondary {
        background-color: #6c757d;
    }

    .btn-info {
        background-color: #3D90D7;
        border-color: #3D90D7;
        color: #fff;
    }

    .btn-info:hover {
        background-color: #3178b5;
        border-color: #2f72a9;
    }

    .card-header {
        background-color: #3D90D7;
        color: white;
        font-weight: bold;
    }

    .table-hover tbody tr:hover {
        background-color: #f2faff;
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header">Riwayat Surat</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    <p class="text-muted mb-4">
                        Halaman ini menampilkan riwayat surat yang telah <strong>disetujui</strong>, <strong>ditolak</strong>, atau <strong>selesai diproses</strong>.
                    </p>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>ID Surat</th>
                                    <th>Jenis Surat</th>
                                    <th>Perihal</th>
                                    <th>Nomor Surat</th>
                                    <th>Status</th>
                                    <th>Update Status</th>
                                    <th>Pemohon</th>
                                    <th>Catatan Admin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayats as $surat)
                                <tr>
                                    <td>{{ $surat->id }}</td>
                                    <td>{{ $surat->jenis_surat }}</td>
                                    <td>{{ $surat->perihal }}</td>
                                    <td>{{ $surat->nomor_surat ?? '-' }}</td>
                                    <td>
                                        @php
                                            $statusMap = [
                                                'pending' => ['label' => 'Menunggu', 'class' => 'badge-pending'],
                                                'approved' => ['label' => 'Disetujui', 'class' => 'badge-approved'],
                                                'rejected' => ['label' => 'Ditolak', 'class' => 'badge-rejected'],
                                                'completed' => ['label' => 'Selesai', 'class' => 'badge-completed'],
                                            ];
                                            $status = $statusMap[$surat->status] ?? ['label' => ucfirst($surat->status), 'class' => 'badge-secondary'];
                                        @endphp
                                        <span class="badge badge-status {{ $status['class'] }}">{{ $status['label'] }}</span>
                                    </td>
                                    <td>{{ $surat->updated_at->format('d M Y H:i') }}</td>
                                    <td>{{ $surat->pemohon->nama_lengkap ?? 'N/A' }}</td>
                                    <td>{{ $surat->catatan_admin ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.surats.show', $surat->id) }}" class="btn btn-sm btn-info">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Tidak ada riwayat surat yang tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginasi --}}
                    <div class="d-flex justify-content-center mt-4">
                        {{ $riwayats->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
