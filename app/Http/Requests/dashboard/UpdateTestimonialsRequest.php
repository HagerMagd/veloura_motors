<?php

namespace App\Http\Requests\dashboard;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTestimonialsRequest extends FormRequest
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
             'name'=>['min:3','max:20'],
            'job_title'=>['min:4','max:20'],
            'comment'=>['max:100'],
            'rating'=>['in:1,2,3,4,5'],
            'image'=>['image','mimes:jpg,png,jpeg,gif,svg',
                'max:4096']
        ];
    }
}
