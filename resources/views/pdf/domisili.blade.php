@include('pdf.kop')

<h3 style="text-align:center; text-decoration:underline;">SURAT KETERANGAN DOMISILI</h3>
<p style="text-align:center;">Nomor: {{ $surat->nomor_surat ?? '-' }}</p>

<p>Yang bertanda tangan di bawah ini Kepala Desa Pucangsari, Kecamatan Purwodadi, Kabupaten Pasuruan, menerangkan bahwa:</p>
<ul>
    {{-- PERBAIKAN: Akses properti langsung dari objek $surat --}}
    <li>Nama: {{ $surat->nama_lengkap ?? '-' }}</li>
    <li>NIK: {{ $surat->nik ?? '-' }}</li>
    <li>Alamat: {{ $surat->alamat_lengkap ?? '-' }}</li>
</ul>

<p>Bahwa orang tersebut benar-benar berdomisili di wilayah Desa Pucangsari.</p>
<p>Berlaku selama 30 hari sejak tanggal dikeluarkan.</p>

@include('pdf.templates.ttd', ['nama' => 'DARMINTO'])
