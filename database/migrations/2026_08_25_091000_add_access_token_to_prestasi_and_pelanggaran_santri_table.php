<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('prestasi_santri', function (Blueprint $table) {
            $table->string('access_token', 64)->nullable()->unique()->after('dokumen_file');
        });

        Schema::table('pelanggaran_santri', function (Blueprint $table) {
            $table->string('access_token', 64)->nullable()->unique()->after('dokumen_file');
        });

        // Generate token untuk data existing
        $prestasiList = DB::table('prestasi_santri')->whereNull('access_token')->get();
        foreach ($prestasiList as $p) {
            DB::table('prestasi_santri')->where('id', $p->id)->update([
                'access_token' => Str::random(40),
            ]);
        }

        $pelanggaranList = DB::table('pelanggaran_santri')->whereNull('access_token')->get();
        foreach ($pelanggaranList as $pl) {
            DB::table('pelanggaran_santri')->where('id', $pl->id)->update([
                'access_token' => Str::random(40),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prestasi_santri', function (Blueprint $table) {
            $table->dropColumn('access_token');
        });

        Schema::table('pelanggaran_santri', function (Blueprint $table) {
            $table->dropColumn('access_token');
        });
    }
};
