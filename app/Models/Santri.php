<?php

namespace App\Models;

use App\Helpers\DateHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Santri extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'santri';

    protected $fillable = [
        'nis',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nama_orang_tua',
        'nomor_telepon',
        'foto',
        'kelas_id',
        'kelas_umum',
        'satuan_pendidikan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function riwayatKelas(): HasMany
    {
        return $this->hasMany(AnggotaKelas::class, 'santri_id')->orderByDesc('tanggal_mulai');
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when($search, function (Builder $q, string $term) {
            $q->where(function (Builder $sub) use ($term) {
                $sub->where('nama', 'like', "%{$term}%")
                    ->orWhere('nis', 'like', "%{$term}%")
                    ->orWhere('alamat', 'like', "%{$term}%");
            });
        });
    }

    public function scopeFilterKelasKmi(Builder $query, int|string|null $kelasId): Builder
    {
        if (empty($kelasId)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($kelasId) {
            if (is_numeric($kelasId)) {
                $id = (int) $kelasId;
                $q->where('kelas_id', $id)
                    ->orWhereHas('anggotaKelases', fn (Builder $ak) => $ak->where('status', 'aktif')->where('kelas_id', $id));
            } else {
                $q->whereHas('kelas', fn (Builder $kq) => $kq->where('nama', $kelasId))
                    ->orWhereHas('anggotaKelases.kelas', fn (Builder $kq) => $kq->where('nama', $kelasId));
            }
        });
    }

    public function anggotaKelases(): HasMany
    {
        return $this->hasMany(AnggotaKelas::class, 'santri_id');
    }

    public function scopeFilterKelasUmum(Builder $query, ?string $kelasUmum): Builder
    {
        return $query->when($kelasUmum, fn (Builder $q) => $q->where('kelas_umum', $kelasUmum));
    }

    public function scopeFilterSatuanPendidikan(Builder $query, ?string $satuan): Builder
    {
        return $query->when($satuan, fn (Builder $q) => $q->where('satuan_pendidikan', $satuan));
    }

    public function prestasi(): HasMany
    {
        return $this->hasMany(PrestasiSantri::class);
    }

    public function pelanggaran(): HasMany
    {
        return $this->hasMany(PelanggaranSantri::class);
    }

    public function perkembanganFisik(): HasMany
    {
        return $this->hasMany(PerkembanganFisik::class, 'santri_id');
    }

    /**
     * Accessor umur angka .
     * Penggunaan: $santri->umur
     */
    protected function umur(): Attribute
    {
        return Attribute::make(
            get: fn () => DateHelper::calculateAge($this->tanggal_lahir),
        );
    }
}
