<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Project;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share all projects with every view so the Header nav dropdown
        // always reflects the live database — no route needs to pass it manually.
        View::composer('*', function ($view) {
            try {
                $view->with('navProjects', Project::orderBy('created_at', 'asc')->get());
                
                // Dynamic Site Settings
                $settings = \App\Models\Setting::all()->pluck('value', 'key');
                $isRTL = app()->getLocale() === 'ar';
                
                $siteTitle = $isRTL ? ($settings['site_title_ar'] ?? 'مؤسسة الإجماع') : ($settings['site_title_en'] ?? 'Ijma Foundation');
                $siteLogo = $settings['site_logo'] ?? 'images/logo/Ijma-logo.png';
                $siteLogoUrl = str_starts_with($siteLogo, 'branding/') ? asset('storage/' . $siteLogo) : asset($siteLogo);
                
                $view->with('siteTitle', $siteTitle);
                $view->with('siteLogoUrl', $siteLogoUrl);
            } catch (\Exception $e) {
                $view->with('navProjects', collect());
                $view->with('siteTitle', 'Ijma Foundation');
                $view->with('siteLogoUrl', asset('images/logo/Ijma-logo.png'));
            }
        });
    }
}

