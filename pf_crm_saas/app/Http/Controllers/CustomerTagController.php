<?php

namespace App\Http\Controllers\Api;

use App\Models\Customer;
use App\Models\CustomerTimeline;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerTagController extends Controller
{
    public function attach(Request $request, Customer $customer)
    {
        $this->authorizeCustomer($customer);

        $request->validate([
            'tag_id' => 'required|exists:tags,id'
        ]);

        $customer->tags()->syncWithoutDetaching([$request->tag_id]);

        CustomerTimeline::create([
            'company_id' => auth()->user()->company_id,
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'action' => 'tag_added',
            'meta' => ['tag_id' => $request->tag_id]
        ]);

        return response()->json(['message' => 'Tag attached']);
    }

    public function detach(Customer $customer, $tagId)
    {
        $this->authorizeCustomer($customer);

        $customer->tags()->detach($tagId);

        return response()->json(['message' => 'Tag detached']);
    }

    private function authorizeCustomer(Customer $customer)
    {
        if ($customer->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
