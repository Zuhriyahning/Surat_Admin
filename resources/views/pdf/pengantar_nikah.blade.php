@include('pdf.kop')

<h3 style="text-align:center; text-decoration:underline;">SURAT PENGANTAR NIKAH</h3>
<p style="text-align:center;">Nomor: {{ $surat->nomor_surat ?? '-' }}</p>

{{-- Hapus blok @php ini karena data_tambahan sudah berupa array dari controller --}}

<p>Yang bertanda tangan di bawah ini Kepala Desa Pucangsari, Kecamatan Purwodadi, Kabupaten Pasuruan, dengan ini menerangkan bahwa:</p>

<ul>
    {{-- Sesuaikan nama field dengan data yang disimpan di database --}}
    <li>Nama: {{ $data_tambahan['nama_lengkap'] ?? '-' }}</li>
    {{-- Field 'ttl' dan 'jk' tidak ada di form yang Anda tunjukkan, jadi mungkin harus disesuaikan atau dihapus --}}
    <li>Alamat: {{ $data_tambahan['alamat_lengkap'] ?? '-' }}</li>
    <li>NIK: {{ $data_tambahan['nik'] ?? '-' }}</li>
</ul>

<p>Adalah benar warga Desa Pucangsari dan yang bersangkutan akan melangsungkan pernikahan pada:</p>

<ul>
    <li>Hari/Tanggal: {{ $data_tambahan['hari_tanggal'] ?? '-' }}</li>
    <li>Tempat: {{ $data_tambahan['tempat'] ?? '-' }}</li>
</ul>

<p>Demikian surat ini dibuat untuk digunakan sebagai pengantar ke Kantor Urusan Agama (KUA) Kecamatan Purwodadi.</p>

{{-- Gunakan nama field yang sesuai untuk tanda tangan --}}
@include('pdf.templates.ttd', ['nama' => 'DARMINTO'])
