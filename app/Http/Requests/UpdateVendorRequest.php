<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVendorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->filled('name') ? trim((string) $this->name) : null,
            'username' => $this->filled('username') ? trim((string) $this->username) : null,
            'email' => $this->filled('email') ? trim((string) $this->email) : null,
            'phone' => $this->filled('phone') ? trim((string) $this->phone) : null,
            'website' => $this->filled('website') ? trim((string) $this->website) : null,
            'lot_id' => $this->filled('lot_id') ? (int) $this->lot_id : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'username' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'string', 'max:150'],
            'lot_id' => [
                'required',
                'integer',
                Rule::exists('lots', 'id')->where(fn($query) => $query->where('is_active', true)),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no debe superar los 150 caracteres.',

            'username.max' => 'El username no debe superar los 150 caracteres.',

            'email.email' => 'El correo electrónico no tiene un formato válido.',
            'email.max' => 'El correo electrónico no debe superar los 150 caracteres.',

            'phone.max' => 'El teléfono no debe superar los 100 caracteres.',

            'website.max' => 'El sitio web no debe superar los 150 caracteres.',

            'lot_id.required' => 'Debes seleccionar un lote.',
            'lot_id.integer' => 'El lote seleccionado no es válido.',
            'lot_id.exists' => 'El lote seleccionado no existe o está inactivo.',
        ];
    }
}
