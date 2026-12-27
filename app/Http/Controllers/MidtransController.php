<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\User;
use App\Services\MidtransGateway;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    private function authorizedInvoice(string $number): Invoice
    {
        $invoice = Invoice::with(['student', 'user', 'payments'])->where('invoice_number', $number)->firstOrFail();
        $user = request()->user();
        abort_unless($user instanceof User, 401);
        abort_unless($user && ($user->isAdmin() || ($user->isParent()
            && $invoice->user_id === $user->id
            && (! $invoice->student_id || $invoice->student?->parent_id === $user->id))), 404);

        return $invoice;
    }

    public function show(string $invoiceNumber, MidtransGateway $gateway)
    {
        return view('payment.snap', [
            'invoice' => $this->authorizedInvoice($invoiceNumber), 'midtransReady' => $gateway->ready(),
        ]);
    }

    public function token(Request $request, string $invoiceNumber, MidtransService $service)
    {
        $invoice = $this->authorizedInvoice($invoiceNumber);
        $user = $request->user();
        abort_unless($user instanceof User && $user->isParent(), 403);

        return response()->json(['token' => $service->createSnapToken($invoice)])->header('Cache-Control', 'no-store');
    }

    public function checkStatus(string $invoiceNumber)
    {
        $invoice = $this->authorizedInvoice($invoiceNumber);

        return response()->json(['status' => $invoice->status, 'gateway_status' => $invoice->gateway_status, 'is_paid' => $invoice->status === 'paid'])->header('Cache-Control', 'no-store');
    }

    public function receipt(Request $request, string $invoiceNumber)
    {
        $invoice = $this->authorizedInvoice($invoiceNumber);
        abort_unless($invoice->status === 'paid' && ! in_array($invoice->gateway_status, ['refund', 'partial_refund']), 409, 'Struk lunas hanya tersedia untuk tagihan yang sudah dibayar dan belum direfund.');
        $payment = $invoice->payments->whereIn('transaction_status', ['settlement', 'capture'])->sortByDesc('id')->first();
        abort_unless($payment && $invoice->paid_at, 409, 'Catatan pembayaran terverifikasi belum tersedia. Hubungi admin.');
        $validated = $request->validate(['paper' => 'nullable|in:58,80,a4', 'download' => 'nullable|boolean']);
        $paper = $validated['paper'] ?? '80';
        $isSandbox = ! str_starts_with($payment->transaction_id, 'MANUAL-') && ! config('midtrans.is_production');

        $response = response()->view('payment.receipt', compact('invoice', 'payment', 'paper', 'isSandbox'))
            ->header('Cache-Control', 'private, no-store');
        if ($request->boolean('download')) {
            $response->header('Content-Disposition', 'attachment; filename="struk-'.$invoice->id.'-'.$paper.'.html"');
        }

        return $response;
    }

    public function webhook(Request $request, MidtransService $service)
    {
        $payload = $request->validate([
            'order_id' => 'required|string|max:100',
            'status_code' => 'required|string|max:3',
            'gross_amount' => ['required', 'string', 'max:20', 'regex:/^\d+(\.\d{1,2})?$/'],
            'signature_key' => 'required|string|size:128',
        ]);

        return response()->json($service->handleNotification($payload, $request->ip()));
    }
}
