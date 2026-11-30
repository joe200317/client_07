
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Mind Training | Clarity, Focus & Corporate Mind Wellness')</title>

    <meta name="description" content="@yield('meta_description', 'Mind Training for clarity, focus, energy and excellence — practical programs for individuals and corporates.')">
    <meta name="keywords" content="@yield('meta_keywords', 'mind training, corporate mind wellness, focus training, clarity, productivity, leadership growth, personal excellence')">

    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#EA580C">

    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/mind-training-lotus-favicon.png') }}">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Mind Training">
    <meta property="og:title" content="@yield('title', 'Mind Training | Corporate Mind Wellness')">
    <meta property="og:description" content="@yield('meta_description', 'Mind Training for clarity, focus, energy and excellence — practical programs for individuals and corporates.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/mindfulness-hero.png'))">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'Mind Training — corporate mind wellness and personal excellence')">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Mind Training | Corporate Mind Wellness')">
    <meta name="twitter:description" content="@yield('meta_description', 'Mind Training for clarity, focus, energy and excellence — practical programs for individuals and corporates.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/mindfulness-hero.png'))">

    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "ProfessionalService",
            "name": "Mind Training",
            "description": "Corporate mind wellness and personal excellence programs for clarity, focus, energy and leadership growth.",
            "url": "{{ url('/') }}",
            "image": "{{ asset('images/mindfulness-hero.png') }}",
            "telephone": "+91-98765-43210",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Pune",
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
