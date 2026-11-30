@props([
    'testimonial' => null,
    'placeholder' => false,
])

@php
    if ($placeholder || ! $testimonial) {
        $quote = 'More participant stories coming soon.';
        $name = 'Shared with care';
        $role = 'New reflections will appear here with permission';
        $photoUrl = null;
        $initials = '✦';
    } else {
        $quote = $testimonial->quote;
        $name = $testimonial->learner_name;
        $role = $testimonial->program_or_role;
        $photoUrl = $testimonial->photo_url;
        $nameParts = preg_split('/\s+/', trim((string) $name)) ?: [];
        $initials = collect($nameParts)
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
        $initials = $initials !== '' ? $initials : 'MT';
    }
@endphp

<article {{ $attributes->merge(['class' => 'testimonial-marquee-card'.($placeholder ? ' testimonial-marquee-card--coming' : '')]) }} tabindex="0">
    <div class="testimonial-marquee-card__top">
        <span class="testimonial-marquee-card__mark" aria-hidden="true">“</span>
        <span class="testimonial-marquee-card__badge">{{ $placeholder ? 'Upcoming' : 'Participant story' }}</span>
    </div>
    <p class="testimonial-marquee-card__quote">{{ $quote }}</p>
    <div class="testimonial-marquee-card__footer">
        @if ($photoUrl)
            <img
                class="testimonial-marquee-card__avatar testimonial-marquee-card__avatar--photo"
                src="{{ $photoUrl }}"
                alt="{{ $name }}"
                width="44"
                height="44"
                loading="lazy"
            >
        @else
            <span class="testimonial-marquee-card__avatar" aria-hidden="true">{{ $initials }}</span>
        @endif
        <div>
            <strong>{{ $name }}</strong>
            @if ($role)
                <span>{{ $role }}</span>
            @endif
        </div>
    </div>
</article>
