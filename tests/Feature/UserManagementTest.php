<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_multiple_accounts_and_toggle_another_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $parent = User::factory()->create(['role' => 'parent', 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee($parent->email);
        $this->get(route('admin.users.create'))->assertOk();
        $this->post(route('admin.users.toggle-status', $parent))->assertRedirect();
        $this->assertFalse($parent->fresh()->is_active);
        $this->post(route('admin.users.toggle-status', $admin))->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_active);
    }
}
