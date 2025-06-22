<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <title>@yield('title', 'My App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        html, body {
            overflow-x: hidden;
            font-family: 'Inter', sans-serif;
        }

        .scrollbar-hide {
            -ms-overflow-style: none; 
            scrollbar-width: none; 
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        #topNav {
            transition: margin-left 0.3s ease;
        }
        #topNav.shrink {
            margin-left: 4rem !important;
        }
        #sidebar {
            transition: width 0.3s ease;
        }
        #sidebar.collapsed {
            width: 5rem !important;
        }
        #sidebar.collapsed .sidebar-label,
        #sidebar.collapsed .sidebar-logo-text {
            display: none;
        }
        #sidebar .sidebar-logo-text {
            display: inline;
        }
        #mainContent {
            transition: margin-left 0.3s ease;
        }
        #mainContent.ml-16 {
            margin-left: 4rem !important;
        }
        #mainContent.shrink {
            margin-left: 64px !important;
        }

    </style>
</head>
<body class="bg-[#F9FAFC] text-[#1E293B]">

    @include('layouts.header')

    <div class="flex pt-16">

        @include('layouts.navbar')

        <main id="mainContent" class="flex-1 transition-all duration-300 ease-in-out ml-64 px-4">
            @yield('content')
        </main>

    </div>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sidebarToggle = document.getElementById("sidebarToggle");
        const sidebar = document.getElementById("sidebar");
        const mainContent = document.getElementById("mainContent");
        const topNav = document.getElementById("topNav");

        function toggleSidebar() {
            sidebar.classList.toggle("collapsed");

            if (sidebar.classList.contains("collapsed")) {
                mainContent.classList.remove("ml-64");
                mainContent.classList.add("ml-16");

                topNav.classList.remove("ml-64");
                topNav.classList.add("shrink");
            } else {
                mainContent.classList.remove("ml-16");
                mainContent.classList.add("ml-64");

                topNav.classList.remove("shrink");
                topNav.classList.add("ml-64");
            }
        }

        sidebarToggle?.addEventListener("click", toggleSidebar);
        document.getElementById("mobileMenuBtn")?.addEventListener("click", toggleSidebar);
    });
    function confirmLogout() {
        if (confirm("Apakah Anda yakin ingin logout?")) {
            document.getElementById('logout-form').submit();
        }
    }

    document.addEventListener('alpine:init', () => {
        Alpine.store('sidebar', {
            collapsed: false
        });
    });
</script>
@stack('scripts')
</body>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</html>
