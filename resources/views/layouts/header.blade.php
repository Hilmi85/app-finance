{{-- NAVBAR --}}
<header id="topNav" class="w-full fixed top-0 left-0 z-40 h-16 bg-white shadow-sm flex items-center justify-between px-6 md:px-8 transition-all duration-300 ease-in-out ml-64">

    <!-- MENU TENGAH NAVBAR -->
    <div class="flex items-center flex-1 justify-start max-w-md">

        <!-- TOGGLE SIDEBAR -->
        <button type="button" id="sidebarToggle" class="text-gray-600 hover:text-black focus:outline-none md:mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- SEARCH -->
        <div class="search-container w-[250px] md:w-[400px] z-30 md:fixed md:top-4 md:left-1/2 md:transform md:-translate-x-1/2">
            <form class="w-full">
                <label class="sr-only" for="search">Search here...</label>
                <div class="relative w-full">
                    <input
                        id="search"
                        type="search"
                        placeholder="Search here..."
                        class="w-full rounded-full border border-[#E2E8F0] bg-white py-2 pl-10 pr-4 text-sm text-[#475569] placeholder-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#3B82F6]"
                    />
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-[#94A3B8]"></i>
                </div>
            </form>
        </div>

    </div>

    <!-- MENU KANAN NAVBAR -->
    <div class="flex items-center space-x-3 md:space-x-6 z-40 flex-wrap gap-2 md:gap-3 navbar-right">
        <!-- Waktu Saat Ini -->
        <div id="current-time" class="text-xs md:text-sm text-gray-700 font-medium"></div>
    </div>

</header>

<script>
    function updateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const date = now.toLocaleDateString('id-ID', options);
        const time = now.toLocaleTimeString('id-ID');
        document.getElementById('current-time').textContent = `${date}, ${time}`;
    }

    setInterval(updateTime, 1000);
    updateTime();
</script>
