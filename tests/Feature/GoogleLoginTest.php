<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google.client_id' => 'test-client', 'services.google.client_secret' => 'test-secret', 'services.google.redirect' => 'https://example.test/auth/google/callback']);
        Http::preventStrayRequests();
    }

    public function test_invalid_state_is_rejected_without_contacting_google(): void
    {
        $this->get('/auth/google/callback?code=test&state=bad')->assertRedirect(route('login'))->assertSessionHas('error');
        Http::assertNothingSent();
        $this->assertGuest();
    }

    public function test_new_google_identity_creates_parent_and_cannot_replay_callback(): void
    {
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'test-token']),
            'openidconnect.googleapis.com/*' => Http::response(['sub' => 'google-test-1', 'email' => 'parent@gmail.com', 'email_verified' => true, 'name' => 'Test Parent']),
        ]);
        $this->get(route('google.login'))->assertRedirect();
        $state = session('google_login.state');
        $this->get('/auth/google/callback?code=test&state='.$state)->assertRedirect(route('parent.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['google_id' => 'google-test-1', 'role' => 'parent']);
        $this->assertDatabaseCount('parent_profiles', 1);
        $this->assertNull(session('google_login'));
    }

    public function test_admin_email_cannot_be_linked_through_google(): void
    {
        $admin = User::factory()->create(['email' => 'admin@gmail.com', 'role' => 'admin', 'is_active' => true]);
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'test-token']),
            'openidconnect.googleapis.com/*' => Http::response(['sub' => 'google-admin', 'email' => $admin->email, 'email_verified' => true]),
        ]);
        $this->withSession(['google_login' => ['state' => 'expected', 'until' => time() + 600]])
            ->get('/auth/google/callback?code=test&state=expected')->assertRedirect(route('login'))->assertSessionHas('error');
        $this->assertGuest();
        $this->assertNull($admin->fresh()->google_id);
    }
}
