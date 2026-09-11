<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    protected $fillable = [
        'hari',
        'kbm_id',
        'mata_pelajaran',
        'buku',
        'guru_id',
        'pengajar_label',
        'tahun_ajaran_id',
    ];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function kbm(): BelongsTo
    {
        return $this->belongsTo(Kbm::class, 'kbm_id');
    }

    public function kelases(): HasMany
    {
        return $this->hasMany(JadwalKelas::class, 'jadwal_id');
    }

    public function kelasList(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'jadwal_kelas', 'jadwal_id', 'kelas_id');
    }

    public function getNamaKelasFormattedAttribute(): string
    {
        if ($this->relationLoaded('kelases')) {
            return $this->kelases->map(fn ($jk) => $jk->kelas?->nama)->filter()->implode('-');
        }

        if ($this->relationLoaded('kelasList')) {
            return $this->kelasList->pluck('nama')->filter()->implode('-');
        }

        return $this->kelases->map(fn ($jk) => $jk->kelas?->nama)->filter()->implode('-');
    }

    public function getPengajarFormattedAttribute(): string
    {
        return $this->guru?->nama ?? $this->pengajar_label ?? '-';
    }

    public function getStatusWaktuAttribute(): string
    {
        if (! $this->relationLoaded('kbm') && $this->kbm_id) {
            $this->load('kbm');
        }

        if (! $this->kbm || ! $this->kbm->jam_mulai || ! $this->kbm->jam_selesai) {
            return 'AKAN DATANG';
        }

        $now = now()->format('H:i:s');
        $start = substr($this->kbm->jam_mulai, 0, 8);
        $end = substr($this->kbm->jam_selesai, 0, 8);

        if ($now < $start) {
            return 'AKAN DATANG';
        }

        if ($now >= $start && $now <= $end) {
            return 'SEDANG BERLANGSUNG';
        }

        return 'SELESAI';
    }

    public function scopeHari(Builder $query, ?string $hari): Builder
    {
        return $query->when($hari, fn (Builder $q) => $q->where('hari', $hari));
    }

    public function scopeForTahunAjaran(Builder $query, int|string|null $tahunAjaranId): Builder
    {
        $id = ! empty($tahunAjaranId) ? (int) $tahunAjaranId : null;

        return $query->when($id, fn (Builder $q) => $q->where('tahun_ajaran_id', $id));
    }

    public function scopeForKbm(Builder $query, int|string|null $kbmId): Builder
    {
        $id = ! empty($kbmId) ? (int) $kbmId : null;

        return $query->when($id, fn (Builder $q) => $q->where('kbm_id', $id));
    }

    public function scopeForKelas(Builder $query, int|string|null $kelasId): Builder
    {
        $id = ! empty($kelasId) ? (int) $kelasId : null;

        return $query->when($id, function (Builder $q) use ($id) {
            $q->whereHas('kelases', fn (Builder $sub) => $sub->where('kelas_id', $id));
        });
    }

    public function scopeForGuru(Builder $query, int|string|null $guruId): Builder
    {
        $id = ! empty($guruId) ? (int) $guruId : null;

        return $query->when($id, fn (Builder $q) => $q->where('guru_id', $id));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function (Builder $q, string $search) {
            $q->where(function (Builder $sub) use ($search) {
                $sub->where('mata_pelajaran', 'like', "%{$search}%")
                    ->orWhere('buku', 'like', "%{$search}%")
                    ->orWhere('pengajar_label', 'like', "%{$search}%")
                    ->orWhereHas('kbm', fn (Builder $k) => $k->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('guru', fn (Builder $g) => $g->where('nama', 'like', "%{$search}%"));
            });
        });
    }
}
