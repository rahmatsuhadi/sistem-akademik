<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TahunAjaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tahun',
        'semester',
        'is_active',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function anggotaKelases(): HasMany
    {
        return $this->hasMany(AnggotaKelas::class, 'tahun_ajaran_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeByTahun(Builder $query, string $tahun): Builder
    {
        return $query->where('tahun', $tahun);
    }

    public function activate(): bool
    {
        static::where('id', '!=', $this->id)->update(['is_active' => false]);
        return $this->update(['is_active' => true]);
    }
}
