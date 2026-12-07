<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('elements.sidebar', function ($view) {
            $view->with([
                'shopCategories' => Category::where('visible', true)->orderBy('name')->get(),
                'shopBrands' => Brand::where('visible', true)->orderBy('name')->get(),
            ]);
        });
    }
}
