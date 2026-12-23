@extends('layouts.app')

@section('body_class', 'ruwah-page page-editorial')
@section('page', 'editorial')

@section('content')
    <main class="page-main" id="main-content">
        <div class="editorial-shell">
            <header class="editorial-header">
                <p class="eyebrow">RUWAH Editorial</p>
                <h1>Scent Stories</h1>
                <p class="editorial-header__sub">Notes on sillage, composition, and the quiet craft of wearing fine fragrance.</p>
            </header>

            <div class="editorial-layout">
                <div class="editorial-main">
                    @if ($featured)
                        <article
                            class="editorial-featured"
                            data-editorial-item
                            data-category="{{ $featured['category'] }}"
                            data-tags="{{ implode(',', $featured['tags']) }}"
                        >
                            <a href="{{ route('editorial.show', $featured['slug']) }}" class="editorial-featured__media" aria-label="{{ $featured['title'] }}">
                                <div class="editorial-featured__visual">
                                    <div class="editorial-featured__bottles" aria-hidden="true">
                                        <img src="{{ asset($featured['image']) }}" alt="" width="480" height="480" loading="eager">
                                        @if (!empty($featured['image_secondary']))
                                            <img src="{{ asset($featured['image_secondary']) }}" alt="" width="480" height="480" loading="eager" class="is-secondary">
                                        @endif
                                    </div>
                                    <div class="editorial-featured__graphic">
                                        <span class="editorial-draft-pill">{{ $featured['status_label'] }}</span>
                                        <span class="editorial-featured__kicker">Fragrance Education</span>
                                        <strong class="editorial-featured__banner-title">What is <em>Sillage</em> in Perfume?</strong>
                                        <span class="editorial-featured__banner-sub">Understand the invisible trail of your fragrance</span>
                                        <div class="editorial-featured__pillars" aria-hidden="true">
                                            <span>Projection</span>
                                            <span>Sillage</span>
                                            <span>Longevity</span>
                                        </div>
                                    </div>
                                </div>
                            </a>

                            <div class="editorial-featured__meta">
                                <p class="editorial-card__kicker">
                                    <span>{{ $featured['category_label'] }}</span>
                                    <span aria-hidden="true">·</span>
                                    <span>{{ $featured['published_label'] }}</span>
                                    <span aria-hidden="true">·</span>
                                    <span>{{ $featured['read_time'] }}</span>
                                </p>
                                <h2>
                                    <a href="{{ route('editorial.show', $featured['slug']) }}">{{ $featured['title'] }}</a>
                                </h2>
                                <p class="editorial-featured__excerpt">{{ $featured['excerpt'] }}</p>
                            </div>
                        </article>
                    @endif

                    <section class="editorial-grid" aria-label="Editorial articles" data-editorial-grid>
                        @foreach ($articles as $article)
                            <article
                                class="editorial-card"
                                data-editorial-item
                                data-category="{{ $article['category'] }}"
                                data-tags="{{ implode(',', $article['tags']) }}"
                            >
                                <a href="{{ route('editorial.show', $article['slug']) }}" class="editorial-card__media">
                                    <span class="editorial-draft-pill">{{ $article['status_label'] }}</span>
                                    <img src="{{ asset($article['image']) }}" alt="{{ $article['image_alt'] }}" width="480" height="480" loading="lazy">
                                </a>
                                <div class="editorial-card__body">
                                    <p class="editorial-card__kicker">
                                        <span>{{ $article['category_label'] }}</span>
                                        <span aria-hidden="true">·</span>
                                        <span>{{ $article['read_time'] }}</span>
                                    </p>
                                    <h3>
                                        <a href="{{ route('editorial.show', $article['slug']) }}">{{ $article['title'] }}</a>
                                    </h3>
                                    <p class="editorial-card__excerpt">{{ $article['excerpt'] }}</p>
                                    <div class="editorial-card__tags">
                                        @foreach ($article['tags'] as $tagSlug)
                                            @if (isset($tags[$tagSlug]))
                                                <span class="editorial-card__tag">{{ $tags[$tagSlug] }}</span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <p class="editorial-empty" data-editorial-empty hidden>
                        No editorial stories match that tag or topic yet.
                        <button type="button" class="text-link" data-editorial-reset>Show all stories</button>
                    </p>
                </div>

                <aside class="editorial-sidebar" aria-labelledby="explore-more-heading" data-editorial-explore>
                    <div class="editorial-sidebar__sticky">
                        <h2 id="explore-more-heading" class="editorial-explore__heading">Explore More</h2>

                        <div class="editorial-sidebar__group">
                            <p class="editorial-sidebar__label">Tags</p>
                            <div class="editorial-explore__tags" role="group" aria-label="Filter stories by tag">
                                <button type="button" class="editorial-tag-pill is-active" data-editorial-tag="all" aria-pressed="true">All</button>
                                @foreach ($tags as $slug => $label)
                                    <button type="button" class="editorial-tag-pill" data-editorial-tag="{{ $slug }}" aria-pressed="false">{{ $label }}</button>
                                @endforeach
                            </div>
                        </div>

                        <div class="editorial-sidebar__group">
                            <label class="editorial-sidebar__label" for="editorial-topic-filter">Filter by Topic</label>
                            <div class="editorial-explore__filter">
                                <select id="editorial-topic-filter" data-editorial-category aria-label="Filter stories by topic">
                                    <option value="all">Topic: All</option>
                                    @foreach ($categories as $slug => $label)
                                        <option value="{{ $slug }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
@endsection
