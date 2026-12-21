<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadRequest;
use App\Models\Lead;

class LeadController extends Controller
{
    public function store(LeadRequest $request)
    {
        Lead::create($request->validated());

        return redirect()->route('thankyou')->with('lead_submitted', true);
    }
}
