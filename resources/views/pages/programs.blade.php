@extends('layouts.app')

@section('title', 'Mind Training Programs | Focus, Clarity & Excellence')

@section('meta_description', 'Explore Mind Training programs for focus, clarity, confident learning and high-impact workdays for individuals and corporates.')

@section('meta_keywords', 'mind training programs, focus programs, corporate wellness, clarity training, leadership growth')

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
                            <div class="programs-hero__chips" role="list" aria-label="Training themes">
                                <span role="listitem">Clarity</span>
                                <span role="listitem">Focus</span>
                                <span role="listitem">Memory</span>
                                <span role="listitem">Energy</span>
                            </div>
                        </div>

                        <h1 id="programs-hero-title">
                            Training formats for
                            <span class="text-warm-gradient">focus, clarity and excellence.</span>
                        </h1>
                        <p class="programs-hero__lead">
                            Practical programs for individuals and corporates — start with the skill
                            that matters most right now, then build a habit that lasts.
                        </p>

                        <div class="programs-hero__actions">
                            <a href="#program-options" class="btn btn-primary">Browse skills <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('contact') }}" class="btn btn-outline" data-open-session-modal>Book a Session</a>
                        </div>

                        <ul class="programs-hero__formats" aria-label="Program formats">
                            <li>
                                <strong>1:1</strong>
                                <span>Personal coaching</span>
                            </li>
                            <li>
                                <strong>Group</strong>
                                <span>Cohort practice</span>
                            </li>
                            <li>
                                <strong>Teams</strong>
                                <span>Workplace skills</span>
                            </li>
                        </ul>

                        <div class="programs-hero__promise" aria-label="Program promises">
                            <article>
                                <strong>Same-day tools</strong>
                                <span>Use frameworks the day you learn them</span>
                            </article>
                            <article>
                                <strong>Human guidance</strong>
                                <span>Clear direction, realistic pace</span>
                            </article>
                            <article>
                                <strong>Habit-ready</strong>
                                <span>Small drills that stick at work</span>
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
                        <p class="section-kicker">Key training areas</p>
                        <h2>Practical skills for <span class="text-warm-gradient">stronger learning</span></h2>
                    </div>
                    <p>
                        Techniques for attention, memory, confidence and everyday learning —
                        each one sized for real schedules.
                    </p>
                </header>

                <div class="programs-rail reveal" aria-label="Skill themes">
                    <span>Attention</span>
                    <span>Memory</span>
                    <span>Study methods</span>
                    <span>Habits</span>
                    <span>Confidence</span>
                </div>

                <div class="program-skill-grid">
                    <article class="program-skill-card reveal">
                        <span>01</span>
                        <h3>Memory improvement</h3>
                        <p>Build stronger recall and retain information with practical memory methods.</p>
                        <div class="program-skill-card__tags"><span>Recall</span><span>Retention</span></div>
                    </article>
                    <article class="program-skill-card reveal">
                        <span>02</span>
                        <h3>Concentration &amp; focus</h3>
                        <p>Train attention to stay clear, calm and consistent throughout a task.</p>
                        <div class="program-skill-card__tags"><span>Attention</span><span>Depth</span></div>
                    </article>
                    <article class="program-skill-card reveal">
                        <span>03</span>
                        <h3>Learning &amp; study methods</h3>
                        <p>Organise study routines that make learning more structured and useful.</p>
                        <div class="program-skill-card__tags"><span>Study</span><span>Structure</span></div>
                    </article>
                    <article class="program-skill-card reveal">
                        <span>04</span>
                        <h3>Mind development</h3>
                        <p>Strengthen thinking skills through guided and reflective practice.</p>
                        <div class="program-skill-card__tags"><span>Reflect</span><span>Thinking</span></div>
                    </article>
                    <article class="program-skill-card reveal">
                        <span>05</span>
                        <h3>Confidence &amp; growth</h3>
                        <p>Build self-belief alongside learning ability and everyday progress.</p>
                        <div class="program-skill-card__tags"><span>Belief</span><span>Progress</span></div>
                    </article>
                    <article class="program-skill-card reveal">
                        <span>06</span>
                        <h3>Habits &amp; improvement</h3>
                        <p>Create lasting routines that support steady growth and improvement.</p>
                        <div class="program-skill-card__tags"><span>Routine</span><span>Consistency</span></div>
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
                        <p class="section-kicker">Training approach</p>
                        <h2>From insight to a <span class="text-warm-gradient">lasting habit</span></h2>
                    </div>
                    <p>Three clear steps that turn a useful idea into something you can repeat at work and study.</p>
                </header>

                <div class="program-process-bar reveal">
                    <article>
                        <span>01</span>
                        <strong>Learn</strong>
                        <p>Practical frameworks you can use the same day.</p>
                    </article>
                    <article>
                        <span>02</span>
                        <strong>Participate</strong>
                        <p>Active practice in meetings, study and leadership moments.</p>
                    </article>
                    <article>
                        <span>03</span>
                        <strong>Apply</strong>
                        <p>Useful techniques that settle into everyday life.</p>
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
                        <p class="section-kicker">Available programs</p>
                        <h2>Choose a place to <span class="text-warm-gradient">begin</span></h2>
                    </div>
                    <p>Explore open Mind Training programs, or get in touch to find a path that fits your goals.</p>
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
                                <div class="program-offer-badges"><span>Upcoming</span></div>
                                <h3>Upcoming programs</h3>
                                <p>New learning formats and Mind Trainer tracks will be added as they become available.</p>
                                <div class="program-offer-meta">
                                    <span>New formats</span>
                                    <span>Coming soon</span>
                                </div>
                                <div class="program-offer-action">
                                    <a href="{{ route('contact') }}" class="program-card-cta">Stay in touch <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Find your focus"
            title="Choose a program that meets you where you are."
            description="Tell us what you want to strengthen—focus, memory or learning—and we’ll help you find a practical next step."
            button-text="Talk about programs"
            :button-url="route('contact')"
        />
    </main>

    <x-layout.footer />
@endsection
