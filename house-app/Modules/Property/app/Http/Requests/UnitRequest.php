<?php

namespace Modules\Property\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Property\Models\Floor;
use Modules\Property\Models\Property;
use Modules\Property\Models\Unit;

class UnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property_id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    if (! Property::query()->whereKey($value)->exists()) {
                        $fail(__('validation.exists', ['attribute' => __('unit.property')]));
                    }
                },
            ],
            'floor_id' => ['nullable', 'integer', Rule::exists('floors', 'id')],
            'unit_type_id' => ['nullable', 'integer', Rule::exists('unit_types', 'id')],
            'unit_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('units', 'unit_number')
                    ->where('property_id', $this->input('property_id'))
                    ->ignore($this->route('unit')),
            ],
            'title' => ['nullable', 'string', 'max:191'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'size' => ['nullable', 'numeric', 'min:0'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'service_charge' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(Unit::STATUSES)],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (! $this->filled('floor_id') || ! $this->filled('property_id')) {
                return;
            }

            $belongs = Floor::query()
                ->whereKey($this->input('floor_id'))
                ->where('property_id', $this->input('property_id'))
                ->exists();

            if (! $belongs) {
                $validator->errors()->add('floor_id', __('unit.floor_must_belong_to_property'));
            }
        });
    }
}
