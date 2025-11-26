<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeklifRequest extends FormRequest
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
            'teklif_no' => 'required|string|max:255',
            'aciklama' => 'nullable|string|max:5000',
            'tutar' => 'nullable|numeric|min:0|max:999999999.99',
            'alis_tutar' => 'nullable|numeric|min:0|max:999999999.99',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'teklif_no.required' => 'Teklif numarası zorunludur.',
            'tutar.numeric' => 'Tutar sayısal bir değer olmalıdır.',
            'tutar.min' => 'Tutar negatif olamaz.',
            'alis_tutar.numeric' => 'Alış tutarı sayısal bir değer olmalıdır.',
            'alis_tutar.min' => 'Alış tutarı negatif olamaz.',
        ];
    }
}
