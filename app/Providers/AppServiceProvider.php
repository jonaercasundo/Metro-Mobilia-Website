<?php

namespace App\Providers;

use App\Models\PageSection;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer(['components.import.*', 'components.export.*'], function (ViewInstance $view): void {
            $viewParts = explode('.', $view->getName());

            if (count($viewParts) !== 3) {
                return;
            }

            $view->with('pageContent', PageSection::query()
                ->where('division', $viewParts[1])
                ->where('section', $viewParts[2])
                ->first());
        });
    }
}
