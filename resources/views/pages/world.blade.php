@extends('layouts.app')

@section('body_class', 'ruwah-page page-world')
@section('page', 'world')

@section('content')
    <main class="page-main" id="main-content">
        <section class="world-hero">
            <div class="world-hero__media" aria-hidden="true">
                <img src="{{ asset('images/products/ignite.webp') }}" alt="" width="1000" height="1000">
            </div>
            <div class="world-hero__copy">
                <p class="eyebrow">The World of Ruwah</p>
                <h1>Some impressions are made before a single word is spoken.</h1>
                <p class="world-hero__lead">Confidence. Character. Presence.</p>
            </div>
        </section>

        <div class="page-shell page-shell--narrow world-story">
            <section>
                <p class="eyebrow">Our story</p>
                <h2>Quiet presence, lasting impression.</h2>
                <p>RUWAH began with a simple observation. In a world that constantly encourages people to be louder, faster, and more visible, the qualities we admired most were often the quietest. We found ourselves drawn to people who never felt the need to prove themselves, yet were impossible to ignore. Their presence remained long after they had left the room. That idea became the foundation of RUWAH.</p>
            </section>

            <section>
                <p class="eyebrow">The name</p>
                <h2>What does RUWAH mean?</h2>
                <p>RUWAH draws inspiration from the Arabic word “Rūḥ” — often associated with spirit, soul, and essence. We chose this name because fragrance is more than what people smell. It becomes part of how they remember you. An invisible signature that lingers long after the moment has passed.</p>
            </section>

            <section>
                <p class="eyebrow">Why RUWAH</p>
                <h2>Fragrance should begin with identity.</h2>
                <p>The fragrance industry often focuses on notes, ingredients, and comparisons. While those things matter, they are only part of the story. At RUWAH, instead of asking “What does this smell like?” we ask “Who is this for?” Every fragrance is created to reflect a distinct personality rather than simply follow a trend. Through a dedicated process of development and refinement, each scent is held to the same standard of prestige as the identity it is designed to embody.</p>
            </section>

            <section class="world-philosophy">
                <p class="eyebrow">Our philosophy</p>
                <h2>The beliefs that guide us.</h2>
                <ol class="philosophy-list">
                    <li><span>01</span><p>Luxury does not need to shout. True quality speaks through restraint, not volume.</p></li>
                    <li><span>02</span><p>Confidence does not seek validation. Presence is earned through character, not performance.</p></li>
                    <li><span>03</span><p>Fragrance should enhance presence, not replace it. The strongest impressions are often the quietest ones.</p></li>
                </ol>
            </section>

            <blockquote class="world-quote">
                “This is more than a collection of fragrances. It is a reflection of identity.”
                <cite>Presence, Refined — Welcome to the World of RUWAH.</cite>
            </blockquote>

            <a href="{{ route('showroom') }}" class="btn-ruwah btn-ruwah--solid">Enter the showroom</a>
        </div>
    </main>
@endsection
