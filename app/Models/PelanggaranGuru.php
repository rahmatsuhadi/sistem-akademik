<?php

namespace App\Models;

use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PelanggaranGuru extends Model
{
    use HasFactory, SoftDeletes, Blameable;

    protected $table = 'pelanggaran_guru';

    protected $fillable = [
        'guru_id',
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

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }
}
