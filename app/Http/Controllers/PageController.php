<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function world()
    {
        return view('pages.world', [
            'meta' => [
                'title' => 'The World of Ruwah — RUWAH Fragrances',
                'description' => 'Confidence. Character. Presence. The story, name and philosophy behind RUWAH Fragrances.',
                'canonical' => url('/the-world-of-ruwah'),
                'image' => asset('images/products/ignite.webp'),
                'type' => 'website',
            ],
        ]);
    }

    public function editorial()
    {
        return view('pages.world', [
            'meta' => [
                'title' => 'Editorial — Scent Stories | RUWAH Fragrances',
                'description' => 'Scent Stories and fragrance education from RUWAH Fragrances.',
                'canonical' => url('/editorial'),
                'image' => asset('images/products/ignite.webp'),
                'type' => 'website',
            ],
        ]);
    }

    public function connect()
    {
        return view('pages.connect', [
            'meta' => [
                'title' => 'Connect — RUWAH Fragrances',
                'description' => 'Contact RUWAH Fragrances for product, wholesale or order enquiries.',
                'canonical' => url('/connect'),
                'image' => asset('images/brand/ruwah-logo.svg'),
                'type' => 'website',
            ],
        ]);
    }
}
