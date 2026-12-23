<!DOCTYPE html>
<html lang="en" data-x="html" data-x-toggle="html-overflow-hidden">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Critical layout CSS: loaded render-blocking, on purpose, so the page never paints unstyled --}}
    <link rel="stylesheet" href="{{ asset('assets/css/vendors.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.min.css') }}">

    {{-- Analytics: the gtag() queue is defined here so any early call still
         records, but the network requests are started after load (see the
         bottom of <body>). This keeps third-party JS off the critical path
         without losing a single event. --}}
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-9M525H2VB2');
    </script>
    @include('front.partials._analytics-events')

    {{-- Preconnect to critical origins --}}

    {{-- Preload the homepage LCP image so the fetch starts during head parsing
         rather than when the parser reaches the hero markup. Must stay in sync
         with the first .heroSlide img in front/index.blade.php. --}}
    @if (Request::is('/'))
        <link rel="preload" as="image" fetchpriority="high" type="image/webp"
              href="{{ asset('assets/images/hero/sahara-desert-luxury-camp-stargazing-morocco-1200w.webp') }}"
              imagesrcset="{{ asset('assets/images/hero/sahara-desert-luxury-camp-stargazing-morocco-400w.webp') }} 400w,
                           {{ asset('assets/images/hero/sahara-desert-luxury-camp-stargazing-morocco-800w.webp') }} 800w,
                           {{ asset('assets/images/hero/sahara-desert-luxury-camp-stargazing-morocco-1200w.webp') }} 1200w"
              imagesizes="100vw">
    @endif

    {{-- Fonts with font-display swap (display=swap already set in the Google Fonts URL) --}}
    {{-- Self-hosted DM Sans (see public/assets/css/dm-sans.css). Preloading the
         latin upright face lets text paint without a round-trip to a third party. --}}
    <link rel="preload" as="font" type="font/woff2" crossorigin
          href="{{ asset('assets/fonts/dm-sans/dm-sans-002a94d0.woff2') }}">
    {{-- Inlined: at ~650 bytes gzipped the @font-face block is far cheaper as
         markup than as a third render-blocking request. --}}
    <style>{!! file_get_contents(public_path('assets/css/dm-sans.css')) !!}</style>

    {{-- The theme's icomoon glyph font drives the visible UI icons (search bar,
         arrows, social). Preloading it stops the icon row reflowing once it
         arrives, which was a large part of the measured layout shift. --}}
    <link rel="preload" as="font" type="font/woff" crossorigin
          href="{{ asset('assets/fonts/icomoon.woff?yqkbbr') }}">

    {{-- WCAG contrast corrections (see public/assets/css/a11y-contrast.css).
         Inlined rather than linked: it is ~2 KB and must not cost another
         render-blocking round-trip. --}}
    <style>{!! file_get_contents(public_path('assets/css/a11y-contrast.css')) !!}</style>

    {{-- SEO meta tags for homepage --}}
    @if (Request::is('/'))
        {{-- Title --}}
        <title>Private Morocco Tours & Desert Trips | Authentic Morocco</title>

        {{-- Meta description. 2026-12-23 (English keyword research, approved 2026-12-14,
             proposal P-5): adds "private tour morocco" and "private driver morocco" (both free)
             alongside the primary "private morocco tours". Before: "Private Morocco tours with
             local travel specialists: Sahara desert adventures, Marrakech activities, Atlas
             treks and day trips, planned around you." --}}
        <meta name="description"
              content="A private tour of Morocco with your own private driver-guide: Sahara desert adventures, Marrakech activities, Atlas treks and day trips, planned around you.">

        {{-- Canonical --}}
        <link rel="canonical" href="https://www.authenticmoroccoadventures.com/">

        {{-- Keywords --}}
        <meta name="keywords"
              content="Morocco tours, Marrakech tours, desert tours, local tour guide Morocco, private tours Morocco, Authentic Morocco Adventures">

        {{-- Robots --}}
        <meta name="robots" content="index, follow">

        {{-- Author --}}
        <meta name="author" content="Authentic Morocco Adventures">

        {{-- Open Graph --}}
        <meta property="og:type" content="website">
        <meta property="og:title" content="Private Morocco Tours & Desert Trips | Authentic Morocco">
        <meta property="og:description"
              content="Private and authentic Morocco tours guided by a local expert. Discover the magic of Morocco with personalized desert tours, Marrakech explorations, and cultural gems.">
        <meta property="og:url" content="https://www.authenticmoroccoadventures.com/">
        <meta property="og:image"
              content="https://www.authenticmoroccoadventures.com/assets/images/home/marrakech-souk-moroccan-brass-lanterns-market.webp">
        <meta property="og:image:alt"
              content="Golden Moroccan brass lanterns glowing in the vibrant souks of Marrakech.">
        <meta property="og:site_name" content="Authentic Morocco Adventures">

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Authentic Morocco Adventures | Private Morocco Tours & Authentic Local Experiences">
        <meta name="twitter:description"
              content="Explore Morocco with Authentic Morocco Adventures. Private desert tours, Marrakech explorations, and unique cultural experiences led by a local Moroccan guide.">
        <meta name="twitter:image"
              content="https://www.authenticmoroccoadventures.com/assets/images/home/marrakech-souk-moroccan-brass-lanterns-market.webp">

        {{-- Favicon --}}
        <link rel="icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon/favicon.svg') }}">
        <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/images/favicon/favicon-96x96.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('assets/images/favicon/apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('assets/images/favicon/site.webmanifest') }}">

        {{-- JSON-LD Structured Data --}}
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "TourGuide",
          "name": "Authentic Morocco Adventures",
          "image": "https://www.authenticmoroccoadventures.com/assets/images/home/marrakech-souk-moroccan-brass-lanterns-market.webp",
          "description": "Authentic Morocco Adventures is a professional tour guide company offering private and authentic experiences across Morocco. Explore Marrakech, the Sahara Desert, and hidden cultural gems with a local expert.",
          "url": "https://www.authenticmoroccoadventures.com/",
          "sameAs": [
            "https://web.facebook.com/authenticmoroccoadventures/",
            "https://www.instagram.com/authenticmoroccoadventures/",
            "https://x.com/AMADMCmor",
            "https://fr.pinterest.com/authenticmoroccoadventure/",
            "https://www.youtube.com/@AuthenticMoroccoAdventures",
            "https://www.linkedin.com/in/authentic-moroccoadventures-99812a420/",
            "https://fr.trustpilot.com/review/authenticmoroccoadventures.com"
          ],
          "address": {
            "@type": "PostalAddress",
            "addressCountry": "MA",
            "addressLocality": "Marrakech",
            "addressRegion": "Marrakech-Safi"
          },
          "telephone": "+212666107312",
          "priceRange": "$$",
          "founder": {
            "@type": "Person",
            "name": "Your Name Here",
            "jobTitle": "Tour Guide"
          }
        }
        </script>
    @else
        {{-- Title fallback for non-homepage. Inside @else so the homepage does not
             emit a second <title> tag (it has its own, above). --}}
        <title>@yield('title', 'Authentic Morocco Adventures')</title>
    @endif

    {{-- Per-page pushed styles (e.g. homepage hero animation, Bootstrap Icons) --}}
    @stack('styles')
</head>

<body>
<script>
    /* Decorative loops start only after load - see .anims-ready in the CSS.
       Inline so the class lands without waiting on any external script. */
    (function () {
        function ready() { document.documentElement.classList.add('anims-ready'); }
        if (document.readyState === 'complete') { ready(); }
        else { window.addEventListener('load', ready); }
    })();
</script>
<div class="tourPagesSidebar" data-x="tourPagesSidebar" data-x-toggle="-is-active">
    <div class="tourPagesSidebar__overlay" aria-hidden="true"></div>
    <div class="tourPagesSidebar__content">
        <div class="tourPagesSidebar__header d-flex items-center justify-between">
            <div class="text-20 fw-500">All filters</div>
            <button class="button -dark-1 size-40 rounded-full bg-light-1" data-x-click="tourPagesSidebar"
                    aria-label="Close filters panel">
                <i class="icon-cross text-10" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</div>

<style>
    .whatsapp-float {
        position: fixed;
        right: 30px;
        bottom: 30px;
        z-index: 100;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .whatsapp-float img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border-radius: 50%;
    }

    /* Attention message that slides in from the left of the WhatsApp button,
       pauses, hides, and comes back on a loop. */
    .anims-ready .whatsapp-float__bubble {
        animation: whatsappBubble 6s ease-in-out infinite;
    }

    .whatsapp-float__bubble {
        position: absolute;
        right: calc(100% + 12px);
        top: 50%;
        white-space: nowrap;
        background: #fff;
        color: #05073C;
        font-size: 14px;
        font-weight: 600;
        line-height: 1;
        padding: 10px 14px;
        border-radius: 22px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.16);
        pointer-events: none;
        transform: translate(20px, -50%);
        opacity: 0;
        animation: none;
    }

    /* Little arrow pointing to the button */
    .whatsapp-float__bubble::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 100%;
        transform: translateY(-50%);
        border: 7px solid transparent;
        border-left-color: #fff;
    }

    @keyframes whatsappBubble {
        0%   { transform: translate(20px, -50%); opacity: 0; }   /* hidden, off to the right */
        10%  { transform: translate(0, -50%);    opacity: 1; }   /* slid in */
        45%  { transform: translate(0, -50%);    opacity: 1; }   /* stays visible */
        55%  { transform: translate(20px, -50%); opacity: 0; }   /* slides out / hides */
        100% { transform: translate(20px, -50%); opacity: 0; }   /* stays hidden, then loops */
    }

    @media (prefers-reduced-motion: reduce) {
        .whatsapp-float__bubble {
            animation: none;
            transform: translate(0, -50%);
            opacity: 1;
        }
    }

    @media (max-width: 767px) {
        .whatsapp-float {
            bottom: 20px;
            right: 20px;
            width: 54px;
            height: 54px;
        }

        .whatsapp-float__bubble {
            font-size: 12px;
            padding: 8px 11px;
        }
    }
