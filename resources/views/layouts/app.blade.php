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
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        html, body {
            overflow-x: hidden;
        }

        .scrollbar-hide::-webkit-scrollbar {
        display: none;
        }
        .scrollbar-hide {
        -ms-overflow-style: none; /* IE and Edge */
        scrollbar-width: none; /* Firefox */
        }


        /* SIDEBAR */
         #sidebar.collapsed {
            width: 64px !important; /* hanya ikon */
        }

        #sidebar.collapsed .sidebar-label {
            display: none;
        }

    #sidebar {
        transition: width 0.3s ease;
    }

    #sidebar.collapsed .sidebar-label {
        display: none;
    }

    #mainContent {
        transition: margin-left 0.3s ease;
    }

    #mainContent.shrink {
        margin-left: 64px !important;
    }

    /* Menyesuaikan posisi search bar dan toggle */
    #topNav {
        transition: margin-left 0.3s ease;
    }

    #topNav.shrink {
        margin-left: 64px !important;
    }

    </style>
</head>
<body class="bg-[#F9FAFC] text-[#1E293B]">

    {{-- Header/Navbar di atas --}}
    @include('layouts.header')

    <div class="flex pt-16">
    @include('layouts.navbar') <!-- Sidebar -->

    <main id="mainContent" class="flex-1 transition-all duration-300 ease-in-out ml-64 px-4">
        @yield('content')
    </main>
</div>

    {{-- Sidebar toggle logic --}}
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

    </script>
</body>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</html>
