<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadTimeline;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::where('company_id', auth()->user()->company_id)
            ->latest()
            ->paginate(10);

        return response()->json($leads);
    }

    public function show(Lead $lead)
    {
        $this->authorizeLead($lead);

        return response()->json(
            $lead->load(['notes.user','timelines','assignedUser'])
        );
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorizeLead($lead);

        $lead->update($request->only([
            'status','assigned_to'
        ]));

        LeadTimeline::create([
            'company_id' => auth()->user()->company_id,
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'action' => 'lead_updated'
        ]);

        return response()->json($lead);
    }

    public function destroy(Lead $lead)
    {
        $this->authorizeLead($lead);
        $lead->delete();

        return response()->json(['message'=>'Lead deleted']);
    }

    private function authorizeLead(Lead $lead)
    {
        if ($lead->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
