<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Services\ConsultationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ConsultationController extends Controller
{
    public function __construct(private readonly ConsultationService $consultationService) {}

    public function store(StoreConsultationRequest $request): JsonResponse|RedirectResponse
    {
        $this->consultationService->create($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Brief terkirim. Tim kami akan segera menghubungi Anda melalui WhatsApp.',
            ], 201);
        }

        return back()->with('konsultasi_sukses', 'Brief terkirim. Tim kami akan segera menghubungi Anda melalui WhatsApp.');
    }
}
