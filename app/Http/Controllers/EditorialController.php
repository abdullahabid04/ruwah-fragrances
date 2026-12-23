<?php

namespace App\Http\Controllers;

class EditorialController extends Controller
{
    public function index()
    {
        $articles = config('editorial.articles', []);
        $featured = collect($articles)->firstWhere('featured', true) ?? ($articles[0] ?? null);
        $gridArticles = collect($articles)
            ->reject(fn (array $item) => $featured && $item['slug'] === $featured['slug'])
            ->values()
            ->all();

        return view('editorial.index', [
            'featured' => $featured,
            'articles' => $gridArticles,
            'categories' => config('editorial.categories', []),
            'tags' => config('editorial.tags', []),
            'meta' => [
                'title' => 'Editorial — Scent Stories | RUWAH Fragrances',
                'description' => 'Scent Stories by RUWAH Fragrances — fragrance education, sillage, olfactive notes, and signature scent guides.',
                'canonical' => url('/editorial'),
                'image' => asset('images/products/ignite.webp'),
                'type' => 'website',
            ],
        ]);
    }

    public function show(string $slug)
    {
        $articles = collect(config('editorial.articles', []));
        $article = $articles->firstWhere('slug', $slug);

        abort_unless($article !== null, 404);

        $related = $articles
            ->reject(fn (array $item) => $item['slug'] === $slug)
            ->take(3)
            ->values()
            ->all();

        return view('editorial.show', [
            'article' => $article,
            'related' => $related,
            'meta' => [
                'title' => $article['short_title'].' — Editorial | RUWAH Fragrances',
                'description' => $article['excerpt'],
                'canonical' => url('/editorial/'.$article['slug']),
                'image' => asset($article['image']),
                'type' => 'article',
            ],
        ]);
    }
}
