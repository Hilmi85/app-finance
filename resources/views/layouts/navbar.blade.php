@php
    $user = Auth::user();
@endphp

<aside id="sidebar"
       class="fixed top-0 left-0 h-screen w-64 bg-white text-black z-50 transition-all duration-300 ease-in-out overflow-y-auto scrollbar-hide shadow text-xs font-medium"
       x-data="{
           openJournals: {{ request()->routeIs('journals.*') ? 'true' : 'false' }},
           openKemitraan: {{ request()->routeIs('kemitraan.*') ? 'true' : 'false' }},
           openPayroll: {{ request()->routeIs('payroll.*') ? 'true' : 'false' }}
       }">
    <div class="flex items-center justify-center py-4 border-b border-gray-700">
        <span class="text-xl font-bold text-black sidebar-label">FINANCIA</span>
    </div>

    <nav class="flex flex-col mt-4 px-2 pb-6 text-[13px]">
        <span class="px-5 py-2 text-[10px] text-black uppercase tracking-widest">Manajemen Pengguna</span>

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-4 px-5 py-2 rounded-md
           {{ request()->routeIs('dashboard') ? 'text-white bg-[#1E293B]' : 'text-black hover:bg-[#1E293B] hover:text-white' }} transition">
            <i class="fas fa-th-large text-lg {{ request()->routeIs('dashboard') ? 'text-[#3B82F6]' : '' }}"></i>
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

        @foreach ($menus as $item)
            @if($user->role && in_array($user->role->name, $item['roles']))
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-4 px-5 py-2 rounded-md transition relative
                   {{ request()->routeIs($item['route']) ? 'bg-[#1E293B] text-white' : 'text-black hover:bg-[#1E293B] hover:text-white' }}">
                    <i class="fas fa-{{ $item['icon'] }} text-lg {{ request()->routeIs($item['route']) ? 'text-black' : '' }}"></i>
                    <span class="sidebar-label">{{ $item['label'] }}</span>

                    @isset($item['chevron'])
                        <i class="fas fa-chevron-right ml-auto text-xs sidebar-label"></i>
                    @endisset
                </a>
            @endif
        @endforeach

        <span class="mt-6 px-5 py-2 text-[10px] text-black uppercase tracking-widest">Anggaran</span>

        @php
            $menus2 = [
                ['icon'=>'box-open', 'label'=>'Projects', 'route'=>'projects.index', 'roles'=>['admin','staff']],
                ['icon'=>'file-invoice', 'label'=>'Budgets', 'route'=>'budgets.index', 'roles'=>['admin','staff']],
                ['icon'=>'clipboard-check', 'label'=>'Approvals', 'route'=>'approvals.index', 'roles'=>['admin']],
            ];
        @endphp

        @foreach ($menus2 as $item)
            @if($user->role && in_array($user->role->name, $item['roles']))
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-4 px-5 py-2 rounded-md transition relative
                   {{ request()->routeIs($item['route']) ? 'bg-[#1E293B] text-white' : 'text-black hover:bg-[#1E293B] hover:text-white' }}">
                    <i class="fas fa-{{ $item['icon'] }} text-lg {{ request()->routeIs($item['route']) ? 'text-black' : '' }}"></i>
                    <span class="sidebar-label">{{ $item['label'] }}</span>

                    @isset($item['chevron'])
                        <i class="fas fa-chevron-right ml-auto text-xs sidebar-label"></i>
                    @endisset
                </a>
            @endif
        @endforeach

        
        @if($user->role && in_array($user->role->name, ['admin','staff']))
                <span class="mt-6 px-5 py-2 text-[10px] text-black uppercase tracking-widest">Kemitraan</span>
                <div>
                    <button @click="openKemitraan = !openKemitraan"
                    class="flex items-center w-full gap-4 px-5 py-2 rounded-md transition relative
                    {{ request()->routeIs('kemitraan.*') ? 'bg-[#1E293B] text-black' : 'text-black hover:bg-[#1E293B] hover:text-white' }}">
                    <i class="fas fa-people-arrows text-lg"></i>
                    <span class="sidebar-label">Kemitraan</span>
                    <i :class="openKemitraan ? 'fa-chevron-down' : 'fa-chevron-right'" class="fas ml-auto text-xs sidebar-label transition-transform"></i>
                    </button>
                <div x-show="openKemitraan" x-transition class="ml-10 mt-1 flex flex-col space-y-1 text-sm text-gray-400">
                    <a href="{{ route('vendors.index') }}"
                    class="py-1 px-2 rounded-md transition {{ request()->routeIs('vendors.index') ? 'text-white bg-[#1E293B]' : 'hover:text-black' }}">
                    <i class="fas fa-handshake text-xs mr-1"></i> Vendors/Clients
                </a>
                <a href="{{ route('requests.index') }}"
                class="py-1 px-2 rounded-md transition {{ request()->routeIs('requests.index') ? 'text-white bg-[#1E293B]' : 'hover:text-black' }}">
                <i class="fas fa-clipboard-list text-xs mr-1"></i> Project Request
            </a>
            <a href="{{ route('payables.index') }}"
            class="py-1 px-2 rounded-md transition {{ request()->routeIs('payables.index') ? 'text-white bg-[#1E293B]' : 'hover:text-black' }}">
            <i class="fas fa-file-invoice-dollar text-xs mr-1"></i> Payables
        </a>
        <a href="{{ route('receivables.index') }}"
        class="py-1 px-2 rounded-md transition {{ request()->routeIs('receivables.index') ? 'text-white bg-[#1E293B]' : 'hover:text-black' }}">
        <i class="fas fa-file-invoice text-xs mr-1"></i> Receivables
        </a>
        </div>
        </div>
        @endif

        @if($user->role && in_array($user->role->name, ['admin','staff']))
            <span class="mt-6 px-5 py-2 text-[10px] text-black uppercase tracking-widest">Payroll</span>
            <div>
                <button @click="openPayroll = !openPayroll"
                    class="flex items-center w-full gap-4 px-5 py-2 rounded-md transition relative
                    {{ request()->routeIs('payroll.*') ? 'bg-[#1E293B] text-black' : 'text-black hover:bg-[#1E293B] hover:text-white' }}">
                    <i class="fas fa-wallet text-lg"></i>
                    <span class="sidebar-label">Payroll</span>
                    <i :class="openPayroll ? 'fa-chevron-down' : 'fa-chevron-right'" class="fas ml-auto text-xs sidebar-label transition-transform"></i>
                </button>
                <div x-show="openPayroll" x-transition class="ml-10 mt-1 flex flex-col space-y-1 text-sm text-gray-400">
                    <a href="{{ route('salaries.index') }}"
                    class="py-1 px-2 rounded-md transition {{ request()->routeIs('salaries.index') ? 'text-white bg-[#1E293B]' : 'hover:text-black' }}">
                        <i class="fas fa-money-bill-wave text-xs mr-1"></i> Gaji Karyawan
                    </a>
                    <a href="{{ route('loans.index') }}"
                    class="py-1 px-2 rounded-md transition {{ request()->routeIs('loans.index') ? 'text-white bg-[#1E293B]' : 'hover:text-black' }}">
                        <i class="fas fa-hand-holding-usd text-xs mr-1"></i> Pinjaman Karyawan
                    </a>    
                </div>
            </div>
        @endif

        @if($user->role && in_array($user->role->name, ['admin','staff']))
        <span class="mt-6 px-5 py-2 text-[10px] text-black uppercase tracking-widest">Pembukuan</span>
            <div>
                <button @click="openJournals = !openJournals"
                        class="flex items-center w-full gap-4 px-5 py-2 rounded-md transition relative
                        {{ request()->routeIs('journals.*') ? 'bg-[#1E293B] text-white' : 'text-black hover:bg-[#1E293B] hover:text-white' }}">
                    <i class="fas fa-calendar-alt text-lg"></i>
                    <span class="sidebar-label">Journals</span>
                    <i :class="openJournals ? 'fa-chevron-down' : 'fa-chevron-right'" class="fas ml-auto text-xs sidebar-label transition-transform"></i>
                </button>
                <div x-show="openJournals" x-transition class="ml-10 mt-1 flex flex-col space-y-1 text-sm text-gray-400">
                    <a href="{{ route('journals') }}"
                    class="py-1 px-2 rounded-md transition {{ request()->routeIs('journals') ? 'text-white bg-[#1E293B]' : 'hover:text-black' }}">
                        <i class="fas fa-book text-xs mr-1"></i> Journals
                    </a>
                    <a href="{{ route('journals.entries') }}"
                    class="py-1 px-2 rounded-md transition {{ request()->routeIs('journals.entries') ? 'text-white bg-[#1E293B]' : 'hover:text-black' }}">
                        <i class="fas fa-book text-xs mr-1"></i> Journal Entries
                    </a>
                </div>
            </div>
        @endif

        <span class="mt-6 px-5 py-2 text-[10px] text-black uppercase tracking-widest">Components</span>
        <a href="{{ route('settings') }}"
           class="flex items-center gap-4 px-5 py-2 rounded-md transition
           {{ request()->routeIs('settings') ? 'bg-[#1E293B] text-white ' : 'text-black hover:bg-[#1E293B] hover:text-white' }}">
            <i class="fas fa-cogs text-lg"></i>
            <span class="sidebar-label">Settings</span>
        </a>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="flex items-center gap-4 px-5 py-2 rounded-md text-black hover:bg-[#1E293B] hover:text-white transition">
            <i class="fas fa-sign-out-alt text-lg"></i>
            <span class="sidebar-label">Logout</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </nav>
</aside>
