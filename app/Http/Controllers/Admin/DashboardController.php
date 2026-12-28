<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'services_total' => Service::count(),
            'services_active' => Service::where('is_active', true)->count(),
            'gallery_total' => GalleryItem::count(),
            'inquiries_new' => Inquiry::where('status', 'new')->count(),
            'inquiries_total' => Inquiry::count(),
            'pages_total' => Page::count(),
            'nav_links' => NavigationItem::where('is_active', true)->count(),
            'team_total' => TeamMember::where('is_active', true)->count(),
            'testimonials_total' => Testimonial::where('is_active', true)->count(),
        ];

        $recentInquiries = Inquiry::with('service')->latest()->take(6)->get();
        $recentServices = Service::orderBy('sort_order')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentServices'));
    }
}
