<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1a1a1a;margin:0;padding:0;}
.header{background:#0f172a;color:#fff;padding:24px 32px;margin-bottom:0;}
.header h1{margin:0;font-size:22px;font-weight:700;}
.header p{margin:4px 0 0;color:#94a3b8;font-size:11px;}
.body{padding:32px;}
.invoice-meta{display:flex;justify-content:space-between;margin-bottom:24px;}
.label{font-size:10px;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;}
.value{font-size:13px;font-weight:600;}
table{width:100%;border-collapse:collapse;margin-bottom:20px;}
th{background:#f8fafc;padding:8px 10px;text-align:left;font-size:11px;text-transform:uppercase;color:#64748b;border-bottom:2px solid #e2e8f0;}
td{padding:10px;border-bottom:1px solid #f1f5f9;}
.total-section{float:right;width:280px;}
.total-row{display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f1f5f9;}
.total-final{display:flex;justify-content:space-between;padding:8px 0;font-size:15px;font-weight:700;border-top:2px solid #0f172a;}
.footer{background:#f8fafc;padding:16px 32px;margin-top:40px;font-size:10px;color:#64748b;text-align:center;}
.badge{display:inline-block;padding:3px 10px;border-radius:10px;font-size:10px;font-weight:600;}
</style>
</head>
<body>
<div class="header">
    <h1>Ariana Towing and Transport, INC</h1>
    <p>Professional Towing, Transport & Recovery Services | USA</p>
</div>
<div class="body">
    <div style="display:flex;justify-content:space-between;margin-bottom:32px;">
        <div><div class="label">Invoice To</div><div style="font-size:15px;font-weight:700;">{{ $invoice->customer->customer_name }}</div><div>{{ $invoice->customer->company_name }}</div><div>{{ $invoice->customer->mobile }}</div><div>{{ $invoice->customer->email }}</div></div>
        <div style="text-align:right;">
            <div style="font-size:22px;font-weight:700;color:#1d4ed8;">{{ $invoice->invoice_number }}</div>
            @if($invoice->po_number)<div class="label" style="margin-top:6px;">PO Number</div><div class="value">{{ $invoice->po_number }}</div>@endif
            <div class="label" style="margin-top:8px;">Invoice Date</div><div class="value">{{ $invoice->invoice_date->format('M d, Y') }}</div>
            @if($invoice->due_date)<div class="label" style="margin-top:6px;">Due Date</div><div class="value" style="color:#dc2626;">{{ $invoice->due_date->format('M d, Y') }}</div>@endif
            @if($invoice->payment_terms)<div class="label" style="margin-top:6px;">Terms</div><div class="value">{{ strtoupper(str_replace('_',' ',$invoice->payment_terms)) }}</div>@endif
        </div>
    </div>
    <table>
        <thead><tr><th>Description</th><th>Job Type</th><th>Job Ref.</th><th style="text-align:right;">Amount</th></tr></thead>
        <tbody>
        <tr><td>Transportation / Towing Services</td><td>{{ ucwords(str_replace('_',' ',$invoice->job_type)) }}</td><td>#{{ $invoice->job_id }}</td><td style="text-align:right;">${{ number_format($invoice->subtotal,2) }}</td></tr>
        @if($invoice->fuel_surcharge > 0)<tr><td>Fuel Surcharge</td><td colspan="2"></td><td style="text-align:right;">${{ number_format($invoice->fuel_surcharge,2) }}</td></tr>@endif
        </tbody>
    </table>
    <div class="total-section">
        <div class="total-row"><span>Subtotal</span><span>${{ number_format($invoice->subtotal,2) }}</span></div>
        @if($invoice->fuel_surcharge > 0)<div class="total-row"><span>Fuel Surcharge</span><span>${{ number_format($invoice->fuel_surcharge,2) }}</span></div>@endif
        @if($invoice->tax > 0)<div class="total-row"><span>Sales Tax{{ $invoice->sales_tax_rate > 0 ? ' ('.$invoice->sales_tax_rate.'%)' : '' }}</span><span>${{ number_format($invoice->tax,2) }}</span></div>@endif
        @if($invoice->discount > 0)<div class="total-row"><span>Discount</span><span>- ${{ number_format($invoice->discount,2) }}</span></div>@endif
        <div class="total-final"><span>Total Amount Due</span><span>${{ number_format($invoice->total_amount,2) }}</span></div>
    </div>
    <div style="clear:both;"></div>
    @if($invoice->notes)<div style="margin-top:20px;padding:12px;background:#f8fafc;border-radius:6px;"><div class="label">Notes</div><div>{{ $invoice->notes }}</div></div>@endif
</div>
<div class="footer">Thank you for your business | Ariana Towing and Transport, INC | USA</div>
</body>
</html>