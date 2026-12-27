<?php

namespace Tests\Feature;

use App\Models\{User, Student, Program};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConvertTutorTest extends TestCase
{
    use RefreshDatabase;

    public function test_conversion_creates_profile_without_duplicate_or_password_change(): void
    {
        $user = User::factory()->create(['role' => 'parent']);
        $password = $user->password;
        $this->artisan('akun:tutor', ['email' => $user->email])->assertExitCode(0);
        $this->artisan('akun:tutor', ['email' => $user->email])->assertExitCode(0);
        $this->assertSame('tutor', $user->fresh()->role);
        $this->assertSame($password, $user->fresh()->password);
        $this->assertDatabaseCount('tutors', 1);
    }

    public function test_conversion_preserves_parent_with_linked_student(): void
    {
        $this->seed();
        $user = User::factory()->create(['role' => 'parent']);
        Student::create(['parent_id' => $user->id, 'program_id' => Program::first()->id, 'registration_number' => 'TUTOR-CONVERSION', 'full_name' => 'Siswa Uji', 'status' => 'pending', 'learning_mode' => 'offline']);
        $this->artisan('akun:tutor', ['email' => $user->email])->assertExitCode(1);
        $this->assertSame('parent', $user->fresh()->role);
        $this->assertDatabaseCount('tutors', 0);
    }
}
