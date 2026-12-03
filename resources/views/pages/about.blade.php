@extends('layouts.app')

@section('title', 'About Mrs. Anita Anand Dhumal | A Personal Journey')

@section('meta_description', 'Meet Mrs. Anita Anand Dhumal — author, businesswoman and Certified Professional Mind Trainer from Pabal, Maharashtra, helping people recognise their strengths and move towards their dreams.')

@section('meta_keywords', 'Anita Anand Dhumal, about, mind trainer, Pabal, Maharashtra, personal journey')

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
                    <span>About</span>
                </nav>

                <div class="about-hero__grid">
                    <div class="about-hero__copy">
                        <span class="about-hero__badge">About Mrs. Anita</span>
                        <h1 id="about-hero-title">
                            A Personal Journey.
                            <span class="text-warm-gradient">A Purpose to Help Others.</span>
                        </h1>
                        <p class="about-hero__lead">
                            Mrs. Anita Anand Dhumal is an author, businesswoman and Certified Professional Mind Trainer
                            from Pabal, Maharashtra.
                        </p>

                        <div class="about-hero__actions">
                            <a href="{{ route('programs') }}" class="btn btn-primary">Explore Programs <span aria-hidden="true">↗</span></a>
                            <a href="{{ route('contact') }}" class="btn btn-outline" data-open-session-modal>Book a Session</a>
                        </div>

                        <ul class="about-hero__proof" aria-label="Roles">
                            <li>
                                <strong>Author</strong>
                                <span>Practical life lessons</span>
                            </li>
                            <li>
                                <strong>Business</strong>
                                <span>Healthcare products</span>
                            </li>
                            <li>
                                <strong>Trainer</strong>
                                <span>Certified professional</span>
                            </li>
                        </ul>
                    </div>

                    <aside class="about-hero__board" aria-label="Her journey">
                        <header class="about-hero__board-head">
                            <p class="about-hero__board-kicker">Her journey</p>
                            <h2>Learning, family and purpose</h2>
                        </header>

                        <ol class="about-hero__method">
                            <li>
                                <span class="about-hero__method-num" aria-hidden="true">01</span>
                                <div>
                                    <strong>Kept learning</strong>
                                    <p>While raising her children and caring for a joint family.</p>
                                </div>
                            </li>
                            <li>
                                <span class="about-hero__method-num" aria-hidden="true">02</span>
                                <div>
                                    <strong>Built a business</strong>
                                    <p>Healthcare products, managed for over a decade with family support.</p>
                                </div>
                            </li>
                            <li>
                                <span class="about-hero__method-num" aria-hidden="true">03</span>
                                <div>
                                    <strong>Helps others</strong>
                                    <p>Recognise strengths and take practical steps towards dreams.</p>
                                </div>
                            </li>
                        </ol>

                        <div class="about-hero__chips" role="list">
                            <span role="listitem">Confidence</span>
                            <span role="listitem">Habits</span>
                            <span role="listitem">Goals</span>
                            <span role="listitem">Balance</span>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="about-mission section-pad" aria-labelledby="about-mission-title">
            <x-home.leaf class="about-leaf about-leaf--story float-slow" />
            <div class="section-container about-mission__shell">
                <div class="about-mission__intro reveal">
                    <p class="section-kicker">Why she does this work</p>
                    <h2 id="about-mission-title">
                        Helping people recognise their strengths —
                        <span class="text-warm-gradient">and take practical steps.</span>
                    </h2>
                    <p>
                        With her family's support, she built a healthcare products business that she has managed for over a decade.
                        Today, her work focuses on helping people recognise their strengths and take practical steps towards their dreams.
                    </p>
                </div>

                <div class="about-mission__layout reveal">
                    <figure class="about-mission__figure">
                        <div class="about-mission__frame">
                            <img
                                src="{{ asset('images/about-balance-stones.png') }}"
                                alt="Balanced stones representing steady personal growth"
                                width="220"
                                height="260"
                                loading="lazy"
                            >
                        </div>
                        <figcaption>Family · Learning · Purpose</figcaption>
                    </figure>

                    <div class="about-mission__stack">
                        <article class="about-mission__card">
                            <span>01</span>
                            <div>
                                <strong>From Pabal, Maharashtra</strong>
                                <p>Rooted in family life, learning and local enterprise.</p>
                            </div>
                        </article>
                        <article class="about-mission__card">
                            <span>02</span>
                            <div>
                                <strong>Over a decade in business</strong>
                                <p>Healthcare products managed with persistence and support.</p>
                            </div>
                        </article>
                        <article class="about-mission__card">
                            <span>03</span>
                            <div>
                                <strong>Certified Mind Trainer</strong>
                                <p>Practical lessons for confidence, habits and clearer choices.</p>
                            </div>
                        </article>
                        <article class="about-mission__card">
                            <span>04</span>
                            <div>
                                <strong>Author</strong>
                                <p>Guiding readers to turn dreams into action across twenty chapters.</p>
                            </div>
                        </article>
                    </div>

                    <aside class="about-mission__note">
                        <p class="about-mission__note-kicker">Her belief</p>
                        <blockquote>
                            Understand yourself. Build better habits. Give your dreams a place in your life.
                        </blockquote>
                        <div class="about-mission__tags">
                            <span>Self-belief</span>
                            <span>Clear choices</span>
                            <span>Independence</span>
                            <span>Care for others</span>
                        </div>
                        <div class="about-mission__micro">
                            <strong>A practical next step</strong>
                            <p>Explore programs or book a session to discuss what you need.</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="about-values section-pad" id="our-approach">
            <x-home.leaf class="about-leaf about-leaf--values float-slow-alt" />
            <div class="section-container">
                <header class="about-values__head reveal">
                    <p class="section-kicker">Focus areas</p>
                    <h2>Practical areas that support <span class="text-warm-gradient">everyday growth</span></h2>
                    <p>Simple lessons that help you understand your mind, build confidence and move towards a more independent life.</p>
                </header>

                <div class="about-values__rail reveal" aria-label="Focus themes">
                    <span>Thoughts</span>
                    <span>Confidence</span>
                    <span>Goals</span>
                    <span>Balance</span>
                </div>

                <div class="about-values__matrix">
                    <article class="about-value-card reveal">
                        <span>01</span>
                        <h3>Understanding thoughts</h3>
                        <p>Notice overthinking and return to clearer, calmer choices.</p>
                        <div class="about-value-card__pills"><span>Awareness</span><span>Clarity</span></div>
                    </article>
                    <article class="about-value-card reveal">
                        <span>02</span>
                        <h3>Building confidence</h3>
                        <p>Grow self-respect and recognise the strengths you already have.</p>
                        <div class="about-value-card__pills"><span>Self-belief</span><span>Respect</span></div>
                    </article>
                    <article class="about-value-card reveal">
                        <span>03</span>
                        <h3>Setting goals</h3>
                        <p>Turn dreams into action with clear direction and small first steps.</p>
                        <div class="about-value-card__pills"><span>Goals</span><span>Action</span></div>
                    </article>
                    <article class="about-value-card reveal">
                        <span>04</span>
                        <h3>Balancing needs</h3>
                        <p>Make room for personal needs alongside family duties and care for others.</p>
                        <div class="about-value-card__pills"><span>Family</span><span>Self-care</span></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-milestones section-pad">
            <x-home.leaf class="about-leaf about-leaf--milestones float-slow" />
            <div class="section-container">
                <header class="about-milestones__head reveal">
                    <p class="section-kicker">My Book</p>
                    <h2>Your Unique Power Can <span class="text-warm-gradient">Transform Your Life</span></h2>
                    <p>Turn Dreams into Action — simple lessons across twenty chapters.</p>
                </header>

                <div class="about-milestones__strip reveal">
                    <article>
                        <strong>Understand yourself</strong>
                        <span>Simple lessons for clearer self-awareness.</span>
                    </article>
                    <article>
                        <strong>Handle fear</strong>
                        <span>Take your first step even when fear appears.</span>
                    </article>
                    <article>
                        <strong>Thoughtful decisions</strong>
                        <span>Choose with more calm and intention.</span>
                    </article>
                    <article>
                        <strong>Useful habits</strong>
                        <span>Build routines that support daily happiness.</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-audience section-pad">
            <x-home.leaf class="about-leaf about-leaf--audience float-slow-alt" />
            <div class="section-container">
                <header class="about-audience-heading reveal">
                    <div>
                        <p class="section-kicker">Who this is for</p>
                        <h2>People ready to grow with <span class="text-warm-gradient">practical guidance.</span></h2>
                    </div>
                    <p>Whether you want more confidence, better habits or clearer goals, there is a thoughtful place to begin.</p>
                </header>

                <div class="about-audience-grid">
                    <article class="about-audience-card reveal">
                        <span class="audience-card-index">01 / CONFIDENCE</span>
                        <h3>Build self-belief</h3>
                        <p>Understand your mind and move towards a more independent life.</p>
                        <div class="about-audience-card__tags"><span>Self-respect</span><span>Clarity</span></div>
                    </article>
                    <article class="about-audience-card reveal">
                        <span class="audience-card-index">02 / HABITS</span>
                        <h3>Develop better habits</h3>
                        <p>Practical lessons you can use in daily life with family and work.</p>
                        <div class="about-audience-card__tags"><span>Routine</span><span>Consistency</span></div>
                    </article>
                    <article class="about-audience-card reveal">
                        <span class="audience-card-index">03 / ACTION</span>
                        <h3>Turn dreams into action</h3>
                        <p>Make clear choices and take steps that bring your goals closer.</p>
                        <div class="about-audience-card__tags"><span>Goals</span><span>Courage</span></div>
                    </article>
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Take the First Step"
            title="Connect with Mrs. Anita to discuss your needs."
            description="Ask about sessions, the book or an event — and find a practical place to begin."
            button-text="Book a Session"
            :button-url="route('contact')"
            :highlights="['Confidence', 'Habits', 'Goals', 'Balance']"
        />
    </main>

    <x-layout.footer />
@endsection
