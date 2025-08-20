@include('pdf.kop')

<h3 style="text-align:center; text-decoration:underline;">SURAT KETERANGAN KEMATIAN</h3>
<p style="text-align:center;">Nomor: {{ $surat->nomor_surat ?? '-' }}</p>

@php
    // Mendekode string JSON dari kolom data_tambahan
    $data_tambahan = json_decode($surat->data_tambahan, true);
    
    // Asumsi: data almarhum disimpan dalam key 'nama_alm'
    $nama_almarhum = $data_tambahan['nama_alm'] ?? '-';
    $tanggal_kematian = $data_tambahan['tanggal_kematian'] ?? '-';
    
    // Anda mungkin perlu menambahkan field lain di form Flutter,
    // seperti hari, jam, tempat, dan sebab meninggal.
    // Saat ini, saya akan menggunakan data yang ada.
    $hari_kematian = isset($data_tambahan['hari']) ? $data_tambahan['hari'] : '-';
    $jam_kematian = isset($data_tambahan['jam']) ? $data_tambahan['jam'] : '-';
    $tempat_kematian = isset($data_tambahan['tempat']) ? $data_tambahan['tempat'] : '-';
    $sebab_kematian = isset($data_tambahan['sebab']) ? $data_tambahan['sebab'] : '-';
@endphp

<p>Yang bertanda tangan di bawah ini Kepala Desa Pucangsari menyatakan bahwa:</p>

<ul>
    <li>Nama: {{ $nama_almarhum }}</li>
    {{-- Jika ada field usia di form, tampilkan di sini --}}
    <li>Alamat: {{ $data_tambahan['alamat'] ?? '-' }}</li>
</ul>

<p>Telah meninggal dunia pada:</p>

<ul>
    <li>Hari: {{ $hari_kematian }}</li>
    <li>Tanggal: {{ $tanggal_kematian }}</li>
    <li>Pukul: {{ $jam_kematian }}</li>
    <li>Tempat: {{ $tempat_kematian }}</li>
</ul>

<p>Sebab meninggal: {{ $sebab_kematian }}</p>

<p>Demikian surat ini dibuat untuk digunakan sebagaimana mestinya.</p>

@include('pdf.templates.ttd', ['nama' => 'DARMINTO'])
