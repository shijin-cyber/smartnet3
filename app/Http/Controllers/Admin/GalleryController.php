<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Support\HandlesMediaUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use HandlesMediaUploads;

    public function index(): View
    {
        $items = GalleryItem::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.gallery.index', compact('items'));
    }

    public function create(): View
    {
        $item = new GalleryItem([
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => (GalleryItem::max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.gallery.form', ['item' => $item, 'isEdit' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'alt_text' => ['nullable', 'string', 'max:180'],
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $path = $this->storeUploadedMedia($request->file('image'), 'uploads/gallery');

        GalleryItem::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'caption' => $validated['caption'] ?? null,
            'alt_text' => $validated['alt_text'] ?? $validated['title'],
            'image_path' => $path,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item added.');
    }

    public function edit(GalleryItem $gallery): View
    {
        return view('admin.gallery.form', ['item' => $gallery, 'isEdit' => true]);
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'alt_text' => ['nullable', 'string', 'max:180'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $imagePath = $gallery->image_path;
        if ($request->hasFile('image')) {
            $imagePath = $this->storeUploadedMedia($request->file('image'), 'uploads/gallery', $gallery->image_path);
        }

        $gallery->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'caption' => $validated['caption'] ?? null,
            'alt_text' => $validated['alt_text'] ?? $validated['title'],
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted.');
    }
}
