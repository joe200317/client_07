<section class="hero-studio" aria-labelledby="hero-title">
    <div class="hero-studio__bg" aria-hidden="true">
        <span class="hero-studio__mesh"></span>
        <span class="hero-studio__orb hero-studio__orb--a"></span>
        <span class="hero-studio__orb hero-studio__orb--b"></span>
    </div>

    <x-home.leaf class="hero-studio__leaf hero-studio__leaf--left float-slow" />
    <x-home.leaf class="hero-studio__leaf hero-studio__leaf--right float-slow-alt" />

    <div class="section-container hero-studio__shell">
        <div class="hero-studio__grid">
            <div class="hero-studio__copy">
                <span class="hero-studio__badge float-slow">Mrs. Anita Anand Dhumal</span>

                <h1 id="hero-title">
                    Discover Your
                    <span class="text-warm-gradient">Unique Power</span>
                </h1>

                <p class="hero-studio__lead">
                    Build confidence, understand your mind and turn your dreams into action.
                    Mrs. Anita Anand Dhumal shares practical lessons to help you develop better habits,
                    make clear choices and move towards a more independent life.
                </p>

                <div class="hero-studio__audience" role="list" aria-label="Focus of the work">
                    <span role="listitem">Confidence</span>
                    <span role="listitem">Better habits</span>
                    <span role="listitem">Clear choices</span>
                </div>

                <div class="hero-studio__actions">
                    <a href="{{ route('programs') }}" class="btn btn-primary">
                        Explore Programs <span aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline" data-open-session-modal>
                        Book a Session
                    </a>
                </div>

                <ul class="hero-studio__trust" aria-label="About Mrs. Anita">
                    <li>
                        <strong>Author</strong>
                        <span>Practical life lessons</span>
                    </li>
                    <li>
                        <strong>Businesswoman</strong>
                        <span>Healthcare products</span>
                    </li>
                    <li>
                        <strong>Mind Trainer</strong>
                        <span>Certified professional</span>
                    </li>
                </ul>

                <div class="hero-studio__highlights" aria-label="What you can build">
                    <article>
                        <span class="hero-studio__hi-icon" aria-hidden="true">◎</span>
                        <div>
                            <strong>Confidence</strong>
                            <small>Understand your strengths</small>
                        </div>
                    </article>
                    <article>
                        <span class="hero-studio__hi-icon" aria-hidden="true">✦</span>
                        <div>
                            <strong>Habits</strong>
                            <small>Simple steps that stick</small>
                        </div>
                    </article>
                    <article>
                        <span class="hero-studio__hi-icon" aria-hidden="true">△</span>
                        <div>
                            <strong>Action</strong>
                            <small>Turn dreams into movement</small>
                        </div>
                    </article>
                </div>

                <aside class="hero-studio__session">
                    <span class="hero-studio__session-dot" aria-hidden="true"></span>
                    <div>
                        <strong>Ready to begin?</strong>
                        <p>Explore programs or book a session to discuss your goals.</p>
                    </div>
                    <a href="{{ route('contact') }}" data-open-session-modal>Book <span aria-hidden="true">→</span></a>
                </aside>
            </div>

            <div class="hero-studio__panel" data-hero-slider>
                <div class="hero-studio__panel-top">
                    <span class="hero-studio__live"><i></i> Personal growth path</span>
                    <div class="hero-studio__dots" role="tablist" aria-label="Growth slides">
                        <button type="button" class="is-active" data-hero-dot="0" aria-label="Confidence slide" aria-selected="true"></button>
                        <button type="button" data-hero-dot="1" aria-label="Habits slide" aria-selected="false"></button>
                        <button type="button" data-hero-dot="2" aria-label="Goals slide" aria-selected="false"></button>
                        <button type="button" data-hero-dot="3" aria-label="Balance slide" aria-selected="false"></button>
                    </div>
                </div>

                <div class="hero-studio__slides" aria-live="polite">
                    <article class="hero-studio__slide is-active" data-hero-slide="0">
                        <div class="hero-studio__media hero-studio__media--face">
                            <img
                                src="{{ asset('images/mindfulness-hero.png') }}"
                                alt="Quiet moment of personal reflection"
                                width="640"
                                height="400"
                                loading="eager"
                            >
                        </div>
                        <div class="hero-studio__slide-body">
                            <span class="hero-studio__slide-kicker">01 · Confidence</span>
                            <h2>Build self-belief and self-respect</h2>
                            <p>Learn to recognise your strengths and take practical steps with greater independence.</p>
                            <div class="hero-studio__slide-meta">
                                <span>Self-belief</span>
                                <span>Clarity</span>
                                <span>Growth</span>
                            </div>
                        </div>
                    </article>

                    <article class="hero-studio__slide" data-hero-slide="1" hidden>
                        <div class="hero-studio__media hero-studio__media--portrait">
                            <img
                                src="{{ asset('images/blogs-growth-reflection.webp') }}"
                                alt="Building better everyday habits"
                                width="640"
                                height="400"
                                loading="lazy"
                            >
                        </div>
                        <div class="hero-studio__slide-body">
                            <span class="hero-studio__slide-kicker">02 · Habits</span>
                            <h2>Develop better habits that support you</h2>
                            <p>Simple, useful routines that help you handle fear, make thoughtful decisions and stay consistent.</p>
                            <div class="hero-studio__slide-meta">
                                <span>Daily</span>
                                <span>Practical</span>
                                <span>Steady</span>
                            </div>
                        </div>
                    </article>

                    <article class="hero-studio__slide" data-hero-slide="2" hidden>
                        <div class="hero-studio__media hero-studio__media--pair">
                            <img
                                src="{{ asset('images/blogs-memory-conversation.png') }}"
                                alt="Setting clear goals and taking action"
                                width="640"
                                height="400"
                                loading="lazy"
                            >
                        </div>
                        <div class="hero-studio__slide-body">
                            <span class="hero-studio__slide-kicker">03 · Goals</span>
                            <h2>Set goals and take your first step</h2>
                            <p>Turn dreams into action with clear choices, even when fear tries to slow you down.</p>
                            <div class="hero-studio__slide-meta">
                                <span>Action</span>
                                <span>Direction</span>
                                <span>Courage</span>
                            </div>
                        </div>
                    </article>

                    <article class="hero-studio__slide" data-hero-slide="3" hidden>
                        <div class="hero-studio__media hero-studio__media--excellence">
                            <img
                                src="{{ asset('images/meditate-hero.avif') }}"
                                alt="Balancing personal needs and family life"
                                width="640"
                                height="400"
                                loading="lazy"
                            >
                        </div>
                        <div class="hero-studio__slide-body">
                            <span class="hero-studio__slide-kicker">04 · Balance</span>
                            <h2>Balance personal needs and family duties</h2>
                            <p>Make space for your dreams, daily happiness and care for others — growing together.</p>
                            <div class="hero-studio__slide-meta">
                                <span>Family</span>
                                <span>Self-care</span>
                                <span>Harmony</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="hero-studio__controls">
                    <button type="button" class="hero-studio__nav" data-hero-prev aria-label="Previous slide">‹</button>
                    <button type="button" class="hero-studio__nav" data-hero-next aria-label="Next slide">›</button>
                    <a href="{{ route('programs') }}" class="hero-studio__panel-link">See programs <span aria-hidden="true">→</span></a>
                </div>

                <ol class="hero-studio__steps">
                    <li><strong>Learn</strong><span>Understand yourself</span></li>
                    <li><strong>Practise</strong><span>Build better habits</span></li>
                    <li><strong>Grow</strong><span>Take clear action</span></li>
                </ol>
            </div>
        </div>
    </div>
</section>
