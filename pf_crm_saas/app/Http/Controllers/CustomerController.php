<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
{
    $company = $request->user()->company;

    $query = Customer::where('company_id', $company->id);

    // Search
    if ($request->has('search')) {
        $query->where('name','like','%'.$request->search.'%')
              ->orWhere('email','like','%'.$request->search.'%');
    }

    // Pagination
    $customers = $query->paginate(10);

    return response()->json($customers);
}

public function store(Request $request)
{
    $company = $request->user()->company;

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:customers,email',
        'phone' => 'nullable|string',
        'address' => 'nullable|string',
        'notes' => 'nullable|string'
    ]);

    $customer = Customer::create([
        'company_id' => $company->id,
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'notes' => $request->notes
    ]);

    return response()->json($customer);
}

public function update(Request $request, Customer $customer)
{
    $this->authorizeCompany($request->user(), $customer);

    $customer->update($request->only(['name','email','phone','address','notes']));

    return response()->json($customer);
}

public function destroy(Request $request, Customer $customer)
{
    $this->authorizeCompany($request->user(), $customer);

    $customer->delete();

    return response()->json(['message'=>'Customer deleted']);
}

protected function authorizeCompany(User $user, Customer $customer)
{
    if ($customer->company_id !== $user->company_id) {
        abort(403,'Unauthorized');
    }
}

}
