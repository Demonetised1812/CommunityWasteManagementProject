<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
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
            'category' => ['required', Rule::in(array_keys(config('wastewise.report_categories')))],
            'block_number' => ['required', 'integer', Rule::in(config('wastewise.blocks'))],
            'location_detail' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:5', 'max:1000'],
            'photos' => ['nullable', 'array', 'max:'.config('wastewise.uploads.max_photos')],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('wastewise.uploads.max_kilobytes')],
            'photo_consent' => ['exclude_without:photos', 'accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photos.max' => __('You can attach up to :max photos.'),
            'photos.*.image' => __('Each attachment must be a photo.'),
            'photos.*.max' => __('Each photo must be smaller than 3 MB.'),
            'photo_consent.accepted' => __('Please confirm your photos do not show faces or personal information.'),
        ];
    }
}
