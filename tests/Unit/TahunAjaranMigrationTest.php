<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TahunAjaranMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tahun_ajarans_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('tahun_ajarans'));
        $this->assertTrue(Schema::hasColumns('tahun_ajarans', [
            'id', 'tahun', 'semester', 'is_active', 'tanggal_mulai', 'tanggal_selesai', 'created_at', 'updated_at', 'deleted_at'
        ]));
    }
}
