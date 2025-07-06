{{-- NAVBAR --}}
<header id="topNav" class="w-full fixed top-0 left-0 z-40 h-16 bg-white shadow-sm flex items-center justify-between px-6 md:px-8 transition-all duration-300 ease-in-out ml-64">

    <!-- MENU TENGAH NAVBAR BOLOO -->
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
<div class="search-container w-[400px] z-30 md:fixed md:top-4 md:left-1/2 md:transform md:-translate-x-1/2">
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
    <div class="fixed top-3 right-6 flex items-center space-x-6 z-40 flex-wrap gap-3 navbar-right">

        <!-- Language Selector Dropdown -->
        <div x-data="{ langOpen: false, currentLang: 'en' }" class="relative">
            <!-- Trigger -->
            <button
                @click="langOpen = !langOpen"
                aria-label="Change language"
                class="w-6 h-6 mt-1 rounded-full overflow-hidden border border-[#CBD5E1] hover:ring-2 hover:ring-[#3B82F6] shadow-sm transition-all duration-200"
            >
                <img
                :src="currentLang === 'en' ? 'https://flagcdn.com/us.svg' : 'https://flagcdn.com/id.svg'"
                alt="Current Language Flag"
                class="w-full h-full object-cover"
                />
            </button>

            <!-- Dropdown -->
            <div
                x-show="langOpen"
                x-transition
                @click.away="langOpen = false"
                class="absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-xl shadow-lg ring-1 ring-black/5 z-50 overflow-hidden dropdown-language"
            >
                <!-- English -->
                <button
                @click="currentLang = 'en'; langOpen = false"
                class="flex items-center gap-3 px-4 py-3 w-full text-left text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150 group"
                >
                <img
                    alt="USA Flag"
                    src="https://flagcdn.com/us.svg"
                    class="icon-flag w-5 h-5 rounded-full transition duration-150 group-hover:ring-2 group-hover:ring-blue-400 group-hover:ring-offset-1"
                />
                <span>English</span>
                </button>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <!-- Indonesian -->
                <button
                @click="currentLang = 'id'; langOpen = false"
                class="flex items-center gap-3 px-4 py-3 w-full text-left text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150 group"
                >
                <img
                    alt="Indonesian Flag"
                    src="https://flagcdn.com/id.svg"
                    class="icon-flag w-5 h-5 rounded-full transition duration-150 group-hover:ring-2 group-hover:ring-blue-400 group-hover:ring-offset-1"
                />
                <span>Bahasa</span>
                </button>
            </div>
        </div>

        <!-- Toggle Mode -->
        <button type="button" @click="isCollapsed = !isCollapsed" aria-label="Toggle dark mode" class="text-[#475569] hover:text-[#1E293B]">
            <i class="fas fa-sun text-lg icon-sun"></i>
        </button>

        <!-- Notifikasi Bell dan Dropdown -->
        <div x-data="{ open: false }" class="relative">
            <!-- Tombol Notifikasi -->
            <button @click="open = !open" aria-label="Notifications"
                class="text-[#475569] hover:text-[#1E293B] relative focus:outline-none">
                <i class="fas fa-bell text-lg"></i>
                <span class="absolute top-0 right-0 block w-2 h-2 rounded-full bg-[#EF4444] animate-ping"></span>
            </button>

            <!-- Panel Notifikasi -->
            <div x-show="open" x-transition @click.away="open = false"
                class="absolute right-0 mt-3 w-80 bg-white shadow-xl rounded-lg z-50 border border-gray-200 text-sm"
                x-cloak>

                <!-- Header -->
                <div class="flex items-center justify-between px-4 py-3 border-b">
                    <h3 class="font-semibold text-gray-700">Notifications</h3>
                    <button class="text-gray-400 hover:text-gray-600 text-sm">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>

                <!-- Tab -->
                <div class="flex border-b text-xs text-gray-500 font-medium">
                    <button class="flex-1 text-center py-2 text-blue-600 border-b-2 border-blue-600">
                        All <span
                            class="ml-1 text-[10px] bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded-full">24</span>
                    </button>
                    <button class="flex-1 text-center py-2 hover:text-blue-600">Projects</button>
                    <button class="flex-1 text-center py-2 hover:text-blue-600">Team</button>
                </div>

                <!-- Isi Notifikasi -->
                <div class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                    <!-- Notif 1 -->
                    <div class="flex items-start gap-3 px-4 py-3">
                        <div class="text-blue-500"><i class="fas fa-gift text-xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm text-gray-700">Your order is placed</p>
                            <p class="text-xs text-gray-500 truncate">Dummy text of the printing and typesetting industry...</p>
                        </div>
                        <span class="text-[10px] ml-auto text-gray-400 whitespace-nowrap">2 min ago</span>
                    </div>

                    <!-- Notif 2 -->
                    <div class="flex items-start gap-3 px-4 py-3">
                        <div class="text-purple-500"><i class="fas fa-users text-xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm text-gray-700">Meeting with designers</p>
                            <p class="text-xs text-gray-500 truncate">It is a long established fact...</p>
                        </div>
                        <span class="text-[10px] ml-auto text-gray-400 whitespace-nowrap">10 min ago</span>
                    </div>

                    <!-- Notif 3 -->
                    <div class="flex items-start gap-3 px-4 py-3">
                        <div class="text-indigo-500"><i class="fas fa-check-circle text-xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm text-gray-700">UX 3 Task complete</p>
                            <p class="text-xs text-gray-500 truncate">Dummy text of the printing...</p>
                        </div>
                        <span class="text-[10px] ml-auto text-gray-400 whitespace-nowrap">40 min ago</span>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-4 py-2 text-center text-sm text-blue-600 hover:underline border-t cursor-pointer">
                    View All
                </div>
            </div>
        </div>

        <!-- User Profile -->
        <div x-data="{ open: false }" class="relative">
            <!-- Avatar Button -->
            <button
                @click="open = !open"
                @click.away="open = false"
                type="button"
                aria-label="User profile"
                class="w-10 h-10 rounded-full overflow-hidden border border-[#CBD5E1] hover:ring-2 hover:ring-[#3B82F6] shadow-sm transition-all duration-200 avatar-profile"
            >
                <img
                alt="User profile picture"
                src="https://storage.googleapis.com/a1aa/image/3a773370-c3a1-4fa1-cc7f-a3481aa205a1.jpg"
                class="w-full h-full object-cover"
                />
            </button>

            <!-- Dropdown Menu -->
            <div
            x-show="open"
            x-transition
            class="absolute right-0 mt-3 w-52 rounded-xl bg-white border border-gray-200 shadow-xl ring-1 ring-black/5 z-50 overflow-hidden dropdown-profile"
            >
                <!-- Optional Header -->
                <div class="px-4 py-2 text-xs text-gray-400 uppercase tracking-wide bg-gray-50">
                    Profile
                </div>

                <!-- Menu Items -->
                <a
                    href="/profile"
                    class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150"
                >
                    <i class="fas fa-user text-blue-500 w-4"></i>
                    <span>Lihat Profil</span>
                </a>

                <!-- Divider -->
                <div class="border-t border-gray-200"></div>

                <a
                    href="/profile/edit"
                    class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150"
                >
                    <i class="fas fa-user-edit text-blue-500 w-4"></i>
                    <span>Edit Profil</span>
                </a>
            </div>

        </div>

    </div>

</header>
