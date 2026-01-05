<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadTimeline;
use Illuminate\Http\Request;

class PublicLeadController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'required|string',
            'source' => 'nullable|string'
        ]);

        $lead = Lead::create([
            ...$data,
            'status' => 'new'
        ]);

        LeadTimeline::create([
            'company_id' => $lead->company_id,
            'lead_id' => $lead->id,
            'action' => 'lead_created_from_landing'
        ]);

        return response()->json([
            'message' => 'Lead sent successfully'
        ], 201);
    }
}

