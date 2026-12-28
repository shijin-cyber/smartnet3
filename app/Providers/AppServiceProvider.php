<?php

namespace App\Providers;

use App\Models\Inquiry;
use App\Models\NavigationItem;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (! $this->app->runningInConsole() && request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            $settings = SiteSetting::allKeyed();

            $view->with([
                'siteSettings' => $settings,
                'headerNav' => Schema::hasTable('navigation_items')
                    ? NavigationItem::location('header')->get()
                    : collect(),
                'footerQuickNav' => Schema::hasTable('navigation_items')
                    ? NavigationItem::location('footer_quick')->get()
                    : collect(),
                'footerLegalNav' => Schema::hasTable('navigation_items')
                    ? NavigationItem::location('footer_legal')->get()
                    : collect(),
                'navServices' => Schema::hasTable('services')
                    ? Service::active()->take(6)->get()
                    : collect(),
                'unreadInquiriesCount' => Schema::hasTable('inquiries')
                    ? Inquiry::where('status', 'new')->count()
                    : 0,
            ]);
        });
    }
}
