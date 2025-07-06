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

    // FUNGSI SIDEBAR MOBILE MODE
    sidebarToggle?.addEventListener("click", toggleSidebar);
    document.getElementById("mobileMenuBtn")?.addEventListener("click", toggleSidebar);
    });
    // FUNGSI SIDEBAR MOBILE MODE
    document.getElementById('sidebarToggle').addEventListener('click', function () {
    document.getElementById('sidebar').classList.toggle('mobile-open');
    });

    // Toggle sidebar dropdown submenu (tanpa Alpine)
    document.querySelectorAll('#sidebar .menu-parent').forEach(function (parent) {
        parent.addEventListener('click', function () {
            parent.classList.toggle('active');
        });
    });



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

    



