@extends('layouts.app')

@section('title', 'Testimonials | Experiences That Matter | Mrs. Anita Anand Dhumal')

@section('meta_description', 'Read personal experiences shared by people who have learned with Mrs. Anita Anand Dhumal.')

@section('meta_keywords', 'testimonials, Anita Anand Dhumal, personal growth experiences, mind training stories')

@push('styles')
    @vite('resources/css/pages/testimonials.css')
@endpush

@section('content')
    <x-layout.navbar />

    @php
        $stories = $testimonials->values();
        $hasStories = $stories->isNotEmpty();
    @endphp

    <main class="testimonials-page">
        <section class="voices-hero" aria-labelledby="voices-hero-title">
            <div class="voices-hero__bg" aria-hidden="true">
                <span class="voices-hero__mesh"></span>
                <img
                    class="voices-hero__art"
                    src="{{ asset('images/testimonials-warm-bg.jpg') }}"
                    alt=""
                    width="1600"
                    height="900"
                    loading="eager"
                    decoding="async"
                >
                <span class="voices-hero__fade"></span>
            </div>
            <x-home.leaf class="voices-leaf voices-leaf--hero float-slow" />

            <div class="section-container voices-hero__shell">
                <nav class="voices-hero__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Testimonials</span>
                </nav>

                <div class="voices-hero__grid">
                    <div class="voices-hero__copy">
                        <div class="voices-hero__top">
                            <span class="voices-hero__badge">Testimonials</span>
                            <div class="voices-hero__chips" role="list">
                                <span role="listitem">Confidence</span>
                                <span role="listitem">Habits</span>
                                <span role="listitem">Growth</span>
                            </div>
                        </div>

                        <h1 id="voices-hero-title">
                            Experiences That
                            <span class="text-warm-gradient">Matter</span>
                        </h1>
                        <p class="voices-hero__lead">
                            Read personal experiences shared by people who have learned with Mrs. Anita.
                        </p>

                        <div class="voices-hero__actions">
                            <a href="#participant-reflections" class="btn btn-primary">Explore experiences <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('programs') }}" class="btn btn-outline">Explore Programs</a>
                        </div>

                        <ul class="voices-hero__proof" aria-label="Story promises">
                            <li><strong>Personal</strong><span>Real experiences</span></li>
                            <li><strong>Approved</strong><span>Shared with care</span></li>
                            <li><strong>Practical</strong><span>Everyday growth</span></li>
                        </ul>
                    </div>

                    <div class="voices-hero__spacer" aria-hidden="true"></div>
                </div>
            </div>
        </section>

        <section class="voices-journey section-pad">
            <x-home.leaf class="voices-leaf voices-leaf--journey float-slow-alt" />
            <div class="section-container voices-journey__shell">
                <header class="voices-section-head reveal">
                    <span class="voices-float-dot voices-float-dot--a" aria-hidden="true"></span>
                    <span class="voices-float-dot voices-float-dot--b" aria-hidden="true"></span>
                    <div>
                        <p class="section-kicker">What people grow into</p>
                        <h2>Confidence, clearer choices and a more <span class="text-warm-gradient">independent life</span></h2>
                    </div>
                    <p>Stories will appear here as approved testimonials are published.</p>
                </header>

                <div class="voices-journey__grid reveal">
                    <article class="voices-step">
                        <span>01</span>
                        <strong>Understand</strong>
                        <p>Notice thoughts, strengths and what matters most.</p>
                    </article>
                    <article class="voices-step">
                        <span>02</span>
                        <strong>Practise</strong>
                        <p>Build better habits with practical guidance.</p>
                    </article>
                    <article class="voices-step">
                        <span>03</span>
                        <strong>Grow</strong>
                        <p>Take steps towards dreams with more confidence.</p>
                    </article>
                    <aside class="voices-journey__quote">
                        <span aria-hidden="true">“</span>
                        <p>Add approved testimonials here before publishing.</p>
                    </aside>
                </div>
            </div>
        </section>

        <section class="voices-slider-section section-pad" id="participant-reflections" aria-labelledby="voices-slider-title">
            <x-home.leaf class="voices-leaf voices-leaf--slider float-slow" />
            <div class="section-container voices-slider-section__intro">
                <header class="voices-section-head reveal">
                    <span class="voices-float-dot voices-float-dot--b" aria-hidden="true"></span>
                    <div>
                        <p class="section-kicker">All experiences</p>
                        <h2 id="voices-slider-title">Voices of <span class="text-warm-gradient">growth</span></h2>
                    </div>
                    <p>Browse approved experiences shared by people who have learned with Mrs. Anita.</p>
                </header>
            </div>

            <div class="voices-marquee voices-marquee--fullbleed reveal">
                <x-testimonials.marquee
                    :testimonials="$hasStories ? $stories : collect()"
                    label="Testimonials"
                />
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Take the First Step"
            title="Your next step could begin a new experience."
            description="Explore programs or book a session to discuss confidence, habits, goals and balance."
            button-text="Explore Programs"
            :button-url="route('programs')"
            :highlights="['Confidence', 'Habits', 'Goals', 'Balance']"
        />
    </main>

    <x-layout.footer />
@endsection
