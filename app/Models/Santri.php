<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;

    protected $table = 'santris';

    protected $fillable = [
        'nis',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nama_orang_tua',
        'nomor_telepon',
        'foto',
        'kelas_kmi',
        'kelas_umum',
        'satuan_pendidikan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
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

    public function scopeFilterKelasKmi(Builder $query, ?string $kelasKmi): Builder
    {
        return $query->when($kelasKmi, fn (Builder $q) => $q->where('kelas_kmi', $kelasKmi));
    }

    public function scopeFilterKelasUmum(Builder $query, ?string $kelasUmum): Builder
    {
        return $query->when($kelasUmum, fn (Builder $q) => $q->where('kelas_umum', $kelasUmum));
    }

    public function scopeFilterSatuanPendidikan(Builder $query, ?string $satuan): Builder
    {
        return $query->when($satuan, fn (Builder $q) => $q->where('satuan_pendidikan', $satuan));
    }

    public function prestasi(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PrestasiSantri::class);
    }
}
