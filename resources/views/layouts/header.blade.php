<header class="w-full fixed top-0 left-0 z-40 h-16 bg-white shadow-sm flex items-center justify-between px-6 md:px-8">
    <!-- KIRI: Tombol menu toggle (khusus mobile) -->
    <div class="flex items-center md:hidden">
        <button aria-label="Open menu" class="text-[#475569] hover:text-[#1E293B]">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>

    <!-- TENGAH: Sidebar toggle + search -->
    <div class="flex items-center flex-1 justify-start ml-60 max-w-md">
        <!-- TOMBOL TOGGLE SIDEBAR -->
        <button id="sidebarToggle" class="text-gray-600 hover:text-black focus:outline-none md:mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- SEARCH -->
        <form class="w-full">
            <label class="sr-only" for="search">Search here...</label>
            <div class="relative w-full">
                <input
                    class="w-full rounded-full border border-[#E2E8F0] bg-white py-2 pl-10 pr-4 text-sm text-[#475569] placeholder-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#3B82F6]"
                    id="search"
                    placeholder="Search here..."
                    type="search"
                />
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-[#94A3B8]"></i>
            </div>
        </form>
    </div>

    <!-- KANAN: Menu lainnya -->z
    <div class="flex items-center space-x-6 ml-auto">
        <button aria-label="Change language" class="text-[#475569] hover:text-[#1E293B]">
            <img alt="Flag of USA" class="w-5 h-5 rounded-sm" src="https://flagcdn.com/us.svg" />
        </button>

        <button aria-label="Toggle dark mode" class="text-[#475569] hover:text-[#1E293B]">
            <i class="fas fa-sun text-lg"></i>
        </button>

        <button aria-label="Notifications" class="text-[#475569] hover:text-[#1E293B] relative">
            <i class="fas fa-bell text-lg"></i>
            <span class="absolute top-0 right-0 block w-2 h-2 rounded-full bg-[#EF4444]"></span>
        </button>

        <button aria-label="User profile" class="rounded-full overflow-hidden w-8 h-8">
            <img
                alt="User profile picture"
                class="w-full h-full object-cover"
                src="https://storage.googleapis.com/a1aa/image/3a773370-c3a1-4fa1-cc7f-a3481aa205a1.jpg"
            />
        </button>
    </div>
</header>
