<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogItem;
use App\Models\Consultation;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'services' => Service::count(),
                'catalogs' => CatalogItem::count(),
                'galleries' => Gallery::count(),
                'partners' => Partner::count(),
                'consultations_new' => Consultation::where('status', 'baru')->count(),
            ],
            'recentConsultations' => Consultation::latest()->take(4)->get(),
            'recentCatalogs' => CatalogItem::aktif()->take(2)->get(),
            'featuredGallery' => Gallery::aktif()->first(),
        ]);
    }
}
