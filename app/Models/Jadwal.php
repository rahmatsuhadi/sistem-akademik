<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwals';

    protected $fillable = [
        'hari',
        'kbm_ke',
        'jam_mulai',
        'jam_selesai',
        'mata_pelajaran',
        'buku',
        'guru_id',
        'pengajar_label',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelases(): HasMany
    {
        return $this->hasMany(JadwalKelas::class, 'jadwal_id');
    }

    public function getNamaKelasFormattedAttribute(): string
    {
        if ($this->relationLoaded('kelases')) {
            return $this->kelases->pluck('kelas_kmi')->implode('-');
        }

        return $this->kelases()->pluck('kelas_kmi')->implode('-');
    }

    public function getPengajarFormattedAttribute(): string
    {
        return $this->guru?->nama ?? $this->pengajar_label ?? '-';
    }

    public function scopeHari(Builder $query, ?string $hari): Builder
    {
        return $query->when($hari, fn (Builder $q) => $q->where('hari', $hari));
    }

    public function scopeKbmKe(Builder $query, ?string $kbmKe): Builder
    {
        return $query->when($kbmKe, fn (Builder $q) => $q->where('kbm_ke', $kbmKe));
    }

    public function scopeForKelas(Builder $query, ?string $kelas): Builder
    {
        return $query->when($kelas, function (Builder $q, string $k) {
            $q->whereHas('kelases', fn (Builder $sub) => $sub->where('kelas_kmi', $k));
        });
    }

    public function scopeForGuru(Builder $query, ?int $guruId): Builder
    {
        return $query->when($guruId, fn (Builder $q) => $q->where('guru_id', $guruId));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function (Builder $q, string $search) {
            $q->where(function (Builder $sub) use ($search) {
                $sub->where('mata_pelajaran', 'like', "%{$search}%")
                    ->orWhere('buku', 'like', "%{$search}%")
                    ->orWhere('pengajar_label', 'like', "%{$search}%")
                    ->orWhereHas('guru', fn (Builder $g) => $g->where('nama', 'like', "%{$search}%"));
            });
        });
    }
}
