<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <title>@yield('title', 'My App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-[#F9FAFC] text-[#1E293B]">

    {{-- Header/Navbar di atas --}}
    @include('layouts.header')
z
    <div class="flex">
        {{-- Sidebar kiri --}}
        @include('layouts.navbar')

        {{-- Konten dashboard --}}
        <div id="mainContent" class="flex-1 ml-64 transition-all duration-300 ease-in-out overflow-y-auto h-screen">
            @yield('content')
        </div>
    </div>

    {{-- Sidebar toggle logic --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById("sidebar");
        const toggleBtn = document.getElementById("toggleSidebar");
        const toggleIcon = document.getElementById("toggleIcon");
        const labels = document.querySelectorAll(".sidebar-label");

        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("w-64");
            sidebar.classList.toggle("w-20");

            labels.forEach(label => {
                label.classList.toggle("hidden");
            });

            toggleIcon.classList.toggle("fa-angle-left");
            toggleIcon.classList.toggle("fa-angle-right");
        });
    });




    </script>

</body>
</html>
