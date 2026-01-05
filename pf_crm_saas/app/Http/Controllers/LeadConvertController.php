<?php

namespace App\Http\Controllers;


use App\Models\Lead;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadConvertController extends Controller
{
    public function convert(Lead $lead, Request $request)
    {
        if ($lead->status === 'converted') {
            return response()->json([
                'message' => 'هذا العميل تم تحويله مسبقاً'
            ], 422);
        }

        $exists = Customer::where('company_id', $lead->company_id)
            ->where(function ($q) use ($lead) {
                $q->where('email', $lead->email)
                  ->orWhere('phone', $lead->phone);
            })->exists();

        if ($exists) {
            return response()->json([
                'message' => 'هذا العميل موجود مسبقاً'
            ], 422);
        }

        DB::transaction(function () use ($lead) {

            $customer = Customer::create([
                'company_id' => $lead->company_id,
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'created_by' => auth()->id()
            ]);

            $lead->update([
                'status' => 'converted',
                'converted_at' => now(),
                'converted_by' => auth()->id()
            ]);

            $lead->timelines()->create([
                'company_id' => $lead->company_id,
                'action' => 'lead_converted',
                'meta' => [
                    'customer_id' => $customer->id
                ]
            ]);
        });

        return response()->json([
            'message' => 'تم تحويل العميل بنجاح'
        ]);
    }
}
