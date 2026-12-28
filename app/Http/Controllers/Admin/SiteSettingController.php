<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\HandlesMediaUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    use HandlesMediaUploads;

    private const GROUPS = [
        'brand' => 'Brand & Logos',
        'header' => 'Header & Top Bar',
        'footer' => 'Footer & Socials',
        'contact' => 'Contact Details',
        'theme' => 'Theme & Colors',
        'seo' => 'Global SEO',
    ];

    public function index(string $group = 'brand'): View
    {
        if (! array_key_exists($group, self::GROUPS)) {
            $group = 'brand';
        }

        $settings = SiteSetting::where('group', $group)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.settings.index', [
            'groups' => self::GROUPS,
            'activeGroup' => $group,
            'settings' => $settings,
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        if (! array_key_exists($group, self::GROUPS)) {
            abort(404);
        }

        $settings = SiteSetting::where('group', $group)->get();

        $rules = [];
        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                $rules["settings.{$setting->key}"] = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:4096'];
            } elseif ($setting->type === 'color') {
                $rules["settings.{$setting->key}"] = ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'];
            } elseif ($setting->type === 'url') {
                $rules["settings.{$setting->key}"] = ['nullable', 'string', 'max:500'];
            } else {
                $rules["settings.{$setting->key}"] = ['nullable', 'string', 'max:5000'];
            }
        }

        $request->validate($rules);

        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                if ($request->boolean("remove_{$setting->key}")) {
                    $setting->update(['value' => null]);
                    continue;
                }

                if ($request->hasFile("settings.{$setting->key}")) {
                    $path = $this->storeUploadedMedia(
                        $request->file("settings.{$setting->key}"),
                        'uploads/brand',
                        $setting->value
                    );
                    $setting->update(['value' => $path]);
                }
            } elseif ($setting->type === 'boolean') {
                $val = $request->input("settings.{$setting->key}") ? '1' : '0';
                $setting->update(['value' => $val]);
            } else {
                $val = $request->input("settings.{$setting->key}");
                $setting->update(['value' => $val]);
            }
        }

        SiteSetting::clearCache();

        return redirect()
            ->route('admin.settings.index', $group)
            ->with('success', self::GROUPS[$group].' settings updated successfully.');
    }
}
