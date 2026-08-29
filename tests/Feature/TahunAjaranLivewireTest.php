<?php

namespace Tests\Feature;

use App\Livewire\TahunAjaran\Index as TahunAjaranIndex;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TahunAjaranLivewireTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_activate_tahun_ajaran(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(TahunAjaranIndex::class)
            ->set('tahun', '2026/2027')
            ->set('semester', 'ganjil')
            ->call('save');

        $this->assertDatabaseHas('tahun_ajarans', [
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
        ]);

        $ta = TahunAjaran::where('tahun', '2026/2027')->first();

        Livewire::actingAs($admin)
            ->test(TahunAjaranIndex::class)
            ->call('activate', $ta->id);

        $this->assertTrue($ta->fresh()->is_active);
    }
}
