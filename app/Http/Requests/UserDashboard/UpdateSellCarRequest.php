<?php

namespace App\Http\Requests\UserDashboard;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSellCarRequest extends FormRequest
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
        'deleted_images' => ['nullable', 'string'],

        'car_name' => ['required', 'string'],

        'car_brand' => [
            'required',
            'string',
            'in:BMW,Audi,Porsche,Ferrari,Bentley,Mercedes'
        ],

        'year' => [
            'required',
            'integer',
            'min:1990',
            'max:' . date('Y')
        ],

        'maileage' => [
            'required',
            'numeric'
        ],

        'transmission' => [
            'required',
            'in:automatic,manual'
        ],

        'fuel_type' => [
            'required',
            'in:petrol,diesel,electric,hybrid'
        ],

        'price' => [
            'required',
            'numeric'
        ],

        'message' => [
            'nullable',
            'string'
        ],

        'image_path' => [
            'nullable',
            'array',
            'max:5'
        ],

        'image_path.*' => [
            'image',
            'mimes:jpg,png,jpeg,gif,svg',
            'max:4096'
        ],
    ];
}

   
}
