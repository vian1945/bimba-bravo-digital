<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivateModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_package_requires_login_and_linked_student(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $program = Program::where('slug', 'calistung')->firstOrFail();
        $material = LearningMaterial::create([
            'program_id' => $program->id, 'title' => 'Modul', 'slug' => 'modul',
            'subject' => 'Calistung', 'category' => 'modul',
            'file_path' => 'modul-01.zip', 'is_published' => true,
        ]);
        $this->get(route('materials.download', $material))->assertRedirect(route('login'));
        $parent = User::factory()->create(['role' => 'parent', 'is_active' => true]);
        $this->actingAs($parent)->get(route('materials.download', $material))->assertForbidden();
    }

    public function test_missing_packages_do_not_create_any_materials(): void
    {
        $this->artisan('modul:import')->assertExitCode(1);
        $this->assertDatabaseCount('learning_materials', 0);
    }
}
