
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Mrs. Anita Anand Dhumal | Discover Your Unique Power')</title>

    <meta name="description" content="@yield('meta_description', 'Build confidence, understand your mind and turn your dreams into action with practical lessons from Mrs. Anita Anand Dhumal.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Anita Anand Dhumal, mind trainer, confidence, habits, goals, personal growth, Pabal Maharashtra')">

    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#EA580C">

    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/mind-training-lotus-favicon.png') }}">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Mrs. Anita Anand Dhumal">
    <meta property="og:title" content="@yield('title', 'Mrs. Anita Anand Dhumal | Discover Your Unique Power')">
    <meta property="og:description" content="@yield('meta_description', 'Build confidence, understand your mind and turn your dreams into action with practical lessons from Mrs. Anita Anand Dhumal.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/mindfulness-hero.png'))">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'Mrs. Anita Anand Dhumal — author, businesswoman and Certified Professional Mind Trainer')">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Mrs. Anita Anand Dhumal | Discover Your Unique Power')">
    <meta name="twitter:description" content="@yield('meta_description', 'Build confidence, understand your mind and turn your dreams into action with practical lessons from Mrs. Anita Anand Dhumal.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/mindfulness-hero.png'))">

    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "Person",
            "name": "Mrs. Anita Anand Dhumal",
            "description": "Author, businesswoman and Certified Professional Mind Trainer helping people build confidence, better habits and clearer goals.",
            "url": "{{ url('/') }}",
            "image": "{{ asset('images/mindfulness-hero.png') }}",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Pabal",
                "addressRegion": "Maharashtra",
                "addressCountry": "IN"
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/components/page-hero.css', 'resources/css/components/mind-training-cta.css', 'resources/css/components/mind-skill-callout.css', 'resources/css/components/testimonials-marquee.css', 'resources/css/components/theme-dropdown.css', 'resources/css/components/media-upload.css', 'resources/js/app.js'])
    

    @stack('styles')
</head>

<body>
    @yield('content')
    @stack('scripts')
    <x-modals.book-session />
</body>
</html>
