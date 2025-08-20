@extends('layouts.app')

@section('content')
<style>
    .card-header-custom {
        background-color: #3D90D7;
        color: white;
        font-weight: bold;
    }

    .btn-primary-custom {
        background-color: #3D90D7;
        border-color: #3D90D7;
    }

    .btn-primary-custom:hover {
        background-color: #337AB7;
        border-color: #337AB7;
    }

    .table thead {
        background-color: #3D90D7;
        color: white;
    }

    .table tbody tr:hover {
        background-color: #f0f8ff;
    }

    .form-select-sm, .form-control-sm {
        font-size: 0.875rem;
    }

    .badge-status {
        font-size: 0.75rem;
        padding: 0.35em 0.6em;
        border-radius: 0.5rem;
    }

    .btn-sm {
        font-size: 0.8rem;
    }

    .error-message {
        color: #dc3545;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: block;
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header card-header-custom">Manajemen Surat</div>

                <div class="card-body">
                    <div id="global-alert-container">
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
                    </div>

                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">
                        <i data-feather="arrow-left" class="me-1"></i> Kembali ke Dashboard
                    </a>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th>ID</th>
                                    <th>Pemohon</th>
                                    <th>Jenis Surat</th>
                                    <th>Perihal</th>
                                    <th>Nomor Surat</th>
                                    <th>Status</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($surats as $surat)
                                <tr id="surat-row-{{ $surat->id }}">
                                    <td class="text-center">{{ $surat->id }}</td>
                                    <td>{{ $surat->user->name ?? 'N/A' }}</td>
                                    <td>{{ $surat->jenis_surat }}</td>
                                    <td>{{ $surat->perihal }}</td>
                                    <td id="nomor-surat-{{ $surat->id }}">{{ $surat->nomor_surat ?? 'Belum Ada' }}</td>
                                    <td class="text-center">
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'approved' => 'success',
                                                'rejected' => 'danger',
                                                'completed' => 'info',
                                            ];
                                            $statusLabels = [
                                                'pending' => 'Menunggu',
                                                'approved' => 'Disetujui',
                                                'rejected' => 'Ditolak',
                                                'completed' => 'Selesai',
                                            ];
                                            $color = $statusColors[$surat->status] ?? 'secondary';
                                            $label = $statusLabels[$surat->status] ?? ucfirst($surat->status);
                                        @endphp
                                        <span class="badge bg-{{ $color }} badge-status" id="status-badge-{{ $surat->id }}">{{ $label }}</span>
                                    </td>
                                    <td class="text-center">{{ $surat->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.surats.show', $surat->id) }}" class="btn btn-info btn-sm mb-2 d-block">
                                            <i data-feather="eye" class="me-1"></i> Detail
                                        </a>

                                        {{-- ✅ Tombol Edit yang ditambahkan --}}
                                        <a href="{{ route('admin.surats.edit', $surat->id) }}" class="btn btn-warning btn-sm mb-2 d-block">
                                            <i data-feather="edit" class="me-1"></i> Edit
                                        </a>

                                        <form class="update-surat-form" data-id="{{ $surat->id }}" action="{{ route('admin.surats.update', $surat->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="mb-1">
                                                <select name="status" class="form-select form-select-sm" required>
                                                    <option value="">Pilih Status</option>
                                                    <option value="pending" {{ $surat->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                                    <option value="approved" {{ $surat->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                                    <option value="rejected" {{ $surat->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                                    <option value="completed" {{ $surat->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                                </select>
                                                <span class="error-message text-danger status-error" data-field="status"></span>
                                            </div>
                                            <div class="mb-1">
                                                <input type="text" name="nomor_surat" class="form-control form-control-sm" placeholder="Nomor Surat" value="{{ old('nomor_surat', $surat->nomor_surat) }}">
                                                <span class="error-message text-danger nomor_surat-error" data-field="nomor_surat"></span>
                                            </div>
                                            <div class="mb-1">
                                                <textarea name="catatan_admin" class="form-control form-control-sm" rows="2" placeholder="Catatan Admin">{{ old('catatan_admin', $surat->catatan_admin) }}</textarea>
                                                <span class="error-message text-danger catatan_admin-error" data-field="catatan_admin"></span>
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-primary-custom w-100">Update</button>
                                        </form>

                                        <form action="{{ route('admin.surats.destroy', $surat->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini? Ini juga akan menghapus file yang terkait.');" class="d-inline-block mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                                <i data-feather="trash-2" class="me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Tidak ada data surat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($surats, 'links'))
                        <div class="mt-3">
                            {{ $surats->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        const statusColors = {
            'pending': 'warning',
            'approved': 'success',
            'rejected': 'danger',
            'completed': 'info',
        };
        const statusLabels = {
            'pending': 'Menunggu',
            'approved': 'Disetujui',
            'rejected': 'Ditolak',
            'completed': 'Selesai',
        };

        $('.update-surat-form').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let suratId = form.data('id');
            let formData = form.serialize();

            form.find('.error-message').text('');
            form.find('.form-control, .form-select').removeClass('is-invalid');
            form.find('button[type="submit"]').prop('disabled', true).text('Updating...');

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: formData,
                success: function (response) {
                    $('#global-alert-container').html(
                        `<div class="alert alert-success alert-dismissible fade show" role="alert">
                            ${response.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>`
                    );

                    let updatedStatus = response.surat.status;
                    let updatedNomorSurat = response.surat.nomor_surat;

                    let statusBadge = $(`#status-badge-${suratId}`);
                    statusBadge.removeClass().addClass(`badge bg-${statusColors[updatedStatus]} badge-status`).text(statusLabels[updatedStatus]);

                    $(`#nomor-surat-${suratId}`).text(updatedNomorSurat ?? 'Belum Ada');

                    form.find('select[name="status"]').val(updatedStatus);
                    form.find('input[name="nomor_surat"]').val(updatedNomorSurat);
                    form.find('textarea[name="catatan_admin"]').val(response.surat.catatan_admin ?? '');
                },
                error: function (xhr) {
                    let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    $('#global-alert-container').html(
                        `<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            ${errorMessage}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>`
                    );

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        for (let field in errors) {
                            if (errors.hasOwnProperty(field)) {
                                let errorSpan = form.find(`.error-message[data-field="${field}"]`);
                                if (errorSpan.length) {
                                    errorSpan.text(errors[field][0]);
                                }
                                form.find(`[name="${field}"]`).addClass('is-invalid');
                            }
                        }
                    }
                },
                complete: function () {
                    form.find('button[type="submit"]').prop('disabled', false).text('Update');
                }
            });
        });
    });
</script>
@endpush
@endsection
