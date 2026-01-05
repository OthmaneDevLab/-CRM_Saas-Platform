<?php

namespace App\Http\Controllers\Api;

use App\Models\Customer;
use App\Models\CustomerAttachment;
use App\Models\CustomerTimeline;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class CustomerAttachmentController extends Controller
{
    public function store(Request $request, Customer $customer)
    {
        $this->authorizeCustomer($customer);

        $request->validate([
            'file' => 'required|file|max:5120'
        ]);

        $file = $request->file('file');
        $path = $file->store("customers/{$customer->id}", 'public');

        $attachment = CustomerAttachment::create([
            'company_id' => auth()->user()->company_id,
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName()
        ]);

        CustomerTimeline::create([
            'company_id' => auth()->user()->company_id,
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'action' => 'file_uploaded'
        ]);

        return response()->json($attachment, 201);
    }

    public function destroy(Customer $customer, CustomerAttachment $attachment)
    {
        $this->authorizeCustomer($customer);

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return response()->json(['message' => 'Attachment deleted']);
    }

    private function authorizeCustomer(Customer $customer)
    {
        if ($customer->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
