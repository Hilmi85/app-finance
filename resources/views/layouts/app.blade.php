<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f2f4ef">
    <title>@yield('title', 'Finance App')</title>

    <!-- CDN Eksternal -->
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- @vite(['resources/css/app.css', 'resources/css/custom.css']) --}}
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="app-shell min-h-screen flex flex-col">

    {{-- Header --}}
    @include('layouts.header')

    <div class="app-layout flex pt-16">
        {{-- Sidebar --}}
        @include('layouts.navbar')

        {{-- Main Content --}}
<main id="mainContent" class="w-full min-w-0 flex-1 overflow-x-hidden">

            @yield('content')
        </main>
    </div>

    <!-- JavaScript lokal -->
    <script src="{{ asset('js/custom.js') }}"></script>
    @stack('scripts')

</body>
</html>
