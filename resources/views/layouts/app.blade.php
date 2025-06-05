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
    <!-- Tambahkan ini di head HTML -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    </script>
</body>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</html>
