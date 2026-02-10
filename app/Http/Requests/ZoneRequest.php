<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ZoneRequest extends FormRequest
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
			'zone.office_id' => 'required|exists:offices,id',
			'zone.name' => 'nullable|string|max:255',
			'zone.description' => 'nullable|string',
			'zone.priority' => 'nullable|integer',
			'zone.is_active' => 'boolean',
			'geojson' => 'nullable|json',
        ];
    }

	public function prepareForValidation(): void
	{
		$this->merge([
			'zone' => array_merge(
				$this->input('zone', []),
				[
					'priority' => $this->input('zone.priority') ?? 0,
					'is_active' => $this->boolean('zone.is_active', false),
				]
			),
		]);
	}
}
