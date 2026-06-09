@extends('layouts.app')
@section('title','Record Payment')
@section('page-title','Record Payment')
@section('content')
<div class="card" style="max-width:700px;">
    <div class="card-header"><span class="card-title">Record Payment — {{ $payment->invoice->invoice_number }}</span><a href="{{ route('payments.show',$payment) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a></div>
    <div class="card-body">
        <div style="background:#f8fafc;border-radius:8px;padding:16px;margin-bottom:20px;">
            <div style="display:flex;gap:24px;flex-wrap:wrap;">
                <div><div style="font-size:12px;color:#64748b;">Total</div><div style="font-size:18px;font-weight:700;">${{ number_format($payment->total_amount,2) }}</div></div>
                <div><div style="font-size:12px;color:#64748b;">Received</div><div style="font-size:18px;font-weight:700;color:#16a34a;">${{ number_format($payment->received_amount,2) }}</div></div>
                <div><div style="font-size:12px;color:#64748b;">Balance</div><div style="font-size:18px;font-weight:700;color:#dc2626;">${{ number_format($payment->remaining_balance,2) }}</div></div>
                @if($payment->invoice->payment_terms)<div><div style="font-size:12px;color:#64748b;">Terms</div><div style="font-size:14px;font-weight:600;">{{ strtoupper(str_replace('_',' ',$payment->invoice->payment_terms)) }}</div></div>@endif
            </div>
        </div>
        <form method="POST" action="{{ route('payments.update',$payment) }}">
            @csrf @method('PUT')
            <div class="grid grid-2">
                <div class="form-group"><label class="form-label">Received Amount ($) *</label><input type="number" step="0.01" name="received_amount" class="form-control" value="{{ old('received_amount',$payment->received_amount) }}" max="{{ $payment->total_amount }}" required></div>
                <div class="form-group"><label class="form-label">Advance Payment ($)</label><input type="number" step="0.01" name="advance_payment" class="form-control" value="{{ old('advance_payment',$payment->advance_payment) }}"></div>
                <div class="form-group"><label class="form-label">Payment Date</label><input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}"></div>
                <div class="form-group">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-control form-select">
                        <option value="">Select Method</option>
                        <option value="cash" {{ old('payment_method',$payment->payment_method)=='cash'?'selected':'' }}>Cash</option>
                        <option value="check" {{ old('payment_method',$payment->payment_method)=='check'?'selected':'' }}>Check</option>
                        <option value="ach" {{ old('payment_method',$payment->payment_method)=='ach'?'selected':'' }}>ACH / Bank Transfer</option>
                        <option value="wire_transfer" {{ old('payment_method',$payment->payment_method)=='wire_transfer'?'selected':'' }}>Wire Transfer</option>
                        <option value="credit_card" {{ old('payment_method',$payment->payment_method)=='credit_card'?'selected':'' }}>Credit Card</option>
                        <option value="zelle" {{ old('payment_method',$payment->payment_method)=='zelle'?'selected':'' }}>Zelle</option>
                        <option value="venmo" {{ old('payment_method',$payment->payment_method)=='venmo'?'selected':'' }}>Venmo Business</option>
                        <option value="money_order" {{ old('payment_method',$payment->payment_method)=='money_order'?'selected':'' }}>Money Order</option>
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Reference / Check Number</label><input type="text" name="reference_number" class="form-control" value="{{ old('reference_number',$payment->reference_number) }}" placeholder="Check #, ACH trace, wire ID..."></div>
            </div>
            <div class="form-group"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$payment->notes) }}</textarea></div>
            <div style="display:flex;gap:10px;"><button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Record Payment & Generate Receipt</button><a href="{{ route('payments.show',$payment) }}" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
