<?php

namespace App\Http\Requests;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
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
        /** @var Room|null $room */
        $room = $this->route('room');

        return [
            'room_number' => [
                'required',
                'string',
                'regex:/^[1-9][0-9]?$/',
                Rule::unique('rooms', 'room_number')
                    ->whereNull('deleted_at')
                    ->ignore($room?->id),
            ],
            'monthly_price' => ['required', 'integer', 'min:300000', 'max:100000000'],
            'status' => [
                'nullable',
                Rule::in([
                    Room::STATUS_AVAILABLE,
                    Room::STATUS_OCCUPIED,
                    Room::STATUS_MAINTENANCE,
                ]),
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
            'apply_to_active_rental' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'room_number.required' => 'Nomor kamar wajib diisi.',
            'room_number.regex' => 'Nomor kamar harus angka 1 sampai 99 tanpa angka 0 di depan dan tidak boleh minus (contoh: 1, 2, 14).',
            'room_number.unique' => 'Nomor kamar ini sudah dipakai kamar lain.',
            'monthly_price.required' => 'Harga sewa bulanan wajib diisi.',
            'monthly_price.integer' => 'Harga sewa harus berupa angka tanpa titik atau koma.',
            'monthly_price.min' => 'Harga sewa minimal Rp 300.000.',
        ];
    }
}