</style>

<button class="toTopButton js-top-button" aria-label="Scroll back to top">
    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <g clip-path="url(#clip0_83_4004)">
            <path
                d="M17.8783 0H4.12177C3.59388 0 3.16602 0.42786 3.16602 0.955755C3.16602 1.48365 3.59388 1.91151 4.12177 1.91151H17.8783C18.4062 1.91151 18.834 1.48365 18.834 0.955755C18.834 0.42786 18.4062 0 17.8783 0Z"/>
            <path
                d="M11.6759 4.67546C11.3026 4.30219 10.6975 4.30219 10.3242 4.67546L6.04107 8.95863C5.66779 9.3319 5.66779 9.937 6.04107 10.3103C6.41434 10.6837 7.01955 10.6836 7.39272 10.3103L10.0444 7.6587V21.0443C10.0444 21.5722 10.4723 22 11.0002 22C11.5281 22 11.9559 21.5722 11.9559 21.0443V7.65859L14.6076 10.3102C14.7942 10.4969 15.0389 10.5901 15.2834 10.5901C15.528 10.5901 15.7726 10.4968 15.9593 10.3102C16.3325 9.9369 16.3325 9.3318 15.9593 8.95852L11.6759 4.67546Z"/>
        </g>
        <defs>
            <clipPath id="clip0_83_4004">
                <rect width="22" height="22" fill="white"/>
            </clipPath>
        </defs>
    </svg>
