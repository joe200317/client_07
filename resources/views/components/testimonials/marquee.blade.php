@props([
    'testimonials' => collect(),
    'label' => 'Participant stories scrolling horizontally',
])

@php
    $items = collect($testimonials)->values();
    if ($items->isEmpty()) {
        $items = collect([null]);
    }

    // Duplicate until we have enough cards for a seamless loop.
    $loopItems = $items;
    while ($loopItems->count() < 6) {
        $loopItems = $loopItems->concat($items);
    }

    $trackItems = $loopItems->concat($loopItems);
@endphp

<div
    {{ $attributes->merge(['class' => 'testimonials-marquee']) }}
    data-testimonials-marquee
    role="region"
    aria-label="{{ $label }}"
>
    <div class="testimonials-marquee__viewport">
        <div class="testimonials-marquee__track">
            @foreach ($trackItems as $index => $testimonial)
                <x-testimonials.marquee-card
                    :testimonial="$testimonial"
                    :placeholder="is_null($testimonial)"
                    :aria-hidden="$index >= $loopItems->count() ? 'true' : null"
                />
            @endforeach
        </div>
    </div>
</div>
