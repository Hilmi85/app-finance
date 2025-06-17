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
        /* GLOBAL */
        html, body {
            overflow-x: hidden;
            font-family: 'Inter', sans-serif;
        }

        .scrollbar-hide {
            -ms-overflow-style: none; /* IE and Edge */
            scrollbar-width: none;    /* Firefox */
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        /* TOP NAVIGATION */
        #topNav {
            transition: margin-left 0.3s ease;
        }
        #topNav.shrink {
            margin-left: 4rem !important;
        }

        /* SIDEBAR */
        #sidebar {
            transition: width 0.3s ease;
        }
        #sidebar.collapsed {
            width: 5rem !important; /* hanya ikon, lebar sidebar saat tertutup */
        }
        #sidebar.collapsed .sidebar-label,
        #sidebar.collapsed .sidebar-logo-text {
            display: none;
        }
        #sidebar .sidebar-logo-text {
            display: inline;
        }

        /* MAIN CONTENT */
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

    @include('layouts.header') <!-- Navbar -->

    <div class="flex pt-16">

        @include('layouts.navbar') <!-- Sidebar -->

        <main id="mainContent" class="flex-1 transition-all duration-300 ease-in-out ml-64 px-4">
            @yield('content')
        </main>

    </div>


<script>
    //{{-- Sidebar toggle logic --}}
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

    //DIAGRAM REPORT
    const ctx = document.getElementById('reportChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{
            label: 'Revenue (USD)',
            data: [1200, 1900, 3000, 2500],
            backgroundColor: ['#60A5FA', '#60A5FA', '#60A5FA', '#60A5FA'],
            borderRadius: 2,
            borderSkipped: false
        }]
        },
        options: {
        responsive: true,
        maintainAspectRatio: false,
        layout: {
            padding: {
            top: 10,
            bottom: 10,
            left: 0,
            right: 0
            }
        },
        plugins: {
            legend: {
            display: false
            },
            tooltip: {
            backgroundColor: '#1E293B',
            titleFont: { size: 10 },
            bodyFont: { size: 10 },
            padding: 6
            }
        },
        scales: {
            y: {
            beginAtZero: true,
            ticks: {
                color: '#94A3B8',
                font: {
                size: 10
                }
            },
            grid: {
                color: '#E2E8F0'
            }
            },
            x: {
            ticks: {
                color: '#94A3B8',
                font: {
                size: 10
                }
            },
            grid: {
                display: false
            }
            }
        }
        }
    });

    // Dropdown toggle and selection logic
    const dropdownBtn = document.getElementById('dropdownBtn');
    const dropdownMenu = document.getElementById('dropdownMenu');
    const selectedOption = document.getElementById('selectedOption');

    dropdownBtn.addEventListener('click', () => {
        const expanded = dropdownBtn.getAttribute('aria-expanded') === 'true';
        dropdownBtn.setAttribute('aria-expanded', !expanded);
        if (expanded) {
        dropdownMenu.classList.add('opacity-0', 'pointer-events-none');
        dropdownMenu.classList.remove('opacity-100');
        } else {
        dropdownMenu.classList.remove('opacity-0', 'pointer-events-none');
        dropdownMenu.classList.add('opacity-100');
        }
    });

    // Close dropdown if clicked outside
    document.addEventListener('click', (e) => {
        if (!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownBtn.setAttribute('aria-expanded', false);
        dropdownMenu.classList.add('opacity-0', 'pointer-events-none');
        dropdownMenu.classList.remove('opacity-100');
        }
    });

    // Handle option selection
    dropdownMenu.querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', () => {
        selectedOption.textContent = btn.getAttribute('data-value');
        dropdownBtn.setAttribute('aria-expanded', false);
        dropdownMenu.classList.add('opacity-0', 'pointer-events-none');
        dropdownMenu.classList.remove('opacity-100');

        // TODO: Trigger data refresh or chart update here based on selected option
        console.log('Selected:', btn.getAttribute('data-value'));
        });
    });

    //DIAGRAM DONAT
    const ctxCashflow = document.getElementById('cashflowChart').getContext('2d');
    new Chart(ctxCashflow, {
        type: 'doughnut',
        data: {
        labels: ['Income', 'Expense', 'Other'],
        datasets: [{
            data: [76, 23, 1],
            backgroundColor: ['#10B981', '#F97316', '#94A3B8'],
            borderWidth: 1
        }]
        },
        options: {
        responsive: true,
        cutout: '60%',
        plugins: {
            legend: {
            display: false
            },
            tooltip: {
            callbacks: {
                label: function(context) {
                return `${context.label}: ${context.parsed}%`;
                }
            }
            }
        }
        }
    });

    // Dropdown toggle and selection logic for Cash Flow
    const cashflowDropdownBtn = document.getElementById('cashflowDropdownBtn');
    const cashflowDropdownMenu = document.getElementById('cashflowDropdownMenu');
    const cashflowSelectedOption = document.getElementById('cashflowSelectedOption');

    cashflowDropdownBtn.addEventListener('click', () => {
        const expanded = cashflowDropdownBtn.getAttribute('aria-expanded') === 'true';
        cashflowDropdownBtn.setAttribute('aria-expanded', !expanded);
        if (expanded) {
        cashflowDropdownMenu.classList.add('opacity-0', 'pointer-events-none');
        cashflowDropdownMenu.classList.remove('opacity-100');
        } else {
        cashflowDropdownMenu.classList.remove('opacity-0', 'pointer-events-none');
        cashflowDropdownMenu.classList.add('opacity-100');
        }
    });

    // Close dropdown if clicked outside
    document.addEventListener('click', (e) => {
        if (!cashflowDropdownBtn.contains(e.target) && !cashflowDropdownMenu.contains(e.target)) {
        cashflowDropdownBtn.setAttribute('aria-expanded', false);
        cashflowDropdownMenu.classList.add('opacity-0', 'pointer-events-none');
        cashflowDropdownMenu.classList.remove('opacity-100');
        }
    });

    // Handle option selection
    cashflowDropdownMenu.querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', () => {
        cashflowSelectedOption.textContent = btn.getAttribute('data-value');
        cashflowDropdownBtn.setAttribute('aria-expanded', false);
        cashflowDropdownMenu.classList.add('opacity-0', 'pointer-events-none');
        cashflowDropdownMenu.classList.remove('opacity-100');

        // TODO: Trigger chart data update based on selected option
        console.log('Cashflow selected:', btn.getAttribute('data-value'));
        });
    });

    //Confirm Logout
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

</body>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</html>
