<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OfficeRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'office.name' => 'required|string|max:255',

			'office.code' => [
				'required',
				'string',
				'max:50',
				Rule::unique('offices', 'code')
					->ignore($this->input('office.id')),
			],

			'office.is_active' => 'boolean',
			'office.description' => 'nullable|string',
			'office.address' => 'nullable|string',
			'office.phone' => 'nullable|string',
			'office.email' => 'nullable|email',
        ];
    }

	public function messages(): array
	{
		return [
			'office.code.unique' => 'Такой код уже используется. Возьмите другой.',
			'office.name.required' => 'Название офиса обязательно.',
			'office.email.email' => 'Введите корректный email.',
		];
	}
}
