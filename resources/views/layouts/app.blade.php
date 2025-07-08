<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My App')</title>

    <!-- CDN Eksternal -->
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- @vite(['resources/css/app.css', 'resources/css/custom.css']) --}}
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tambahkan ini di head -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="bg-[#F9FAFC] text-[#1E293B] min-h-screen flex flex-col">

    {{-- Header --}}
    @include('layouts.header')

    <div class="flex pt-16">
        {{-- Sidebar --}}
        @include('layouts.navbar')

        {{-- Main Content --}}
<main id="mainContent" class="w-full overflow-x-hidden lg:ml-64 px-4">

            @yield('content')
        </main>
    </div>

    <!-- JS Lokal dan Eksternal -->
    <script src="{{ asset('js/custom.js') }}"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')

</body>
</html>
