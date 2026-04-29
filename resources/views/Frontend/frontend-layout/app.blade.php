<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Primary Dynamic Meta Tags -->
    <title>@yield('meta_title', 'Finance Advisory | Expert Education & Financial Insights')</title>
    <meta name="description"
        content="@yield('meta_description', 'Discover expert financial advisory and modern education trends with Finance Advisory.')">
    <meta name="keywords" content="@yield('meta_keywords', 'finance, advisory, education, modern learning')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', 'Finance Advisory')">
    <meta property="og:description" content="@yield('meta_description')">
    <meta property="og:image" content="@yield('meta_image', asset('assets/images/others/finance-advisory-logo.png'))">

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="@yield('meta_title')">
    <meta property="twitter:description" content="@yield('meta_description')">
    <meta property="twitter:image" content="@yield('meta_image')">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/others/finance-advisory-logo.png') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('assets/images/others/finance-advisory-logo.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/others/finance-advisory-logo.png') }}">

    <link href="{{ asset('assets/plugins/easymde/easymde.min.css') }}" rel="stylesheet" />
    <!-- Styles & Fonts -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html,
        body {
            overflow: auto;
            -ms-overflow-style: none;
            scrollbar-width: none;
            scroll-behavior: smooth;
            font-family: 'Lora', serif !important;
        }

        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
            display: none;
        }

        /* Carousel */
        :root {
            --scroll-duration: 20s;
        }

        .infinite-carousel {
            padding-top: 20px;
            padding-bottom: 10px;
        }

        .carousel-track {
            display: flex;
            gap: 1rem;
            align-items: stretch;
            width: max-content;
            animation: scroll-left var(--scroll-duration) linear infinite;
            will-change: transform;
        }

        .carousel-item {
            flex: 0 0 auto;
        }

        .infinite-carousel:hover .carousel-track,
        .infinite-carousel:focus-within .carousel-track {
            animation-play-state: paused;
        }

        @keyframes scroll-left {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        @media (max-width: 640px) {
            .carousel-item {
                min-width: 240px;
            }

            :root {
                --scroll-duration: 10s;
            }
        }

        /* Overlay fade effect */
        .overlay-delay {
            opacity: 0;
            animation: fadeOverlay 1s ease-in-out 1s forwards;
        }

        @keyframes fadeOverlay {
            from {
                opacity: 0;
            }

            to {
                opacity: 0.2;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-100">

    @include('Frontend.frontend-layout.header')

    <main>
        @yield('content')
    </main>

    @include('Frontend.frontend-layout.footer')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script>
        const links = document.querySelectorAll('#navbar a[href^="#"]');
        links.forEach(link => {
            link.addEventListener('click', function () {
                links.forEach(l => l.classList.remove('text-[#ff5a00]'));
                this.classList.add('text-[#ff5a00]');
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                if (targetElement) targetElement.scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>

    <script>
        setTimeout(function () {
            var msg = document.getElementById('success-msg');
            if (msg) {
                msg.style.transition = "opacity 0.5s";
                msg.style.opacity = "0";
                setTimeout(() => msg.remove(), 500);
            }
        }, 4000);
    </script>

    @stack('scripts')
</body>

</html>