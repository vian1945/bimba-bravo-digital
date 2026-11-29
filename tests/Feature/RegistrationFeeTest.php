<?php

namespace Tests\Feature;

use App\Models\{Program, Invoice, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationFeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_server_priced_invoice_and_payment_link(): void
    {
        $this->seed();
        $parent = User::factory()->create(['role' => 'parent', 'is_active' => true]);
        $program = Program::where('slug', 'program-sd')->firstOrFail();
        $response = $this->actingAs($parent)->post(route('public.registration.store'), [
            'parent_name' => 'Wali Uji', 'parent_email' => $parent->email, 'parent_phone' => '081234567890',
            'parent_address' => 'Alamat pengujian', 'program_id' => $program->id,
            'full_name' => 'Siswa Demo', 'gender' => 'L', 'birth_date' => '2019-01-01',
            'learning_mode' => 'offline', 'amount' => 1, 'status' => 'paid',
        ]);
        $response->assertSessionHasNoErrors()->assertRedirect();
        $invoice = Invoice::firstOrFail();
        $this->assertEquals(100000, $invoice->amount);
        $this->assertSame('unpaid', $invoice->status);
        $this->get($response->headers->get('Location'))->assertOk()->assertSee(route('payment.show', $invoice->invoice_number), false);
        $program->update(['registration_fee' => 1, 'monthly_fee' => 2]);
        $this->artisan('tarif:sync')->assertExitCode(0);
        $this->assertEquals(100000, $program->fresh()->registration_fee);
        $this->assertEquals(135000, $program->fresh()->monthly_fee);
        $this->assertEquals(100000, $invoice->fresh()->amount);
    }
}
