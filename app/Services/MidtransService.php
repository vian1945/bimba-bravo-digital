<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use App\Models\PaymentEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MidtransService
{
    public function __construct(private MidtransGateway $gateway) {}

    public function createSnapToken(Invoice $invoice): string
    {
        abort_unless($this->gateway->ready(), 503, 'Key Midtrans Sandbox belum dikonfigurasi.');
        [$attempt, $created] = DB::transaction(function () use ($invoice) {
            $invoice = Invoice::lockForUpdate()->findOrFail($invoice->id);
            abort_if($invoice->status === 'paid' || in_array($invoice->gateway_status, ['refund', 'partial_refund']), 409, 'Tagihan sudah dibayar atau dikembalikan.');
            abort_if($invoice->due_date->endOfDay()->isPast(), 409, 'Tagihan melewati jatuh tempo. Hubungi admin.');
            abort_if((float) $invoice->amount < 1 || floor((float) $invoice->amount) !== (float) $invoice->amount, 422, 'Nominal harus berupa Rupiah bulat dan positif.');
            $attempt = PaymentAttempt::where('invoice_id', $invoice->id)->latest('id')->first();
            if ($attempt && ! in_array($attempt->status, ['deny', 'cancel', 'expire', 'failure'])) {
                abort_unless($attempt->snap_token, 409, 'Order sebelumnya masih diproses atau perlu rekonsiliasi admin. Jangan membayar ulang.');

                return [$attempt, false];
            }

            return [PaymentAttempt::create([
                'invoice_id' => $invoice->id,
                'order_id' => 'BB-'.$invoice->id.'-'.Str::uuid(),
                'amount' => $invoice->amount,
            ]), true];
        }, 3);

        if (! $created) {
            return $attempt->snap_token;
        }
        // Commit the reservation before the API call; an ambiguous timeout must not create another order.
        try {
            $token = $this->gateway->token([
                'transaction_details' => ['order_id' => $attempt->order_id, 'gross_amount' => (int) $attempt->amount],
                'customer_details' => array_filter([
                    'first_name' => $invoice->user->name,
                    'email' => $invoice->user->email,
                    'phone' => $invoice->user->phone,
                ]),
                'item_details' => [[
                    'id' => (string) $invoice->id, 'price' => (int) $attempt->amount,
                    'quantity' => 1, 'name' => Str::limit($invoice->title, 47, ''),
                ]],
            ]);
        } catch (\Throwable $e) {
            abort(502, 'Midtrans belum dapat membuat token. Order disimpan untuk rekonsiliasi admin; jangan membayar ulang.');
        }
        DB::transaction(function () use ($attempt, $token) {
            $invoice = Invoice::lockForUpdate()->findOrFail($attempt->invoice_id);
            $locked = PaymentAttempt::lockForUpdate()->findOrFail($attempt->id);
            $locked->snap_token = $token;
            if ($locked->status === 'creating') {
                $locked->status = 'pending';
                if ($invoice->status !== 'paid') {
                    $invoice->update(['status' => 'pending', 'payment_method' => 'midtrans_snap']);
                }
            }
            $locked->save();
        }, 3);

        return $token;
    }

    public function handleNotification(array $payload, ?string $ip = null): array
    {
        abort_unless($this->gateway->ready(), 503, 'Midtrans Sandbox belum dikonfigurasi.');
        $expected = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].config('midtrans.signature_key'));
        abort_unless(hash_equals($expected, $payload['signature_key']), 403, 'Signature tidak valid.');
        $attempt = PaymentAttempt::where('order_id', $payload['order_id'])->firstOrFail();
        // The signature does not sign transaction_status. Verify it server-to-server.
        try {
            $verified = $this->gateway->status($attempt->order_id);
        } catch (\Throwable $e) {
            abort(503, 'Status Midtrans belum dapat diverifikasi. Kirim ulang notifikasi.');
        }

        return $this->applyVerifiedStatus($attempt, $verified, $ip);
    }

    public function syncOrder(string $orderId): array
    {
        $attempt = PaymentAttempt::where('order_id', $orderId)->firstOrFail();

        return $this->applyVerifiedStatus($attempt, $this->gateway->status($orderId), null);
    }

    private function applyVerifiedStatus(PaymentAttempt $attempt, array $data, ?string $ip): array
    {
        abort_unless(($data['order_id'] ?? null) === $attempt->order_id
            && isset($data['gross_amount'], $data['transaction_id'])
            && is_numeric($data['gross_amount'])
            && number_format((float) $data['gross_amount'], 2, '.', '') === $attempt->amount, 422, 'Order atau nominal tidak cocok.');
        $status = $data['transaction_status'] ?? '';
        abort_unless(in_array($status, ['pending', 'settlement', 'capture', 'deny', 'cancel', 'expire', 'failure', 'refund', 'partial_refund']), 422, 'Status tidak dikenali.');
        if (in_array($status, ['settlement', 'capture'])) {
            abort_unless((string) ($data['status_code'] ?? '') === '200'
                && ($data['fraud_status'] ?? 'accept') === 'accept', 422, 'Transaksi belum lolos pemeriksaan fraud.');
        }

        return DB::transaction(function () use ($attempt, $data, $status, $ip) {
            $invoice = Invoice::lockForUpdate()->findOrFail($attempt->invoice_id);
            $attempt = PaymentAttempt::lockForUpdate()->findOrFail($attempt->id);
            abort_unless($invoice->amount === $attempt->amount, 422, 'Nominal tagihan berubah; perlu rekonsiliasi admin.');
            abort_if($attempt->transaction_id && $attempt->transaction_id !== $data['transaction_id'], 422, 'ID transaksi tidak cocok.');
            $eventKey = hash('sha256', $attempt->order_id.'|'.$status.'|'.($data['refund_amount'] ?? '').'|'.($data['fraud_status'] ?? ''));
            if (PaymentEvent::where('event_key', $eventKey)->exists()) {
                return ['status' => 'success', 'message' => 'Notifikasi sudah diproses.'];
            }
            $previous = $attempt->status;
            if ((in_array($previous, ['refund', 'partial_refund']) && ! in_array($status, ['refund', 'partial_refund']))
                || ($previous === 'refund' && $status === 'partial_refund')
                || (in_array($previous, ['settlement', 'capture']) && ! in_array($status, ['settlement', 'refund', 'partial_refund']))
                || (in_array($previous, ['deny', 'cancel', 'expire', 'failure']) && $status === 'pending')) {
                return ['status' => 'success', 'message' => 'Notifikasi lama diabaikan.'];
            }
            $attempt->update(['status' => $status, 'transaction_id' => $data['transaction_id']]);
            $safeData = array_intersect_key($data, array_flip(['order_id', 'transaction_id', 'transaction_status', 'gross_amount', 'status_code', 'fraud_status', 'payment_type', 'transaction_time', 'settlement_time', 'refund_amount']));
            PaymentEvent::create([
                'order_id' => $attempt->order_id, 'event_key' => $eventKey,
                'event_name' => 'verified_'.$status, 'payload' => json_encode($safeData),
                'ip_address' => $ip, 'created_at' => now(),
            ]);
            Payment::updateOrCreate(['transaction_id' => $data['transaction_id']], [
                'invoice_id' => $invoice->id, 'order_id' => $attempt->order_id,
                'gross_amount' => $attempt->amount, 'payment_type' => $data['payment_type'] ?? 'midtrans_snap',
                'transaction_status' => $status, 'transaction_time' => $data['transaction_time'] ?? now(),
                'settlement_time' => $data['settlement_time'] ?? null, 'raw_response' => json_encode($safeData),
            ]);
            if (in_array($status, ['settlement', 'capture']) && $invoice->status !== 'paid' && ! in_array($invoice->gateway_status, ['refund', 'partial_refund'])) {
                $invoice->update(['status' => 'paid', 'gateway_status' => $status, 'paid_at' => now(), 'midtrans_transaction_id' => $data['transaction_id']]);
                // Admission remains subject to admin approval, independently of payment.
                Notification::create([
                    'user_id' => $invoice->user_id, 'title' => 'Pembayaran berhasil diterima',
                    'message' => 'Tagihan '.$invoice->invoice_number.' telah diverifikasi Midtrans Sandbox.',
                    'link_url' => route('parent.invoices'), 'type' => 'success',
                ]);
            } elseif (in_array($status, ['refund', 'partial_refund'])) {
                $invoice->update(['gateway_status' => $status, 'status' => $status === 'refund' ? 'cancelled' : 'paid']);
            } elseif ($invoice->status !== 'paid' && (int) PaymentAttempt::where('invoice_id', $invoice->id)->max('id') === $attempt->id) {
                $invoice->update(['gateway_status' => $status, 'status' => match ($status) {
                    'expire' => 'expired', 'deny', 'cancel', 'failure' => 'cancelled', default => 'pending',
                }]);
            }

            return ['status' => 'success', 'invoice_status' => $invoice->status];
        }, 3);
    }
}
