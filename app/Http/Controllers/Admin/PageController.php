<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\HandlesMediaUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use HandlesMediaUploads;

    public function index(): View
    {
        $pages = Page::orderBy('id')->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'hero_badge' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'hero_cta_text' => ['nullable', 'string', 'max:100'],
            'hero_cta_url' => ['nullable', 'string', 'max:255'],
            'hero_secondary_cta_text' => ['nullable', 'string', 'max:100'],
            'hero_secondary_cta_url' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'],
            'section_1_title' => ['nullable', 'string', 'max:255'],
            'section_1_subtitle' => ['nullable', 'string', 'max:255'],
            'section_1_content' => ['nullable', 'string', 'max:10000'],
            'section_1_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'],
            'section_2_title' => ['nullable', 'string', 'max:255'],
            'section_2_subtitle' => ['nullable', 'string', 'max:255'],
            'section_2_content' => ['nullable', 'string', 'max:10000'],
            'section_2_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'],
        ]);

        $data = collect($validated)->except(['hero_image', 'section_1_image', 'section_2_image'])->toArray();
        $data['hero_image'] = $this->handleSingleImageInput($request, 'hero_image', 'uploads/pages', $page->hero_image);
        $data['section_1_image'] = $this->handleSingleImageInput($request, 'section_1_image', 'uploads/pages', $page->section_1_image);
        $data['section_2_image'] = $this->handleSingleImageInput($request, 'section_2_image', 'uploads/pages', $page->section_2_image);

        // Page-specific structured extra_data
        $extra = $page->extra_data ?? [];
        if ($page->slug === 'home') {
            $stats = [];
            foreach ($request->input('stats', []) as $stat) {
                if (filled($stat['value'] ?? null) || filled($stat['label'] ?? null)) {
                    $stats[] = [
                        'value' => $stat['value'] ?? '',
                        'label' => $stat['label'] ?? '',
                    ];
                }
            }
            $pillars = [];
            foreach ($request->input('pillars', []) as $pillar) {
                if (filled($pillar['title'] ?? null)) {
                    $pillars[] = [
                        'title' => $pillar['title'] ?? '',
                        'description' => $pillar['description'] ?? '',
                    ];
                }
            }
            $extra['stats'] = $stats;
            $extra['pillars'] = $pillars;
            $extra['services_heading'] = $request->input('services_heading', $extra['services_heading'] ?? '');
            $extra['services_subheading'] = $request->input('services_subheading', $extra['services_subheading'] ?? '');
        } elseif ($page->slug === 'about') {
            $extra['mission'] = $request->input('mission', '');
            $extra['vision'] = $request->input('vision', '');
            $values = [];
            foreach ($request->input('values', []) as $val) {
                if (filled($val['title'] ?? null)) {
                    $values[] = [
                        'title' => $val['title'] ?? '',
                        'description' => $val['description'] ?? '',
                    ];
                }
            }
            $extra['values'] = $values;
        } elseif ($page->slug === 'services') {
            $extra['process_banner_title'] = $request->input('process_banner_title', '');
            $extra['process_banner_subtitle'] = $request->input('process_banner_subtitle', '');
        } elseif ($page->slug === 'contact') {
            $extra['response_sla'] = $request->input('response_sla', '');
        }

        $data['extra_data'] = $extra;
        $page->update($data);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', "{$page->title} page content and images updated successfully.");
    }
}
