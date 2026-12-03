@extends('layouts.app')

@section('title', 'Blog | Simple Lessons for Everyday Growth | Mrs. Anita Anand Dhumal')

@section('meta_description', 'Explore thoughts on confidence, habits, relationships and personal goals. Find practical ideas you can use in your daily life.')

@section('meta_keywords', 'blog, confidence, habits, personal goals, Anita Anand Dhumal, everyday growth')

@push('styles')
    @vite('resources/css/pages/blogs.css')
@endpush

@section('content')
    <x-layout.navbar />

    @php
        $topics = [
            ['Needs', 'How to Stop Putting Your Needs Last'],
            ['Habits', 'Small Habits That Support Your Goals'],
            ['Courage', 'Taking Your First Step Despite Fear'],
            ['Balance', 'Caring for yourself while caring for others.'],
            ['Confidence', 'Simple ways to build self-respect.'],
            ['Clarity', 'Making thoughtful decisions every day.'],
        ];
        $displayPosts = $posts->values();
        $showComingSoon = $displayPosts->count() <= 3;
    @endphp

    <main class="blogs-page">
        <section class="blogs-hero" aria-labelledby="blogs-hero-title">
            <div class="blogs-hero__bg" aria-hidden="true">
                <span class="blogs-hero__mesh"></span>
                <span class="blogs-hero__orb blogs-hero__orb--a"></span>
                <span class="blogs-hero__orb blogs-hero__orb--b"></span>
            </div>
            <x-home.leaf class="blogs-leaf blogs-leaf--hero-left float-slow" />
            <x-home.leaf class="blogs-leaf blogs-leaf--hero-right float-slow-alt" />

            <div class="section-container blogs-hero__shell">
                <nav class="blogs-hero__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Blog</span>
                </nav>

                <div class="blogs-hero__grid">
                    <div class="blogs-hero__copy">
                        <div class="blogs-hero__top">
                            <span class="blogs-hero__badge">Blog</span>
                            <div class="blogs-hero__chips" role="list">
                                <span role="listitem">Confidence</span>
                                <span role="listitem">Habits</span>
                                <span role="listitem">Goals</span>
                            </div>
                        </div>

                        <h1 id="blogs-hero-title">
                            Simple Lessons for
                            <span class="text-warm-gradient">Everyday Growth</span>
                        </h1>
                        <p class="blogs-hero__lead">
                            Explore thoughts on confidence, habits, relationships and personal goals.
                            Find practical ideas you can use in your daily life.
                        </p>

                        <div class="blogs-hero__actions">
                            <a href="#articles" class="btn btn-primary">Explore articles <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('programs') }}" class="btn btn-outline">Explore Programs</a>
                        </div>

                        <ul class="blogs-hero__proof" aria-label="What you’ll find">
                            <li><strong>Confidence</strong><span>Self-belief in daily life</span></li>
                            <li><strong>Habits</strong><span>Small steps that support goals</span></li>
                            <li><strong>Courage</strong><span>First steps despite fear</span></li>
                        </ul>
                    </div>

                    <aside class="blogs-hero__board" aria-label="Suggested topics">
                        <header class="blogs-hero__board-head">
                            <p class="blogs-hero__board-kicker">Suggested Topics</p>
                            <h2>Ideas to begin with</h2>
                        </header>

                        <div class="blogs-hero__topics">
                            @foreach (array_slice($topics, 0, 3) as $index => $topic)
                                <article>
                                    <span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <strong>{{ $topic[0] }}</strong>
                                        <p>{{ $topic[1] }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="blogs-hero__note">
                            <strong>A simple practice</strong>
                            <p>Pick one idea. Try it once today. Keep what helps.</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="blogs-explore section-pad" id="articles">
            <div class="blogs-section-glow" aria-hidden="true">
                <span class="blogs-section-glow__mesh"></span>
                <span class="blogs-section-glow__orb blogs-section-glow__orb--a"></span>
                <span class="blogs-section-glow__orb blogs-section-glow__orb--b"></span>
            </div>
            <x-home.leaf class="blogs-leaf blogs-leaf--explore float-slow" />

            <div class="section-container">
                <header class="blogs-section-head reveal">
                    <span class="blogs-float-dot blogs-float-dot--a" aria-hidden="true"></span>
                    <span class="blogs-float-dot blogs-float-dot--b" aria-hidden="true"></span>
                    <div>
                        <p class="section-kicker">Explore the blog</p>
                        <h2>Practical ideas for <span class="text-warm-gradient">daily life</span></h2>
                    </div>
                    <p>Articles on confidence, habits, relationships and personal goals will appear here as they are published.</p>
                </header>

                <div class="blogs-rail reveal" aria-label="Article themes">
                    <span>Confidence</span>
                    <span>Habits</span>
                    <span>Relationships</span>
                    <span>Personal goals</span>
                </div>

                <div class="blogs-grid reveal">
                    @foreach ($displayPosts as $post)
                        <article class="blog-card" id="article-{{ $post->id }}">
                            <div class="blog-card__media" aria-hidden="true">
                                @if ($post->cover_image_url)
                                    <img src="{{ $post->cover_image_url }}" alt="" width="420" height="240" loading="lazy">
                                @else
                                    <div class="blog-card__fallback">
                                        <span>{{ mb_strtoupper(mb_substr($post->category ?: 'AA', 0, 1)) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="blog-card__copy">
                                <p class="blog-card__meta">
                                    {{ $post->category ?: 'Insight' }}
                                    @if ($post->reading_time)
                                        · {{ $post->reading_time }}
                                    @endif
                                </p>
                                <h3>{{ $post->title }}</h3>
                                <p>{{ $post->excerpt }}</p>
                            </div>
                        </article>
                    @endforeach

                    @if ($showComingSoon)
                        <article class="blog-card blog-card--coming">
                            <div class="blog-card__media" aria-hidden="true">
                                <div class="blog-card__fallback">
                                    <span>✦</span>
                                </div>
                            </div>
                            <div class="blog-card__copy">
                                <p class="blog-card__meta">Suggested</p>
                                <h3>How to Stop Putting Your Needs Last</h3>
                                <p>More simple lessons for everyday growth will appear here as new articles are published.</p>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>

        <section class="blogs-practice section-pad">
            <div class="blogs-section-glow blogs-section-glow--soft" aria-hidden="true">
                <span class="blogs-section-glow__mesh"></span>
                <span class="blogs-section-glow__orb blogs-section-glow__orb--c"></span>
            </div>
            <x-home.leaf class="blogs-leaf blogs-leaf--practice float-slow-alt" />
            <div class="section-container">
                <div class="blogs-practice__panel reveal">
                    <div class="blogs-practice__copy">
                        <p class="section-kicker">Suggested Topics</p>
                        <h2>Small habits that support your <span class="text-warm-gradient">goals</span></h2>
                        <p>Taking your first step despite fear begins with one clear, kind action today.</p>
                        <div class="blogs-practice__tags">
                            <span>Needs</span>
                            <span>Habits</span>
                            <span>Courage</span>
                        </div>
                    </div>
                    <div class="blogs-practice__action">
                        <span class="blogs-practice__day">START SMALL</span>
                        <a href="{{ route('programs') }}" class="btn btn-primary">Explore Programs <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Take one idea further"
            title="Turn a simple lesson into daily growth."
            description="Explore programs or book a session to bring these ideas into your everyday life."
            button-text="Explore Programs"
            :button-url="route('programs')"
            :highlights="['Confidence', 'Habits', 'Goals', 'Courage']"
        />
    </main>

    <x-layout.footer />
@endsection
