<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('customer', 'invoice');
        if ($request->search) {
            $query->whereHas('invoice', fn($q) => $q->where('invoice_number', 'like', "%{$request->search}%"));
        }
        if ($request->status) $query->where('status', $request->status);
        if ($request->customer_id) $query->where('customer_id', $request->customer_id);
        $payments = $query->latest()->paginate(15)->withQueryString();
        $customers = Customer::where('status','active')->orderBy('customer_name')->get();
        return view('payments.index', compact('payments', 'customers'));
    }

    public function show(Payment $payment)
    {
        $payment->load('customer', 'invoice', 'receipts');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'received_amount'  => 'required|numeric|min:0',
            'advance_payment'  => 'nullable|numeric|min:0',
            'payment_date'     => 'nullable|date',
            'payment_method'   => 'nullable|string',
            'reference_number' => 'nullable|string',
            'notes'            => 'nullable|string',
        ]);

        $payment->received_amount = $validated['received_amount'];
        $payment->advance_payment = $validated['advance_payment'] ?? 0;
        $payment->payment_date = $validated['payment_date'] ?? null;
        $payment->payment_method = $validated['payment_method'] ?? null;
        $payment->reference_number = $validated['reference_number'] ?? null;
        $payment->notes = $validated['notes'] ?? null;
        $payment->save(); // boot method auto-calculates balance & status

        // Auto-generate receipt if fully/partially paid
        if ($payment->received_amount > 0) {
            Receipt::create([
                'receipt_number' => Receipt::generateReceiptNumber(),
                'payment_id'     => $payment->id,
                'customer_id'    => $payment->customer_id,
                'amount'         => $payment->received_amount,
                'receipt_date'   => $payment->payment_date ?? now(),
                'payment_method' => $payment->payment_method,
                'reference_number' => $payment->reference_number,
            ]);
            // Update invoice status
            $status = $payment->status === 'paid' ? 'paid' : 'sent';
            $payment->invoice->update(['status' => $status]);
        }

        return redirect()->route('payments.show', $payment)->with('success', 'Payment recorded successfully.');
    }

    public function create() { return redirect()->route('invoices.index'); }
    public function store(Request $request) { return redirect()->route('invoices.index'); }
    public function destroy(Payment $payment) { return redirect()->route('payments.index'); }
}
