<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLotRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */

    public function rules(): array
    {
        $lotId = $this->route('lot')?->id ?? $this->route('lot');

        return [
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
            'identifier' => [
                'required',
                'string',
                'max:100',
                Rule::unique('lots', 'identifier')->ignore($lotId),
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
