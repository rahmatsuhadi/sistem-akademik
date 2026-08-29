<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create table `kelas` (Master Kelas KMI)
        if (! Schema::hasTable('kelas')) {
            Schema::create('kelas', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->foreignId('wali_kelas_id')->nullable()->constrained('guru')->nullOnDelete();
                $table->timestamps();
            });

            // Seed default kelas jika kosong
            $defaultKelas = ['1', '2', '3', '4', '5', '6', '1B', '2B', '3E', '4B', '5B', '6B'];
            foreach ($defaultKelas as $k) {
                DB::table('kelas')->insert([
                    'nama' => $k,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 2. Create table `kbm` (Master Slot Waktu KBM)
        if (! Schema::hasTable('kbm')) {
            Schema::create('kbm', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->timestamps();
            });

            // Seed default slot KBM
            $defaultSlots = [
                ['nama' => 'KBM 1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00'],
                ['nama' => 'KBM 2', 'jam_mulai' => '07:40:00', 'jam_selesai' => '08:20:00'],
                ['nama' => 'KBM 3', 'jam_mulai' => '08:50:00', 'jam_selesai' => '09:30:00'],
                ['nama' => 'KBM 4', 'jam_mulai' => '09:30:00', 'jam_selesai' => '10:10:00'],
                ['nama' => 'KBM 5', 'jam_mulai' => '10:30:00', 'jam_selesai' => '11:10:00'],
                ['nama' => 'KBM 6', 'jam_mulai' => '11:10:00', 'jam_selesai' => '11:50:00'],
                ['nama' => 'IDHOFAH 1', 'jam_mulai' => '12:30:00', 'jam_selesai' => '13:00:00'],
                ['nama' => 'KBM 7', 'jam_mulai' => '13:30:00', 'jam_selesai' => '14:10:00'],
                ['nama' => 'KBM 8', 'jam_mulai' => '14:10:00', 'jam_selesai' => '14:50:00'],
                ['nama' => 'IDHOFAH 2', 'jam_mulai' => '15:30:00', 'jam_selesai' => '16:00:00'],
                ['nama' => 'BELAJAR MALAM', 'jam_mulai' => '20:30:00', 'jam_selesai' => '21:30:00'],
            ];
            foreach ($defaultSlots as $slot) {
                DB::table('kbm')->insert(array_merge($slot, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }

        // 3. Alter table `jadwal`
        Schema::table('jadwal', function (Blueprint $table) {
            if (Schema::hasColumn('jadwal', 'kbm_ke')) {
                $table->dropColumn(['kbm_ke', 'jam_mulai', 'jam_selesai']);
            }
            if (! Schema::hasColumn('jadwal', 'kbm_id')) {
                $table->foreignId('kbm_id')->nullable()->after('hari')->constrained('kbm')->nullOnDelete();
            }
        });

        // 4. Alter table `jadwal_kelas`
        if (Schema::hasColumn('jadwal_kelas', 'kelas_kmi')) {
            Schema::table('jadwal_kelas', function (Blueprint $table) {
                $table->index('jadwal_id');
                $table->dropUnique(['jadwal_id', 'kelas_kmi']);
                $table->dropColumn('kelas_kmi');
            });
        }

        if (! Schema::hasColumn('jadwal_kelas', 'kelas_id')) {
            Schema::table('jadwal_kelas', function (Blueprint $table) {
                $table->foreignId('kelas_id')->after('jadwal_id')->constrained('kelas')->cascadeOnDelete();
                $table->unique(['jadwal_id', 'kelas_id']);
            });
        } else {
            // Kolom kelas_id sudah ada tapi belum ada FK / unique
            try {
                Schema::table('jadwal_kelas', function (Blueprint $table) {
                    $table->foreign('kelas_id')->references('id')->on('kelas')->cascadeOnDelete();
                    $table->unique(['jadwal_id', 'kelas_id']);
                });
            } catch (Throwable $e) {
                // Ignore if constraint already added
            }
        }

        // 5. Alter table `santri`
        if (Schema::hasColumn('santri', 'kelas_kmi')) {
            // Migrasi data santri kelas_kmi ke kelas_id
            Schema::table('santri', function (Blueprint $table) {
                $table->foreignId('kelas_id')->nullable()->after('foto')->constrained('kelas')->nullOnDelete();
            });

            $kelasList = DB::table('kelas')->pluck('id', 'nama');
            $santris = DB::table('santri')->select('id', 'kelas_kmi')->get();
            foreach ($santris as $s) {
                if ($s->kelas_kmi && isset($kelasList[$s->kelas_kmi])) {
                    DB::table('santri')->where('id', $s->id)->update(['kelas_id' => $kelasList[$s->kelas_kmi]]);
                }
            }

            Schema::table('santri', function (Blueprint $table) {
                $table->dropColumn('kelas_kmi');
            });
        }
    }

    public function down(): void
    {
        // Revert santri
        if (! Schema::hasColumn('santri', 'kelas_kmi')) {
            Schema::table('santri', function (Blueprint $table) {
                $table->enum('kelas_kmi', ['1', '2', '3', '4', '5', '6'])->nullable()->after('foto');
            });

            $kelasList = DB::table('kelas')->pluck('nama', 'id');
            $santris = DB::table('santri')->select('id', 'kelas_id')->get();
            foreach ($santris as $s) {
                if ($s->kelas_id && isset($kelasList[$s->kelas_id])) {
                    DB::table('santri')->where('id', $s->id)->update(['kelas_kmi' => $kelasList[$s->kelas_id]]);
                }
            }

            Schema::table('santri', function (Blueprint $table) {
                $table->dropForeign(['kelas_id']);
                $table->dropColumn('kelas_id');
            });
        }

        // Revert jadwal_kelas
        if (Schema::hasColumn('jadwal_kelas', 'kelas_id')) {
            Schema::table('jadwal_kelas', function (Blueprint $table) {
                $table->dropUnique(['jadwal_id', 'kelas_id']);
                $table->dropForeign(['kelas_id']);
                $table->dropColumn('kelas_id');
                $table->string('kelas_kmi')->after('jadwal_id');
                $table->unique(['jadwal_id', 'kelas_kmi']);
            });
        }

        // Revert jadwal
        if (Schema::hasColumn('jadwal', 'kbm_id')) {
            Schema::table('jadwal', function (Blueprint $table) {
                $table->dropForeign(['kbm_id']);
                $table->dropColumn('kbm_id');
                $table->enum('kbm_ke', [
                    'KBM 1', 'KBM 2', 'KBM 3', 'KBM 4', 'KBM 5', 'KBM 6',
                    'IDHOFAH 1', 'KBM 7', 'KBM 8', 'IDHOFAH 2', 'BELAJAR MALAM',
                ])->after('hari');
                $table->time('jam_mulai')->nullable()->after('kbm_ke');
                $table->time('jam_selesai')->nullable()->after('jam_mulai');
            });
        }

        // Drop master tables
        Schema::dropIfExists('kbm');
        Schema::dropIfExists('kelas');
    }
};
