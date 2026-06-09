<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1a1a1a;margin:0;padding:0;}
.header{background:#0f172a;color:#fff;padding:24px 32px;}
.header h1{margin:0;font-size:22px;font-weight:700;}
.header p{margin:4px 0 0;color:#94a3b8;font-size:11px;}
.body{padding:32px;}
.detail-row{display:flex;border-bottom:1px solid #f1f5f9;padding:10px 0;}
.label{width:200px;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;}
.value{font-size:13px;font-weight:600;}
.footer{background:#f8fafc;padding:16px 32px;margin-top:40px;font-size:10px;color:#64748b;text-align:center;}
</style>
</head>
<body>
<div class="header"><h1>PAYMENT RECEIPT</h1><p>Ariana Towing and Transport, INC | USA</p></div>
<div class="body">
    <div style="text-align:center;margin-bottom:30px;">
        <div style="font-size:28px;font-weight:700;color:#1d4ed8;">{{ $receipt->receipt_number }}</div>
    </div>
    <div class="detail-row"><div class="label">Received From</div><div class="value">{{ $receipt->customer->customer_name }}</div></div>
    <div class="detail-row"><div class="label">Amount</div><div class="value" style="font-size:18px;color:#16a34a;">${{ number_format($receipt->amount,2) }}</div></div>
    <div class="detail-row"><div class="label">Date</div><div class="value">{{ $receipt->receipt_date->format('d M Y') }}</div></div>
    <div class="detail-row"><div class="label">Payment Method</div><div class="value">{{ $receipt->payment_method ? ucfirst(str_replace('_',' ',$receipt->payment_method)) : '-' }}</div></div>
    <div class="detail-row"><div class="label">Reference</div><div class="value">{{ $receipt->reference_number ?? '-' }}</div></div>
    <div class="detail-row"><div class="label">Invoice</div><div class="value">{{ $receipt->payment->invoice->invoice_number ?? '-' }}</div></div>
    @if($receipt->notes)<div class="detail-row"><div class="label">Notes</div><div class="value">{{ $receipt->notes }}</div></div>@endif
    <div style="margin-top:40px;text-align:center;font-size:11px;color:#94a3b8;">This is a computer-generated receipt and does not require a signature.</div>
</div>
<div class="footer">Ariana Towing and Transport, INC | USA</div>
</body>
</html>