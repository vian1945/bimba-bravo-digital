<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\PaymentAttempt;
use App\Models\Program;
use App\Models\Student;
use App\Models\User;
use App\Services\MidtransGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    private function invoice(): Invoice
    {
        return Invoice::create([
            'invoice_number' => 'INV-TEST-'.fake()->uuid(), 'user_id' => User::factory()->create()->id,
            'type' => 'produk', 'title' => 'Tagihan pengujian', 'amount' => 150000,
            'due_date' => now()->addDays(2), 'status' => 'unpaid',
        ]);
    }

    private function attempt(Invoice $invoice): PaymentAttempt
    {
        return PaymentAttempt::create(['invoice_id' => $invoice->id, 'order_id' => 'BB-'.fake()->uuid(), 'amount' => $invoice->amount, 'status' => 'pending', 'snap_token' => 'unit-test-token']);
    }

    private function notification(PaymentAttempt $attempt): array
    {
        config(['midtrans.server_key' => 'different-api-key', 'midtrans.signature_key' => 'unit-test-secret']);
        $body = ['order_id' => $attempt->order_id, 'status_code' => '200', 'gross_amount' => '150000.00'];
        $body['signature_key'] = hash('sha512', $body['order_id'].'200150000.00unit-test-secret');

        return $body;
    }

    private function gateway(): MockInterface
    {
        $gateway = Mockery::mock(MidtransGateway::class);
        $gateway->shouldReceive('ready')->andReturnTrue();
        $this->app->instance(MidtransGateway::class, $gateway);

        return $gateway;
    }

    public function test_guest_and_other_parent_cannot_read_or_pay_invoice(): void
    {
        $invoice = $this->invoice();
        $this->get(route('payment.show', $invoice->invoice_number))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->get(route('payment.show', $invoice->invoice_number))->assertNotFound();
        $this->getJson(route('payment.status', $invoice->invoice_number))->assertNotFound();
        $this->postJson(route('payment.token', $invoice->invoice_number))->assertNotFound();
    }

    public function test_owner_sees_payment_page_without_keys_and_no_simulator(): void
    {
        config(['midtrans.server_key' => '', 'midtrans.client_key' => '']);
        $invoice = $this->invoice();
        $this->actingAs($invoice->user)->get(route('payment.show', $invoice->invoice_number))->assertOk()->assertSee('belum tersedia')->assertDontSee('Simulasi Bayar');
        $this->postJson(route('payment.token', $invoice->invoice_number))->assertStatus(503);
        $this->postJson('/pembayaran/'.$invoice->invoice_number.'/simulasi')->assertNotFound();
        $this->assertDatabaseCount('payment_attempts', 0);
    }

    public function test_token_uses_database_amount_and_reuses_existing_order(): void
    {
        $invoice = $this->invoice();
        $this->gateway()->shouldReceive('token')->once()->withArgs(fn ($p) => $p['transaction_details']['gross_amount'] === 150000 && str_starts_with($p['transaction_details']['order_id'], 'BB-'))->andReturn('unit-test-token');
        $this->actingAs($invoice->user)->postJson(route('payment.token', $invoice->invoice_number), ['amount' => 1, 'status' => 'paid'])->assertOk()->assertJsonPath('token', 'unit-test-token');
        $this->postJson(route('payment.token', $invoice->invoice_number))->assertOk()->assertJsonPath('token', 'unit-test-token');
        $this->assertDatabaseCount('payment_attempts', 1);
        $this->assertSame('pending', $invoice->fresh()->status);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_missing_and_invalid_signatures_cannot_mutate_data(): void
    {
        $invoice = $this->invoice();
        $attempt = $this->attempt($invoice);
        $body = $this->notification($attempt);
        $this->gateway()->shouldNotReceive('status');
        $this->postJson(route('midtrans.webhook'), [])->assertUnprocessable();
        $body['signature_key'] = str_repeat('0', 128);
        $this->postJson(route('midtrans.webhook'), $body)->assertForbidden();
        $this->assertDatabaseCount('payment_events', 0);
        $this->assertSame('unpaid', $invoice->fresh()->status);
    }

    public static function statuses(): array
    {
        return [
            ['pending', 'pending'], ['settlement', 'paid'], ['capture', 'paid'],
            ['deny', 'cancelled'], ['cancel', 'cancelled'], ['expire', 'expired'],
            ['failure', 'cancelled'], ['refund', 'cancelled'], ['partial_refund', 'paid'],
        ];
    }

    #[DataProvider('statuses')]
    public function test_verified_status_and_duplicate_callbacks(string $status, string $invoiceStatus): void
    {
        $invoice = $this->invoice();
        $attempt = $this->attempt($invoice);
        $body = $this->notification($attempt);
        $verified = $body + ['transaction_id' => 'verified-transaction', 'transaction_status' => $status, 'fraud_status' => 'accept', 'payment_type' => 'bank_transfer'];
        $this->gateway()->shouldReceive('status')->twice()->with($attempt->order_id)->andReturn($verified);
        $this->postJson(route('midtrans.webhook'), $body)->assertOk();
        $paidAt = $invoice->fresh()->paid_at;
        $this->postJson(route('midtrans.webhook'), $body)->assertOk();
        $this->assertSame($invoiceStatus, $invoice->fresh()->status);
        $this->assertEquals($paidAt, $invoice->fresh()->paid_at);
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseCount('payment_events', 1);
        $this->assertDatabaseCount('notifications', in_array($status, ['capture', 'settlement']) ? 1 : 0);
        $this->actingAs($invoice->user)->getJson(route('payment.status', $invoice->invoice_number))->assertOk()->assertJsonPath('status', $invoiceStatus);
        $this->get(route('payment.show', $invoice->invoice_number))->assertOk()->assertSee($status);
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get(route('admin.invoices.show', $invoice->id))->assertOk()->assertSee($status);
    }

    public function test_signed_payload_cannot_forge_success_without_gateway_confirmation(): void
    {
        $invoice = $this->invoice();
        $attempt = $this->attempt($invoice);
        $body = $this->notification($attempt) + ['transaction_status' => 'settlement'];
        // Replace a forged settlement with the server's actual pending status.
        $gateway = $this->gateway();
        $gateway->shouldReceive('status')->andReturn(array_replace($body, ['transaction_id' => 'verified', 'transaction_status' => 'pending']));
        $this->postJson(route('midtrans.webhook'), $body)->assertOk();
        $this->assertSame('pending', $invoice->fresh()->status);
    }

    public function test_amount_mismatch_and_fraud_challenge_are_rejected(): void
    {
        $invoice = $this->invoice();
        $attempt = $this->attempt($invoice);
        $body = $this->notification($attempt);
        $gateway = $this->gateway();
        $gateway->shouldReceive('status')->andReturn(
            array_replace($body, ['gross_amount' => '1.00', 'transaction_id' => 'tx', 'transaction_status' => 'settlement']),
            $body + ['transaction_id' => 'tx', 'transaction_status' => 'capture', 'fraud_status' => 'challenge'],
        );
        $this->postJson(route('midtrans.webhook'), $body)->assertUnprocessable();
        $this->postJson(route('midtrans.webhook'), $body)->assertUnprocessable();
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame('unpaid', $invoice->fresh()->status);
    }

    public function test_timeout_reserves_order_and_prevents_double_checkout(): void
    {
        $invoice = $this->invoice();
        $this->gateway()->shouldReceive('token')->once()->andThrow(new \RuntimeException('Timeout'));
        $this->actingAs($invoice->user)->postJson(route('payment.token', $invoice->invoice_number))->assertStatus(502);
        $this->postJson(route('payment.token', $invoice->invoice_number))->assertStatus(409);
        $this->assertDatabaseCount('payment_attempts', 1);
        $this->assertSame('unpaid', $invoice->fresh()->status);
    }

    public function test_login_for_admin_and_parent(): void
    {
        foreach (['admin', 'parent'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route($role.'.dashboard'));
            $this->get(route($role.'.dashboard'))->assertOk();
            $this->post(route('logout'));
        }
    }

    public function test_gateway_outage_keeps_invoice_unpaid_and_can_be_retried(): void
    {
        $invoice = $this->invoice();
        $attempt = $this->attempt($invoice);
        $body = $this->notification($attempt);
        $this->gateway()->shouldReceive('status')->once()->andThrow(new \RuntimeException('Network failure'));
        $this->postJson(route('midtrans.webhook'), $body)->assertStatus(503);
        $this->assertDatabaseCount('payment_events', 0);
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame('unpaid', $invoice->fresh()->status);
    }

    public function test_delayed_pending_does_not_regress_settlement_or_refund(): void
    {
        $invoice = $this->invoice();
        $attempt = $this->attempt($invoice);
        $body = $this->notification($attempt);
        $base = $body + ['transaction_id' => 'verified', 'fraud_status' => 'accept'];
        $this->gateway()->shouldReceive('status')->andReturn(
            $base + ['transaction_status' => 'settlement'],
            $base + ['transaction_status' => 'pending'],
            $base + ['transaction_status' => 'refund'],
            $base + ['transaction_status' => 'settlement'],
        );
        $this->postJson(route('midtrans.webhook'), $body)->assertOk();
        $this->postJson(route('midtrans.webhook'), $body)->assertOk();
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->postJson(route('midtrans.webhook'), $body)->assertOk();
        $this->postJson(route('midtrans.webhook'), $body)->assertOk();
        $this->assertSame('cancelled', $invoice->fresh()->status);
        $this->assertSame('refund', $invoice->fresh()->gateway_status);
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseCount('notifications', 1);
    }

    public function test_invoice_creation_does_not_require_midtrans_connection(): void
    {
        $this->seed();
        $parent = User::factory()->create();
        $student = Student::create([
            'parent_id' => $parent->id, 'program_id' => Program::first()->id,
            'registration_number' => 'REG-TEST', 'full_name' => 'Siswa Pengujian', 'gender' => 'L', 'status' => 'active', 'birth_date' => '2018-01-01',
        ]);
        $this->actingAs(User::factory()->create(['role' => 'admin']))->post(route('admin.invoices.store'), [
            'student_id' => $student->id, 'type' => 'spp_bulanan', 'title' => 'SPP pengujian',
            'amount' => 150000, 'due_date' => now()->addDays(2)->toDateString(),
        ])->assertRedirect();
        $this->assertDatabaseHas('invoices', ['user_id' => $parent->id, 'amount' => 150000, 'status' => 'unpaid']);
        $this->assertDatabaseCount('payment_attempts', 0);
    }

    public function test_paid_expired_and_inactive_accounts_cannot_checkout(): void
    {
        $invoice = $this->invoice();
        $this->gateway()->shouldNotReceive('token');
        $this->actingAs($invoice->user);
        $invoice->update(['status' => 'paid']);
        $this->postJson(route('payment.token', $invoice->invoice_number))->assertStatus(409);
        $invoice->update(['status' => 'unpaid', 'due_date' => now()->subDay()]);
        $this->postJson(route('payment.token', $invoice->invoice_number))->assertStatus(409);
        $invoice->user->update(['is_active' => false]);
        $this->postJson(route('payment.token', $invoice->invoice_number))->assertRedirect();
    }

    public function test_manual_confirmation_and_deletion_cannot_override_gateway_order(): void
    {
        $invoice = $this->invoice();
        $this->attempt($invoice);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->postJson(route('admin.invoices.mark-paid', $invoice->id), ['payment_method' => 'cash'])->assertStatus(409);
        $this->deleteJson(route('admin.invoices.destroy', $invoice->id))->assertStatus(409);
        $this->assertSame('unpaid', $invoice->fresh()->status);
    }

    public function test_parent_cannot_pay_invoice_linked_to_another_parents_student(): void
    {
        $this->seed();
        $invoice = $this->invoice();
        $student = Student::create([
            'parent_id' => User::factory()->create()->id, 'program_id' => Program::first()->id,
            'registration_number' => 'REG-OTHER', 'full_name' => 'Siswa lain', 'gender' => 'P', 'birth_date' => '2018-01-01',
        ]);
        $invoice->update(['student_id' => $student->id]);
        $this->actingAs($invoice->user)->postJson(route('payment.token', $invoice->invoice_number))->assertNotFound();
        $this->get(route('parent.invoices'))->assertOk()->assertDontSee($invoice->invoice_number);
        $this->get(route('parent.invoices.show', $invoice->id))->assertNotFound();
    }
}
