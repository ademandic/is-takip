<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIsRequest extends FormRequest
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
        $isId = $this->route('is')->id ?? $this->route('is');

        return [
            'is_no' => 'required|string|max:255|unique:isler,is_no,' . $isId,
            'musteri_id' => 'required|exists:musteriler,id',
            'musteri_referans_no' => 'nullable|string|max:255',
            'sistem_id_no' => 'nullable|string|max:255',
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
            'is_no.required' => 'İş numarası zorunludur.',
            'is_no.unique' => 'Bu iş numarası zaten kullanılıyor.',
            'musteri_id.required' => 'Müşteri seçimi zorunludur.',
            'musteri_id.exists' => 'Seçilen müşteri bulunamadı.',
        ];
    }
}
