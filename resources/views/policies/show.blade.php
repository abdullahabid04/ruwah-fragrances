@extends('layouts.app')

@section('body_class', 'ruwah-page page-policy')
@section('page', 'policy')

@section('content')
    <main class="page-main" id="main-content">
        <div class="page-shell policy-shell">
            <header class="page-heading policy-heading">
                <p class="eyebrow">{{ $policy['eyebrow'] ?? 'RUWAH Policies' }}</p>
                <h1>{{ $policy['title'] }}</h1>
                @if (! empty($policy['updated']))
                    <p class="policy-updated">{{ $policy['updated'] }}</p>
                @endif
            </header>

            <div class="policy-layout">
                <article class="glass-card policy-content">
                    @foreach (($policy['intro'] ?? []) as $paragraph)
                        <p class="policy-intro">{{ $paragraph }}</p>
                    @endforeach

                    @foreach (($policy['sections'] ?? []) as $section)
                        <section class="policy-section">
                            <h2>{{ $section['heading'] }}</h2>

                            @foreach (($section['paragraphs'] ?? []) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach

                            @if (! empty($section['items']))
                                <ul class="policy-list">
                                    @foreach ($section['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            @foreach (($section['after'] ?? []) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach

                            @foreach (($section['subsections'] ?? []) as $sub)
                                <div class="policy-subsection">
                                    <h3>{{ $sub['heading'] }}</h3>
                                    @foreach (($sub['paragraphs'] ?? []) as $paragraph)
                                        <p>{{ $paragraph }}</p>
                                    @endforeach
                                    @if (! empty($sub['items']))
                                        <ul class="policy-list">
                                            @foreach ($sub['items'] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    @foreach (($sub['after'] ?? []) as $paragraph)
                                        <p>{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            @endforeach
                        </section>
                    @endforeach

                    @if (! empty($policy['closing']))
                        <p class="policy-closing">{{ $policy['closing'] }}</p>
                    @endif
                </article>

                <aside class="policy-sidebar" aria-label="All Terms and Policies">
                    <div class="glass-card policy-nav-card">
                        <p class="eyebrow">Terms &amp; Policies</p>
                        <nav class="policy-nav">
                            @foreach ($menu as $itemSlug => $label)
                                <a
                                    href="{{ route('policies.show', $itemSlug) }}"
                                    class="policy-nav__link {{ $itemSlug === $slug ? 'is-current' : '' }}"
                                    @if ($itemSlug === $slug) aria-current="page" @endif
                                >
                                    {{ $label }}
                                </a>
                            @endforeach
                        </nav>
                    </div>
                </aside>
            </div>
        </div>
    </main>
@endsection
