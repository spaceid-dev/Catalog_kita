<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SiteSetting;
use App\Services\LandingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(private readonly LandingService $landingService) {}

    public function index(): View
    {
        return view('welcome', $this->landingService->getLandingData());
    }

    public function service(string $slug): View
    {
        $service = Service::aktif()->where('slug', $slug)->firstOrFail();

        return view('landing.service-detail', [
            'service' => $service,
            'otherServices' => Service::aktif()->where('id', '!=', $service->id)->take(4)->get(),
            'settings' => SiteSetting::allCached(),
        ]);
    }

    public function gallery(Request $request): View
    {
        $category = $request->string('kategori')->trim()->toString() ?: null;

        return view('landing.gallery', $this->landingService->getGalleryPageData($category));
    }
}
