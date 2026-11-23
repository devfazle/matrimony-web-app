<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class UpdateGenderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'   => trim((string) $this->name),
            'slug'   => Str::slug((string) $this->name),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $gender = $this->route('gender'); // route model binding

        return [
            'name'   => ['required', 'string', 'max:50', Rule::unique('genders', 'name')->ignore($gender)],
            'slug'   => ['required', 'string', 'max:255', Rule::unique('genders', 'slug')->ignore($gender)],
            'status' => ['required', 'boolean'],
        ];
    }
}
