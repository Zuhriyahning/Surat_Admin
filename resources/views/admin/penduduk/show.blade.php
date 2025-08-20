@extends('layouts.app')

@section('title', 'Detail Data Penduduk')

@section('content_header')
    <h1>Detail Data Penduduk</h1>
@stop

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-primary">
            <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #3D90D7; color: white;">
                <h3 class="card-title mb-0">Informasi Lengkap Penduduk</h3>
                <div>
                    <a href="{{ route('admin.penduduk.edit', $penduduk->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.penduduk.destroy', $penduduk->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th style="width: 200px;">NIK</th>
                            <td>{{ $penduduk->nik }}</td>
                        </tr>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td>{{ $penduduk->nama_lengkap }}</td>
                        </tr>
                        <tr>
                            <th>Tempat, Tanggal Lahir</th>
                            <td>{{ $penduduk->tempat_lahir }}, {{ \Carbon\Carbon::parse($penduduk->tanggal_lahir)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $penduduk->jenis_kelamin }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $penduduk->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Agama</th>
                            <td>{{ $penduduk->agama }}</td>
                        </tr>
                        <tr>
                            <th>Status Perkawinan</th>
                            <td>{{ $penduduk->status_perkawinan }}</td>
                        </tr>
                        <tr>
                            <th>Pekerjaan</th>
                            <td>{{ $penduduk->pekerjaan }}</td>
                        </tr>
                        <tr>
                            <th>Kewarganegaraan</th>
                            <td>{{ $penduduk->kewarganegaraan }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat Pada</th>
                            <td>{{ \Carbon\Carbon::parse($penduduk->created_at)->translatedFormat('d M Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diperbarui</th>
                            <td>{{ \Carbon\Carbon::parse($penduduk->updated_at)->translatedFormat('d M Y H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.penduduk.index') }}" class="btn" style="background-color: #3D90D7; color: white;">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Penduduk
                </a>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
    {{-- Tambahkan CSS kustom jika diperlukan --}}
@stop

@section('js')
    {{-- Tambahkan JS kustom jika diperlukan --}}
@stop
