<?php

namespace App\Http\Controllers;

use App\Models\AutoRecoveryJob;
use App\Models\Customer;
use App\Models\ExportContainerJob;
use App\Models\ImportContainerJob;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\VehicleTransportJob;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('customer');
        if ($request->search) {
            $query->where('invoice_number', 'like', "%{$request->search}%");
        }
        if ($request->status) $query->where('status', $request->status);
        if ($request->customer_id) $query->where('customer_id', $request->customer_id);
        $invoices = $query->latest()->paginate(15)->withQueryString();
        $customers = Customer::where('status','active')->orderBy('customer_name')->get();
        return view('invoices.index', compact('invoices', 'customers'));
    }

    public function create(Request $request)
    {
        $invoiceNumber = Invoice::generateInvoiceNumber();
        $customers = Customer::where('status','active')->orderBy('customer_name')->get();
        $jobType = $request->job_type ?? 'export';
        $jobId = $request->job_id;
        $job = null;
        if ($jobId) {
            $job = match($jobType) {
                'export' => ExportContainerJob::find($jobId),
                'import' => ImportContainerJob::find($jobId),
                'vehicle_transport' => VehicleTransportJob::find($jobId),
                'recovery' => AutoRecoveryJob::find($jobId),
                default => null,
            };
        }
        return view('invoices.create', compact('invoiceNumber', 'customers', 'jobType', 'job'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number'  => 'required|unique:invoices',
            'customer_id'     => 'required|exists:customers,id',
            'job_type'        => 'required|in:export,import,vehicle_transport,recovery',
            'job_id'          => 'required|integer',
            'subtotal'        => 'required|numeric|min:0',
            'sales_tax_rate'  => 'nullable|numeric|min:0|max:30',
            'tax'             => 'nullable|numeric|min:0',
            'fuel_surcharge'  => 'nullable|numeric|min:0',
            'discount'        => 'nullable|numeric|min:0',
            'total_amount'    => 'required|numeric|min:0',
            'invoice_date'    => 'required|date',
            'due_date'        => 'nullable|date',
            'payment_terms'   => 'nullable|in:due_on_receipt,net_15,net_30,net_45,net_60,net_90',
            'po_number'       => 'nullable|string',
            'status'          => 'required|in:draft,sent,paid,overdue,cancelled',
            'notes'           => 'nullable|string',
        ]);
        $invoice = Invoice::create($validated);

        // Auto-create payment record
        Payment::create([
            'invoice_id'       => $invoice->id,
            'customer_id'      => $invoice->customer_id,
            'total_amount'     => $invoice->total_amount,
            'advance_payment'  => 0,
            'received_amount'  => 0,
            'remaining_balance'=> $invoice->total_amount,
            'status'           => 'unpaid',
        ]);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('customer', 'payment.receipts');
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $customers = Customer::where('status','active')->orderBy('customer_name')->get();
        return view('invoices.edit', compact('invoice', 'customers'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'invoice_number'  => "required|unique:invoices,invoice_number,{$invoice->id}",
            'customer_id'     => 'required|exists:customers,id',
            'job_type'        => 'required|in:export,import,vehicle_transport,recovery',
            'job_id'          => 'required|integer',
            'subtotal'        => 'required|numeric|min:0',
            'sales_tax_rate'  => 'nullable|numeric|min:0|max:30',
            'tax'             => 'nullable|numeric|min:0',
            'fuel_surcharge'  => 'nullable|numeric|min:0',
            'discount'        => 'nullable|numeric|min:0',
            'total_amount'    => 'required|numeric|min:0',
            'invoice_date'    => 'required|date',
            'due_date'        => 'nullable|date',
            'payment_terms'   => 'nullable|in:due_on_receipt,net_15,net_30,net_45,net_60,net_90',
            'po_number'       => 'nullable|string',
            'status'          => 'required|in:draft,sent,paid,overdue,cancelled',
            'notes'           => 'nullable|string',
        ]);
        $invoice->update($validated);
        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load('customer', 'payment');
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'))->setPaper('a4');
        return $pdf->download("Invoice-{$invoice->invoice_number}.pdf");
    }

    public function send(Invoice $invoice)
    {
        $invoice->update(['status' => 'sent']);
        return redirect()->back()->with('success', 'Invoice marked as sent.');
    }
}
