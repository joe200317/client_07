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
                <span class="hero-studio__badge float-slow">Corporate Mind Wellness</span>

                <h1 id="hero-title">
                    Train your mind for
                    <span class="text-warm-gradient">clarity</span> &amp; <span class="text-warm-gradient">focus.</span>
                </h1>

                <p class="hero-studio__lead">
                    Practical frameworks for individuals and teams who want sharper attention,
                    steadier energy, and everyday cognitive performance.
                </p>

                <div class="hero-studio__audience" role="list" aria-label="Who it’s for">
                    <span role="listitem">Individuals</span>
                    <span role="listitem">Teams</span>
                    <span role="listitem">Leaders</span>
                </div>

                <div class="hero-studio__actions">
                    <a href="{{ route('contact') }}" class="btn btn-primary" data-open-session-modal>
                        Book a Session <span aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('programs') }}" class="btn btn-outline">
                        Explore Programs
                    </a>
                </div>

                <ul class="hero-studio__trust" aria-label="Formats">
                    <li>
                        <strong>1:1</strong>
                        <span>Personal coaching</span>
                    </li>
                    <li>
                        <strong>Cohorts</strong>
                        <span>Team workshops</span>
                    </li>
                    <li>
                        <strong>Daily</strong>
                        <span>Practice loops</span>
                    </li>
                </ul>

                <div class="hero-studio__highlights" aria-label="Focus highlights">
                    <article>
                        <span class="hero-studio__hi-icon" aria-hidden="true">◎</span>
                        <div>
                            <strong>Clarity</strong>
                            <small>Clearer decisions under pressure</small>
                        </div>
                    </article>
                    <article>
                        <span class="hero-studio__hi-icon" aria-hidden="true">✦</span>
                        <div>
                            <strong>Focus</strong>
                            <small>Attention you can return to</small>
                        </div>
                    </article>
                    <article>
                        <span class="hero-studio__hi-icon" aria-hidden="true">△</span>
                        <div>
                            <strong>Growth</strong>
                            <small>Corporate &amp; 1-on-1 paths</small>
                        </div>
                    </article>
                </div>

                <aside class="hero-studio__session">
                    <span class="hero-studio__session-dot" aria-hidden="true"></span>
                    <div>
                        <strong>Next session highlight</strong>
                        <p>12-minute focus sprint · practical, desk-friendly, repeatable.</p>
                    </div>
                    <a href="{{ route('contact') }}" data-open-session-modal>Book <span aria-hidden="true">→</span></a>
                </aside>
            </div>

            <div class="hero-studio__panel" data-hero-slider>
                <div class="hero-studio__panel-top">
                    <span class="hero-studio__live"><i></i> Live practice track</span>
                    <div class="hero-studio__dots" role="tablist" aria-label="Skill slides">
                        <button type="button" class="is-active" data-hero-dot="0" aria-label="Focus slide" aria-selected="true"></button>
                        <button type="button" data-hero-dot="1" aria-label="Clarity slide" aria-selected="false"></button>
                        <button type="button" data-hero-dot="2" aria-label="Energy slide" aria-selected="false"></button>
                        <button type="button" data-hero-dot="3" aria-label="Excellence slide" aria-selected="false"></button>
                    </div>
                </div>

                <div class="hero-studio__slides" aria-live="polite">
                    <article class="hero-studio__slide is-active" data-hero-slide="0">
                        <div class="hero-studio__media hero-studio__media--face">
                            <img
                                src="{{ asset('images/mindfulness-hero.png') }}"
                                alt="Professional practising calm focus in warm light"
                                width="640"
                                height="400"
                                loading="eager"
                            >
                        </div>
                        <div class="hero-studio__slide-body">
                            <span class="hero-studio__slide-kicker">01 · Focus</span>
                            <h2>Return attention in one clean loop</h2>
                            <p>Notice the drift, name the target, begin again — a 12-minute sprint you can reuse in any meeting.</p>
                            <div class="hero-studio__slide-meta">
                                <span>12 min</span>
                                <span>Daily</span>
                                <span>Desk-friendly</span>
                            </div>
                        </div>
                    </article>

                    <article class="hero-studio__slide" data-hero-slide="1" hidden>
                        <div class="hero-studio__media hero-studio__media--portrait">
                            <img
                                src="{{ asset('images/blogs-growth-reflection.webp') }}"
                                alt="Quiet reflection for clearer decisions"
                                width="640"
                                height="400"
                                loading="lazy"
                            >
                        </div>
                        <div class="hero-studio__slide-body">
                            <span class="hero-studio__slide-kicker">02 · Clarity</span>
                            <h2>Make decisions with less mental noise</h2>
                            <p>Sort signal from clutter with short clarity checks before high-stakes conversations.</p>
                            <div class="hero-studio__slide-meta">
                                <span>8 min</span>
                                <span>Leaders</span>
                                <span>Teams</span>
                            </div>
                        </div>
                    </article>

                    <article class="hero-studio__slide" data-hero-slide="2" hidden>
                        <div class="hero-studio__media hero-studio__media--pair">
                            <img
                                src="{{ asset('images/blogs-memory-conversation.png') }}"
                                alt="Team conversation that restores shared energy"
                                width="640"
                                height="400"
                                loading="lazy"
                            >
                        </div>
                        <div class="hero-studio__slide-body">
                            <span class="hero-studio__slide-kicker">03 · Energy</span>
                            <h2>Protect stamina across the workday</h2>
                            <p>Micro-recovery cues that keep cognitive energy steady without a full schedule reset.</p>
                            <div class="hero-studio__slide-meta">
                                <span>5 min</span>
                                <span>Recovery</span>
                                <span>Repeatable</span>
                            </div>
                        </div>
                    </article>

                    <article class="hero-studio__slide" data-hero-slide="3" hidden>
                        <div class="hero-studio__media hero-studio__media--excellence">
                            <img
                                src="{{ asset('images/meditate-hero.avif') }}"
                                alt="Calm practice building personal excellence"
                                width="640"
                                height="400"
                                loading="lazy"
                            >
                        </div>
                        <div class="hero-studio__slide-body">
                            <span class="hero-studio__slide-kicker">04 · Excellence</span>
                            <h2>Turn practice into personal standard</h2>
                            <p>Small, durable habits that compound into clearer performance at work and in life.</p>
                            <div class="hero-studio__slide-meta">
                                <span>Habits</span>
                                <span>Growth</span>
                                <span>Corporate</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="hero-studio__controls">
                    <button type="button" class="hero-studio__nav" data-hero-prev aria-label="Previous skill">‹</button>
                    <button type="button" class="hero-studio__nav" data-hero-next aria-label="Next skill">›</button>
                    <a href="{{ route('programs') }}" class="hero-studio__panel-link">See programs <span aria-hidden="true">→</span></a>
                </div>

                <ol class="hero-studio__steps">
                    <li><strong>Notice</strong><span>Map the pattern</span></li>
                    <li><strong>Practise</strong><span>Run the drill</span></li>
                    <li><strong>Perform</strong><span>Keep the habit</span></li>
                </ol>
            </div>
        </div>
    </div>
</section>
