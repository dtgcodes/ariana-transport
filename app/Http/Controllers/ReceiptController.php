<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function index(Request $request)
    {
        $query = Receipt::with('customer', 'payment.invoice');
        if ($request->search) {
            $query->where('receipt_number', 'like', "%{$request->search}%");
        }
        $receipts = $query->latest()->paginate(15)->withQueryString();
        return view('receipts.index', compact('receipts'));
    }

    public function show(Receipt $receipt)
    {
        $receipt->load('customer', 'payment.invoice');
        return view('receipts.show', compact('receipt'));
    }

    public function pdf(Receipt $receipt)
    {
        $receipt->load('customer', 'payment.invoice');
        $pdf = Pdf::loadView('receipts.pdf', compact('receipt'))->setPaper('a4');
        return $pdf->download("Receipt-{$receipt->receipt_number}.pdf");
    }

    public function create() { abort(404); }
    public function store(Request $request) { abort(404); }
    public function edit(Receipt $receipt) { abort(404); }
    public function update(Request $request, Receipt $receipt) { abort(404); }
    public function destroy(Receipt $receipt) { abort(404); }
}
