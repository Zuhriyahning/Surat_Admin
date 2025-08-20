@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Edit Surat</div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.surats.update', $surat->id) }}">
                        @csrf
                        @method('PATCH')

                        {{-- Jenis Surat --}}
                        <div class="mb-3">
                            <label>Jenis Surat:</label>
                            <input type="text" name="jenis_surat" class="form-control" value="{{ old('jenis_surat', $surat->jenis_surat) }}" required>
                        </div>

                        {{-- Perihal --}}
                        <div class="mb-3">
                            <label>Perihal:</label>
                            <input type="text" name="perihal" class="form-control" value="{{ old('perihal', $surat->perihal) }}" required>
                        </div>

                        {{-- PERBAIKAN: Tambahkan input untuk nama_lengkap --}}
                        <div class="mb-3">
                            <label>Nama Lengkap:</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $surat->nama_lengkap) }}" required>
                        </div>

                        {{-- PERBAIKAN: Tambahkan input untuk NIK --}}
                        <div class="mb-3">
                            <label>NIK:</label>
                            <input type="text" name="nik" class="form-control" value="{{ old('nik', $surat->nik) }}" required>
                        </div>

                        {{-- PERBAIKAN: Tambahkan input untuk alamat_lengkap --}}
                        <div class="mb-3">
                            <label>Alamat Lengkap:</label>
                            <textarea name="alamat_lengkap" class="form-control" required>{{ old('alamat_lengkap', $surat->alamat_lengkap) }}</textarea>
                        </div>

                        {{-- Hapus field Pemohon (id_pemohon) karena tidak lagi digunakan --}}

                        {{-- Status --}}
                        <div class="mb-3">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <option value="pending" {{ $surat->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="approved" {{ $surat->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ $surat->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                <option value="completed" {{ $surat->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>

                        {{-- Nomor Surat --}}
                        <div class="mb-3">
                            <label>Nomor Surat:</label>
                            <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat', $surat->nomor_surat) }}">
                        </div>

                        {{-- Catatan Admin --}}
                        <div class="mb-3">
                            <label>Catatan Admin:</label>
                            <textarea name="catatan_admin" class="form-control">{{ old('catatan_admin', $surat->catatan_admin) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection