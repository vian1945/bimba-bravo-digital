<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Tampilkan Halaman Pembayaran QRIS Dinamis
     */
    public function show($invoiceNumber)
    {
        $invoice = Invoice::where('invoice_number', $invoiceNumber)
            ->with(['user', 'student', 'program', 'product'])
            ->firstOrFail();

        // If not yet generated QRIS, generate it now
        if (! $invoice->qr_string && $invoice->status !== 'paid') {
            $this->midtransService->createQrisTransaction($invoice);
            $invoice->refresh();
        }

        $isSimulation = $this->midtransService->isSimulation();

        return view('payment.qris', compact('invoice', 'isSimulation'));
    }

    /**
     * Cek Status Transaksi secara Realtime
     */
    public function checkStatus($invoiceNumber)
    {
        $invoice = Invoice::where('invoice_number', $invoiceNumber)->firstOrFail();

        return response()->json([
            'status' => $invoice->status,
            'is_paid' => $invoice->status === 'paid',
            'paid_at' => $invoice->paid_at ? $invoice->paid_at->format('d M Y H:i') : null,
            'invoice_number' => $invoice->invoice_number,
        ]);
    }

    /**
     * Webhook Notifikasi Resmi dari Midtrans
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();
        $ip = $request->ip();

        $result = $this->midtransService->handleNotification($payload, $ip);

        return response()->json($result, $result['status'] === 'success' ? 200 : 400);
    }

    /**
     * Simulator Pembayaran QRIS Sandbox (Khusus Pengujian)
     */
    public function simulatePayment(Request $request, $invoiceNumber)
    {
        $invoice = Invoice::where('invoice_number', $invoiceNumber)->firstOrFail();

        if ($invoice->status === 'paid') {
            return back()->with('info', 'Tagihan ini sudah berstatus lunas sebelumnya.');
        }

        // Create simulated Midtrans settlement payload
        $simulatedPayload = [
            'order_id' => $invoice->invoice_number,
            'transaction_id' => $invoice->midtrans_transaction_id ?? ('SIM-TRX-'.strtoupper(bin2hex(random_bytes(6)))),
            'status_code' => '200',
            'gross_amount' => (string) (int) $invoice->amount,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => 'simulated_signature_sandbox',
        ];

        $this->midtransService->handleNotification($simulatedPayload, $request->ip());

        return redirect()->route('payment.show', ['invoiceNumber' => $invoice->invoice_number])
            ->with('success', 'Simulasi Pembayaran QRIS Berhasil! Status tagihan kini LUNAS dan data akademik telah diperbarui.');
    }
}
