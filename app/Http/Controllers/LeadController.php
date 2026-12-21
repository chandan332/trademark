<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Lead;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate the form data
        $validatedData = $request->validate([
            'category' => 'required|string|max:50',
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:10',
            'state' => 'required|string|max:255',
        ]);

        // 2. Save to the database
        Lead::create($validatedData);

        // 3. Redirect to the thank you page
        return redirect()->route('thankyou');
    }
}
