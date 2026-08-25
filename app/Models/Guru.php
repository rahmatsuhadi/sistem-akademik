<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'nip',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'foto',
        'kontak',
        'pendidikan',
        'status_kepegawaian',
        'status_pernikahan',
        'bagian',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
