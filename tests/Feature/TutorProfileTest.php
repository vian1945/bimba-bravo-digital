<?php

namespace Tests\Feature;

use App\Models\Tutor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_tutor_profile(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $teacher = User::factory()->create(['role' => 'tutor']);
        $tutor = Tutor::create(['user_id' => $teacher->id, 'nip' => 'TEST-001', 'is_active' => true, 'is_published' => true]);
        $this->actingAs($admin)->get(route('admin.tutors.show', $tutor))
            ->assertOk()->assertSee($teacher->name)->assertSee('TEST-001');
    }
}
