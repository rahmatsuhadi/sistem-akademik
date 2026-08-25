<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrestasiSantri extends Model
{
    use HasFactory;

    protected $table = 'prestasi_santris';

    protected $fillable = [
        'santri_id',
        'tanggal',
        'prestasi',
        'keterangan',
        'dokumen_file',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }
}
