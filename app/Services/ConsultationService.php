<?php

namespace App\Services;

use App\Models\Consultation;

class ConsultationService
{
    public function create(array $data): Consultation
    {
        return Consultation::create([
            'nama' => $data['nama'],
            'whatsapp' => $data['whatsapp'],
            'jenis_acara' => $data['jenis_acara'],
            'estimasi_peserta' => $data['estimasi_peserta'] ?? null,
            'catatan' => $data['catatan'] ?? null,
            'status' => 'baru',
        ]);
    }

    public function updateStatus(Consultation $consultation, string $status): Consultation
    {
        $consultation->update(['status' => $status]);

        return $consultation;
    }

    public function delete(Consultation $consultation): void
    {
        $consultation->delete();
    }
}
