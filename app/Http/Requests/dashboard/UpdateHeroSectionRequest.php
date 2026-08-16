<?php

namespace App\Http\Requests\dashboard;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateHeroSectionRequest extends FormRequest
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
            'title'=>['nullable','string','min:10','max:50'],
            'subtitle'=>['nullable','string','min:5','max:350'],
            'btn1_text'=>['nullable','string','min:5','max:60'],
            'btn1_link'=>['nullable','string','min:5','max:60'],
            'btn2_text'=>['nullable','string','min:5','max:60'],
            'btn2_link'=>['nullable','string','min:5','max:60'],
            'btn3_text'=>['nullable','string','min:5','max:60'],
            'btn3_link'=>['nullable','string','min:5','max:60'],
            'image'=>['image','mimes:jpg,png,jpeg,gif,svg',
                'max:4096']
        ];
    }
}
