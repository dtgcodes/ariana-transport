@extends('layouts.app')
@section('title','New Invoice')
@section('page-title','New Invoice')
@section('content')
<div class="card" style="max-width:900px;">
    <div class="card-header"><span class="card-title">Create Invoice</span><a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <form method="POST" action="{{ route('invoices.store') }}">
            @csrf
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Invoice Number *</label><input type="text" name="invoice_number" class="form-control" value="{{ old('invoice_number',$invoiceNumber) }}" required></div>
                <div class="form-group"><label class="form-label">Customer *</label><select name="customer_id" class="form-control form-select" required><option value="">Select Customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ old('customer_id')==$c->id?'selected':'' }}>{{ $c->customer_name }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">PO Number</label><input type="text" name="po_number" class="form-control" value="{{ old('po_number') }}" placeholder="Customer's Purchase Order #"></div>
                <div class="form-group"><label class="form-label">Job Type *</label><select name="job_type" class="form-control form-select" required><option value="export" {{ old('job_type',$jobType)=='export'?'selected':'' }}>Export Container</option><option value="import" {{ old('job_type',$jobType)=='import'?'selected':'' }}>Import Container</option><option value="vehicle_transport" {{ old('job_type',$jobType)=='vehicle_transport'?'selected':'' }}>Vehicle Transport</option><option value="recovery" {{ old('job_type',$jobType)=='recovery'?'selected':'' }}>Auto Recovery / Tow</option></select></div>
                <div class="form-group"><label class="form-label">Job ID *</label><input type="number" name="job_id" class="form-control" value="{{ old('job_id',$job?->id) }}" required placeholder="Enter Job ID"></div>
                <div class="form-group"><label class="form-label">Payment Terms</label><select name="payment_terms" class="form-control form-select"><option value="due_on_receipt">Due on Receipt</option><option value="net_15">Net 15</option><option value="net_30" selected>Net 30</option><option value="net_45">Net 45</option><option value="net_60">Net 60</option><option value="net_90">Net 90</option></select></div>
                <div class="form-group"><label class="form-label">Invoice Date *</label><input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date', date('Y-m-d')) }}" required></div>
                <div class="form-group"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}"></div>
                <div class="form-group"><label class="form-label">Status *</label><select name="status" class="form-control form-select" required><option value="draft">Draft</option><option value="sent">Sent</option><option value="paid">Paid</option></select></div>
            </div>
            <div style="font-size:11px;text-transform:uppercase;font-weight:700;color:#64748b;letter-spacing:.5px;margin:16px 0 12px;">Amounts</div>
            <div class="grid grid-3">
                <div class="form-group"><label class="form-label">Subtotal ($) *</label><input type="number" step="0.01" name="subtotal" id="subtotal" class="form-control" value="{{ old('subtotal',$job?->charges ?? 0) }}" oninput="calcTotal()" required></div>
                <div class="form-group"><label class="form-label">Fuel Surcharge ($)</label><input type="number" step="0.01" name="fuel_surcharge" id="fuel_surcharge" class="form-control" value="{{ old('fuel_surcharge',0) }}" oninput="calcTotal()"></div>
                <div class="form-group"><label class="form-label">Sales Tax Rate (%)</label><input type="number" step="0.01" name="sales_tax_rate" id="sales_tax_rate" class="form-control" value="{{ old('sales_tax_rate',0) }}" placeholder="e.g. 8.875 for NY" oninput="calcTotal()"></div>
                <div class="form-group"><label class="form-label">Sales Tax ($)</label><input type="number" step="0.01" name="tax" id="tax" class="form-control" value="{{ old('tax',0) }}" oninput="calcTotal()"></div>
                <div class="form-group"><label class="form-label">Discount ($)</label><input type="number" step="0.01" name="discount" id="discount" class="form-control" value="{{ old('discount',0) }}" oninput="calcTotal()"></div>
                <div class="form-group"><label class="form-label">Total Amount ($) *</label><input type="number" step="0.01" name="total_amount" id="total" class="form-control" value="{{ old('total_amount',$job?->charges ?? 0) }}" required></div>
            </div>
            <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes') }}</textarea></div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create Invoice</button><a href="{{ route('invoices.index') }}" class="btn btn-secondary">Cancel</a></div>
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
