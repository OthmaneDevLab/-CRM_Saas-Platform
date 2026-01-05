<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\CustomerTimeline;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function attach(Request $request, Customer $customer)
{
    $user = $request->user();
    if ($customer->company_id !== $user->company_id) abort(403);

    $request->validate(['tag_id'=>'required|exists:tags,id']);

    $customer->tags()->syncWithoutDetaching($request->tag_id);

    CustomerTimeline::create([
        'company_id'=>$user->company_id,
        'customer_id'=>$customer->id,
        'user_id'=>$user->id,
        'action'=>'tag_added'
    ]);

    return response()->json(['message'=>'Tag added']);
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
