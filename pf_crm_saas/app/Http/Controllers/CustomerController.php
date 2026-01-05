<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\CustomerTimeline;

class CustomerController extends Controller
{
        public function index(Request $request)
    {
        $user = $request->user();

        $customers = Customer::where('company_id', $user->company_id)
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            })
            ->latest()
            ->paginate(10);

        return response()->json($customers);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (! $user->hasPermission('create_customer')) {
            abort(403, 'Permission denied');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'city' => 'nullable|string',
            'business_type' => 'nullable|string'
        ]);

        $customer = Customer::create([
            'company_id' => $user->company_id,
            'created_by' => $user->id,
            ...$data
        ]);

        CustomerTimeline::create([
            'company_id' => $user->company_id,
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'action' => 'customer_created'
        ]);

        return response()->json($customer, 201);
    }

    public function show(Customer $customer)
    {
        $this->authorizeCustomer($customer);

        return response()->json(
            $customer->load(['notes.user', 'tags', 'attachments', 'timelines'])
        );
    }

    public function update(Request $request, Customer $customer)
    {
        $this->authorizeCustomer($customer);

        $customer->update($request->only([
            'name', 'email', 'phone', 'city', 'business_type'
        ]));

        return response()->json($customer);
    }

    public function destroy(Customer $customer)
    {
        $this->authorizeCustomer($customer);
        $customer->delete();

        return response()->json(['message' => 'Customer deleted']);
    }

    private function authorizeCustomer(Customer $customer)
    {
        if ($customer->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
