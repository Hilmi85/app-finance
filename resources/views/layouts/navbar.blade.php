{{-- SIDEBAR --}}
@php
    $user = Auth::user();
    $dashboardRoute = $user?->role?->name ? $user->role->name . '.dashboard' : null;
@endphp

<aside id="sidebar"
    class="fixed top-0 left-0 h-screen bg-[#111426] text-[#6B768C] font-bold z-50 transition-all duration-300 ease-in-out overflow-y-auto scrollbar-hide shadow-lg text-xs w-64 rounded-sm"
        x-data="{
            openJournals: {{ request()->routeIs('journals.*') ? 'true' : 'false' }},
            openKemitraan: {{ request()->routeIs('kemitraan.*') ? 'true' : 'false' }},
            openPayroll: {{ request()->routeIs('payroll.*') ? 'true' : 'false' }}
        }">

        <div class="flex items-center justify-left mb-5 mt-2 border-gray-700 transition-all duration-300 ease-in-out">
            {{-- <i class="fas fa-wallet text-xl text-[#1E293B]"></i> --}}
            <img src="{{ asset('btc.png') }}" alt="Logo" class="w-14 h-14 ml-2 object-contain drop-shadow-lg">
            <span class="text-2xl font-extrabold text-white sidebar-label sidebar-logo-text transition-all duration-300 ease-in-out font-mono tracking-wide">
                FINANCIA
            </span>
        </div>

    <nav class="flex flex-col px-3 py-2">
        <span class="mb-3 text-[9px] uppercase">Manajemen Pengguna</span>

        <a href="{{ route($dashboardRoute) }}"
            class="flex items-center md:gap-4 gap-2 px-3 py-2 rounded-md bg-opacity-90 transition-all duration-300 ease-in-out transform origin-left opacity-100 hover:bg-opacity-95 font-bold
            {{ request()->routeIs($dashboardRoute) ? 'text-[#3B82F6] bg-[#1E293B]' : 'text-[#6B768C] hover:bg-[#1E293B] hover:text-white' }}">
            <i class="fas fa-th-large text-lg mr-2 {{ request()->routeIs($dashboardRoute) ? 'text-[#3B82F6]' : '' }}"></i>
            <span class="sidebar-label">Dashboard</span>
            <span class="ml-auto bg-[#22C55E] text-black text-[10px] font-semibold rounded-full px-2 py-0.5 sidebar-label">New</span>
        </a>

        @php
            $menus = [
                ['icon'=>'retweet', 'label'=>'Transactions', 'route'=>'transactions.index', 'roles'=>['admin','staff']],
                ['icon'=>'user-shield', 'label'=>'User Roles', 'route'=>'users.index', 'roles'=>['admin']],
                ['icon'=>'file-invoice', 'label'=>'Audit Logs', 'route'=>'audit_logs.index', 'roles'=>['admin','staff']]
            ];
        @endphp

        {{-- Loop through menus --}}

        @foreach ($menus as $item)
            @if($user->role && in_array($user->role->name, $item['roles']))
                @php
                    $fullRoute = $user->role->name . '.' . $item['route'];
                    $isActive = request()->routeIs($fullRoute);
                @endphp
                <a href="{{ route($fullRoute) }}"
                    class="flex items-center md:gap-4 gap-2 px-3 py-2 rounded-md transition-colors duration-200 ease-in-out relative
                    {{ $isActive ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white text-[#6B768C]' }}">
                    <i class="fas fa-{{ $item['icon'] }} text-lg {{ $isActive ? 'text-[#3B82F6]' : '' }}"></i>
                    <span class="sidebar-label">{{ $item['label'] }}</span>

                    @isset($item['chevron'])
                        <i class="fas fa-chevron-right ml-auto text-xs sidebar-label"></i>
                    @endisset
                </a>
            @endif
        @endforeach


        <span class="mt-6 mb-2 text-[9px] uppercase">Manajemen Project</span>

        @php
            $menus2 = [
                ['icon'=>'box-open', 'label'=>'Projects', 'route'=>'projects.index', 'roles'=>['admin','staff']],
                ['icon'=>'clipboard-check', 'label'=>'Approvals', 'route'=>'approvals.index', 'roles'=>['admin']],
            ];
        @endphp

        @foreach ($menus2 as $item)
            @if($user->role && in_array($user->role->name, $item['roles']))
                @php
                    $fullRoute = $user->role->name . '.' . $item['route'];
                    $isActive = request()->routeIs($fullRoute);
                @endphp
                <a href="{{ route($fullRoute) }}"
                class="flex items-center md:gap-4 gap-2 px-3 py-2 rounded-md transition-colors duration-200 ease-in-out relative
                {{ $isActive ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white text-[#6B768C]' }}">
                    <i class="fas fa-{{ $item['icon'] }} text-lg {{ $isActive ? 'text-[#3B82F6]' : '' }}"></i>
                    <span class="sidebar-label">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach

        {{-- Budgets --}}
    @if($user->role && in_array($user->role->name, ['admin','staff']))
        <div x-data="{ openJournals: {{ request()->routeIs($user->role->name . '.budgets.*') ? 'true' : 'false' }} }" class="relative">
            <button @click="openJournals = !openJournals"
                class="flex items-center w-full md:gap-4 gap-2 px-3 py-2 rounded-md transition-colors duration-200 ease-in-out relative
                {{ request()->routeIs($user->role->name . '.budgets.*') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white text-[#6B768C]' }}"
                title="budgets">

                <div><i class="fas fa-money-bill-wave text-lg"></i></div>
                <span class="sidebar-label">Budgets</span>
                <i :class="openJournals ? 'rotate-90' : ''"
                class="fas fa-chevron-right text-xs ml-auto transition-transform duration-300 ease-in-out"></i>
            </button>

            {{-- Vertical line --}}
            <div x-show="openJournals" x-transition
                class="absolute left-[10px] top-[48px] h-[calc(100%-48px)] w-[1px] bg-gray-600"></div>

            {{-- Dropdown items --}}
            <div x-show="openJournals" x-transition class="ml-4 mt-2 flex flex-col space-y-2 text-sm">
                <a href="{{ route($user->role->name . '.budgets.index') }}"
                class="py-1 px-2 rounded-md transition-colors duration-200 ease-in-out
                {{ request()->routeIs($user->role->name . '.budgets.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white text-[#6B768C]' }}"
                title="Budget Internal">
                    <i class="fas fa-money-bill text-sm mr-1 ml-1"></i>
                    <span class="sidebar-label">Budget Internal</span>
                </a>

                <a href="{{ route($user->role->name . '.budgets_external.index') }}"
                class="py-1 px-2 rounded-md transition-colors duration-200 ease-in-out
                {{ request()->routeIs($user->role->name . '.budgets_external.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white text-[#6B768C]' }}"
                title="Budget Eksternal">
                    <i class="fas fa-money-bill-wave text-sm mr-1 ml-1"></i>
                    <span class="sidebar-label">Budget Eksternal</span>
                </a>
            </div>
        </div>
    @endif

        {{-- END BUDGETS --}}

        {{-- KEMITRAAN --}}
        @if($user->role && in_array($user->role->name, ['admin','staff']))
            <span class="mt-6 mb-2 text-[9px] uppercase">Kemitraan</span>

            <div x-data="{ openKemitraan: {{ request()->routeIs('kemitraan.*') ? 'true' : 'false' }} }" class="relative">
                <button @click="openKemitraan = !openKemitraan"
                    class="flex items-center w-full md:gap-4 gap-2 px-3 py-2 rounded-md transition relative
                    {{ request()->routeIs('kemitraan.*') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Kemitraan">

                    <div x-data="{ collapsed: false }">
                        <i
                            class="fas fa-people-arrows text-lg transition-all duration-300"
                            :class="collapsed ? 'ml-auto' : '-mr-1'">
                        </i>
                    </div>

                    {{-- Label hanya terlihat jika sidebar tidak collapsed --}}
                    <span class="sidebar-label">Kemitraan</span>

                    {{-- Chevron kanan/bawah: tetap ditampilkan walau sidebar tertutup --}}
                    <i :class="openKemitraan ? 'rotate-90' : ''"
                    class="fas fa-chevron-right ml-auto text-xs transition-transform duration-300 ease-in-out"></i>
                </button>

                {{-- Garis vertikal saat dropdown terbuka --}}
                <div x-show="openKemitraan" x-transition
                    class="absolute left-[10px] top-[48px] h-[calc(100%-48px)] w-[1px] bg-gray-600"></div>

                {{-- Submenu --}}
                <div x-show="openKemitraan" x-transition
                    class="ml-4 mt-2 flex flex-col space-y-3 text-sm">
                    <a href="{{ route($user->role->name . '.vendors.index') }}"
                       class="py-1 px-2 rounded-md transition
                       {{ request()->routeIs($user->role->name . '.vendors.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                        title="Vendors/Clients">
                        <i class="fas fa-handshake text-sm mr-2 ml-1"></i>
                        <span class="sidebar-label">Vendor/Clients</span>
                    </a>
                    <a href="{{ route($user->role->name . '.requests.index') }}"
                    class="py-1 px-2 rounded-md transition
                    {{ request()->routeIs($user->role->name . '.requests.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Project Request">
                        <i class="fas fa-clipboard-list text-sm mr-4 ml-1"></i>
                        <span class="sidebar-label">Project Request</span>
                    </a>
                    <a href="{{ route($user->role->name . '.payables.index') }}"
                    class="py-1 px-2 rounded-md transition
                    {{ request()->routeIs($user->role->name . '.payables.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Payables">
                        <i class="fas fa-file-invoice-dollar text-sm mr-4 ml-1"></i>
                        <span class="sidebar-label">Billing</span>
                    </a>
                    {{-- <a href="{{ route($user->role->name . '.receivables.index') }}"
                    class="py-1 px-2 rounded-md transition
                    {{ request()->routeIs($user->role->name . '.receivables.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Receivables">
                        <i class="fas fa-file-invoice text-sm mr-4 ml-1"></i>
                        <span class="sidebar-label">Receivables</span>
                    </a> --}}
                </div>
            </div>
        @endif
        {{-- END KEMITRAAN --}}


        {{-- PAYROLL --}}
        {{-- @if($user->role && in_array($user->role->name, ['admin'])) --}}
            {{-- <span class="mt-6 mb-1 text-[9px] uppercase">Payroll</span>
            <div x-data="{ openPayroll: {{ request()->routeIs('payroll.*') ? 'true' : 'false' }} }" class="relative">
                <button @click="openPayroll = !openPayroll"
                    class="flex items-center w-full gap-4 px-3 py-2 rounded-md transition relative
                    {{ request()->routeIs('payroll.*') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Payroll">
                    <div x-data="{ collapsed: false }">
                        <i
                            <i class="fas fa-wallet text-lg transition-all duration-300"
                            :class="collapsed ? 'ml-auto' : '-mr-1'"></i>
                        </i>
                    </div>
                    <span class="sidebar-label">Payroll</span>
                    <i :class="openPayroll ? 'rotate-90' : ''"
                    class="fas fa-chevron-right text-xs ml-auto transition-transform duration-300 ease-in-out">
                    </i>
                </button> --}}
                {{-- <div x-show="openPayroll" x-transition
                    class="absolute left-[10px] top-[48px] h-[calc(100%-48px)] w-[1px] bg-gray-600">
                </div>
                <div x-show="openPayroll" x-transition class="ml-4 mt-2 flex flex-col space-y-2 text-sm">
                    <a href="{{ route($user->role->name . '.salaries.index') }}"
                    class="py-1 px-2 rounded-md transition
                    {{ request()->routeIs($user->role->name . '.salaries.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Gaji Karyawan">
                        <i class="fas fa-money-bill-wave text-sm mr-2 ml-1"></i>
                        <span class="sidebar-label">Gaji Karyawan</span>
                    </a>
                    <a href="{{ route($user->role->name . '.loans.index') }}"
                    class="py-1 px-2 rounded-md transition
                    {{ request()->routeIs($user->role->name . '.loans.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Pinjaman Karyawan">
                        <i class="fas fa-hand-holding-usd text-sm mr-3 ml-1"></i>
                        <span class="sidebar-label">Pinjaman Karyawan</span>
                    </a>
                </div>
            </div> --}}
        {{-- @endif --}}
        {{-- END PAYROLL --}}

        {{-- JOURNAL --}}
        @if($user->role && in_array($user->role->name, ['admin','staff']))
            <span class="mt-6 mb-1 text-[9px] uppercase">Pembukuan</span>

            <div x-data="{ openJournals: {{ request()->routeIs($user->role->name . '.journals.*') ? 'true' : 'false' }} }" class="relative">
                <button @click="openJournals = !openJournals"
                        class="flex items-center w-full md:gap-4 gap-2 px-3 py-2 rounded-md transition relative
                        {{ request()->routeIs($user->role->name . '.journals.*') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                        title="Journals">

                    {{-- Icon --}}
                    <div x-data="{ collapsed: false }">
                        <i
                            class="fas fa-calendar-alt text-lg transition-all duration-300"
                            :class="collapsed ? 'ml-auto' : '-mr-1'">
                        </i>
                    </div>

                    {{-- Label hanya muncul jika sidebar tidak collapsed --}}
                    <span class="sidebar-label">Journals</span>

                    {{-- Chevron kanan/bawah --}}
                    <i :class="openJournals ? 'rotate-90' : ''"
                    class="fas fa-chevron-right text-xs ml-auto transition-transform duration-300 ease-in-out">
                    </i>
                </button>

                {{-- Garis vertikal penghubung dropdown --}}
                <div x-show="openJournals" x-transition
                    class="absolute left-[10px] top-[48px] h-[calc(100%-48px)] w-[1px] bg-gray-600">
                </div>

                {{-- Submenu --}}
                <div x-show="openJournals" x-transition class="ml-4 mt-2 flex flex-col space-y-2 text-sm">
                    <a href="{{ route($user->role->name . '.journals.index') }}"
                    class="py-1 px-2 rounded-md transition
                    {{ request()->routeIs($user->role->name . '.journals.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Journals">
                        <i class="fas fa-book text-sm mr-1 ml-1"></i>
                        <span class="sidebar-label">Journals</span>
                    </a>
                    <a href="{{ route($user->role->name . '.entries.index') }}"
                    class="py-1 px-2 rounded-md transition
                    {{ request()->routeIs($user->role->name . '.entries.index') ? 'bg-[#1E293B] text-[#3B82F6]' : 'hover:bg-[#1E293B] hover:text-white' }}"
                    title="Journal Entries">
                        <i class="fas fa-book text-sm mr-1 ml-1"></i>
                        <span class="sidebar-label">Journal Entries</span>
                    </a>
                </div>
            </div>
        @endif
        {{-- END JOURNAL --}}


        <span class="mt-6 mb-1 text-[9px] uppercase"> Components</span>
        <a href="{{ route($user->role->name . '.settings') }}"
           class="flex items-center md:gap-4 gap-2 px-3 py-2 rounded-md transition
           {{ request()->routeIs($user->role->name . '.settings') ? 'bg-[#1E293B] text-[#3B82F6]' : ' hover:bg-[#1E293B] hover:text-white' }}">
            <i class="fas fa-cogs text-lg"></i>
            <span class="sidebar-label">Settings</span>
        </a>

        <a href="{{ route('logout') }}"
            onclick="event.preventDefault(); confirmLogout();"
            class="flex items-center md:gap-4 gap-2 px-3 py-2 rounded-md hover:bg-[#1E293B] hover:text-white transition">
                <i class="fas fa-sign-out-alt text-lg"></i>
                <span class="sidebar-label">Logout</span>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
    </nav>

</aside>

{{-- Overlay untuk mode mobile, letakkan DI LUAR <aside> --}}
<div id="sidebarOverlay" class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden"></div>

