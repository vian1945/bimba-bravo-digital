<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $invoices = Invoice::where('user_id', $user->id)
            ->where(fn ($query) => $query->whereNull('student_id')
                ->orWhereHas('student', fn ($student) => $student->where('parent_id', $user->id)))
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
            ->where(fn ($query) => $query->whereNull('student_id')
                ->orWhereHas('student', fn ($student) => $student->where('parent_id', $user->id)))
            ->with(['student.program', 'product', 'payments'])
            ->firstOrFail();

        return redirect()->route('payment.show', ['invoiceNumber' => $invoice->invoice_number]);
    }
}
