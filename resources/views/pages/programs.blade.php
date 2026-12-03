@extends('layouts.app')

@section('title', 'Programs | Learn. Practise. Grow. | Mrs. Anita Anand Dhumal')

@section('meta_description', 'Explore personal growth through mind training, self-belief, better habits and clear goals with Mrs. Anita Anand Dhumal.')

@section('meta_keywords', 'programs, mind training, confidence, habits, goals, Anita Anand Dhumal')

@push('styles')
    @vite('resources/css/pages/programs.css')
@endpush

@section('content')
    <x-layout.navbar />

    <main class="programs-page">
        <section class="programs-hero" aria-labelledby="programs-hero-title">
            <div class="programs-hero__bg" aria-hidden="true">
                <span class="programs-hero__mesh"></span>
                <img
                    class="programs-hero__art"
                    src="{{ asset('images/program-hero.jpg') }}"
                    alt=""
                    width="1600"
                    height="900"
                    loading="eager"
                    decoding="async"
                >
                <span class="programs-hero__fade"></span>
            </div>
            <x-home.leaf class="programs-leaf programs-leaf--hero-left float-slow" />

            <div class="section-container programs-hero__shell">
                <nav class="programs-hero__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Programs</span>
                </nav>

                <div class="programs-hero__grid">
                    <div class="programs-hero__copy">
                        <div class="programs-hero__top">
                            <span class="programs-hero__badge">Programs</span>
                            <div class="programs-hero__chips" role="list" aria-label="Program themes">
                                <span role="listitem">Mind training</span>
                                <span role="listitem">Self-belief</span>
                                <span role="listitem">Habits</span>
                                <span role="listitem">Goals</span>
                            </div>
                        </div>

                        <h1 id="programs-hero-title">
                            Learn. Practise.
                            <span class="text-warm-gradient">Grow.</span>
                        </h1>
                        <p class="programs-hero__lead">
                            Explore personal growth through mind training, self-belief, better habits and clear goals.
                            Connect with Mrs. Anita to discuss your needs and learn about available sessions.
                        </p>

                        <div class="programs-hero__actions">
                            <a href="#program-options" class="btn btn-primary">View Focus Areas <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('contact') }}" class="btn btn-outline">Enquire About Sessions</a>
                        </div>

                        <ul class="programs-hero__formats" aria-label="Program formats">
                            <li>
                                <strong>Learn</strong>
                                <span>Understand yourself</span>
                            </li>
                            <li>
                                <strong>Practise</strong>
                                <span>Build better habits</span>
                            </li>
                            <li>
                                <strong>Grow</strong>
                                <span>Take clear action</span>
                            </li>
                        </ul>

                        <div class="programs-hero__promise" aria-label="What sessions support">
                            <article>
                                <strong>Confidence</strong>
                                <span>Build self-respect and belief</span>
                            </article>
                            <article>
                                <strong>Clarity</strong>
                                <span>Make thoughtful decisions</span>
                            </article>
                            <article>
                                <strong>Action</strong>
                                <span>Move towards your dreams</span>
                            </article>
                        </div>
                    </div>

                    <div class="programs-hero__spacer" aria-hidden="true"></div>
                </div>
            </div>
        </section>

        <section class="program-skills-section section-pad" id="program-options">
            <div class="programs-section-glow" aria-hidden="true">
                <span class="programs-section-glow__mesh"></span>
                <span class="programs-section-glow__orb programs-section-glow__orb--a"></span>
                <span class="programs-section-glow__orb programs-section-glow__orb--b"></span>
            </div>
            <x-home.leaf class="programs-leaf programs-leaf--skills float-slow" />
            <div class="section-container">
                <header class="programs-section-head reveal">
                    <span class="programs-float-dot programs-float-dot--a" aria-hidden="true"></span>
                    <span class="programs-float-dot programs-float-dot--b" aria-hidden="true"></span>
                    <div>
                        <p class="section-kicker">Focus Areas</p>
                        <h2>Practical areas for <span class="text-warm-gradient">everyday growth</span></h2>
                    </div>
                    <p>
                        Sessions support understanding, confidence, clear goals and balance between personal needs and family duties.
                    </p>
                </header>

                <div class="programs-rail reveal" aria-label="Focus themes">
                    <span>Thoughts</span>
                    <span>Confidence</span>
                    <span>Goals</span>
                    <span>Balance</span>
                </div>

                <div class="program-skill-grid">
                    <article class="program-skill-card reveal">
                        <span>01</span>
                        <h3>Understanding thoughts and overthinking</h3>
                        <p>Notice mental noise and return to clearer, calmer choices.</p>
                        <div class="program-skill-card__tags"><span>Awareness</span><span>Clarity</span></div>
                    </article>
                    <article class="program-skill-card reveal">
                        <span>02</span>
                        <h3>Building confidence and self-respect</h3>
                        <p>Recognise your strengths and grow steadier self-belief.</p>
                        <div class="program-skill-card__tags"><span>Self-belief</span><span>Respect</span></div>
                    </article>
                    <article class="program-skill-card reveal">
                        <span>03</span>
                        <h3>Setting goals and taking action</h3>
                        <p>Turn dreams into practical steps you can begin today.</p>
                        <div class="program-skill-card__tags"><span>Goals</span><span>Action</span></div>
                    </article>
                    <article class="program-skill-card reveal">
                        <span>04</span>
                        <h3>Balancing personal needs and family duties</h3>
                        <p>Make room for your dreams alongside care for others.</p>
                        <div class="program-skill-card__tags"><span>Family</span><span>Self-care</span></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="program-approach-section section-pad">
            <div class="programs-section-glow programs-section-glow--soft" aria-hidden="true">
                <span class="programs-section-glow__mesh"></span>
                <span class="programs-section-glow__orb programs-section-glow__orb--c"></span>
            </div>
            <div class="section-container">
                <header class="programs-section-head programs-section-head--compact reveal">
                    <div>
                        <p class="section-kicker">How growth unfolds</p>
                        <h2>Learn. Practise. <span class="text-warm-gradient">Grow.</span></h2>
                    </div>
                    <p>A simple path from understanding yourself to taking clear, confident action.</p>
                </header>

                <div class="program-process-bar reveal">
                    <article>
                        <span>01</span>
                        <strong>Learn</strong>
                        <p>Understand your mind, strengths and goals.</p>
                    </article>
                    <article>
                        <span>02</span>
                        <strong>Practise</strong>
                        <p>Build better habits with practical guidance.</p>
                    </article>
                    <article>
                        <span>03</span>
                        <strong>Grow</strong>
                        <p>Move towards a more independent life.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="program-offers-section section-pad" id="available-programs">
            <div class="programs-section-glow" aria-hidden="true">
                <span class="programs-section-glow__mesh"></span>
                <span class="programs-section-glow__orb programs-section-glow__orb--d"></span>
            </div>
            <x-home.leaf class="programs-leaf programs-leaf--offers float-slow-alt" />
            <div class="section-container">
                <header class="programs-section-head reveal">
                    <span class="programs-float-dot programs-float-dot--a" aria-hidden="true"></span>
                    <div>
                        <p class="section-kicker">Available sessions</p>
                        <h2>Connect to discuss your <span class="text-warm-gradient">needs</span></h2>
                    </div>
                    <p>Explore available programs, or enquire about sessions that fit what you are looking for.</p>
                </header>

                <div class="program-offers-grid">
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
                                <div class="program-offer-badges"><span>Enquiry</span></div>
                                <h3>Enquire About Sessions</h3>
                                <p>Connect with Mrs. Anita to discuss your needs and learn about available sessions.</p>
                                <div class="program-offer-meta">
                                    <span>Personal guidance</span>
                                    <span>Practical growth</span>
                                </div>
                                <div class="program-offer-action">
                                    <a href="{{ route('contact') }}" class="program-card-cta">Enquire About Sessions <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Ready to begin?"
            title="Enquire about sessions that fit your goals."
            description="Tell Mrs. Anita what you want to strengthen — confidence, habits, goals or balance — and find a practical next step."
            button-text="Enquire About Sessions"
            :button-url="route('contact')"
            :highlights="['Confidence', 'Habits', 'Goals', 'Balance']"
        />
    </main>

    <x-layout.footer />
@endsection
