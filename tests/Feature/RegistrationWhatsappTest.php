<?php

namespace Tests\Feature;

use App\Models\{Student, User, Program, Setting};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationWhatsappTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_code_and_whatsapp_link_are_available_only_to_owner(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        Setting::set('institution_whatsapp', '081234567890');
        $owner = User::factory()->create(['role' => 'parent', 'is_active' => true]);
        $other = User::factory()->create(['role' => 'parent', 'is_active' => true]);
        $student = Student::create([
            'parent_id' => $owner->id, 'program_id' => Program::first()->id,
            'registration_number' => 'REG-TEST-OWNER', 'full_name' => 'Anak Uji',
            'status' => 'pending', 'learning_mode' => 'offline',
        ]);
        $url = route('public.registration.success', $student->registration_number);
        $this->get($url)->assertForbidden();
        $this->actingAs($other)->get($url)->assertForbidden();
        $this->actingAs($owner)->get($url)->assertOk()
            ->assertSee('REG-TEST-OWNER')->assertSee('Konfirmasi via WhatsApp')
            ->assertDontSee('BimbaBravo2026!');
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $student->registration_whatsapp_url);
        $this->assertStringContainsString('REG-TEST-OWNER', rawurldecode($student->registration_whatsapp_url));
        $this->actingAs($owner)->get(route('parent.dashboard'))->assertOk()->assertSee('REG-TEST-OWNER');
        $this->actingAs($other)->get(route('parent.dashboard'))->assertOk()->assertDontSee('REG-TEST-OWNER');
        $this->assertSame('pending', $student->fresh()->status);
    }
}
