<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'jenis_acara' => ['required', 'string', 'max:100'],
            'estimasi_peserta' => ['nullable', 'integer', 'min:1', 'max:500000'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama atau nama perusahaan wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'jenis_acara.required' => 'Jenis acara wajib dipilih.',
        ];
    }
}
