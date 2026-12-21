<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TanggapiPengaduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['pemilik', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['diajukan', 'diproses', 'selesai'])],
            'tanggapan' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'tanggapan.max' => 'Tanggapan maksimal 5000 karakter.',
        ];
    }
}
