<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['user', 'student.program', 'product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $invoices = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total_paid' => Invoice::where('status', 'paid')->sum('amount'),
            'total_pending' => Invoice::whereIn('status', ['unpaid', 'pending'])->sum('amount'),
            'count_paid' => Invoice::where('status', 'paid')->count(),
            'count_pending' => Invoice::whereIn('status', ['unpaid', 'pending'])->count(),
        ];

        return view('admin.invoices.index', compact('invoices', 'stats'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->with(['parent', 'program'])->get();

        return view('admin.invoices.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:spp_bulanan,pendaftaran,produk',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1000',
            'period_month' => 'nullable|string|max:50',
            'due_date' => 'required|date',
        ]);

        $student = Student::findOrFail($validated['student_id']);

        $invNumber = 'INV-'.strtoupper(substr($validated['type'], 0, 3)).'-'.Str::uuid();

        $invoice = Invoice::create([
            'invoice_number' => $invNumber,
            'user_id' => $student->parent_id,
            'student_id' => $student->id,
            'program_id' => $student->program_id,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'period_month' => $validated['period_month'] ?? null,
            'due_date' => $validated['due_date'],
            'status' => 'unpaid',
        ]);

        // Notify parent
        Notification::create([
            'user_id' => $student->parent_id,
            'title' => 'Tagihan Baru Diterbitkan',
            'message' => "Tagihan {$invoice->title} sebesar Rp ".number_format($invoice->amount, 0, ',', '.').' telah diterbitkan. Silakan lakukan pembayaran.',
            'link_url' => route('parent.invoices'),
            'type' => 'warning',
        ]);

        return redirect()->route('admin.invoices.show', $invoice->id)->with('success', 'Tagihan berhasil dibuat dan siap dibayar.');
    }

    public function show($id)
    {
        $invoice = Invoice::with(['user', 'student.program', 'product', 'payments'])->findOrFail($id);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function markAsPaid(Request $request, $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $invoice = Invoice::lockForUpdate()->findOrFail($id);
            abort_if($invoice->status === 'paid' || $invoice->gateway_status === 'refund'
                || PaymentAttempt::where('invoice_id', $id)->exists(), 409, 'Tagihan sudah dibayar atau memiliki order Midtrans. Rekonsiliasi status gateway terlebih dahulu.');

            $validated = $request->validate([
                'payment_method' => 'required|string|max:100',
                'admin_notes' => 'nullable|string|max:255',
            ]);

            $invoice->update([
                'status' => 'paid',
                'paid_at' => Carbon::now(),
                'payment_method' => $validated['payment_method'],
            ]);

            Payment::create([
                'invoice_id' => $invoice->id,
                'transaction_id' => 'MANUAL-'.Str::uuid(),
                'order_id' => $invoice->invoice_number,
                'gross_amount' => $invoice->amount,
                'payment_type' => $validated['payment_method'],
                'transaction_status' => 'settlement',
                'transaction_time' => Carbon::now(),
                'settlement_time' => Carbon::now(),
                'raw_response' => json_encode(['manual_confirmation_by' => auth()->user()->name, 'notes' => $validated['admin_notes'] ?? null]),
            ]);

            // If registration invoice, activate student
            if ($invoice->type === 'pendaftaran' && $invoice->student) {
                $invoice->student->update(['status' => 'active', 'enrolled_at' => Carbon::now()]);
            }

            return back()->with('success', 'Tagihan berhasil ditandai sebagai LUNAS.');
        }, 3);
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        abort_if($invoice->payments()->exists() || PaymentAttempt::where('invoice_id', $id)->exists(), 409, 'Riwayat transaksi pembayaran harus dipertahankan.');
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Tagihan yang sudah lunas tidak dapat dihapus.');
        }

        $invoice->delete();

        return redirect()->route('admin.invoices.index')->with('success', 'Tagihan berhasil dihapus.');
    }
}