</button>

<main>
    @include('front.partials._header')

    @yield('content')

    @include('front.partials._footer')
</main>

<a href="https://wa.me/212666107312?text=Hello%20Authentic%20Morocco%20Adventures%2C%20I%E2%80%99d%20like%20more%20info!"
   class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
    <span class="whatsapp-float__bubble" aria-hidden="true">Need help? Chat with us 👋</span>
    <img src="{{ asset('assets/images/icon/whatsapp.png') }}" alt="" aria-hidden="true" width="64" height="64" loading="lazy" decoding="async">
</a>

@include('front.partials._wishlist')

{{-- Scripts loaded async / deferred where possible --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
<script src="{{ asset('assets/js/vendors.min.js') }}" defer></script>
<script src="{{ asset('assets/js/main.min.js') }}" defer></script>
<script src="{{ asset('assets/js/favorites.js') }}" defer></script>
<script src="{{ asset('assets/js/protect.js') }}" defer></script>
<script src="{{ asset('assets/js/slider-fix.js') }}" defer></script>
<script src="{{ asset('assets/js/slider-autoscroll.js') }}" defer></script>
<script src="{{ asset('assets/js/mobile-css-slider-autoscroll.js') }}" defer></script>
<script src="{{ asset('assets/js/homepage.min.js') }}"></script>

@include('front.partials._recaptcha')

@stack('scripts')

{{-- Third-party analytics, loaded once the page has painted so they never
     compete with the LCP image or the theme JS for bandwidth. --}}
<script>
    (function () {
        function loadAnalytics() {
            var ga = document.createElement('script');
            ga.src = 'https://www.googletagmanager.com/gtag/js?id=G-9M525H2VB2';
            ga.async = true;
            document.head.appendChild(ga);

            var ah = document.createElement('script');
            ah.src = 'https://analytics.ahrefs.com/analytics.js';
            ah.setAttribute('data-key', 'TCYTyxlxLWFvUbmQZwxlhg');
            ah.async = true;
            document.head.appendChild(ah);
        }

        // Kick off after load AND after the browser has been idle for a moment,
        // so the 500 KB gtag bundle never competes with the initial render. The
        // gtag() queue above means nothing is lost in the meantime.
        function schedule() {
            if ('requestIdleCallback' in window) {
                requestIdleCallback(loadAnalytics, { timeout: 4000 });
            } else {
                setTimeout(loadAnalytics, 2500);
            }
        }

        if (document.readyState === 'complete') {
            schedule();
        } else {
            window.addEventListener('load', schedule);
        }
    })();
</script>
</body>
</html>
