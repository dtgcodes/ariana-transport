<?php

namespace App\Http\Controllers;

use App\Helpers\USData;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('customer_name', 'like', "%{$request->search}%")
                  ->orWhere('customer_code', 'like', "%{$request->search}%")
                  ->orWhere('company_name', 'like', "%{$request->search}%")
                  ->orWhere('mobile', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) $query->where('status', $request->status);
        $customers = $query->latest()->paginate(15)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $code   = Customer::generateCode();
        $states = USData::states();
        return view('customers.create', compact('code', 'states'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_code'     => 'required|unique:customers',
            'customer_name'     => 'required|string|max:255',
            'company_name'      => 'nullable|string',
            'mobile'            => 'nullable|string',
            'email'             => 'nullable|email',
            'address'           => 'nullable|string',
            'city'              => 'nullable|string',
            'state'             => 'nullable|string|max:2',
            'zip_code'          => 'nullable|string|max:10',
            'ein_number'        => 'nullable|string',
            'tax_exempt'        => 'boolean',
            'tax_exempt_number' => 'nullable|string',
            'payment_terms'     => 'nullable|in:due_on_receipt,net_15,net_30,net_45,net_60,net_90',
            'credit_limit'      => 'nullable|numeric|min:0',
            'notes'             => 'nullable|string',
            'status'            => 'required|in:active,inactive',
        ]);
        $validated['tax_exempt'] = $request->boolean('tax_exempt');
        Customer::create($validated);
        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load('invoices', 'payments', 'exportJobs', 'importJobs', 'vehicleTransportJobs', 'autoRecoveryJobs', 'documents');
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $states = USData::states();
        return view('customers.edit', compact('customer', 'states'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_code'     => "required|unique:customers,customer_code,{$customer->id}",
            'customer_name'     => 'required|string|max:255',
            'company_name'      => 'nullable|string',
            'mobile'            => 'nullable|string',
            'email'             => 'nullable|email',
            'address'           => 'nullable|string',
            'city'              => 'nullable|string',
            'state'             => 'nullable|string|max:2',
            'zip_code'          => 'nullable|string|max:10',
            'ein_number'        => 'nullable|string',
            'tax_exempt'        => 'boolean',
            'tax_exempt_number' => 'nullable|string',
            'payment_terms'     => 'nullable|in:due_on_receipt,net_15,net_30,net_45,net_60,net_90',
            'credit_limit'      => 'nullable|numeric|min:0',
            'notes'             => 'nullable|string',
            'status'            => 'required|in:active,inactive',
        ]);
        $validated['tax_exempt'] = $request->boolean('tax_exempt');
        $customer->update($validated);
        return redirect()->route('customers.index')->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }

    public function statement(Customer $customer)
    {
        $customer->load('invoices.payment', 'payments');
        return view('customers.statement', compact('customer'));
    }
}
