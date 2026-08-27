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
@else
    <span>{{ $log->description }}</span>
@endif
