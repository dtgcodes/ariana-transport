@extends('layouts.app')
@section('title','Edit Invoice')
@section('page-title','Edit Invoice')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header"><span class="card-title">Edit: {{ $invoice->invoice_number }}</span><a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('invoices.update',$invoice) }}">
            @csrf @method('PUT')
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Invoice Number *</label><input type="text" name="invoice_number" class="form-control" value="{{ old('invoice_number',$invoice->invoice_number) }}" required></div>
                <div class="form-group"><label class="form-label">Customer *</label><select name="customer_id" class="form-control form-select" required><option value="">Select</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ old('customer_id',$invoice->customer_id)==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Job Type *</label><select name="job_type" class="form-control form-select" required><option value="export" {{ old('job_type',$invoice->job_type)=='export'?'selected':'' }}>Export</option><option value="import" {{ old('job_type',$invoice->job_type)=='import'?'selected':'' }}>Import</option><option value="vehicle_transport" {{ old('job_type',$invoice->job_type)=='vehicle_transport'?'selected':'' }}>Vehicle Transport</option><option value="recovery" {{ old('job_type',$invoice->job_type)=='recovery'?'selected':'' }}>Recovery</option></select></div>
                <div class="form-group"><label class="form-label">Job ID *</label><input type="number" name="job_id" class="form-control" value="{{ old('job_id',$invoice->job_id) }}" required></div>
                <div class="form-group"><label class="form-label">PO Number</label><input type="text" name="po_number" class="form-control" value="{{ old('po_number',$invoice->po_number) }}" placeholder="Customer PO #"></div>
                <div class="form-group"><label class="form-label">Payment Terms</label><select name="payment_terms" class="form-control form-select"><option value="">Select Terms</option><option value="due_on_receipt" {{ old('payment_terms',$invoice->payment_terms)=='due_on_receipt'?'selected':'' }}>Due on Receipt</option><option value="net_15" {{ old('payment_terms',$invoice->payment_terms)=='net_15'?'selected':'' }}>Net 15</option><option value="net_30" {{ old('payment_terms',$invoice->payment_terms)=='net_30'?'selected':'' }}>Net 30</option><option value="net_45" {{ old('payment_terms',$invoice->payment_terms)=='net_45'?'selected':'' }}>Net 45</option><option value="net_60" {{ old('payment_terms',$invoice->payment_terms)=='net_60'?'selected':'' }}>Net 60</option><option value="net_90" {{ old('payment_terms',$invoice->payment_terms)=='net_90'?'selected':'' }}>Net 90</option></select></div>
                <div class="form-group"><label class="form-label">Invoice Date *</label><input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date',$invoice->invoice_date->format('Y-m-d')) }}" required></div>
                <div class="form-group"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control" value="{{ old('due_date',$invoice->due_date?->format('Y-m-d')) }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="draft" {{ old('status',$invoice->status)=='draft'?'selected':'' }}>Draft</option><option value="sent" {{ old('status',$invoice->status)=='sent'?'selected':'' }}>Sent</option><option value="paid" {{ old('status',$invoice->status)=='paid'?'selected':'' }}>Paid</option><option value="overdue" {{ old('status',$invoice->status)=='overdue'?'selected':'' }}>Overdue</option><option value="cancelled" {{ old('status',$invoice->status)=='cancelled'?'selected':'' }}>Cancelled</option></select></div>
            </div>
            <div class="grid grid-3" style="margin-top:8px;">
                <div class="form-group"><label class="form-label">Subtotal ($) *</label><input type="number" step="0.01" id="subtotal" name="subtotal" class="form-control" value="{{ old('subtotal',$invoice->subtotal) }}" oninput="calcTotal()" required></div>
                <div class="form-group"><label class="form-label">Fuel Surcharge ($)</label><input type="number" step="0.01" id="fuel_surcharge" name="fuel_surcharge" class="form-control" value="{{ old('fuel_surcharge',$invoice->fuel_surcharge ?? 0) }}" oninput="calcTotal()"></div>
                <div class="form-group"><label class="form-label">Sales Tax Rate (%)</label><input type="number" step="0.001" max="30" id="sales_tax_rate" name="sales_tax_rate" class="form-control" value="{{ old('sales_tax_rate',$invoice->sales_tax_rate ?? 0) }}" oninput="calcTotal()" placeholder="e.g. 8.875"></div>
                <div class="form-group"><label class="form-label">Sales Tax ($)</label><input type="number" step="0.01" id="tax" name="tax" class="form-control" value="{{ old('tax',$invoice->tax) }}" readonly style="background:#f8fafc;"></div>
                <div class="form-group"><label class="form-label">Discount ($)</label><input type="number" step="0.01" id="discount" name="discount" class="form-control" value="{{ old('discount',$invoice->discount) }}" oninput="calcTotal()"></div>
                <div class="form-group"><label class="form-label">Total Amount ($) *</label><input type="number" step="0.01" id="total" name="total_amount" class="form-control" value="{{ old('total_amount',$invoice->total_amount) }}" required style="font-weight:700;"></div>
            </div>
            <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$invoice->notes) }}</textarea></div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Invoice</button><a href="{{ route('invoices.index') }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<script>
function calcTotal(){
    const s = parseFloat(document.getElementById('subtotal').value)||0;
    const f = parseFloat(document.getElementById('fuel_surcharge').value)||0;
    const taxRate = parseFloat(document.getElementById('sales_tax_rate').value)||0;
    const taxable = s + f;
    const taxAmt = (taxable * taxRate / 100);
    document.getElementById('tax').value = taxAmt.toFixed(2);
    const d = parseFloat(document.getElementById('discount').value)||0;
    document.getElementById('total').value = (taxable + taxAmt - d).toFixed(2);
}
</script>
@endsection
