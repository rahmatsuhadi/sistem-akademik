<?php

namespace App\Models;

use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PelanggaranSantri extends Model
{
    use HasFactory, Blameable;

    protected $table = 'pelanggaran_santri';

    protected $fillable = [
        'santri_id',
        'tanggal',
        'pelanggaran',
        'keterangan',
        'dokumen_file',
        'created_by',
        'updated_by',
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
