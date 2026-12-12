<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use App\Services\ShowroomService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('layouts.app', function ($view) {
            $view->with('globalCart', app(CartService::class)->summary());
            $view->with('navCollections', $this->navCollections());
        });
    }

    /**
     * The owner-approved collection filters used by the header and mobile menu.
     * Vintage Series remains source evidence only (v1.4).
     *
     * @return Collection<int, array{slug: string, label: string, count: int}>
     */
    private function navCollections(): Collection
    {
        $counts = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->pluck('products_count', 'slug');

        return collect(ShowroomService::filterDefinitions())
            ->whereNotNull('category')
            ->map(fn (array $filter) => [
                'slug' => $filter['slug'],
                'label' => $filter['label'],
                'count' => (int) ($counts[$filter['category']] ?? 0),
            ])
            ->values();
    }
}
