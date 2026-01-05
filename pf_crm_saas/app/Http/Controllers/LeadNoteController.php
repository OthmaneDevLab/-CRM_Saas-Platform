<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\LeadTimeline;
use Illuminate\Http\Request;

class LeadNoteController extends Controller
{
    public function store(Request $request, Lead $lead)
    {
        $this->authorizeLead($lead);

        $request->validate([
            'note' => 'required|string'
        ]);

        $note = LeadNote::create([
            'company_id' => auth()->user()->company_id,
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'note' => $request->note
        ]);

        LeadTimeline::create([
            'company_id' => auth()->user()->company_id,
            'lead_id' => $lead->id,
            'user_id' => auth()->id(),
            'action' => 'note_added'
        ]);

        return response()->json($note, 201);
    }

    private function authorizeLead(Lead $lead)
    {
        if ($lead->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
