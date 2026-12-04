@props([
    'testimonials' => collect(),
    'label' => 'Participant stories scrolling horizontally',
])

@php
    $items = collect($testimonials)->values();
    $count = $items->count();
    $shouldAnimate = $count >= 3;
    $mode = $count === 0 ? 'empty' : ($count < 3 ? 'static' : ($count === 3 ? 'fill' : 'flow'));

    if ($items->isEmpty()) {
        $items = collect([null]);
    }
@endphp

<div
    {{ $attributes->merge([
        'class' => 'testimonials-marquee'
            .($shouldAnimate ? ' testimonials-marquee--animate' : ' testimonials-marquee--static')
            .' testimonials-marquee--'.$mode,
    ]) }}
    data-testimonials-marquee
    data-marquee-mode="{{ $mode }}"
    @if ($shouldAnimate) data-testimonials-marquee-animate="true" @endif
    role="region"
    aria-label="{{ $label }}"
>
    <div class="testimonials-marquee__viewport" data-marquee-viewport>
        <div class="testimonials-marquee__track" data-marquee-track>
            <div class="testimonials-marquee__group" data-marquee-group>
                @foreach ($items as $testimonial)
                    <x-testimonials.marquee-card
                        :testimonial="$testimonial"
                        :placeholder="is_null($testimonial)"
                    />
                @endforeach
            </div>

            @if ($shouldAnimate)
                {{-- Off-screen clone: while a card exits left, its match enters from the right (no pop). --}}
                <div class="testimonials-marquee__group" data-marquee-group aria-hidden="true">
                    @foreach ($items as $testimonial)
                        <x-testimonials.marquee-card
                            :testimonial="$testimonial"
                            :placeholder="is_null($testimonial)"
                            aria-hidden="true"
                            tabindex="-1"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
