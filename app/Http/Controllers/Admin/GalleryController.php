<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGalleryRequest;
use App\Models\Gallery;
use App\Services\GalleryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private readonly GalleryService $galleryService) {}

    public function index(): View
    {
        return view('admin.galleries.index', [
            'galleries' => Gallery::orderBy('urutan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.galleries.form', ['gallery' => new Gallery(['is_aktif' => true, 'urutan' => 0])]);
    }

    public function store(StoreGalleryRequest $request): RedirectResponse
    {
        try {
            $this->galleryService->create(
                $request->validated(),
                $request->file('gambar'),
                $request->file('gambar_tambahan', [])
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
        }

        return redirect()->route('admin.galleries.index')->with('sukses', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', ['gallery' => $gallery]);
    }

    public function update(StoreGalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        try {
            $this->galleryService->update(
                $gallery,
                $request->validated(),
                $request->file('gambar'),
                $request->file('gambar_tambahan', [])
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
        }

        return redirect()->route('admin.galleries.index')->with('sukses', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->galleryService->delete($gallery);

        return redirect()->route('admin.galleries.index')->with('sukses', 'Foto galeri berhasil dihapus.');
    }
}
