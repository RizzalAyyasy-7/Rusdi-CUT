<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class barberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => preg_replace('/[\s\-]/', '', (string) $this->input('phone')),
        ]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,13}$/'],
            'email' => ['required', 'email', 'max:255', Rule::unique('barbers', 'email')->ignore($this->route('barber'))],
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama barber wajib diisi!',
            'specialization.required' => 'Spesialisasi barber wajib diisi!',
            'phone.required' => 'Nomor telepon barber wajib diisi!',
            'phone.regex' => 'Format Nomer Telepon tidak valid! (Contoh: 081234567890)',
            'email.required' => 'Email barber wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email barber sudah terdaftar!',
            'status.required' => 'Status barber wajib diisi!',
            'photo.image' => 'File foto harus berupa gambar!',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP!',
            'photo.max' => 'Ukuran foto maksimal 2 MB!',
        ];
    }
}
