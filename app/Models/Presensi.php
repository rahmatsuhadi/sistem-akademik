<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Presensi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'presensi';

    protected $fillable = [
        'santri_id',
        'jadwal_id',
        'guru_id',
        'tanggal',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
        'tahun_ajaran_id',
    ];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public const STATUS_HADIR = 'H';

    public const STATUS_ALPA = 'A';

    public const STATUS_SAKIT = 'S';

    public const STATUS_IJIN = 'I';

    public const STATUS_TUGAS = 'T';

    /**
     * Daftar status presensi beserta label (PRD FR-27).
     */
    public static function statusList(): array
    {
        return [
            self::STATUS_HADIR => 'Hadir',
            self::STATUS_ALPA => 'Alpa',
            self::STATUS_SAKIT => 'Sakit',
            self::STATUS_IJIN => 'Ijin',
            self::STATUS_TUGAS => 'Tugas',
        ];
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeTanggal(Builder $query, ?string $tanggal): Builder
    {
        return $query->when($tanggal, fn (Builder $q) => $q->where('tanggal', $tanggal));
    }

    public function scopeBetweenTanggal(Builder $query, ?string $mulai, ?string $selesai): Builder
    {
        if ($mulai && $selesai) {
            return $query->whereBetween('tanggal', [$mulai, $selesai]);
        }

        return $query->when($mulai, fn (Builder $q) => $q->where('tanggal', $mulai));
    }

    public function scopeForKelas(Builder $query, $kelasId): Builder
    {
        return $query->when($kelasId, function (Builder $q, $kId) {
            $q->whereHas('jadwal.kelases', fn (Builder $sub) => $sub->where('kelas_id', $kId));
        });
    }

    public function scopeForJadwal(Builder $query, int $jadwalId): Builder
    {
        return $query->where('jadwal_id', $jadwalId);
    }

    public function scopeForTahunAjaran(Builder $query, int|string|null $tahunAjaranId): Builder
    {
        $id = ! empty($tahunAjaranId) ? (int) $tahunAjaranId : null;

        return $query->when($id, fn (Builder $q) => $q->where('tahun_ajaran_id', $id));
    }

    public function scopeStatusIn(Builder $query, array $statuses): Builder
    {
        return $query->when($statuses, fn (Builder $q) => $q->whereIn('status', $statuses));
    }
}
