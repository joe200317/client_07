@extends('layouts.app')

@section('title', 'Mind Training Gallery | Sessions, Workshops & Moments')

@section('meta_description', 'Explore moments from Mind Training sessions, workshops and shared learning experiences for individuals and teams.')

@section('meta_keywords', 'mind training gallery, corporate wellness sessions, workshops, learning moments')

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
                                <span role="listitem">Workshops</span>
                                <span role="listitem">Practice</span>
                            </div>
                        </div>

                        <h1 id="gallery-hero-title">
                            Moments from
                            <span class="text-warm-gradient">sessions, workshops and practice.</span>
                        </h1>
                        <p class="gallery-hero__lead">
                            A visual look at Mind Training experiences for individuals and corporate teams.
                        </p>

                        <div class="gallery-hero__actions">
                            <a href="#gallery-collection" class="btn btn-primary">Browse moments <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('programs') }}" class="btn btn-outline">View programs</a>
                        </div>

                        <ul class="gallery-hero__proof" aria-label="What you’ll see">
                            <li><strong>Sessions</strong><span>Focused practice rooms</span></li>
                            <li><strong>Workshops</strong><span>Team learning days</span></li>
                            <li><strong>Practice</strong><span>Everyday training cues</span></li>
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
                        <h2>Learning, growth and <span class="text-warm-gradient">shared practice</span></h2>
                    </div>
                    <p>Browse moments from sessions and workshops — more will land here as they are shared.</p>
                </header>

                @if ($photos->isEmpty())
                    <div class="gallery-empty reveal">
                        <span aria-hidden="true">✦</span>
                        <p class="section-kicker">A growing collection</p>
                        <h2>Gallery photos are coming soon.</h2>
                        <p>New moments will appear here as workshops and programs are shared.</p>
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
                                    <h2>New gallery moments coming soon</h2>
                                    <p>More workshop and learning moments will be shared here soon.</p>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <x-layout.mind-training-cta
        eyebrow="See what growth can look like"
        title="Make room for a more intentional way to learn."
        description="From focus to memory, mind training can meet you in the moments that matter."
        button-text="Explore programs"
        :button-url="route('programs')"
    />

    <x-layout.footer />
@endsection
