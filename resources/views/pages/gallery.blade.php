@extends('layouts.app')

@section('title', 'Gallery | Moments of Learning and Connection | Mrs. Anita Anand Dhumal')

@section('meta_description', 'Explore photographs from Anita\'s sessions, events and personal journey.')

@section('meta_keywords', 'gallery, Anita Anand Dhumal, sessions, events, personal journey')

@push('styles')
    @vite('resources/css/pages/gallery.css')
@endpush

@section('content')
    <x-layout.navbar />

    <main class="gallery-page">
        <section class="gallery-hero" aria-labelledby="gallery-hero-title">
            <div class="gallery-hero__bg" aria-hidden="true">
                <span class="gallery-hero__mesh"></span>
                <img
                    class="gallery-hero__art"
                    src="{{ asset('images/gallery-hero.webp') }}"
                    alt=""
                    width="1600"
                    height="900"
                    loading="eager"
                    decoding="async"
                >
                <span class="gallery-hero__fade"></span>
            </div>
            <x-home.leaf class="gallery-leaf gallery-leaf--hero-left float-slow" />

            <div class="section-container gallery-hero__shell">
                <nav class="gallery-hero__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Gallery</span>
                </nav>

                <div class="gallery-hero__grid">
                    <div class="gallery-hero__copy">
                        <div class="gallery-hero__top">
                            <span class="gallery-hero__badge">Gallery</span>
                            <div class="gallery-hero__chips" role="list">
                                <span role="listitem">Sessions</span>
                                <span role="listitem">Events</span>
                                <span role="listitem">Journey</span>
                            </div>
                        </div>

                        <h1 id="gallery-hero-title">
                            Moments of Learning and
                            <span class="text-warm-gradient">Connection</span>
                        </h1>
                        <p class="gallery-hero__lead">
                            Explore photographs from Anita's sessions, events and personal journey.
                        </p>

                        <div class="gallery-hero__actions">
                            <a href="#gallery-collection" class="btn btn-primary">Browse moments <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('programs') }}" class="btn btn-outline">Explore Programs</a>
                        </div>

                        <ul class="gallery-hero__proof" aria-label="What you’ll see">
                            <li><strong>Sessions</strong><span>Learning together</span></li>
                            <li><strong>Events</strong><span>Shared moments</span></li>
                            <li><strong>Journey</strong><span>Personal growth</span></li>
                        </ul>
                    </div>

                    <div class="gallery-hero__spacer" aria-hidden="true"></div>
                </div>
            </div>
        </section>

        <section class="gallery-masonry-section section-pad" id="gallery-collection">
            <div class="gallery-section-glow" aria-hidden="true">
                <span class="gallery-section-glow__mesh"></span>
            </div>
            <x-home.leaf class="gallery-leaf gallery-leaf--section float-slow" />
            <div class="section-container">
                <header class="gallery-section-head reveal">
                    <div>
                        <p class="section-kicker">Photo collection</p>
                        <h2>Sessions, events and a personal <span class="text-warm-gradient">journey</span></h2>
                    </div>
                    <p>Add approved photographs with short captions. More moments will appear here as they are shared.</p>
                </header>

                @if ($photos->isEmpty())
                    <div class="gallery-empty reveal">
                        <span aria-hidden="true">✦</span>
                        <p class="section-kicker">A growing collection</p>
                        <h2>Gallery photographs will appear here soon.</h2>
                        <p>Add approved photographs with short captions from sessions, events and Anita's journey.</p>
                    </div>
                @endif

                <div class="gallery-framed-grid">
                    @foreach ($photos as $photo)
                        @php
                            $index = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                        @endphp
                        <article class="gallery-frame reveal">
                            <div class="gallery-frame__media">
                                <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}">
                                <div class="gallery-frame__caption">
                                    <span>{{ $index }}</span>
                                    <h2>{{ $photo->title }}</h2>
                                    @if ($photo->description)
                                        <p>{{ $photo->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach

                    @if ($photos->count() > 0 && $photos->count() < 6)
                        <article class="gallery-frame gallery-frame--coming reveal">
                            <div class="gallery-frame__media gallery-frame__media--coming" aria-hidden="true">
                                <span>✦</span>
                                <div class="gallery-frame__caption gallery-frame__caption--static">
                                    <span>Upcoming</span>
                                    <h2>More photographs coming soon</h2>
                                    <p>Add approved photographs with short captions.</p>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <x-layout.mind-training-cta
        eyebrow="Take the First Step"
        title="Connect after a moment of inspiration."
        description="Have a question about sessions, the book or an event? Get in touch to discuss what you are looking for."
        button-text="Send Your Enquiry"
        :button-url="route('contact')"
        :highlights="['Sessions', 'Book', 'Events', 'Growth']"
    />

    <x-layout.footer />
@endsection
