<?php

namespace App\Http\Requests;

use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Shared by the public lead form and the admin add/edit lead forms.
class LeadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(array_keys(Lead::CATEGORIES))],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'digits:10'],
            'state' => ['required', 'string', 'max:255'],
            // Honeypot: hidden from people, so only bots fill it in.
            'website' => ['prohibited'],
        ];
    }
}
