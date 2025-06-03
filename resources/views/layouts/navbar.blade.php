<!-- Sidebar -->
<aside id="sidebar" class="fixed top-0 left-0 h-screen w-64 bg-black text-white transition-all duration-300 z-50">
    <!-- Logo dan Nama -->
    <div class="flex items-center justify-center py-6 border-b border-gray-700">
        <img src="/logo.png" alt="Logo" class="h-8 mr-2">
        <span class="text-xl font-bold text-white sidebar-label">Approx</span>
    </div>

    <!-- Navigation Section -->
    <nav class="flex flex-col space-y-2 text-sm font-semibold overflow-y-auto mt-4 px-2">
        <!-- Dashboard -->
        <a class="flex items-center gap-4 px-5 py-2 text-[#3B82F6] bg-[#1E293B] rounded-md" href="#">
            <i class="fas fa-th-large text-[#3B82F6] text-lg"></i>
            <span class="sidebar-label">Dashboard</span>
            <span class="ml-auto bg-[#22C55E] text-white text-[10px] font-semibold rounded-full px-2 py-0.5 sidebar-label">New</span>
        </a>

        <!-- Other Menu Items -->
        @foreach([
            ['icon' => 'credit-card', 'label' => 'Payment'],
            ['icon' => 'exchange-alt', 'label' => 'Transactions', 'chevron' => true],
            ['icon' => 'id-card', 'label' => 'Cards', 'badge' => '03', 'badgeColor' => '#EF4444'],
            ['icon' => 'file-invoice-dollar', 'label' => 'Taxes'],
            ['icon' => 'user', 'label' => 'Users'],
            ['icon' => 'comments', 'label' => 'Chat'],
            ['icon' => 'address-book', 'label' => 'Contact List'],
            ['icon' => 'calendar-alt', 'label' => 'Calendar'],
            ['icon' => 'file-invoice', 'label' => 'Invoice'],
        ] as $item)
        <a class="flex items-center gap-4 px-5 py-2 hover:text-white transition relative" href="#">
            <i class="fas fa-{{ $item['icon'] }} text-lg"></i>
            <span class="sidebar-label">{{ $item['label'] }}</span>
            @isset($item['chevron'])
                <i class="fas fa-chevron-right ml-auto text-xs sidebar-label"></i>
            @endisset
            @isset($item['badge'])
                <span class="absolute right-3 top-2.5 bg-[{{ $item['badgeColor'] ?? '#EF4444' }}] text-white text-[10px] font-semibold rounded-full px-2 py-0.5 sidebar-label">{{ $item['badge'] }}</span>
            @endisset
        </a>
        @endforeach
    </nav>
</aside>
