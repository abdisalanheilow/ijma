<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', $siteTitle)</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Font Awesome for Social Media Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <script src="https://unpkg.com/react@18/umd/react.development.js"></script>
        <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
        <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

        <style>
            .font-cairo, .font-cairo *:not(i):not([class^="fa-"]):not([class*=" fa-"]):not(.fa-solid):not(.fa-brands) { font-family: 'Cairo', sans-serif !important; }
            .font-rajdhani, .font-rajdhani *:not(i):not([class^="fa-"]):not([class*=" fa-"]):not(.fa-solid):not(.fa-brands) { font-family: Rajdhani !important; }
            .ijmaa-green { color: #16A34A; }
            .bg-ijmaa-green { background-color: #16A34A; }
            
            @keyframes ticker-ltr {
                0% { transform: translateX(0); }
                100% { transform: translateX(-100%); }
            }
            .animate-ticker-ltr {
                animation: ticker-ltr 30s linear infinite;
            }

            @keyframes ticker-rtl {
                0% { transform: translateX(0); }
                100% { transform: translateX(100%); }
            }
            .animate-ticker-rtl {
                animation: ticker-rtl 30s linear infinite;
            }

            .islamic-pattern {
                background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0l30 30-30 30L0 30z' fill='%2316a34a' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            }
        </style>
    </head>
    <body class="antialiased font-cairo">
        @yield('content')
        @stack('scripts')
    </body>
</html>
