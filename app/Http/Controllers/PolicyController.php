<?php

namespace App\Http\Controllers;

class PolicyController extends Controller
{
    public function show(string $slug)
    {
        $pages = config('policies.pages', []);
        abort_unless(isset($pages[$slug]), 404);

        $policy = $pages[$slug];
        $menu = config('policies.menu', []);

        return view('policies.show', [
            'slug' => $slug,
            'policy' => $policy,
            'menu' => $menu,
            'meta' => [
                'title' => $policy['title'].' — RUWAH Fragrances',
                'description' => $policy['title'].' for RUWAH Fragrances.',
                'canonical' => url('/policies/'.$slug),
                'image' => asset('images/brand/ruwah-logo.svg'),
                'type' => 'website',
            ],
        ]);
    }
}
