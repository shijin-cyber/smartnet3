<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $page = Page::forSlug('home');
        $services = Service::active()->where('is_featured', true)->take(6)->get();
        if ($services->isEmpty()) {
            $services = Service::active()->take(6)->get();
        }

        $galleryItems = GalleryItem::active()->where('is_featured', true)->take(6)->get();
        if ($galleryItems->isEmpty()) {
            $galleryItems = GalleryItem::active()->take(6)->get();
        }

        $testimonials = Testimonial::active()->where('is_featured', true)->take(3)->get();

        return view('frontend.home', compact('page', 'services', 'galleryItems', 'testimonials'));
    }

    public function about(): View
    {
        $page = Page::forSlug('about');
        $team = TeamMember::active()->get();
        $testimonials = Testimonial::active()->take(3)->get();

        return view('frontend.about', compact('page', 'team', 'testimonials'));
    }

    public function services(Request $request): View
    {
        $page = Page::forSlug('services');
        $categories = Service::active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        $selectedCategory = $request->query('category');
        $query = Service::active();

        if ($selectedCategory && $selectedCategory !== 'all') {
            $query->where('category', $selectedCategory);
        }

        $services = $query->get();

        return view('frontend.services.index', compact('page', 'services', 'categories', 'selectedCategory'));
    }

    public function serviceDetail(string $slug): View
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedServices = Service::active()
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        return view('frontend.services.show', compact('service', 'relatedServices'));
    }

    public function gallery(Request $request): View
    {
        $page = Page::forSlug('gallery');
        $categories = GalleryItem::active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        $selectedCategory = $request->query('category');
        $query = GalleryItem::active();

        if ($selectedCategory && $selectedCategory !== 'all') {
            $query->where('category', $selectedCategory);
        }

        $items = $query->get();

        return view('frontend.gallery', compact('page', 'items', 'categories', 'selectedCategory'));
    }

    public function contact(Request $request): View
    {
        $page = Page::forSlug('contact');
        $services = Service::active()->get();
        $preselectedServiceId = $request->query('service');

        return view('frontend.contact', compact('page', 'services', 'preselectedServiceId'));
    }

    public function submitInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'service_id' => ['nullable', 'exists:services,id'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['status'] = 'new';

        Inquiry::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you! Your inquiry has been received. Our team will get back to you shortly.');
    }
}
