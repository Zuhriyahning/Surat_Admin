@include('pdf.kop')

<h3 style="text-align:center; text-decoration:underline;">SURAT IZIN KERAMAIAN</h3>
<p style="text-align:center;">Nomor: {{ $surat->nomor_surat ?? '-' }}</p>

@php
    // Mendekode string JSON dari kolom data_tambahan
    $data_tambahan = json_decode($surat->data_tambahan, true);
    
    // Format tanggal jika ada
    $tanggal_kegiatan = isset($data_tambahan['tanggal']) 
        ? \Carbon\Carbon::parse($data_tambahan['tanggal'])->translatedFormat('d F Y') 
        : '-';
@endphp

<p>Kepada Yth. Bapak Kapolsek Purwodadi</p>
<p>Dengan hormat,</p>
<p>Yang bertanda tangan di bawah ini mengajukan izin untuk mengadakan kegiatan:</p>

<ul>
    <li>Nama: {{ $data_tambahan['nama_lengkap'] ?? '-' }}</li>
    <li>Jenis Kegiatan: {{ $data_tambahan['jenis_kegiatan'] ?? '-' }}</li>
    <li>Hari/Tanggal: {{ $data_tambahan['hari'] ?? '-' }}, {{ $tanggal_kegiatan }}</li>
    <li>Jam: {{ $data_tambahan['jam'] ?? '-' }}</li>
    <li>Tempat: {{ $data_tambahan['lokasi'] ?? '-' }}</li>
</ul>

<p>Mohon diberikan izin dan penutupan jalan jika diperlukan.</p>

@include('pdf.templates.ttd', ['nama' => 'DARMINTO'])
