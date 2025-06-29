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


