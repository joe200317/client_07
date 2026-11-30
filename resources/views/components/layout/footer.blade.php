<footer class="site-footer">
    <x-home.leaf class="footer-leaf footer-leaf--left float-slow" />
    <x-home.leaf class="footer-leaf footer-leaf--right float-slow-alt" />

    <div class="section-container">
        <div class="footer-main">
            <div class="footer-brand-block">
                <a href="{{ route('home') }}" class="footer-brand" aria-label="Mind Training home">
                    <img class="footer-brand-icon" src="{{ asset('images/mind-training-lotus-mark.png') }}" alt="" width="40" height="38">
                    <span>Mind Training<small>Mind &amp; memory development</small></span>
                </a>
                <p>Practical mind training to support focus, learning and personal growth in everyday life.</p>
                <div class="footer-pills" role="list" aria-label="Focus areas">
                    <span role="listitem">Clarity</span>
                    <span role="listitem">Focus</span>
                    <span role="listitem">Memory</span>
                    <span role="listitem">Growth</span>
                </div>
            </div>

            <div class="footer-column">
                <h2>Explore</h2>
                <nav aria-label="Footer navigation">
                    <a href="{{ route('about') }}">About us</a>
                    <a href="{{ route('programs') }}">Programs</a>
                    <a href="{{ route('testimonials') }}">Learner stories</a>
                    <a href="{{ route('blogs') }}">Blog</a>
                    <a href="{{ route('gallery') }}">Gallery</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </nav>
            </div>

            <div class="footer-column">
                <h2>Practice</h2>
                <nav aria-label="Practice areas">
                    <a href="{{ route('programs') }}#program-options">Attention skills</a>
                    <a href="{{ route('programs') }}#program-options">Memory methods</a>
                    <a href="{{ route('programs') }}#available-programs">Learning habits</a>
                    <a href="{{ route('programs') }}">Team formats</a>
                </nav>
            </div>

            <div class="footer-column footer-column--start">
                <h2>Start</h2>
                <p class="footer-start-copy">Ready for a practical next step? Tell us what you want to strengthen.</p>
                <a href="{{ route('contact') }}" class="footer-start-link">Book a session <span aria-hidden="true">→</span></a>
                <ul class="footer-meta" aria-label="Ways to begin">
                    <li>1:1 coaching</li>
                    <li>Group cohorts</li>
                    <li>Team workshops</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} Mind Training. All rights reserved.</p>
            <p>Think clearly. Learn with confidence. Keep growing.</p>
        </div>
    </div>
</footer>
