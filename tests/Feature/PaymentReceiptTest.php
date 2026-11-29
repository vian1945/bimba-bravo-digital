<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentReceiptTest extends TestCase
{
    use RefreshDatabase;

    private function paidInvoice(): Invoice
    {
        $invoice = Invoice::create([
            'invoice_number' => 'INV-RECEIPT-TEST', 'user_id' => User::factory()->create()->id,
            'type' => 'produk', 'title' => 'Modul Belajar', 'amount' => 10000,
            'due_date' => now()->addDay(), 'status' => 'paid', 'paid_at' => now(), 'gateway_status' => 'settlement',
        ]);
        Payment::create([
            'invoice_id' => $invoice->id, 'transaction_id' => 'sandbox-verified-transaction',
            'order_id' => 'BB-receipt-test', 'gross_amount' => 10000,
            'payment_type' => 'bank_transfer', 'transaction_status' => 'settlement',
            'settlement_time' => now(), 'raw_response' => '{"signature_key":"do-not-print-this"}',
        ]);

        return $invoice;
    }

    public function test_receipt_uses_verified_payment_data_and_supports_offline_sizes(): void
    {
        config(['midtrans.is_production' => false]);
        $invoice = $this->paidInvoice();
        foreach (['58', '80', 'a4'] as $paper) {
            $this->actingAs($invoice->user)->get(route('payment.receipt', ['invoiceNumber' => $invoice->invoice_number, 'paper' => $paper, 'download' => 1]))
                ->assertOk()->assertHeader('Content-Disposition', 'attachment; filename="struk-'.$invoice->id.'-'.$paper.'.html"')
                ->assertSee('UJI SANDBOX')->assertSee('Rp 10.000')->assertSee('LUNAS SIMULASI')
                ->assertSee('sandbox-verified-transaction')->assertDontSee('do-not-print-this');
        }
        $this->get(route('payment.receipt', ['invoiceNumber' => $invoice->invoice_number, 'paper' => 'invalid']))->assertRedirect();
    }

    public function test_receipt_access_is_limited_to_owner_and_admin(): void
    {
        $invoice = $this->paidInvoice();
        $url = route('payment.receipt', $invoice->invoice_number);
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get($url)->assertNotFound();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get($url)->assertOk();
    }

    public function test_unpaid_and_refunded_invoices_cannot_print_a_paid_receipt(): void
    {
        $invoice = $this->paidInvoice();
        $this->actingAs($invoice->user);
        foreach (['unpaid', 'pending', 'cancelled', 'expired'] as $status) {
            $invoice->update(['status' => $status]);
            $this->get(route('payment.receipt', $invoice->invoice_number))->assertStatus(409);
        }
        $invoice->update(['status' => 'paid', 'gateway_status' => 'partial_refund']);
        $this->get(route('payment.receipt', $invoice->invoice_number))->assertStatus(409);
    }
}
