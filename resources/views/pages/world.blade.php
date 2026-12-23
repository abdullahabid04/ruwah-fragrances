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
                <p class="eyebrow">THE WORLD OF RUWAH</p>
                <h1>A World Beyond Fragrance.</h1>
                <p class="world-hero__lead">Some impressions are made before a single word is spoken.</p>
            </div>
        </section>

        <div class="page-shell page-shell--narrow world-story">
            <section class="world-section" aria-labelledby="world-about">
                <p class="eyebrow">About Ruwah</p>
                <h2 id="world-about">The Art of Fine Perfumery, Within Reach.</h2>
                <p>RUWAH was founded on a belief that the art of fine perfumery should be within everyone's reach. We believe fine perfumery should bring together quality, character, and affordability — without compromise.</p>
                <p>Inspired by the Arabic word Rūḥ (روح), meaning soul or spirit, RUWAH is more than a fragrance brand. It's about the emotions you evoke, the memories you create, and the invisible signature you leave behind.</p>
                <p>Every composition reflects our passion for refined fragrances and our commitment to making them part of everyday life.</p>
                <p>Our mission is simple: to make every scent meaningful, every moment memorable, and every presence unforgettable.</p>
                <p class="world-signature">RUWAH Fragrances. Presence, Refined.</p>
            </section>

            <section class="world-section world-founder glass-card" aria-labelledby="world-founder">
                <p class="eyebrow">Meet the Founder</p>
                <h2 id="world-founder">Shuja ur Rehman</h2>
                <p class="world-founder__lead">Behind every fragrance is a vision. Behind RUWAH is a belief in the power of presence.</p>
                <p>For Shuja ur Rehman, RUWAH began with a fascination for fragrances and a desire to make fine perfumery more accessible. What started as a personal passion grew into a vision to create a brand where craftsmanship, individuality, and affordability could exist together.</p>
                <p>His approach has always been guided by one principle: a fragrance should be remembered for how it makes you feel, not how much it costs.</p>
                <p>With a focus on thoughtful compositions, distinctive collections, and meaningful customer experiences, Shuja continues to shape RUWAH with an unwavering commitment to quality and authenticity.</p>
                <p>Today, his vision remains at the heart of everything RUWAH creates — building more than a fragrance brand, but a community that believes every individual deserves a signature of their own.</p>
                <p class="world-founder__closing">His vision is simple: create fragrances that speak without words and leave a presence that lasts.</p>
            </section>

            <section class="world-section" aria-labelledby="world-difference">
                <p class="eyebrow">The RUWAH Difference</p>
                <h2 id="world-difference">Crafted for Presence.</h2>
                <div class="world-grid-2">
                    <article class="world-pillar">
                        <h3>Crafted with Intention</h3>
                        <p>Every fragrance is thoughtfully selected and composed to deliver a refined scent experience, with quality at the heart of every creation.</p>
                    </article>
                    <article class="world-pillar">
                        <h3>Made to Leave an Impression</h3>
                        <p>From the first impression to the lingering notes, we believe a great fragrance should become part of your signature.</p>
                    </article>
                    <article class="world-pillar">
                        <h3>Luxury Within Reach</h3>
                        <p>We bring the experience of fine perfumery closer to everyday life, without making quality feel out of reach.</p>
                    </article>
                    <article class="world-pillar">
                        <h3>More Than a Fragrance</h3>
                        <p>We believe fragrance brings people together. Every interaction, every customer, and every story is part of what makes RUWAH.</p>
                    </article>
                </div>
            </section>

            <blockquote class="world-quote world-quote--gold">
                <p class="world-quote__statement">A fragrance is more than what you wear.<br>It is part of what you leave behind.</p>
            </blockquote>

            <section class="world-section" aria-labelledby="world-presence">
                <p class="eyebrow">Community &amp; Journey</p>
                <h2 id="world-presence">A Growing Presence, One Impression at a Time</h2>
                <p>What started as a vision is gradually finding its place in the hearts of fragrance lovers.</p>
                <p>From university campuses to pop-up experiences across Lahore, RUWAH continues to connect with a community that appreciates individuality, quality, and the art of smelling good.</p>
                <div class="world-grid-3">
                    <article class="world-pillar">
                        <h3>Growing Through Word of Mouth</h3>
                        <p>Building recognition through genuine customer experiences and recommendations.</p>
                    </article>
                    <article class="world-pillar">
                        <h3>Connecting with the Next Generation</h3>
                        <p>Finding a home among university students and young fragrance enthusiasts.</p>
                    </article>
                    <article class="world-pillar">
                        <h3>Every Pop-Up, A New Story</h3>
                        <p>Taking RUWAH beyond the bottle and meeting our community face to face.</p>
                    </article>
                </div>
                <p class="world-section__outro">Our journey is just beginning. Every fragrance shared, every connection made, and every impression left brings us one step closer to the vision.</p>
            </section>

            <section class="world-section" aria-labelledby="world-beliefs">
                <p class="eyebrow">Our Foundation</p>
                <h2 id="world-beliefs">What We Believe In</h2>
                <div class="world-grid-3">
                    <article class="world-belief">
                        <span class="eyebrow">Our Mission</span>
                        <h3>What we create</h3>
                        <p>To make the art of fine perfumery accessible through thoughtfully crafted fragrances that bring quality, character, and individuality into everyday life.</p>
                    </article>
                    <article class="world-belief">
                        <span class="eyebrow">Our Vision</span>
                        <h3>What we aspire to become</h3>
                        <p>To build a fragrance house recognised for its distinctive identity, meaningful creations, and the lasting impressions it leaves wherever the journey takes us.</p>
                    </article>
                    <article class="world-belief">
                        <span class="eyebrow">Our Promise</span>
                        <h3>What customers can always expect</h3>
                        <p>To remain committed to quality, consistency, and authenticity — ensuring every RUWAH fragrance carries the same care, character, and attention to detail.</p>
                    </article>
                </div>
            </section>

            <div class="world-actions">
                <a href="{{ route('collections.index') }}" class="btn-ruwah btn-ruwah--solid">Explore Collections</a>
                <a href="{{ route('showroom') }}" class="btn-ruwah btn-ruwah--outline">Enter the Showroom</a>
            </div>
        </div>
    </main>
@endsection
