<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function show(Request $request): CompanyResource
    {
        return CompanyResource::make($request->user()->company);
    }

    public function update(UpdateCompanyRequest $request): CompanyResource
    {
        $company = $request->user()->company;
        $this->authorize('update', $company);
        $company->update($request->validated());

        return CompanyResource::make($company->fresh());
    }
}
