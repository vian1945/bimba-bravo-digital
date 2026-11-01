<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\MidtransService;

class InvoiceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $invoices = Invoice::where('user_id', $user->id)
            ->with(['student.program', 'product'])
            ->latest()
            ->paginate(15);

        return view('parent.invoices.index', compact('invoices'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $invoice = Invoice::where('id', $id)
            ->where('user_id', $user->id)
            ->with(['student.program', 'product', 'payments'])
            ->firstOrFail();

        // If unpaid and QRIS not generated, generate now
        if (! $invoice->qr_string && $invoice->status !== 'paid') {
            $midtrans = app(MidtransService::class);
            $midtrans->createQrisTransaction($invoice);
            $invoice->refresh();
        }

        return redirect()->route('payment.show', ['invoiceNumber' => $invoice->invoice_number]);
    }
}
