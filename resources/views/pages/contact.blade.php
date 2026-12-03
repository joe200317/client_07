@extends('layouts.app')

@section('title', 'Contact | Take the First Step | Mrs. Anita Anand Dhumal')

@section('meta_description', 'Have a question about sessions, the book or an event? Get in touch with Mrs. Anita Anand Dhumal to discuss what you are looking for.')

@section('meta_keywords', 'contact, enquire, book a session, Anita Anand Dhumal, mind trainer')

@push('styles')
    @vite('resources/css/pages/contact.css')
@endpush

@section('content')
    <x-layout.navbar />

    <main class="contact-page">
        <section class="contact-hero" aria-labelledby="contact-hero-title">
            <div class="contact-hero__bg" aria-hidden="true">
                <span class="contact-hero__mesh"></span>
                <span class="contact-hero__orb contact-hero__orb--a"></span>
                <span class="contact-hero__orb contact-hero__orb--b"></span>
            </div>
            <x-home.leaf class="contact-leaf contact-leaf--hero-left float-slow" />
            <x-home.leaf class="contact-leaf contact-leaf--hero-right float-slow-alt" />

            <div class="section-container contact-hero__shell">
                <nav class="contact-hero__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span>
                    <span>Contact</span>
                </nav>

                <div class="contact-hero__grid">
                    <div class="contact-hero__copy">
                        <div class="contact-hero__top">
                            <span class="contact-hero__badge">Contact</span>
                            <div class="contact-hero__chips" role="list">
                                <span role="listitem">Sessions</span>
                                <span role="listitem">Book</span>
                                <span role="listitem">Events</span>
                            </div>
                        </div>

                        <h1 id="contact-hero-title">
                            Take the
                            <span class="text-warm-gradient">First Step</span>
                        </h1>
                        <p class="contact-hero__lead">
                            Have a question about sessions, the book or an event? Get in touch to discuss what you are looking for.
                        </p>

                        <div class="contact-hero__actions">
                            <a href="#contact-form" class="btn btn-primary">Send Your Enquiry <span aria-hidden="true">↓</span></a>
                            <a href="{{ route('programs') }}" class="btn btn-outline">Explore Programs</a>
                        </div>

                        <ul class="contact-hero__proof" aria-label="Ways to begin">
                            <li><strong>Sessions</strong><span>Discuss your needs</span></li>
                            <li><strong>Book</strong><span>Enquire about the book</span></li>
                            <li><strong>Events</strong><span>Ask about gatherings</span></li>
                        </ul>
                    </div>

                    <aside class="contact-hero__board" aria-label="Ways to connect">
                        <header class="contact-hero__board-head">
                            <p class="contact-hero__board-kicker">Enquiry options</p>
                            <h2>Tell us what you want to explore</h2>
                        </header>
                        <div class="contact-hero__topics">
                            <article>
                                <span>01</span>
                                <div>
                                    <strong>Sessions</strong>
                                    <p>Discuss confidence, habits, goals and balance.</p>
                                </div>
                            </article>
                            <article>
                                <span>02</span>
                                <div>
                                    <strong>The book</strong>
                                    <p>Enquire about Your Unique Power Can Transform Your Life.</p>
                                </div>
                            </article>
                            <article>
                                <span>03</span>
                                <div>
                                    <strong>Events</strong>
                                    <p>Ask about upcoming sessions and gatherings.</p>
                                </div>
                            </article>
                            <article>
                                <span>04</span>
                                <div>
                                    <strong>General enquiry</strong>
                                    <p>Share any question — we will help you begin.</p>
                                </div>
                            </article>
                        </div>
                        <div class="contact-hero__note">
                            <strong>From Pabal, Maharashtra</strong>
                            <p>Author · Businesswoman · Certified Professional Mind Trainer</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="contact-main section-pad">
            <div class="section-container contact-workspace">
                <aside class="contact-workspace__left reveal">
                    <p class="section-kicker">Choose a starting point</p>
                    <h2>Every enquiry can begin differently</h2>

                    <div class="contact-path-stack">
                        <a href="{{ route('programs') }}" class="contact-path-card contact-path-card--interactive">
                            <span>01</span>
                            <div>
                                <h3>Enquire About Sessions</h3>
                                <p>Connect to discuss your needs and learn about available sessions.</p>
                            </div>
                        </a>
                        <a href="{{ route('home') }}#my-book" class="contact-path-card contact-path-card--interactive">
                            <span>02</span>
                            <div>
                                <h3>Enquire About the Book</h3>
                                <p>Ask about Turn Dreams into Action and the twenty practical chapters.</p>
                            </div>
                        </a>
                        <a href="{{ route('about') }}" class="contact-path-card contact-path-card--interactive">
                            <span>03</span>
                            <div>
                                <h3>Learn about Mrs. Anita</h3>
                                <p>Read her personal journey and purpose to help others.</p>
                            </div>
                        </a>
                    </div>

                    <div class="contact-detail-list">
                        <div class="contact-detail">
                            <span class="contact-detail-icon" aria-hidden="true">
                                <svg viewBox="0 0 48 48" fill="none">
                                    <path d="M24 42s14-13 14-26A14 14 0 0 0 10 16c0 13 14 26 14 26Z"/>
                                    <circle cx="24" cy="16" r="5"/>
                                </svg>
                            </span>
                            <span><small>Based in</small><strong>Pabal, Maharashtra</strong></span>
                        </div>
                    </div>

                    <div class="contact-hours">
                        <span aria-hidden="true">✦</span>
                        <p><strong>Take the first step</strong><small>Sessions · Book · Events</small></p>
                    </div>
                </aside>

                <form class="contact-form contact-form--elevated reveal" id="contact-form" action="{{ route('contact.store') }}" method="post">
                    @csrf
                    <div class="contact-form-heading">
                        <p class="section-kicker">Enquiry Form</p>
                        <h2>Send Your Enquiry</h2>
                    </div>

                    @if (session('status'))
                        <div class="contact-form-status" role="status">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="contact-form-error" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <div class="contact-form-grid">
                        <label>
                            <span>Name</span>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" required>
                        </label>
                        <label>
                            <span>Email</span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                        </label>
                        <label>
                            <span>Phone Number</span>
                            <input type="tel" name="phone" value="{{ old('phone') }}" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="00000 00000">
                        </label>
                        <label>
                            <span>I am interested in</span>
                            <select class="contact-native-select" name="interest" required aria-hidden="true" tabindex="-1">
                                <option value="">Choose a focus</option>
                                @foreach ([
                                    'Sessions',
                                    'The book',
                                    'An event',
                                    'General enquiry',
                                ] as $interest)
                                    <option value="{{ $interest }}" @selected(old('interest') === $interest)>{{ $interest }}</option>
                                @endforeach
                            </select>
                            <button class="contact-dropdown" type="button" aria-haspopup="listbox" aria-expanded="false">
                                <span class="contact-dropdown-value">{{ old('interest') ?: 'Choose a focus' }}</span>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m7 10 5 5 5-5"/>
                                </svg>
                            </button>
                            <div class="contact-dropdown-menu" role="listbox" aria-label="I am interested in">
                                <button type="button" role="option" data-value="">Choose a focus</button>
                                <button type="button" role="option" data-value="Sessions">Sessions</button>
                                <button type="button" role="option" data-value="The book">The book</button>
                                <button type="button" role="option" data-value="An event">An event</button>
                                <button type="button" role="option" data-value="General enquiry">General enquiry</button>
                            </div>
                        </label>
                    </div>

                    <label class="contact-form-message">
                        <span>Message</span>
                        <textarea name="message" rows="5" placeholder="Share your question or what you are looking for" required>{{ old('message') }}</textarea>
                    </label>

                    <button type="submit" class="btn btn-primary">
                        Send Your Enquiry <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </section>
    </main>

    <x-layout.mind-training-cta
        eyebrow="A thoughtful next step"
        title="Understand yourself. Build better habits."
        description="Give your dreams a place in your life — explore programs or send your enquiry today."
        button-text="Explore Programs"
        :button-url="route('programs')"
        :highlights="['Confidence', 'Habits', 'Goals', 'Balance']"
    />

    <x-layout.footer />
@endsection
