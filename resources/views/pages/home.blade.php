@extends('layouts.app')

@section('title', 'Mind Training | Clarity, Focus & Corporate Mind Wellness')

@section('meta_description', 'Mind Training for individuals and corporates — build clarity, focus, energy and personal excellence with practical mind and memory programs.')

@section('meta_keywords', 'mind training, corporate mind wellness, clarity, focus training, energy, personal excellence, leadership growth')

@push('styles')
    @vite(['resources/css/pages/home.css', 'resources/css/pages/programs.css'])
@endpush

@section('content')
    <x-layout.navbar />

    <main class="home-page">
        <x-home.hero />

        <section class="impact-bar" aria-label="Mind training impact metrics">
            <div class="section-container impact-bar__grid">
                <article class="impact-bar__item">
                    <span class="impact-bar__icon" aria-hidden="true">◎</span>
                    <div>
                        <strong>Focus</strong>
                        <span>Sharper attention in daily work</span>
                    </div>
                </article>
                <article class="impact-bar__item">
                    <span class="impact-bar__icon" aria-hidden="true">◇</span>
                    <div>
                        <strong>Clarity</strong>
                        <span>Clearer thinking under pressure</span>
                    </div>
                </article>
                <article class="impact-bar__item">
                    <span class="impact-bar__icon" aria-hidden="true">✦</span>
                    <div>
                        <strong>Energy</strong>
                        <span>Steadier cognitive stamina</span>
                    </div>
                </article>
                <article class="impact-bar__item">
                    <span class="impact-bar__icon" aria-hidden="true">▲</span>
                    <div>
                        <strong>Excellence</strong>
                        <span>Personal &amp; corporate growth</span>
                    </div>
                </article>
            </div>
        </section>

        <section class="home-programs section-pad" id="featured-programs">
            <div class="home-section-glow" aria-hidden="true">
                <span class="home-section-glow__mesh"></span>
                <span class="home-section-glow__orb home-section-glow__orb--a"></span>
            </div>
            <x-home.leaf class="home-leaf home-leaf--programs float-slow" />
            <div class="section-container">
                <header class="home-section-head reveal">
                    <div>
                        <p class="section-kicker">Featured programs</p>
                        <h2>Training paths built for <span class="text-warm-gradient">real goals</span></h2>
                        <p>Choose a format that fits your team, role, or personal practice.</p>
                    </div>
                    <a href="{{ route('programs') }}" class="editorial-link">All programs <span aria-hidden="true">→</span></a>
                </header>

                <div class="home-rail reveal" aria-label="Program highlights">
                    <span>Live sessions</span>
                    <span>Corporate cohorts</span>
                    <span>1:1 coaching</span>
                    <span>Practical drills</span>
                    <span>Measurable habits</span>
                </div>

                <div class="program-offers-grid home-programs-grid">
                    @foreach ($programs as $program)
                        <x-program-card
                            :program="$program"
                            :index="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                        />
                    @endforeach

                    @if ($programs->count() < 6)
                        <article class="program-offer-card program-offer-card--coming program-offer-card--rich reveal">
                            <div class="program-offer-media">
                                <div class="program-offer-media__fallback" aria-hidden="true"><span>✦</span></div>
                                <span class="program-offer-index">{{ str_pad((string) ($programs->count() + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="program-offer-body">
                                <div class="program-offer-badges"><span>Upcoming</span></div>
                                <h3>Upcoming programs</h3>
                                <p>New learning formats will appear here as they become available.</p>
                                <div class="program-offer-action">
                                    <a href="{{ route('programs') }}" class="program-card-cta">View all programs <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>

        <section class="core-pillars section-pad" id="training-approach">
            <div class="home-section-glow home-section-glow--soft" aria-hidden="true">
                <span class="home-section-glow__mesh"></span>
                <span class="home-section-glow__orb home-section-glow__orb--b"></span>
            </div>
            <x-home.leaf class="home-leaf home-leaf--pillars float-slow-alt" />
            <div class="section-container core-pillars__layout">
                <aside class="core-pillars__summary reveal">
                    <p class="section-kicker">How Mind Training works</p>
                    <h2>Core <span class="text-warm-gradient">cognitive</span> pillars</h2>
                    <p>Three practical stages that turn intention into everyday skill — notice, practise, then perform.</p>
                    <div class="core-pillars__tags">
                        <span>Attention</span>
                        <span>Memory</span>
                        <span>Habits</span>
                    </div>

                    <div class="core-pillars__micro">
                        <span class="core-pillars__micro-label">Today’s micro-practice</span>
                        <strong>One clear target</strong>
                        <p>Pick one meeting or study block. Notice where attention drifts — then return once, without judgment.</p>
                    </div>

                    <a href="{{ route('about') }}" class="editorial-link">Our approach <span aria-hidden="true">→</span></a>
                </aside>

                <ol class="core-timeline reveal">
                    <li>
                        <span class="core-timeline__num">01</span>
                        <div>
                            <h3>Notice</h3>
                            <p>Map how attention, memory and learning show up in your day — then choose one clear target.</p>
                            <div class="core-timeline__pills">
                                <span>Awareness</span>
                                <span>Baseline</span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <span class="core-timeline__num">02</span>
                        <div>
                            <h3>Practise</h3>
                            <p>Apply short, repeatable frameworks in meetings, study blocks and leadership moments.</p>
                            <div class="core-timeline__pills">
                                <span>Drills</span>
                                <span>Frameworks</span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <span class="core-timeline__num">03</span>
                        <div>
                            <h3>Perform</h3>
                            <p>Build durable habits that sustain clarity, energy and excellence across work and life.</p>
                            <div class="core-timeline__pills">
                                <span>Habits</span>
                                <span>Results</span>
                            </div>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section class="stories-section section-pad">
            <div class="home-section-glow" aria-hidden="true">
                <span class="home-section-glow__mesh"></span>
                <span class="home-section-glow__orb home-section-glow__orb--c"></span>
            </div>
            <x-home.leaf class="home-leaf home-leaf--stories float-slow" />
            <div class="section-container">
                <header class="home-section-head home-section-head--center reveal">
                    <p class="section-kicker">Learner stories</p>
                    <h2>Voices from the <span class="text-warm-gradient">practice floor</span></h2>
                    <p>Real reflections from learners, professionals and teams — shared with permission.</p>
                </header>

                <div class="home-rail home-rail--center reveal" aria-label="Story themes">
                    <span>Focus breakthroughs</span>
                    <span>Team energy</span>
                    <span>Study confidence</span>
                    <span>Leadership clarity</span>
                </div>

                <div class="stories-preview reveal">
                    <article class="stories-preview__card">
                        <span class="stories-preview__mark" aria-hidden="true">“</span>
                        <p>A clearer morning start made meetings feel less scattered.</p>
                        <div class="stories-preview__meta">
                            <strong>Focus</strong>
                            <span>Daily practice</span>
                        </div>
                    </article>
                    <article class="stories-preview__card">
                        <span class="stories-preview__mark" aria-hidden="true">“</span>
                        <p>Short clarity checks helped our team decide with less noise.</p>
                        <div class="stories-preview__meta">
                            <strong>Clarity</strong>
                            <span>Team workshops</span>
                        </div>
                    </article>
                    <article class="stories-preview__card">
                        <span class="stories-preview__mark" aria-hidden="true">“</span>
                        <p>Small recovery cues kept energy steadier through long workdays.</p>
                        <div class="stories-preview__meta">
                            <strong>Energy</strong>
                            <span>Workplace rhythm</span>
                        </div>
                    </article>
                </div>

                <div class="stories-note reveal">
                    <span aria-hidden="true">✦</span>
                    <p>Stories stay personal and specific — we share words with permission, never invented.</p>
                    <a href="{{ route('testimonials') }}" class="editorial-link">Visit learner stories <span aria-hidden="true">→</span></a>
                </div>
            </div>

            @if (($homeTestimonials ?? collect())->count() > 2)
                <div class="home-stories-marquee reveal">
                    <x-testimonials.marquee
                        :testimonials="$homeTestimonials"
                        label="Learner stories scrolling horizontally"
                    />
                </div>
            @endif
        </section>

        <section class="insights-section section-pad">
            <div class="home-section-glow home-section-glow--soft" aria-hidden="true">
                <span class="home-section-glow__mesh"></span>
                <span class="home-section-glow__orb home-section-glow__orb--d"></span>
            </div>
            <x-home.leaf class="home-leaf home-leaf--insights float-slow-alt" />
            <div class="section-container">
                <header class="home-section-head reveal">
                    <div>
                        <p class="section-kicker">Latest insights</p>
                        <h2>Ideas you can use <span class="text-warm-gradient">this week</span></h2>
                        <p>Short, practical notes on focus, memory and confident learning.</p>
                    </div>
                    <a href="{{ route('blogs') }}" class="editorial-link">Visit the blog <span aria-hidden="true">→</span></a>
                </header>

                <div class="home-rail reveal" aria-label="Insight topics">
                    <span>Focus</span>
                    <span>Memory</span>
                    <span>Learning rhythm</span>
                    <span>Workplace clarity</span>
                </div>

                <div class="insights-editorial">
                    <article class="insight-feature reveal">
                        <div class="insight-feature__top">
                            <div class="insight-card__badge">Focus</div>
                            <span class="insight-feature__mark" aria-hidden="true">01</span>
                        </div>
                        <h3>Make space for focused moments</h3>
                        <p>Small ways to bring your attention back to the task in front of you — without overhauling your whole day.</p>
                        <div class="insight-feature__meta">
                            <span>3 min read</span>
                            <span>Attention skills</span>
                        </div>
                        <ul class="insight-feature__list">
                            <li>One-task start ritual</li>
                            <li>Gentle return cue</li>
                            <li>End-of-block reflection</li>
                        </ul>
                        <a href="{{ route('blogs') }}" class="editorial-link" aria-label="Read focus and attention insights">Read insight <span aria-hidden="true">→</span></a>
                    </article>
                    <div class="insights-stack">
                        <article class="insight-card reveal">
                            <div class="insight-card__badge">Memory</div>
                            <h3>Remember more by making meaning</h3>
                            <p>Organise ideas so new information is easier to revisit.</p>
                            <a href="{{ route('blogs') }}" class="editorial-link" aria-label="Read memory and recall insights">Read insight <span aria-hidden="true">→</span></a>
                        </article>
                        <article class="insight-card reveal">
                            <div class="insight-card__badge">Learning</div>
                            <h3>Build a routine that feels doable</h3>
                            <p>Start with a simple learning rhythm you can return to.</p>
                            <a href="{{ route('blogs') }}" class="editorial-link" aria-label="Read learning habits insights">Read insight <span aria-hidden="true">→</span></a>
                        </article>
                        <article class="insight-card insight-card--tip reveal">
                            <div class="insight-card__badge">Quick tip</div>
                            <h3>Name one target before you begin</h3>
                            <p>A single sentence of intent makes the next 20 minutes cleaner.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-warm-cta section-pad">
            <x-home.leaf class="home-leaf home-leaf--cta-left float-slow" />
            <x-home.leaf class="home-leaf home-leaf--cta-right float-slow-alt" />
            <div class="section-container">
                <div class="home-warm-cta__panel reveal">
                    <div class="home-warm-cta__copy">
                        <p class="section-kicker">Next step</p>
                        <h2>Ready for sharper <span class="text-warm-gradient">focus</span>?</h2>
                        <p>Book a session or explore programs for individuals and teams.</p>
                    </div>
                    <div class="home-warm-cta__actions">
                        <a href="{{ route('contact') }}" class="btn btn-primary" data-open-session-modal>Book a Session <span aria-hidden="true">↗</span></a>
                        <a href="{{ route('programs') }}" class="btn btn-outline">View programs</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-layout.footer />
@endsection
