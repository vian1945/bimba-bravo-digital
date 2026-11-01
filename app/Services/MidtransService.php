<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PaymentEvent;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;

    protected string $clientKey;

    protected bool $isProduction;

    protected bool $simulationMode;

    protected string $apiBaseUrl;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key', 'SB-Mid-server-DEMO-BIMBABRAVO');
        $this->clientKey = config('midtrans.client_key', 'SB-Mid-client-DEMO-BIMBABRAVO');
        $this->isProduction = (bool) config('midtrans.is_production', false);
        $this->simulationMode = (bool) config('midtrans.simulation_mode', true);

        $this->apiBaseUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    public function isSimulation(): bool
    {
        // If simulation flag is true or server key is placeholder, use simulation mode
        return $this->simulationMode || str_contains($this->serverKey, 'DEMO') || str_contains($this->serverKey, 'xxxx');
    }

    /**
     * Create Dynamic QRIS transaction
     */
    public function createQrisTransaction(Invoice $invoice): array
    {
        $orderId = $invoice->invoice_number;
        $grossAmount = (int) $invoice->amount;

        // If not in simulation mode, attempt real Midtrans Sandbox/Production API
        if (! $this->isSimulation()) {
            try {
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic '.base64_encode($this->serverKey.':'),
                ])->post("{$this->apiBaseUrl}/charge", [
                    'payment_type' => 'qris',
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => $grossAmount,
                    ],
                    'customer_details' => [
                        'first_name' => $invoice->user->name ?? 'Pelanggan BIMBA',
                        'email' => $invoice->user->email ?? 'pelanggan@bimbabravo.test',
                        'phone' => $invoice->user->phone ?? '081234567890',
                    ],
                    'item_details' => [
                        [
                            'id' => 'ITEM-'.$invoice->id,
                            'price' => $grossAmount,
                            'quantity' => 1,
                            'name' => substr($invoice->title, 0, 50),
                        ],
                    ],
                    'qris' => [
                        'acquirer' => 'gopay',
                    ],
                ]);

                if ($response->successful()) {
                    $body = $response->json();
                    $qrString = $body['qr_string'] ?? null;
                    $qrImageUrl = null;

                    if (! empty($body['actions'])) {
                        foreach ($body['actions'] as $action) {
                            if ($action['name'] === 'generate-qr-code') {
                                $qrImageUrl = $action['url'];
                                break;
                            }
                        }
                    }

                    if (! $qrImageUrl && $qrString) {
                        $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode($qrString);
                    }

                    $invoice->update([
                        'midtrans_transaction_id' => $body['transaction_id'] ?? null,
                        'payment_method' => 'qris_midtrans',
                        'qr_string' => $qrString,
                        'qr_image_url' => $qrImageUrl,
                        'status' => 'pending',
                    ]);

                    return [
                        'success' => true,
                        'is_simulation' => false,
                        'transaction_id' => $body['transaction_id'] ?? null,
                        'order_id' => $orderId,
                        'gross_amount' => $grossAmount,
                        'qr_string' => $qrString,
                        'qr_image_url' => $qrImageUrl,
                        'expire_time' => $body['expiry_time'] ?? Carbon::now()->addMinutes(30)->toDateTimeString(),
                    ];
                }

                Log::warning('Midtrans API charge failed: '.$response->body());
            } catch (\Throwable $e) {
                Log::error('Midtrans Exception: '.$e->getMessage());
            }
        }

        // Clean, structured Sandbox Simulation Mode
        $simulatedTransactionId = 'SIM-TRX-'.strtoupper(bin2hex(random_bytes(6)));
        $simulatedQrString = '00020101021226670016ID.CO.MIDTRANS01189360099990'.$orderId.'51440014ID.LINKAJA.WWW021529360099990520458125303360540'.$grossAmount.'5802ID5911BIMBABRAVO6007JAKARTA6304ABCD';
        $simulatedQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode($simulatedQrString);

        $invoice->update([
            'midtrans_transaction_id' => $simulatedTransactionId,
            'payment_method' => 'qris_midtrans_simulation',
            'qr_string' => $simulatedQrString,
            'qr_image_url' => $simulatedQrUrl,
            'status' => 'pending',
        ]);

        return [
            'success' => true,
            'is_simulation' => true,
            'transaction_id' => $simulatedTransactionId,
            'order_id' => $orderId,
            'gross_amount' => $grossAmount,
            'qr_string' => $simulatedQrString,
            'qr_image_url' => $simulatedQrUrl,
            'expire_time' => Carbon::now()->addMinutes(30)->toDateTimeString(),
        ];
    }

    /**
     * Verify Midtrans Signature Hash
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $receivedSignature): bool
    {
        if ($this->isSimulation()) {
            return true;
        }

        $calculated = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        return hash_equals($calculated, $receivedSignature);
    }

    /**
     * Process Webhook / Notification Callback (Idempotent)
     */
    public function handleNotification(array $payload, ?string $ip = null): array
    {
        $orderId = $payload['order_id'] ?? null;
        $transactionId = $payload['transaction_id'] ?? ('TRX-'.time());
        $statusCode = $payload['status_code'] ?? '200';
        $grossAmount = $payload['gross_amount'] ?? '0';
        $transactionStatus = $payload['transaction_status'] ?? 'pending';
        $paymentType = $payload['payment_type'] ?? 'qris';
        $signatureKey = $payload['signature_key'] ?? '';

        if (! $orderId) {
            return ['status' => 'error', 'message' => 'Order ID is missing'];
        }

        // Log raw payment event for audit trail
        PaymentEvent::create([
            'order_id' => $orderId,
            'event_name' => 'webhook_'.$transactionStatus,
            'payload' => json_encode($payload),
            'ip_address' => $ip,
            'created_at' => Carbon::now(),
        ]);

        $invoice = Invoice::where('invoice_number', $orderId)->first();
        if (! $invoice) {
            return ['status' => 'error', 'message' => 'Invoice not found'];
        }

        // Idempotency check: if invoice is already paid and event is settlement/capture, skip re-processing
        if ($invoice->status === 'paid' && in_array($transactionStatus, ['settlement', 'capture'])) {
            return ['status' => 'success', 'message' => 'Invoice already paid (idempotent skipped)'];
        }

        // Verify signature if not in simulation mode
        if (! $this->isSimulation() && ! empty($signatureKey)) {
            if (! $this->verifySignature($orderId, $statusCode, (string) $grossAmount, $signatureKey)) {
                return ['status' => 'error', 'message' => 'Invalid signature key'];
            }
        }

        // Determine target status
        $isSuccess = in_array($transactionStatus, ['settlement', 'capture']);
        $isExpired = in_array($transactionStatus, ['expire', 'expired']);
        $isFailed = in_array($transactionStatus, ['cancel', 'deny', 'failure']);

        if ($isSuccess) {
            $invoice->update([
                'status' => 'paid',
                'paid_at' => Carbon::now(),
                'midtrans_transaction_id' => $transactionId,
            ]);

            // Record payment entry
            Payment::updateOrCreate(
                ['order_id' => $orderId],
                [
                    'invoice_id' => $invoice->id,
                    'transaction_id' => $transactionId,
                    'gross_amount' => $invoice->amount,
                    'payment_type' => $paymentType,
                    'transaction_status' => 'settlement',
                    'transaction_time' => Carbon::now(),
                    'settlement_time' => Carbon::now(),
                    'raw_response' => json_encode($payload),
                ]
            );

            // If this is a registration invoice and attached to a student, activate student
            if ($invoice->type === 'pendaftaran' && $invoice->student) {
                $invoice->student->update([
                    'status' => 'active',
                    'enrolled_at' => Carbon::now(),
                ]);

                // Create notification for parent
                Notification::create([
                    'user_id' => $invoice->user_id,
                    'title' => 'Pembayaran Pendaftaran Berhasil!',
                    'message' => 'Pembayaran pendaftaran siswa '.$invoice->student->full_name.' telah berhasil diverifikasi. Siswa kini berstatus AKTIF di BIMBA BRAVO.',
                    'link_url' => route('parent.dashboard'),
                    'type' => 'success',
                ]);
            } else {
                // General success notification
                Notification::create([
                    'user_id' => $invoice->user_id,
                    'title' => 'Pembayaran Berhasil Diterima',
                    'message' => 'Tagihan '.$invoice->invoice_number.' ('.$invoice->title.') sebesar Rp '.number_format($invoice->amount, 0, ',', '.').' telah lunas.',
                    'link_url' => route('parent.invoices'),
                    'type' => 'success',
                ]);
            }
        } elseif ($isExpired) {
            $invoice->update(['status' => 'expired']);
        } elseif ($isFailed) {
            $invoice->update(['status' => 'cancelled']);
        }

        return [
            'status' => 'success',
            'message' => 'Notification processed successfully',
            'invoice_status' => $invoice->status,
        ];
    }
}
