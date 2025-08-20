@include('pdf.kop')

<h3 style="text-align:center; text-decoration:underline;">SURAT KETERANGAN TIDAK MAMPU</h3>
<p style="text-align:center;">Nomor: {{ $nomor ?? $surat->nomor_surat ?? '-' }}</p>

@php
    // Mendekode string JSON dari kolom data_tambahan
    $data_tambahan = json_decode($surat->data_tambahan, true);
@endphp

<p>Yang bertanda tangan di bawah ini, Kepala Desa Pucangsari, Kecamatan Purwodadi, Kabupaten Pasuruan, menerangkan bahwa:</p>

<ul>
    {{-- Mengakses data dari variabel yang sudah didecode --}}
    <li>Nama: {{ $data_tambahan['nama'] ?? '-' }}</li>
    <li>Tempat, Tanggal Lahir: {{ $data_tambahan['ttl'] ?? '-' }}</li>
    <li>Alamat: {{ $data_tambahan['alamat'] ?? '-' }}</li>
    <li>Pekerjaan: {{ $data_tambahan['pekerjaan'] ?? '-' }}</li>
</ul>

<p>Adalah benar warga kami yang tergolong <strong>tidak mampu secara finansial</strong>.</p>

<p>Surat ini dipergunakan untuk keperluan: <strong>{{ $data_tambahan['keperluan'] ?? '-' }}</strong>.</p>

<p>Demikian surat keterangan ini dibuat agar dapat dipergunakan sebagaimana mestinya.</p>

@include('pdf.templates.ttd', ['nama' => 'DARMINTO'])
