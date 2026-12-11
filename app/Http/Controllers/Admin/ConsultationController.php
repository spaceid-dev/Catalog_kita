<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Services\ConsultationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function __construct(private readonly ConsultationService $consultationService) {}

    public function index(): View
    {
        return view('admin.consultations.index', [
            'consultations' => Consultation::latest()->paginate(15),
        ]);
    }

    public function updateStatus(Request $request, Consultation $consultation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai'],
        ]);

        $this->consultationService->updateStatus($consultation, $validated['status']);

        return back()->with('sukses', 'Status konsultasi diperbarui.');
    }

    public function destroy(Consultation $consultation): RedirectResponse
    {
        $this->consultationService->delete($consultation);

        return back()->with('sukses', 'Data konsultasi dihapus.');
    }
}
