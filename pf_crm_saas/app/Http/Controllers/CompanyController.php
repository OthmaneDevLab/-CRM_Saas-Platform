<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
        use ApiResponse;

     public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'nullable|string|unique:companies'
        ]);

        $company = Company::create([
            'name' => $request->name,
            'subdomain' => $request->subdomain
        ]);

        $user = $request->user();
        $user->company_id = $company->id;
        $user->save();

        return $this->success($company, 'Company created successfully', 201);
    }
}
