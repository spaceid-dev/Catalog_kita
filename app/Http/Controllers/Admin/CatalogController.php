<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCatalogRequest;
use App\Models\CatalogItem;
use App\Services\CatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(private readonly CatalogService $catalogService) {}

    public function index(): View
    {
        return view('admin.catalogs.index', [
            'catalogs' => CatalogItem::orderBy('urutan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.catalogs.form', ['catalog' => new CatalogItem(['is_aktif' => true, 'urutan' => 0])]);
    }

    public function store(StoreCatalogRequest $request): RedirectResponse
    {
        try {
            $this->catalogService->create($request->validated(), $request->file('gambar'));
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
        }

        return redirect()->route('admin.catalogs.index')->with('sukses', 'Item katalog berhasil ditambahkan.');
    }

    public function edit(CatalogItem $catalog): View
    {
        return view('admin.catalogs.form', ['catalog' => $catalog]);
    }

    public function update(StoreCatalogRequest $request, CatalogItem $catalog): RedirectResponse
    {
        try {
            $this->catalogService->update($catalog, $request->validated(), $request->file('gambar'));
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
        }

        return redirect()->route('admin.catalogs.index')->with('sukses', 'Item katalog berhasil diperbarui.');
    }

    public function destroy(CatalogItem $catalog): RedirectResponse
    {
        $this->catalogService->delete($catalog);

        return redirect()->route('admin.catalogs.index')->with('sukses', 'Item katalog berhasil dihapus.');
    }
}
