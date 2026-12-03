<footer class="site-footer">
    <x-home.leaf class="footer-leaf footer-leaf--left float-slow" />
    <x-home.leaf class="footer-leaf footer-leaf--right float-slow-alt" />

    <div class="section-container">
        <div class="footer-main">
            <div class="footer-brand-block">
                <a href="{{ route('home') }}" class="footer-brand" aria-label="Mrs. Anita Anand Dhumal home">
                    <img class="footer-brand-icon" src="{{ asset('images/mind-training-lotus-mark.png') }}" alt="" width="40" height="38">
                    <span>Mrs. Anita Anand Dhumal<small>Author · Businesswoman · Certified Professional Mind Trainer</small></span>
                </a>
                <p>Understand yourself. Build better habits. Give your dreams a place in your life.</p>
                <div class="footer-pills" role="list" aria-label="Focus areas">
                    <span role="listitem">Confidence</span>
                    <span role="listitem">Habits</span>
                    <span role="listitem">Goals</span>
                    <span role="listitem">Balance</span>
                </div>
            </div>

            <div class="footer-column">
                <h2>Explore</h2>
                <nav aria-label="Footer navigation">
                    <a href="{{ route('about') }}">About</a>
                    <a href="{{ route('programs') }}">Programs</a>
                    <a href="{{ route('testimonials') }}">Testimonials</a>
                    <a href="{{ route('blogs') }}">Blog</a>
                    <a href="{{ route('gallery') }}">Gallery</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </nav>
            </div>

            <div class="footer-column">
                <h2>Focus areas</h2>
                <nav aria-label="Focus areas">
                    <a href="{{ route('programs') }}#program-options">Thoughts &amp; overthinking</a>
                    <a href="{{ route('programs') }}#program-options">Confidence &amp; self-respect</a>
                    <a href="{{ route('programs') }}#program-options">Goals &amp; action</a>
                    <a href="{{ route('programs') }}#program-options">Personal &amp; family balance</a>
                </nav>
            </div>

            <div class="footer-column footer-column--start">
                <h2>Start</h2>
                <p class="footer-start-copy">Have a question about sessions, the book or an event? Get in touch.</p>
                <a href="{{ route('contact') }}" class="footer-start-link">Send your enquiry <span aria-hidden="true">→</span></a>
                <ul class="footer-meta" aria-label="Ways to begin">
                    <li>Book a session</li>
                    <li>Enquire about programs</li>
                    <li>Ask about the book</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} Mrs. Anita Anand Dhumal. All rights reserved.</p>
            <p>Understand yourself. Build better habits. Give your dreams a place in your life.</p>
        </div>
    </div>
</footer>
