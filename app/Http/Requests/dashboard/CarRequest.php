<?php

namespace App\Http\Requests\dashboard;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CarRequest extends FormRequest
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
        return [
            'name' => ['string', 'required', 'min:3', 'max:50'],
            'model' => ['required'],
            'year' => ['required', 'max:' . date('Y'), 'integer', 'min:1990'],
            'mileage' => ['required', 'numeric'],
            'price' => ['required', 'numeric'],
            'transmission' => ['required', 'in:automatic,manual'],
            'fuel_type' => ['required'],
            'desc' => ['string', 'nullable'],
            'brand_id' => ['required', 'string'],
            'status' => ['required', 'in:1,0'],
            'featured' => ['required', 'in:1,0'],
            'images' => ['required', 'array', 'max:5'],
            'images.*' => [
                'image',
                'mimes:jpg,png,jpeg,gif,svg',
                'max:4096',
            ],

        ];
    }
}
