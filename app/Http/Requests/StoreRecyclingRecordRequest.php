<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRecyclingRecordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'material_type' => ['required', Rule::in(array_keys(config('wastewise.materials')))],
            'weight_kg' => ['required', 'numeric', 'min:0.1', 'max:200'],
            'photos' => ['nullable', 'array', 'max:'.config('wastewise.uploads.max_photos')],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('wastewise.uploads.max_kilobytes')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'weight_kg.min' => __('Weight must be at least 0.1 kg.'),
            'photos.*.max' => __('Each photo must be smaller than 3 MB.'),
        ];
    }
}
