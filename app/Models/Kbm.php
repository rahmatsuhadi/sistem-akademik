<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Kbm extends Model
{
    use HasFactory;

    protected $table = 'kbm';

    protected $fillable = [
        'nama',
        'jam_mulai',
        'jam_selesai',
    ];

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'kbm_id');
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when($search, function (Builder $q, string $term) {
            $q->where('nama', 'like', "%{$term}%");
        });
    }

    /**
     * Format rentang waktu KBM (misal: 07:00 - 07:40)
     */
    protected function rentangWaktu(): Attribute
    {
        return Attribute::make(
            get: fn () => substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5),
        );
    }
}
