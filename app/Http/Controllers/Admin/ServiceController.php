<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\HandlesMediaUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use HandlesMediaUploads;

    public function index(): View
    {
        $services = Service::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $service = new Service([
            'icon' => 'layers',
            'template_style' => 'modern',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => (Service::max('sort_order') ?? 0) + 1,
            'highlights' => [
                ['label' => 'Delivery SLA', 'value' => 'Guaranteed'],
                ['label' => 'Support', 'value' => 'Dedicated Team'],
            ],
            'features' => [
                ['title' => '', 'description' => ''],
            ],
            'process_steps' => [
                ['step' => '01', 'title' => 'Discovery', 'description' => ''],
                ['step' => '02', 'title' => 'Implementation', 'description' => ''],
            ],
            'faqs' => [
                ['question' => '', 'answer' => ''],
            ],
        ]);

        return view('admin.services.form', [
            'service' => $service,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedPayload($request);
        $service = Service::create($data);

        return redirect()
            ->route('admin.services.edit', $service)
            ->with('success', 'Service created! Its dedicated dynamic page is now live.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validatedPayload($request, $service);
        $service->update($data);

        return redirect()
            ->route('admin.services.edit', $service)
            ->with('success', 'Service and individual service view updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }

    private function validatedPayload(Request $request, ?Service $service = null): array
    {
        $slugInput = filled($request->input('slug'))
            ? Str::slug($request->input('slug'))
            : Str::slug($request->input('title', ''));
        $request->merge(['slug' => $slugInput]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => [
                'required',
                'string',
                'max:180',
                Rule::unique('services', 'slug')->ignore($service?->id),
            ],
            'category' => ['nullable', 'string', 'max:100'],
            'badge' => ['nullable', 'string', 'max:60'],
            'icon' => ['required', 'string', 'max:40'],
            'short_description' => ['required', 'string', 'max:600'],
            'card_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'],
            'hero_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'],
            'gallery_uploads.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'],
            'overview_title' => ['nullable', 'string', 'max:255'],
            'overview_content' => ['nullable', 'string', 'max:20000'],
            'template_style' => ['required', 'in:modern,split,immersive'],
            'cta_title' => ['nullable', 'string', 'max:255'],
            'cta_subtitle' => ['nullable', 'string', 'max:600'],
            'cta_button_text' => ['nullable', 'string', 'max:100'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $payload = collect($validated)->except(['card_image', 'hero_image', 'gallery_uploads'])->toArray();
        $payload['is_featured'] = $request->boolean('is_featured');
        $payload['is_active'] = $request->boolean('is_active');
        $payload['sort_order'] = $validated['sort_order'] ?? 0;

        $payload['card_image'] = $this->handleSingleImageInput($request, 'card_image', 'uploads/services', $service?->card_image);
        $payload['hero_image'] = $this->handleSingleImageInput($request, 'hero_image', 'uploads/services', $service?->hero_image);

        // Service-specific gallery images
        $existingGallery = collect($service?->gallery_images ?? [])
            ->reject(fn ($img) => in_array($img, $request->input('remove_gallery_images', []), true))
            ->values()
            ->all();

        if ($request->hasFile('gallery_uploads')) {
            foreach ($request->file('gallery_uploads') as $file) {
                if ($file) {
                    $existingGallery[] = $this->storeUploadedMedia($file, 'uploads/services/gallery');
                }
            }
        }
        $payload['gallery_images'] = $existingGallery;

        // Dynamic JSON sections for individual service views
        $payload['highlights'] = collect($request->input('highlights', []))
            ->filter(fn ($row) => filled($row['label'] ?? null) || filled($row['value'] ?? null))
            ->map(fn ($row) => ['label' => trim($row['label'] ?? ''), 'value' => trim($row['value'] ?? '')])
            ->values()
            ->all();

        $payload['features'] = collect($request->input('features', []))
            ->filter(fn ($row) => filled($row['title'] ?? null))
            ->map(fn ($row) => ['title' => trim($row['title'] ?? ''), 'description' => trim($row['description'] ?? '')])
            ->values()
            ->all();

        $payload['process_steps'] = collect($request->input('process_steps', []))
            ->filter(fn ($row) => filled($row['title'] ?? null))
            ->values()
            ->map(fn ($row, $idx) => [
                'step' => filled($row['step'] ?? null) ? trim($row['step']) : str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'title' => trim($row['title'] ?? ''),
                'description' => trim($row['description'] ?? ''),
            ])
            ->all();

        $payload['faqs'] = collect($request->input('faqs', []))
            ->filter(fn ($row) => filled($row['question'] ?? null) && filled($row['answer'] ?? null))
            ->map(fn ($row) => ['question' => trim($row['question']), 'answer' => trim($row['answer'])])
            ->values()
            ->all();

        return $payload;
    }
}
