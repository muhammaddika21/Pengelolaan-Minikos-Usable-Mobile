<?php

namespace App\Http\Requests;

use App\Models\Tenant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'marital_status' => [
                'required',
                Rule::in([Tenant::MARITAL_SINGLE, Tenant::MARITAL_MARRIED]),
            ],
            'spouse_name' => ['nullable', 'string', 'max:150'],
            'ktp_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'kk_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'marriage_book_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama penghuni wajib diisi.',
            'marital_status.required' => 'Status pernikahan wajib dipilih.',
            'ktp_file.mimes' => 'Foto KTP harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'ktp_file.max' => 'Ukuran file KTP maksimal 5 MB.',
            'kk_file.mimes' => 'Foto KK harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'kk_file.max' => 'Ukuran file KK maksimal 5 MB.',
            'marriage_book_file.mimes' => 'Foto Buku Nikah harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'marriage_book_file.max' => 'Ukuran file Buku Nikah maksimal 5 MB.',
        ];
    }
}
