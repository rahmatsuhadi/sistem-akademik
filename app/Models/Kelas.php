<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kelas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kelas';

    protected $fillable = [
        'nama',
        'wali_kelas_id',
    ];

    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    public function santris(): HasMany
    {
        return $this->hasMany(Santri::class, 'kelas_id');
    }

    public function anggotaKelases(): HasMany
    {
        return $this->hasMany(AnggotaKelas::class, 'kelas_id');
    }

    public function santriAktif(): HasManyThrough
    {
        return $this->hasManyThrough(
            Santri::class,
            AnggotaKelas::class,
            'kelas_id',
            'id',
            'id',
            'santri_id'
        )->where('anggota_kelases.status', 'aktif');
    }

    public function jadwalKelases(): HasMany
    {
        return $this->hasMany(JadwalKelas::class, 'kelas_id');
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when($search, function (Builder $q, string $term) {
            $q->where('nama', 'like', "%{$term}%")
                ->orWhereHas('waliKelas', fn (Builder $w) => $w->where('nama', 'like', "%{$term}%"));
        });
    }
}
