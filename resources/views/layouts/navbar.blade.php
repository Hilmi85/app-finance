@php
    $user = Auth::user();
@endphp
<aside id="sidebar"
       class="fixed top-0 left-0 h-screen w-64 bg-[#0F172A] text-white z-50 transition-all duration-300 ease-in-out overflow-y-auto scrollbar-hide shadow text-xs font-medium"
       x-data="{
           openJournals: {{ request()->routeIs('journals.*') ? 'true' : 'false' }},
           openSales: false
       }">
    <div class="flex items-center justify-center py-4 border-b border-gray-700">
        <span class="text-xl font-bold text-white sidebar-label">FINANCIA</span>
    </div>

    <nav class="flex flex-col mt-4 px-2 pb-6 text-[13px]">
        <span class="px-5 py-2 text-[10px] text-gray-500 uppercase tracking-widest">Main</span>

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-4 px-5 py-2 rounded-md
           {{ request()->routeIs('dashboard') ? 'text-[#3B82F6] bg-[#1E293B]' : 'text-gray-300 hover:bg-[#1E293B] hover:text-white' }} transition">
            <i class="fas fa-th-large text-lg {{ request()->routeIs('dashboard') ? 'text-[#3B82F6]' : '' }}"></i>
            <span class="sidebar-label">Dashboard</span>
            <span class="ml-auto bg-[#22C55E] text-white text-[10px] font-semibold rounded-full px-2 py-0.5 sidebar-label">New</span>
        </a>

        @php
            // Menu yang bukan masuk ke Sales
            $menus = [
                ['icon'=>'user-shield', 'label'=>'User Roles', 'route'=>'users.index', 'roles'=>['admin']],
                ['icon'=>'retweet', 'label'=>'Transactions', 'route'=>'transactions.index', 'chevron'=>true, 'roles'=>['admin','staff']],
                ['icon'=>'clipboard-check', 'label'=>'Approvals', 'route'=>'approvals.index', 'roles'=>['admin']],
                ['icon'=>'clipboard-list', 'label'=>'Audit Logs', 'route'=>'audit_logs.index', 'roles'=>['admin','audit']],
            ];

            // Menu yang dipindahkan ke dalam Sales dropdown
            $salesSubmenus = [
                ['icon'=>'box-open', 'label'=>'Products', 'route'=>'products.index', 'roles'=>['admin','staff']],
                ['icon'=>'handshake', 'label'=>'Vendors/Clients', 'route'=>'vendors.index', 'roles'=>['admin','staff']],
                ['icon'=>'wallet', 'label'=>'Budgets', 'route'=>'budgets.index', 'badge'=>'03', 'badgeColor'=>'#EF4444', 'roles'=>['admin','staff']],
            ];
        @endphp

        {{-- Tampilkan menu yang bukan sales --}}
        @foreach ($menus as $item)
            @if($user->role && in_array($user->role->name, $item['roles']))
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-4 px-5 py-2 rounded-md transition relative
                   {{ request()->routeIs($item['route']) ? 'bg-[#1E293B] text-white' : 'text-gray-300 hover:bg-[#1E293B] hover:text-white' }}">
                    <i class="fas fa-{{ $item['icon'] }} text-lg {{ request()->routeIs($item['route']) ? 'text-white' : '' }}"></i>
                    <span class="sidebar-label">{{ $item['label'] }}</span>

                    @isset($item['chevron'])
                        <i class="fas fa-chevron-right ml-auto text-xs sidebar-label"></i>
                    @endisset

                    @isset($item['badge'])
                        <span class="absolute right-3 top-2.5 bg-[{{ $item['badgeColor'] ?? '#EF4444' }}] text-white text-[10px] font-semibold rounded-full px-2 py-0.5 sidebar-label">
                            {{ $item['badge'] }}
                        </span>
                    @endisset
                </a>
            @endif
        @endforeach

        {{-- Menu Sales dengan dropdown --}}
        @if($user->role && in_array($user->role->name, ['admin','staff']))
            <div>
                <button @click="openSales = !openSales"
                        class="flex items-center w-full gap-4 px-5 py-2 rounded-md transition relative
                        {{ request()->routeIs('products.index') || request()->routeIs('vendors.index') || request()->routeIs('budgets.index') ? 'bg-[#1E293B] text-white' : 'text-gray-300 hover:bg-[#1E293B] hover:text-white' }}">
                    <i class="fas fa-money-bill-wave text-lg {{ request()->routeIs('products.index') || request()->routeIs('vendors.index') || request()->routeIs('budgets.index') ? 'text-white' : '' }}"></i>
                    <span class="sidebar-label">Sales</span>
                    <i :class="openSales ? 'fa-chevron-down' : 'fa-chevron-right'" class="fas ml-auto text-xs sidebar-label transition-transform"></i>
                </button>

                <div x-show="openSales" x-transition class="ml-10 mt-1 flex flex-col space-y-1 text-sm text-gray-400">
                    @foreach ($salesSubmenus as $submenu)
                        @if($user->role && in_array($user->role->name, $submenu['roles']))
                            <a href="{{ route($submenu['route']) }}"
                               class="py-1 px-2 rounded-md transition
                               {{ request()->routeIs($submenu['route']) ? 'text-white bg-[#1E293B]' : 'hover:text-white' }}">
                                <i class="fas fa-{{ $submenu['icon'] }} text-xs mr-1"></i> {{ $submenu['label'] }}

                                @isset($submenu['badge'])
                                    <span class="ml-2 bg-[{{ $submenu['badgeColor'] ?? '#EF4444' }}] text-white text-[10px] font-semibold rounded-full px-2 py-0.5 sidebar-label">
                                        {{ $submenu['badge'] }}
                                    </span>
                                @endisset
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        @if($user->role && in_array($user->role->name, ['admin', 'staff']))
            <div>
                <button @click="openJournals = !openJournals"
                        class="flex items-center w-full gap-4 px-5 py-2 rounded-md transition relative
                        {{ request()->routeIs('journals.*') ? 'bg-[#1E293B] text-white' : 'text-gray-300 hover:bg-[#1E293B] hover:text-white' }}">
                    <i class="fas fa-calendar-alt text-lg {{ request()->routeIs('journals.*') ? 'text-white' : '' }}"></i>
                    <span class="sidebar-label">Journals</span>
                    <i :class="openJournals ? 'fa-chevron-down' : 'fa-chevron-right'" class="fas ml-auto text-xs sidebar-label transition-transform"></i>
                </button>

                <div x-show="openJournals" x-transition class="ml-10 mt-1 flex flex-col space-y-1 text-sm text-gray-400">
                    <a href="{{ route('journals') }}"
                       class="py-1 px-2 rounded-md transition {{ request()->routeIs('journals') ? 'text-white bg-[#1E293B]' : 'hover:text-white' }}">
                        <i class="fas fa-book text-xs mr-1"></i> Journals
                    </a>
                    <a href="{{ route('journals.entries') }}"
                       class="py-1 px-2 rounded-md transition {{ request()->routeIs('journals.entries') ? 'text-white bg-[#1E293B]' : 'hover:text-white' }}">
                        <i class="fas fa-book text-xs mr-1"></i> Journal Entries
                    </a>
                </div>
            </div>
        @endif


        <span class="mt-6 px-5 py-2 text-[10px] text-gray-500 uppercase tracking-widest">Components</span>

        <a href="{{ route('settings') }}"
           class="flex items-center gap-4 px-5 py-2 rounded-md transition
           {{ request()->routeIs('settings') ? 'bg-[#1E293B] text-white' : 'text-gray-300 hover:bg-[#1E293B] hover:text-white' }}">
            <i class="fas fa-cogs text-lg {{ request()->routeIs('settings') ? 'text-white' : '' }}"></i>
            <span class="sidebar-label">Settings</span>
        </a>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="flex items-center gap-4 px-5 py-2 rounded-md text-gray-300 hover:bg-[#1E293B] hover:text-white transition">
            <i class="fas fa-sign-out-alt text-lg"></i>
            <span class="sidebar-label">Logout</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </nav>
</aside>
