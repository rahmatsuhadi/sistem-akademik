<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerkembanganFisik extends Model
{
    use HasFactory;

    protected $table = 'perkembangan_fisik';

    protected $fillable = [
        'santri_id',
        'bulan',
        'tahun',
        'tinggi_badan',
        'berat_badan',
        'bmi',
        'status_gizi',
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'tinggi_badan' => 'float',
            'berat_badan' => 'float',
            'bmi' => 'float',
        ];
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }
}
