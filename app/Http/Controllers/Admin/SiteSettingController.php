<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use App\Services\SiteSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function __construct(private readonly SiteSettingService $siteSettingService) {}

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::pluck('nilai', 'kunci')->toArray(),
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        try {
            $this->siteSettingService->updateBatch(
                $request->validated(),
                $request->file('site_logo'),
                $request->file('bento_gambar')
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['gambar' => $e->getMessage()]);
        }

        return back()->with('sukses', 'Pengaturan situs & logo berhasil disimpan.');
    }
}
