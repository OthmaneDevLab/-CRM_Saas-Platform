<?php

namespace App\Http\Controllers\Api;

use App\Models\Customer;
use App\Http\Controllers\Controller;

class CustomerTimelineController extends Controller
{
    public function index(Customer $customer)
    {
        if ($customer->company_id !== auth()->user()->company_id) {
            abort(403);
        }

        return response()->json(
            $customer->timelines()->latest()->get()
        );
    }
}
