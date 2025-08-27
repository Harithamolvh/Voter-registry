<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class StoreVoterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Determine if this is an update or create request
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $voter = null;
        
        if ($isUpdate) {
            $voter = $this->route('voter');
        }
        
        // Get voter ID for unique validation (null for create, ID for update)
        $voterId = $voter ? $voter->id : null;

        return [
            'first_name' => [
                'required', 
                'string', 
                'max:255', 
                'regex:/^[a-zA-Z\s]+$/'
            ],
            'last_name' => [
                'required', 
                'string', 
                'max:255', 
                'regex:/^[a-zA-Z\s]+$/'
            ],
            'date_of_birth' => [
                'required',
                'date',
                'before:today',
                function ($attribute, $value, $fail) {
                    $age = Carbon::parse($value)->age;
                    if ($age < 18) {
                        $fail('The voter must be at least 18 years old.');
                    }
                },
            ],
            'mobile' => [
                'required',
                'string',
                'max:15',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                Rule::unique('voters', 'mobile')->ignore($voterId)
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('voters', 'email')->ignore($voterId)
            ],
            'address' => 'required|string|max:500',
            'taluk' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'state' => 'required|string|max:255',
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Clean up mobile number (remove spaces, dashes, etc.)
        if ($this->has('mobile')) {
            $this->merge([
                'mobile' => preg_replace('/[^0-9+]/', '', $this->mobile),
            ]);
        }

        // Clean up names (trim whitespace)
        if ($this->has('first_name')) {
            $this->merge([
                'first_name' => trim($this->first_name),
            ]);
        }

        if ($this->has('last_name')) {
            $this->merge([
                'last_name' => trim($this->last_name),
            ]);
        }
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'first_name.regex' => 'First name can only contain letters and spaces.',
            'last_name.required' => 'Last name is required.',
            'last_name.regex' => 'Last name can only contain letters and spaces.',
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'mobile.required' => 'Mobile number is required.',
            'mobile.regex' => 'Please enter a valid mobile number.',
            'mobile.unique' => 'This mobile number is already registered.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'address.required' => 'Address is required.',
            'taluk.required' => 'Taluk is required.',
            'district.required' => 'District is required.',
            'state.required' => 'State is required.',
        ];
    }
}