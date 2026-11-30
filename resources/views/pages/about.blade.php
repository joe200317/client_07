@extends('layouts.app')

@section('title', 'About Mind Training | Clarity, Focus & Personal Excellence')

@section('meta_description', 'Discover Mind Training’s approach to clarity, focus, energy and excellence — practical mind skills for individuals and corporate teams.')

@section('meta_keywords', 'about mind training, corporate mind wellness, clarity, focus, personal excellence, mind skills')

@push('styles')
    @vite('resources/css/pages/about.css')
@endpush

@section('content')
    <x-layout.navbar />

    <main class="about-page">
        <section class="about-hero" aria-labelledby="about-hero-title">
            <div class="about-hero__bg" aria-hidden="true">
                <span class="about-hero__mesh"></span>
            </div>
            <x-home.leaf class="about-leaf about-leaf--hero-left float-slow" />
            <x-home.leaf class="about-leaf about-leaf--hero-right float-slow-alt" />

            <div class="section-container about-hero__shell">
                <nav class="about-hero__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>About Us</span>
                </nav>

                <div class="about-hero__grid">
                    <div class="about-hero__copy">
                        <span class="about-hero__badge">About Mind Training</span>
                        <h1 id="about-hero-title">
                            Training the mind for
                            <span class="text-warm-gradient">everyday excellence.</span>
                        </h1>
                        <p class="about-hero__lead">
                            We turn attention, memory and learning into skills you can practise —
                            with clear frameworks for individuals, teams and leaders.
                        </p>

                        <div class="about-hero__actions">
                            <a href="{{ route('programs') }}" class="btn btn-primary">Explore programs <span aria-hidden="true">↗</span></a>
                            <a href="#our-approach" class="btn btn-outline">Our approach</a>
                        </div>

                        <ul class="about-hero__proof" aria-label="Practice formats">
                            <li>
                                <strong>1:1</strong>
                                <span>Personal coaching</span>
                            </li>
                            <li>
                                <strong>Cohorts</strong>
                                <span>Guided groups</span>
                            </li>
                            <li>
                                <strong>Teams</strong>
                                <span>Workplace skills</span>
                            </li>
                        </ul>
                    </div>

                    <aside class="about-hero__board" aria-label="How Mind Training works">
                        <header class="about-hero__board-head">
                            <p class="about-hero__board-kicker">How we work</p>
                            <h2>Three moves that stick</h2>
                        </header>

                        <ol class="about-hero__method">
                            <li>
                                <span class="about-hero__method-num" aria-hidden="true">01</span>
                                <div>
                                    <strong>Notice</strong>
                                    <p>Map attention patterns before you force a fix.</p>
                                </div>
                            </li>
                            <li>
                                <span class="about-hero__method-num" aria-hidden="true">02</span>
                                <div>
                                    <strong>Practise</strong>
                                    <p>Run short drills that fit a real workday.</p>
                                </div>
                            </li>
                            <li>
                                <span class="about-hero__method-num" aria-hidden="true">03</span>
                                <div>
                                    <strong>Perform</strong>
                                    <p>Keep habits that support clarity under pressure.</p>
                                </div>
                            </li>
                        </ol>

                        <div class="about-hero__chips" role="list">
                            <span role="listitem">Clarity</span>
                            <span role="listitem">Focus</span>
                            <span role="listitem">Memory</span>
                            <span role="listitem">Energy</span>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="about-mission section-pad" aria-labelledby="about-mission-title">
            <x-home.leaf class="about-leaf about-leaf--story float-slow" />
            <div class="section-container about-mission__shell">
                <div class="about-mission__intro reveal">
                    <p class="section-kicker">Why we are here</p>
                    <h2 id="about-mission-title">
                        Helping people use the mind they already have —
                        <span class="text-warm-gradient">more intentionally.</span>
                    </h2>
                    <p>
                        Learning, remembering, concentrating and deciding are part of every day.
                        We make those abilities easier to understand and practise, with techniques
                        that fit study, work and personal growth.
                    </p>
                </div>

                <div class="about-mission__layout reveal">
                    <figure class="about-mission__figure">
                        <div class="about-mission__frame">
                            <img
                                src="{{ asset('images/about-balance-stones.png') }}"
                                alt="Balanced stones representing calm focus and steady practice"
                                width="220"
                                height="260"
                                loading="lazy"
                            >
                        </div>
                        <figcaption>Balance · Intention · Steady practice</figcaption>
                    </figure>

                    <div class="about-mission__stack">
                        <article class="about-mission__card">
                            <span>01</span>
                            <div>
                                <strong>Practical first</strong>
                                <p>Skills sized for real schedules — not marathon theory.</p>
                            </div>
                        </article>
                        <article class="about-mission__card">
                            <span>02</span>
                            <div>
                                <strong>Human guidance</strong>
                                <p>Clear direction with room for your pace and context.</p>
                            </div>
                        </article>
                        <article class="about-mission__card">
                            <span>03</span>
                            <div>
                                <strong>Repeatable habits</strong>
                                <p>Small steps that compound into everyday excellence.</p>
                            </div>
                        </article>
                        <article class="about-mission__card">
                            <span>04</span>
                            <div>
                                <strong>Every stage</strong>
                                <p>Learners, professionals and teams — same foundation.</p>
                            </div>
                        </article>
                    </div>

                    <aside class="about-mission__note">
                        <p class="about-mission__note-kicker">Our belief</p>
                        <blockquote>
                            Growth begins when we become more intentional about how we learn.
                        </blockquote>
                        <div class="about-mission__tags">
                            <span>Attention</span>
                            <span>Memory</span>
                            <span>Learning habits</span>
                            <span>Confidence</span>
                        </div>
                        <div class="about-mission__micro">
                            <strong>Micro-practice</strong>
                            <p>Name one clear target before you begin — return once when attention drifts.</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="about-values section-pad" id="our-approach">
            <x-home.leaf class="about-leaf about-leaf--values float-slow-alt" />
            <div class="section-container">
                <header class="about-values__head reveal">
                    <p class="section-kicker">What guides us</p>
                    <h2>A clear <span class="text-warm-gradient">value matrix</span></h2>
                    <p>Progress doesn’t have to be complicated — simple ideas, thoughtful guidance, regular practice.</p>
                </header>

                <div class="about-values__rail reveal" aria-label="Value themes">
                    <span>Awareness</span>
                    <span>Practice</span>
                    <span>Consistency</span>
                    <span>Purpose</span>
                </div>

                <div class="about-values__matrix">
                    <article class="about-value-card reveal">
                        <span>01</span>
                        <h3>Understand your mind</h3>
                        <p>Become aware of how you pay attention, process information and approach everyday challenges.</p>
                        <div class="about-value-card__pills"><span>Notice</span><span>Baseline</span></div>
                    </article>
                    <article class="about-value-card reveal">
                        <span>02</span>
                        <h3>Practise with purpose</h3>
                        <p>Explore practical exercises that connect learning goals with everyday routines.</p>
                        <div class="about-value-card__pills"><span>Drills</span><span>Frameworks</span></div>
                    </article>
                    <article class="about-value-card reveal">
                        <span>03</span>
                        <h3>Grow step by step</h3>
                        <p>Make room for reflection, consistency and gradual improvement at a realistic pace.</p>
                        <div class="about-value-card__pills"><span>Reflect</span><span>Habits</span></div>
                    </article>
                    <article class="about-value-card reveal">
                        <span>04</span>
                        <h3>Personal &amp; purposeful</h3>
                        <p>Start with the goals and skills that matter to you — students, professionals and teams alike.</p>
                        <div class="about-value-card__pills"><span>You</span><span>Your pace</span></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-milestones section-pad">
            <x-home.leaf class="about-leaf about-leaf--milestones float-slow" />
            <div class="section-container">
                <header class="about-milestones__head reveal">
                    <p class="section-kicker">Milestones / Approach</p>
                    <h2>How a journey typically <span class="text-warm-gradient">unfolds</span></h2>
                    <p>Four compact stages that turn intention into everyday skill.</p>
                </header>

                <div class="about-milestones__strip reveal">
                    <article>
                        <strong>01 · Notice</strong>
                        <span>Map attention, memory and learning patterns.</span>
                    </article>
                    <article>
                        <strong>02 · Practise</strong>
                        <span>Apply short frameworks in real moments.</span>
                    </article>
                    <article>
                        <strong>03 · Reflect</strong>
                        <span>Keep what helps and shape a durable routine.</span>
                    </article>
                    <article>
                        <strong>04 · Perform</strong>
                        <span>Sustain clarity, energy and excellence.</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-audience section-pad">
            <x-home.leaf class="about-leaf about-leaf--audience float-slow-alt" />
            <div class="section-container">
                <header class="about-audience-heading reveal">
                    <div>
                        <p class="section-kicker">Learning for every stage</p>
                        <h2>Different people. <span class="text-warm-gradient">Different goals.</span></h2>
                    </div>
                    <p>Our focus areas support people across learning, professional life and personal development.</p>
                </header>

                <div class="about-audience-grid">
                    <article class="about-audience-card reveal">
                        <span class="audience-card-index">01 / LEARN</span>
                        <h3>Students &amp; learners</h3>
                        <p>Explore focus, memory and study habits that support more intentional learning.</p>
                        <div class="about-audience-card__tags"><span>Study</span><span>Memory</span></div>
                    </article>
                    <article class="about-audience-card reveal">
                        <span class="audience-card-index">02 / DEVELOP</span>
                        <h3>Personal growth</h3>
                        <p>Build awareness, confidence and everyday habits that encourage continued development.</p>
                        <div class="about-audience-card__tags"><span>Habits</span><span>Confidence</span></div>
                    </article>
                    <article class="about-audience-card reveal">
                        <span class="audience-card-index">03 / WORK TOGETHER</span>
                        <h3>Professionals &amp; teams</h3>
                        <p>Practical approaches to focus, communication and a high-clarity workday.</p>
                        <div class="about-audience-card__tags"><span>Teams</span><span>Clarity</span></div>
                    </article>
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="A thoughtful next step"
            title="Find a mind training path that feels right for you."
            description="Whether you want to strengthen focus, memory or everyday learning, we can help you explore a practical place to begin."
            button-text="Get in touch"
            :button-url="route('contact')"
        />
    </main>

    <x-layout.footer />
@endsection
