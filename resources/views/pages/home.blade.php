@extends('layouts.app')

@section('title', 'Mrs. Anita Anand Dhumal | Discover Your Unique Power')

@section('meta_description', 'Build confidence, understand your mind and turn your dreams into action with practical lessons from Mrs. Anita Anand Dhumal — author, businesswoman and Certified Professional Mind Trainer.')

@section('meta_keywords', 'Anita Anand Dhumal, mind trainer, confidence, personal growth, habits, goals, Pabal Maharashtra')

@push('styles')
    @vite(['resources/css/pages/home.css', 'resources/css/pages/programs.css'])
@endpush

@section('content')
    <x-layout.navbar />

    <main class="home-page">
        <x-home.hero />

        <section class="impact-bar" aria-label="Focus areas">
            <div class="section-container impact-bar__grid">
                <article class="impact-bar__item">
                    <span class="impact-bar__icon" aria-hidden="true">◎</span>
                    <div>
                        <strong>Thoughts</strong>
                        <span>Understand overthinking</span>
                    </div>
                </article>
                <article class="impact-bar__item">
                    <span class="impact-bar__icon" aria-hidden="true">◇</span>
                    <div>
                        <strong>Confidence</strong>
                        <span>Build self-respect</span>
                    </div>
                </article>
                <article class="impact-bar__item">
                    <span class="impact-bar__icon" aria-hidden="true">✦</span>
                    <div>
                        <strong>Goals</strong>
                        <span>Set direction and act</span>
                    </div>
                </article>
                <article class="impact-bar__item">
                    <span class="impact-bar__icon" aria-hidden="true">▲</span>
                    <div>
                        <strong>Balance</strong>
                        <span>Personal needs &amp; family</span>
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
                        <p class="section-kicker">Programs</p>
                        <h2>Learn. Practise. <span class="text-warm-gradient">Grow.</span></h2>
                        <p>Explore personal growth through mind training, self-belief, better habits and clear goals.</p>
                    </div>
                    <a href="{{ route('programs') }}" class="editorial-link">All programs <span aria-hidden="true">→</span></a>
                </header>

                <div class="home-rail reveal" aria-label="Program themes">
                    <span>Mind training</span>
                    <span>Self-belief</span>
                    <span>Better habits</span>
                    <span>Clear goals</span>
                    <span>Independent living</span>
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
                                <div class="program-offer-badges"><span>Sessions</span></div>
                                <h3>Enquire About Sessions</h3>
                                <p>Connect with Mrs. Anita to discuss your needs and learn about available sessions.</p>
                                <div class="program-offer-action">
                                    <a href="{{ route('contact') }}" class="program-card-cta">Enquire About Sessions <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>

        <section class="core-pillars section-pad" id="about-anita">
            <div class="home-section-glow home-section-glow--soft" aria-hidden="true">
                <span class="home-section-glow__mesh"></span>
                <span class="home-section-glow__orb home-section-glow__orb--b"></span>
            </div>
            <x-home.leaf class="home-leaf home-leaf--pillars float-slow-alt" />
            <div class="section-container core-pillars__layout">
                <aside class="core-pillars__summary reveal">
                    <p class="section-kicker">About Mrs. Anita</p>
                    <h2>A Personal Journey. A Purpose to <span class="text-warm-gradient">Help Others.</span></h2>
                    <p>
                        Mrs. Anita Anand Dhumal is an author, businesswoman and Certified Professional Mind Trainer
                        from Pabal, Maharashtra. She continued learning while raising her children and caring for a joint family.
                    </p>
                    <div class="core-pillars__tags">
                        <span>Author</span>
                        <span>Businesswoman</span>
                        <span>Mind Trainer</span>
                    </div>

                    <div class="core-pillars__micro">
                        <span class="core-pillars__micro-label">Her purpose today</span>
                        <strong>Recognise your strengths</strong>
                        <p>Helping people take practical steps towards their dreams — with clarity, confidence and care.</p>
                    </div>

                    <a href="{{ route('about') }}" class="editorial-link">Read her story <span aria-hidden="true">→</span></a>
                </aside>

                <ol class="core-timeline reveal">
                    <li>
                        <span class="core-timeline__num">01</span>
                        <div>
                            <h3>Learning while caring</h3>
                            <p>She kept learning while raising her children and caring for a joint family.</p>
                            <div class="core-timeline__pills">
                                <span>Family</span>
                                <span>Growth</span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <span class="core-timeline__num">02</span>
                        <div>
                            <h3>Building a business</h3>
                            <p>With her family's support, she built a healthcare products business managed for over a decade.</p>
                            <div class="core-timeline__pills">
                                <span>Business</span>
                                <span>Support</span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <span class="core-timeline__num">03</span>
                        <div>
                            <h3>Helping others grow</h3>
                            <p>Today her work helps people recognise their strengths and take practical steps towards their dreams.</p>
                            <div class="core-timeline__pills">
                                <span>Strengths</span>
                                <span>Action</span>
                            </div>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section class="insights-section section-pad" id="my-book">
            <div class="home-section-glow home-section-glow--soft" aria-hidden="true">
                <span class="home-section-glow__mesh"></span>
                <span class="home-section-glow__orb home-section-glow__orb--d"></span>
            </div>
            <x-home.leaf class="home-leaf home-leaf--insights float-slow-alt" />
            <div class="section-container">
                <header class="home-section-head reveal">
                    <div>
                        <p class="section-kicker">My Book</p>
                        <h2>Your Unique Power Can <span class="text-warm-gradient">Transform Your Life</span></h2>
                        <p>Turn Dreams into Action — simple lessons across twenty chapters.</p>
                    </div>
                    <a href="{{ route('contact') }}" class="editorial-link">Enquire About the Book <span aria-hidden="true">→</span></a>
                </header>

                <div class="home-rail reveal" aria-label="Book themes">
                    <span>Understand yourself</span>
                    <span>Handle fear</span>
                    <span>Thoughtful decisions</span>
                    <span>Useful habits</span>
                </div>

                <div class="insights-editorial">
                    <article class="insight-feature reveal">
                        <div class="insight-feature__top">
                            <div class="insight-card__badge">Book</div>
                            <span class="insight-feature__mark" aria-hidden="true">20</span>
                        </div>
                        <h3>Turn Dreams into Action</h3>
                        <p>
                            Discover simple lessons on understanding yourself, handling fear, making thoughtful decisions
                            and building useful habits. Across twenty chapters, Mrs. Anita guides you towards a fuller life
                            where your dreams, daily happiness and care for others can grow together.
                        </p>
                        <div class="insight-feature__meta">
                            <span>20 chapters</span>
                            <span>Practical lessons</span>
                        </div>
                        <ul class="insight-feature__list">
                            <li>Understand yourself</li>
                            <li>Handle fear with clarity</li>
                            <li>Build useful habits</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="editorial-link" aria-label="Enquire about the book">Enquire About the Book <span aria-hidden="true">→</span></a>
                    </article>
                    <div class="insights-stack">
                        <article class="insight-card reveal">
                            <div class="insight-card__badge">Focus</div>
                            <h3>Understanding thoughts</h3>
                            <p>Learn to notice overthinking and return to clearer choices.</p>
                        </article>
                        <article class="insight-card reveal">
                            <div class="insight-card__badge">Growth</div>
                            <h3>Building confidence</h3>
                            <p>Strengthen self-respect and take steps that feel true to you.</p>
                        </article>
                        <article class="insight-card insight-card--tip reveal">
                            <div class="insight-card__badge">Action</div>
                            <h3>Give dreams a place</h3>
                            <p>Make room for your goals alongside daily happiness and care for others.</p>
                        </article>
                    </div>
                </div>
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
                    <p class="section-kicker">Testimonials</p>
                    <h2>Experiences That <span class="text-warm-gradient">Matter</span></h2>
                    <p>Read personal experiences shared by people who have learned with Mrs. Anita.</p>
                </header>

                <div class="home-rail home-rail--center reveal" aria-label="Story themes">
                    <span>Confidence</span>
                    <span>Habits</span>
                    <span>Clear choices</span>
                    <span>Independence</span>
                </div>

                <div class="stories-preview reveal">
                    <article class="stories-preview__card">
                        <span class="stories-preview__mark" aria-hidden="true">“</span>
                        <p>Approved testimonials will appear here before publishing.</p>
                        <div class="stories-preview__meta">
                            <strong>Coming soon</strong>
                            <span>Shared with care</span>
                        </div>
                    </article>
                    <article class="stories-preview__card">
                        <span class="stories-preview__mark" aria-hidden="true">“</span>
                        <p>Personal experiences from people who have learned with Mrs. Anita.</p>
                        <div class="stories-preview__meta">
                            <strong>Real voices</strong>
                            <span>With permission</span>
                        </div>
                    </article>
                    <article class="stories-preview__card">
                        <span class="stories-preview__mark" aria-hidden="true">“</span>
                        <p>Stories that show practical steps towards confidence and clearer goals.</p>
                        <div class="stories-preview__meta">
                            <strong>Growth</strong>
                            <span>Everyday lessons</span>
                        </div>
                    </article>
                </div>

                <div class="stories-note reveal">
                    <span aria-hidden="true">✦</span>
                    <p>Add approved testimonials here before publishing.</p>
                    <a href="{{ route('testimonials') }}" class="editorial-link">View testimonials <span aria-hidden="true">→</span></a>
                </div>
            </div>

            @if (($homeTestimonials ?? collect())->count() > 2)
                <div class="home-stories-marquee reveal">
                    <x-testimonials.marquee
                        :testimonials="$homeTestimonials"
                        label="Testimonials scrolling horizontally"
                    />
                </div>
            @endif
        </section>

        <section class="home-warm-cta section-pad">
            <x-home.leaf class="home-leaf home-leaf--cta-left float-slow" />
            <x-home.leaf class="home-leaf home-leaf--cta-right float-slow-alt" />
            <div class="section-container">
                <div class="home-warm-cta__panel reveal">
                    <div class="home-warm-cta__copy">
                        <p class="section-kicker">Take the First Step</p>
                        <h2>Ready to discover your <span class="text-warm-gradient">unique power</span>?</h2>
                        <p>Explore programs or book a session to discuss what you are looking for.</p>
                    </div>
                    <div class="home-warm-cta__actions">
                        <a href="{{ route('programs') }}" class="btn btn-primary">Explore Programs <span aria-hidden="true">↗</span></a>
                        <a href="{{ route('contact') }}" class="btn btn-outline" data-open-session-modal>Book a Session</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-layout.footer />
@endsection
