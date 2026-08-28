@props(['log'])

@php
    $properties = $log->properties ?? [];
    $module = $properties['module'] ?? null;
@endphp

@if($module === 'perkembangan_fisik_bulk')
    @php
        $count = $properties['count'] ?? $properties['jumlah_santri_diupdate'] ?? 0;
        $bulanAngka = (int) ($properties['bulan'] ?? 0);
        $tahun = $properties['tahun'] ?? '-';
        $namaBulan = \App\Helpers\DateHelper::DAFTAR_BULAN[$bulanAngka] ?? $bulanAngka;
    @endphp
    <span>Mencatat perkembangan <strong>{{ $count }}</strong> anak pada bulan <strong>{{ $namaBulan }}</strong>, tahun <strong>{{ $tahun }}</strong></span>
@elseif($module === 'presensi_bulk')
    @php
        $count = $properties['count'] ?? $properties['jumlah_presensi_diupdate'] ?? 0;
        $tglFormatted = isset($properties['tanggal']) ? \Carbon\Carbon::parse($properties['tanggal'])->translatedFormat('d F Y') : '-';
    @endphp
    <span>Mencatat presensi <strong>{{ $count }}</strong> santri pada tanggal <strong>{{ $tglFormatted }}</strong></span>
@elseif($module === 'prestasi_create')
    <span>Menambahkan prestasi <strong>"{{ $properties['prestasi'] ?? '-' }}"</strong> untuk santri <strong>{{ $properties['santri_nama'] ?? '-' }}</strong></span>
@elseif($module === 'prestasi_update')
    <span>Mengubah data prestasi <strong>"{{ $properties['prestasi'] ?? '-' }}"</strong> milik santri <strong>{{ $properties['santri_nama'] ?? '-' }}</strong></span>
@elseif($module === 'prestasi_delete')
    <span>Menghapus prestasi <strong>"{{ $properties['prestasi'] ?? '-' }}"</strong> milik santri <strong>{{ $properties['santri_nama'] ?? '-' }}</strong></span>
@elseif($module === 'pelanggaran_santri_create')
    <span>Mencatat pelanggaran santri <strong>{{ $properties['santri_nama'] ?? '-' }}</strong>: <strong>"{{ $properties['pelanggaran'] ?? '-' }}"</strong></span>
@elseif($module === 'pelanggaran_santri_update')
    <span>Mengubah catatan pelanggaran santri <strong>{{ $properties['santri_nama'] ?? '-' }}</strong>: <strong>"{{ $properties['pelanggaran'] ?? '-' }}"</strong></span>
@elseif($module === 'pelanggaran_santri_delete')
    <span>Menghapus catatan pelanggaran santri <strong>{{ $properties['santri_nama'] ?? '-' }}</strong>: <strong>"{{ $properties['pelanggaran'] ?? '-' }}"</strong></span>
@elseif($module === 'pelanggaran_guru_create')
    <span>Mencatat pelanggaran guru <strong>{{ $properties['guru_nama'] ?? '-' }}</strong>: <strong>"{{ $properties['pelanggaran'] ?? '-' }}"</strong></span>
@elseif($module === 'pelanggaran_guru_update')
    <span>Mengubah catatan pelanggaran guru <strong>{{ $properties['guru_nama'] ?? '-' }}</strong>: <strong>"{{ $properties['pelanggaran'] ?? '-' }}"</strong></span>
@elseif($module === 'pelanggaran_guru_delete')
    <span>Menghapus catatan pelanggaran guru <strong>{{ $properties['guru_nama'] ?? '-' }}</strong>: <strong>"{{ $properties['pelanggaran'] ?? '-' }}"</strong></span>
@else
    <span>{{ $log->description }}</span>
@endif
