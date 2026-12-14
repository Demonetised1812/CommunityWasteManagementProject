<?php

namespace App\Http\Requests\Admin;

use App\Models\GuideItem;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuideItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage', GuideItem::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'material' => ['required', Rule::in(array_keys(config('wastewise.materials')))],
            'accepted' => ['required', 'boolean'],
            'bin' => ['required', 'string', 'max:80'],
            'preparation' => ['required', 'string', 'max:500'],
            'keywords' => ['nullable', 'string', 'max:255'],
        ];
    }
}
