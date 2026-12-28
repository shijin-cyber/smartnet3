<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NavigationController extends Controller
{
    public function index(): View
    {
        $headerItems = NavigationItem::where('location', 'header')->orderBy('sort_order')->orderBy('id')->get();
        $footerQuickItems = NavigationItem::where('location', 'footer_quick')->orderBy('sort_order')->orderBy('id')->get();
        $footerLegalItems = NavigationItem::where('location', 'footer_legal')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.navigation.index', compact('headerItems', 'footerQuickItems', 'footerLegalItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location' => ['required', 'in:header,footer_quick,footer_legal'],
            'label' => ['required', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'open_in_new_tab' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        NavigationItem::create([
            'location' => $validated['location'],
            'label' => $validated['label'],
            'url' => $validated['url'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('admin.navigation.index')->with('success', 'Navigation link added.');
    }

    public function update(Request $request, NavigationItem $navigation): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'open_in_new_tab' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $navigation->update([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.navigation.index')->with('success', 'Navigation link updated.');
    }

    public function destroy(NavigationItem $navigation): RedirectResponse
    {
        $navigation->delete();

        return redirect()->route('admin.navigation.index')->with('success', 'Navigation link deleted.');
    }
}
