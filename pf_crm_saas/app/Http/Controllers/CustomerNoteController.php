<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerNote;
use App\Models\CustomerTimeline;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerNoteController extends Controller
{
    public function index(Customer $customer)
    {
        $this->authorizeCustomer($customer);

        return response()->json(
            $customer->notes()->with('user')->latest()->get()
        );
    }

    public function store(Request $request, Customer $customer)
    {
        $this->authorizeCustomer($customer);

        $request->validate([
            'note' => 'required|string'
        ]);

        $note = CustomerNote::create([
            'company_id' => auth()->user()->company_id,
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'note' => $request->note
        ]);

        CustomerTimeline::create([
            'company_id' => auth()->user()->company_id,
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'action' => 'note_added'
        ]);

        return response()->json($note, 201);
    }

    public function destroy(Customer $customer, CustomerNote $note)
    {
        $this->authorizeCustomer($customer);

        $note->delete();

        return response()->json(['message' => 'Note deleted']);
    }

    private function authorizeCustomer(Customer $customer)
    {
        if ($customer->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
