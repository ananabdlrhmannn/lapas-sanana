<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class NavigationComposer
{
    public function compose(View $view): void
    {
        $menu = Cache::remember('nav_pages', 600, function () {
            try {
                return Page::where('is_published', true)->where('menu_group', '!=', 'none')
                    ->orderBy('sort_order')->orderBy('title')
                    ->get(['title', 'slug', 'menu_group', 'external_url'])
                    ->groupBy('menu_group');
            } catch (\Throwable) {
                return collect();
            }
        });
        $categories = Cache::remember('nav_categories', 600, function () {
            try {
                return Category::whereHas('news', fn ($q) => $q->published())->orderBy('name')->take(8)->get(['name', 'slug']);
            } catch (\Throwable) {
                return collect();
            }
        });
        $view->with(['navPages' => $menu, 'navCategories' => $categories]);
    }
}
