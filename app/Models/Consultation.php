<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasUuids;

    protected $table = 'konsultasi';

    protected $fillable = [
        'nama',
        'whatsapp',
        'jenis_acara',
        'estimasi_peserta',
        'catatan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'estimasi_peserta' => 'integer',
        ];
    }
}
