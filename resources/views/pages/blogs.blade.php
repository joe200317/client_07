@extends('layouts.app')

@section('title', 'Mind Training Blog | Focus, Clarity & Excellence Insights')

@section('meta_description', 'Practical insights on focus, clarity, memory, learning habits and personal excellence from Mind Training.')

@section('meta_keywords', 'mind training blog, focus tips, clarity, memory techniques, personal excellence')

@push('styles')
    @vite('resources/css/pages/blogs.css')
@endpush

@section('content')
    <x-layout.navbar />

    @php
        $topics = [
            ['Focus', 'Attention you can return to during real workdays.'],
            ['Memory', 'Methods that help ideas stick and come back when needed.'],
            ['Learning', 'Study rhythms that feel structured and doable.'],
            ['Habits', 'Small routines that support steady everyday growth.'],
            ['Clarity', 'Calmer thinking for decisions under pressure.'],
            ['Teams', 'Shared practices for clearer workplace focus.'],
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
                    <span>Blogs</span>
                </nav>

                <div class="blogs-hero__grid">
                    <div class="blogs-hero__copy">
                        <div class="blogs-hero__top">
                            <span class="blogs-hero__badge">Insights</span>
                            <div class="blogs-hero__chips" role="list">
                                <span role="listitem">Same-day tools</span>
                                <span role="listitem">Short reads</span>
                                <span role="listitem">Real practice</span>
                            </div>
                        </div>

                        <h1 id="blogs-hero-title">
                            Practical ideas for
                            <span class="text-warm-gradient">focus, memory and learning.</span>
                        </h1>
                        <p class="blogs-hero__lead">
                            Short notes you can apply the same day — written for individuals, teams and leaders.
                        </p>

                        <div class="blogs-hero__actions">
                            <a href="#articles" class="btn btn-primary">Explore articles <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('programs') }}" class="btn btn-outline">View programs</a>
                        </div>

                        <ul class="blogs-hero__proof" aria-label="What you’ll find">
                            <li><strong>Focus</strong><span>Attention you can return to</span></li>
                            <li><strong>Memory</strong><span>Methods that stick</span></li>
                            <li><strong>Habits</strong><span>Routines that feel doable</span></li>
                        </ul>
                    </div>

                    <aside class="blogs-hero__board" aria-label="Journal topics">
                        <header class="blogs-hero__board-head">
                            <p class="blogs-hero__board-kicker">This week’s shelf</p>
                            <h2>Topics we write about</h2>
                        </header>

                        <div class="blogs-hero__topics">
                            @foreach (array_slice($topics, 0, 4) as $index => $topic)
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
                            <strong>Micro-read tip</strong>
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
                        <p class="section-kicker">Explore the journal</p>
                        <h2>Ideas for clearer focus and <span class="text-warm-gradient">meaningful growth</span></h2>
                    </div>
                    <p>Browse practical notes on attention, memory and everyday learning — ready when new stories publish.</p>
                </header>

                <div class="blogs-rail reveal" aria-label="Article themes">
                    <span>Focus</span>
                    <span>Memory</span>
                    <span>Learning rhythm</span>
                    <span>Workplace clarity</span>
                </div>

                <div class="blogs-grid reveal">
                    @foreach ($displayPosts as $post)
                        <article class="blog-card" id="article-{{ $post->id }}">
                            <div class="blog-card__media" aria-hidden="true">
                                @if ($post->cover_image_url)
                                    <img src="{{ $post->cover_image_url }}" alt="" width="420" height="240" loading="lazy">
                                @else
                                    <div class="blog-card__fallback">
                                        <span>{{ mb_strtoupper(mb_substr($post->category ?: 'MT', 0, 1)) }}</span>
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
                                <p class="blog-card__meta">Upcoming</p>
                                <h3>More blogs coming soon</h3>
                                <p>Thoughtful notes on focus, memory and learning habits will appear here as new stories are published.</p>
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
                        <p class="section-kicker">Today’s practice</p>
                        <h2>One minute of <span class="text-warm-gradient">clear attention</span></h2>
                        <p>Choose one task. Place both feet on the ground. Begin again whenever your attention wanders.</p>
                        <div class="blogs-practice__tags">
                            <span>1 minute</span>
                            <span>Desk-friendly</span>
                            <span>Repeatable</span>
                        </div>
                    </div>
                    <div class="blogs-practice__action">
                        <span class="blogs-practice__day">START SMALL</span>
                        <a href="{{ route('programs') }}" class="btn btn-primary">Explore practical programs <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Take one idea further"
            title="Turn a little insight into a daily practice."
            description="Explore practical ways to bring mind training into your learning, work and everyday routines."
            button-text="Explore programs"
            :button-url="route('programs')"
        />
    </main>

    <x-layout.footer />
@endsection
