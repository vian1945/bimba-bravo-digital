<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Http, Hash, RateLimiter};
use Tests\TestCase;

class WhatsappOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_cannot_bypass_required_otp(): void
    {
        config(['whatsapp.required' => true]);
        $this->get('/register')->assertRedirect(route('whatsapp.verify'));
        $this->post('/register', ['name' => 'Bypass'])->assertRedirect(route('whatsapp.verify'));
        $this->assertDatabaseCount('users', 0);
    }

    public function test_provider_failure_does_not_issue_a_valid_challenge(): void
    {
        config(['whatsapp.token' => 'test-only', 'whatsapp.phone_id' => '123', 'whatsapp.template' => 'otp']);
        RateLimiter::clear('wa-otp:'.hash('sha256', '6281234567890'));
        Http::fake(['*' => Http::response(['error' => 'unavailable'], 500)]);
        $this->post(route('whatsapp.send'), ['phone' => '081234567890', 'consent' => '1'])
            ->assertSessionHas('error')->assertSessionMissing('wa_challenge');
    }

    public function test_successful_delivery_and_verification_bind_account_to_phone_once(): void
    {
        config(['whatsapp.required' => true, 'whatsapp.token' => 'test-only', 'whatsapp.phone_id' => '123', 'whatsapp.template' => 'otp']);
        RateLimiter::clear('wa-otp:'.hash('sha256', '6281234567891'));
        $sentCode = null;
        Http::fake(function ($request) use (&$sentCode) {
            $sentCode = $request['template']['components'][0]['parameters'][0]['text'];
            return Http::response(['messages' => [['id' => 'test-message']]], 200);
        });
        $this->post(route('whatsapp.send'), ['phone' => '081234567891', 'consent' => '1'])
            ->assertRedirect(route('whatsapp.verify'))->assertSessionHas('wa_challenge');
        $this->assertNotSame($sentCode, session('wa_challenge.hash'));
        $this->post(route('whatsapp.check'), ['code' => $sentCode])->assertRedirect(route('register'));
        $this->get('/register')->assertOk();
        $this->post('/register', [
            'name' => 'Parent OTP', 'email' => 'otp@example.test', 'phone' => '081111111111',
            'password' => 'secure-password-123', 'password_confirmation' => 'secure-password-123',
        ])->assertRedirect(route('parent.dashboard'))->assertSessionMissing('wa_verified');
        $this->assertDatabaseHas('users', ['email' => 'otp@example.test', 'phone' => '6281234567891', 'role' => 'parent']);
    }

    public function test_expired_or_exhausted_code_cannot_be_used(): void
    {
        foreach ([['until' => time() - 1, 'attempts' => 0], ['until' => time() + 300, 'attempts' => 5]] as $state) {
            $this->withSession(['wa_challenge' => $state + ['phone' => '6281234567892', 'hash' => Hash::make('123456')]])
                ->post(route('whatsapp.check'), ['code' => '123456'])->assertSessionHasErrors('code')->assertSessionMissing('wa_verified');
        }
    }
}
