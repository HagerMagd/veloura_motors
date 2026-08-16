<?php

namespace App\Http\Requests\dashboard;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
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
            'name' => ['string', 'max:50', 'min:10'],
            'model' => ['string'],
            'year' => ['integer', 'min:1990', 'max:' . date('Y')],
            'price' => ['numeric'],
            'mileage' => ['numeric'],
            'fuel_type' => ['in:petrol,diesel,electric,hybrid'],
            'transmission' => ['in:manual,automatic'],
            'desc' => ['string'],
            'status' => ['in:0,1'],
            'featured' => ['in:0,1'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096'
            ],



        ];
    }
}
