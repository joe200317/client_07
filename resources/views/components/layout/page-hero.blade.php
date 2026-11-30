@props([
    'eyebrow' => '',
    'title' => '',
    'highlight' => null,
    'description' => '',
    'breadcrumb' => null,
])

<section {{ $attributes->merge(['class' => 'page-hero']) }} aria-labelledby="page-hero-title">
    <div class="section-container page-hero__inner">
        @if ($breadcrumb)
            <nav class="page-hero__crumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <span>{{ $breadcrumb }}</span>
            </nav>
        @endif

        <div class="page-hero__accent" aria-hidden="true"></div>

        @if ($eyebrow !== '')
            <p class="page-hero__eyebrow">{{ $eyebrow }}</p>
        @endif

        <h1 id="page-hero-title" class="page-hero__title">
            {{ $title }}
            @if ($highlight)
                <span>{{ $highlight }}</span>
            @endif
        </h1>

        @if ($description !== '')
            <p class="page-hero__desc">{{ $description }}</p>
        @endif

        @if ($slot->isNotEmpty())
            <div class="page-hero__actions">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
