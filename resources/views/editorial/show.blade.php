@extends('layouts.app')

@section('body_class', 'ruwah-page page-editorial-article')
@section('page', 'editorial-article')

@section('content')
    <main class="page-main" id="main-content">
        <article class="page-shell page-shell--narrow editorial-article">
            <a href="{{ route('editorial.index') }}" class="text-link editorial-article__back">← Back to Scent Stories</a>

            <header class="editorial-article__header">
                <div class="editorial-article__badges">
                    <span class="editorial-draft-pill">{{ $article['status_label'] }}</span>
                    <span class="editorial-article__meta">{{ $article['category_label'] }} · {{ $article['read_time'] }}</span>
                </div>
                <h1>{{ $article['title'] }}</h1>
                <p class="editorial-article__lead">{{ $article['excerpt'] }}</p>
            </header>

            <div class="editorial-article__visual">
                <img src="{{ asset($article['image']) }}" alt="{{ $article['image_alt'] }}" width="600" height="600">
            </div>

            <div class="editorial-article__body">
                @foreach ($article['body'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <footer class="editorial-article__footer">
                <a href="{{ route('collections.index') }}" class="btn-ruwah btn-ruwah--solid">Explore RUWAH Collections</a>
                <a href="{{ route('editorial.index') }}" class="btn-ruwah btn-ruwah--outline">More Scent Stories</a>
            </footer>
        </article>
    </main>
@endsection
