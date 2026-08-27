<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class AuditLogHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_log_helper_records_activity_with_model(): void
    {
        $user = User::factory()->create();

        auditLog($user, AuditAction::UPDATE, 'Update data user', ['role' => 'admin']);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'event' => 'update',
            'description' => 'Update data user',
        ]);

        $activity = Activity::latest()->first();
        $this->assertEquals(['role' => 'admin'], $activity->properties->toArray());
    }

    public function test_audit_log_helper_records_activity_without_model(): void
    {
        auditLog(null, AuditAction::BULK_CREATE, 'Bulk create data santri');

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => null,
            'subject_id' => null,
            'event' => 'bulk_create',
            'description' => 'Bulk create data santri',
        ]);
    }
}
