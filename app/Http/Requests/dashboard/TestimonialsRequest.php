<?php

namespace App\Http\Requests\dashboard;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TestimonialsRequest extends FormRequest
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
            'name'=>['required','min:3','max:20'],
            'job_title'=>['required'],
            'comment'=>['required','max:100'],
            'rating'=>['required','in:1,2,3,4,5'],
            'image'=>['image','required','mimes:jpg,png,jpeg,gif,svg',
                'max:4096']

        ];
    }
}
