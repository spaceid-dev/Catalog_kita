<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Models\Service;
use App\Services\ServiceItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private readonly ServiceItemService $serviceItemService) {}

    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::orderBy('urutan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service(['is_aktif' => true, 'urutan' => 0])]);
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        try {
            $this->serviceItemService->create($request->validated(), $request->file('gambar'));
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
        }

        return redirect()->route('admin.services.index')->with('sukses', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', ['service' => $service]);
    }

    public function update(StoreServiceRequest $request, Service $service): RedirectResponse
    {
        try {
            $this->serviceItemService->update($service, $request->validated(), $request->file('gambar'));
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
        }

        return redirect()->route('admin.services.index')->with('sukses', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->serviceItemService->delete($service);

        return redirect()->route('admin.services.index')->with('sukses', 'Layanan berhasil dihapus.');
    }
}
