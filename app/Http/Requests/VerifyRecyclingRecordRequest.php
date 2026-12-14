<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VerifyRecyclingRecordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('verify', $this->route('recycling')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:verify,reject'],
            'verified_weight_kg' => ['required_if:decision,verify', 'nullable', 'numeric', 'min:0.1', 'max:200'],
            'verifier_note' => ['required_if:decision,reject', 'nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'verified_weight_kg.required_if' => __('Enter the weight you measured.'),
            'verifier_note.required_if' => __('Tell the resident why the drop-off was rejected.'),
        ];
    }
}
