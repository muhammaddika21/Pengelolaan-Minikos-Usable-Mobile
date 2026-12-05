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
        /** @var Tenant|null $tenant */
        $tenant = $this->route('tenant');
        $isMarried = $this->input('marital_status') === Tenant::MARITAL_MARRIED;

        $ktpRequired = ! ($tenant && filled($tenant->ktp_path));
        $kkRequired = $isMarried && ! ($tenant && filled($tenant->kk_path));
        $marriageBookRequired = $isMarried && ! ($tenant && filled($tenant->marriage_book_path));

        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'marital_status' => [
                'required',
                Rule::in([Tenant::MARITAL_SINGLE, Tenant::MARITAL_MARRIED]),
            ],
            'spouse_name' => $isMarried
                ? ['required', 'string', 'max:150']
                : ['nullable', 'string', 'max:150'],
            'ktp_file' => [
                $ktpRequired ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],
            'kk_file' => [
                $kkRequired ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],
            'marriage_book_file' => [
                $marriageBookRequired ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],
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
            'spouse_name.required' => 'Nama pasangan wajib diisi untuk penghuni yang sudah menikah.',
            'ktp_file.required' => 'Foto KTP wajib diisi.',
            'ktp_file.mimes' => 'Foto KTP harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'ktp_file.max' => 'Ukuran file KTP maksimal 5 MB.',
            'kk_file.required' => 'Foto Kartu Keluarga (KK) wajib diisi untuk penghuni yang sudah menikah.',
            'kk_file.mimes' => 'Foto KK harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'kk_file.max' => 'Ukuran file KK maksimal 5 MB.',
            'marriage_book_file.required' => 'Foto Buku Nikah wajib diisi untuk penghuni yang sudah menikah.',
            'marriage_book_file.mimes' => 'Foto Buku Nikah harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'marriage_book_file.max' => 'Ukuran file Buku Nikah maksimal 5 MB.',
        ];
    }
}
