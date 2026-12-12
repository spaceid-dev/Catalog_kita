<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePartnerRequest;
use App\Models\Partner;
use App\Services\PartnerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function __construct(private readonly PartnerService $partnerService) {}

    public function index(): View
    {
        return view('admin.partners.index', [
            'partners' => Partner::orderBy('urutan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.partners.form', ['partner' => new Partner(['is_aktif' => true, 'arah_gerak' => 'kiri', 'urutan' => 0])]);
    }

    public function store(StorePartnerRequest $request): RedirectResponse
    {
        try {
            $this->partnerService->create($request->validated(), $request->file('logo'));
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
        }

        return redirect()->route('admin.partners.index')->with('sukses', 'Mitra berhasil ditambahkan.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.partners.form', ['partner' => $partner]);
    }

    public function update(StorePartnerRequest $request, Partner $partner): RedirectResponse
    {
        try {
            $this->partnerService->update($partner, $request->validated(), $request->file('logo'));
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
        }

        return redirect()->route('admin.partners.index')->with('sukses', 'Mitra berhasil diperbarui.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $this->partnerService->delete($partner);

        return redirect()->route('admin.partners.index')->with('sukses', 'Mitra berhasil dihapus.');
    }
}
