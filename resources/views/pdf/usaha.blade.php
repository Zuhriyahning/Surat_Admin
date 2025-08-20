@include('pdf.kop')

<h3 style="text-align:center; text-decoration:underline;">SURAT KETERANGAN USAHA</h3>
<p style="text-align:center;">Nomor: {{ $nomor ?? $surat->nomor_surat ?? '-' }}</p>

@php
    // Mendekode string JSON dari kolom data_tambahan
    $data_tambahan = json_decode($surat->data_tambahan, true);
@endphp

<p>Yang bertanda tangan di bawah ini, Kepala Desa Pucangsari, Kecamatan Purwodadi, Kabupaten Pasuruan, dengan ini menerangkan bahwa:</p>

<ul>
    {{-- Mengakses data dari variabel yang sudah didecode --}}
    <li>Nama: {{ $data_tambahan['nama'] ?? '-' }}</li>
    <li>NIK: {{ $data_tambahan['nik'] ?? '-' }}</li>
    <li>Tempat/Tanggal Lahir: {{ $data_tambahan['ttl'] ?? '-' }}</li>
    <li>Jenis Kelamin: {{ $data_tambahan['jk'] ?? '-' }}</li>
    <li>Status Perkawinan: {{ $data_tambahan['status'] ?? '-' }}</li>
    <li>Alamat: {{ $data_tambahan['alamat'] ?? '-' }}</li>
</ul>

<p>Adalah benar warga Desa Pucangsari yang memiliki usaha di bidang <strong>{{ $data_tambahan['jenis_usaha'] ?? '-' }}</strong> dan usaha tersebut masih aktif sampai saat ini.</p>

<p>Surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

@include('pdf.templates.ttd', ['nama' => 'DARMINTO'])
