@extends('layouts.app')

@section('title', 'Participant Stories | Mind Training Clarity & Focus')

@section('meta_description', 'Read real Mind Training participant stories on clarity, focus, confident learning and personal excellence — shared with permission.')

@section('meta_keywords', 'mind training testimonials, focus stories, clarity, corporate wellness feedback, participant reflections')

@push('styles')
    @vite('resources/css/pages/testimonials.css')
@endpush

@section('content')
    <x-layout.navbar />

    @php
        $stories = $testimonials->values();
        $hasStories = $stories->isNotEmpty();
        $staticStories = $hasStories ? $stories->take(3) : collect([null, null, null]);
        $shapes = ['soft', 'pill', 'ticket'];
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
                            <span class="voices-hero__badge">Participant stories</span>
                            <div class="voices-hero__chips" role="list">
                                <span role="listitem">Clarity</span>
                                <span role="listitem">Focus</span>
                                <span role="listitem">Progress</span>
                            </div>
                        </div>

                        <h1 id="voices-hero-title">
                            Real voices on
                            <span class="text-warm-gradient">clarity, focus and progress.</span>
                        </h1>
                        <p class="voices-hero__lead">
                            Reflections from learners and professionals — shared in their own words, with permission.
                        </p>

                        <div class="voices-hero__actions">
                            <a href="#participant-reflections" class="btn btn-primary">Explore reflections <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('programs') }}" class="btn btn-outline">View programs</a>
                        </div>

                        <ul class="voices-hero__proof" aria-label="Story promises">
                            <li><strong>Own words</strong><span>No invented quotes</span></li>
                            <li><strong>With care</strong><span>Shared by permission</span></li>
                            <li><strong>Real pace</strong><span>Every journey differs</span></li>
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
                        <p class="section-kicker">The shape of a journey</p>
                        <h2>Change does not need to be loud to be <span class="text-warm-gradient">meaningful</span></h2>
                    </div>
                    <p>Awareness, practice and reflection — small moves that settle into everyday life.</p>
                </header>

                <div class="voices-journey__grid reveal">
                    <article class="voices-step">
                        <span>01</span>
                        <strong>Notice</strong>
                        <p>Become aware of attention, memory or learning patterns.</p>
                    </article>
                    <article class="voices-step">
                        <span>02</span>
                        <strong>Practise</strong>
                        <p>Try approachable tools with a clear purpose.</p>
                    </article>
                    <article class="voices-step">
                        <span>03</span>
                        <strong>Reflect</strong>
                        <p>Keep what helps and shape a routine around it.</p>
                    </article>
                    <aside class="voices-journey__quote">
                        <span aria-hidden="true">“</span>
                        <p>Every small practice adds another way to meet life with intention.</p>
                    </aside>
                </div>
            </div>
        </section>

        <section class="voices-featured section-pad" id="participant-reflections">
            <div class="section-container">
                <header class="voices-section-head reveal">
                    <span class="voices-float-dot voices-float-dot--a" aria-hidden="true"></span>
                    <div>
                        <p class="section-kicker">Featured reflections</p>
                        <h2>Focus and clarity, <span class="text-warm-gradient">in their words</span></h2>
                    </div>
                    <p>Stories from learners and professionals on attention, confidence and everyday progress.</p>
                </header>

                <div class="voices-featured__grid">
                    @foreach ($staticStories as $index => $testimonial)
                        @php
                            $shape = $shapes[$index % count($shapes)];
                            $isPlaceholder = is_null($testimonial);
                            if ($isPlaceholder) {
                                $name = $index === 0 ? 'Coming soon' : ($index === 1 ? 'Mind Training' : 'Community voices');
                                $role = 'Participant reflections';
                                $quote = $index === 0
                                    ? 'Stories from learners and teams will appear here as they are shared with permission.'
                                    : ($index === 1
                                        ? 'More reflections on focus, clarity and everyday practice are on the way.'
                                        : 'Real voices will land here — kept in the person’s own words.');
                                $initials = $index === 0 ? '✦' : 'MT';
                                $photoUrl = null;
                            } else {
                                $name = $testimonial->learner_name ?: 'Learner';
                                $role = $testimonial->program_or_role;
                                $quote = $testimonial->quote;
                                $photoUrl = $testimonial->photo_url;
                                $initials = collect(preg_split('/\s+/', trim($name)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                    ->implode('') ?: 'MT';
                            }
                        @endphp
                        <article class="voice-card voice-card--{{ $shape }} {{ $isPlaceholder ? 'voice-card--coming' : '' }} reveal">
                            <span class="voice-card__mark" aria-hidden="true">“</span>
                            <header class="voice-card__head">
                                @if ($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="" class="voice-card__avatar" width="44" height="44" loading="lazy">
                                @else
                                    <span class="voice-card__initials" aria-hidden="true">{{ $initials }}</span>
                                @endif
                                <div>
                                    <strong>{{ $name }}</strong>
                                    @if ($role)
                                        <small>{{ $role }}</small>
                                    @endif
                                </div>
                            </header>
                            <p class="voice-card__quote">{{ $quote }}</p>
                            <div class="voice-card__tags">
                                <span>{{ $isPlaceholder ? 'Upcoming' : 'Participant story' }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="voices-slider-section section-pad" aria-labelledby="voices-slider-title">
            <x-home.leaf class="voices-leaf voices-leaf--slider float-slow" />
            <div class="section-container voices-slider-section__shell">
                <header class="voices-section-head reveal">
                    <span class="voices-float-dot voices-float-dot--b" aria-hidden="true"></span>
                    <div>
                        <p class="section-kicker">All reflections</p>
                        <h2 id="voices-slider-title">More participant <span class="text-warm-gradient">stories</span></h2>
                    </div>
                    <p>Browse reflections shared with permission from Mind Training participants.</p>
                </header>

                <div class="voices-marquee reveal">
                    <x-testimonials.marquee
                        :testimonials="$hasStories ? $stories : collect()"
                        label="Participant reflections"
                        class="voices-marquee__inner"
                    />
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Your next step"
            title="Your next step could be the start of a new story."
            description="Explore how mind training can support everyday learning, focus and personal growth."
            button-text="Explore programs"
            :button-url="route('programs')"
        />
    </main>

    <x-layout.footer />
@endsection
