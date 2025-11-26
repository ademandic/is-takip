<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMusteriRequest extends FormRequest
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
            'ad' => 'required|string|max:255',
            'musteri_unvan' => 'nullable|string|max:255',
            'tipi' => 'nullable|string|max:100',
            'adres' => 'nullable|string|max:500',
            'ilgili_kisi' => 'nullable|string|max:255',
            'ilgili_kisi_email' => 'nullable|email|max:255',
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
            'ad.required' => 'Müşteri adı zorunludur.',
            'ilgili_kisi_email.email' => 'Geçerli bir e-posta adresi giriniz.',
        ];
    }
}
