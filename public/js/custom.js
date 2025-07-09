document.addEventListener("DOMContentLoaded", function () {
    const sidebarToggle = document.getElementById("sidebarToggle");
    const mobileMenuBtn = document.getElementById("mobileMenuBtn");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("mainContent");
    const topNav = document.getElementById("topNav");
    const sidebarLabels = sidebar.querySelectorAll(".sidebar-label");
    const overlay = document.getElementById("sidebarOverlay"); // ✅ ID harus cocok dengan elemen overlay

    function openMobileSidebar() {
        sidebar.classList.add("mobile-open");
        overlay?.classList.add("show");

        sidebarLabels.forEach(label => {
            label.style.display = "inline";
            label.style.fontSize = "0.75rem";
            label.style.whiteSpace = "nowrap";
        });
    }

    function closeMobileSidebar() {
        sidebar.classList.remove("mobile-open");
        overlay?.classList.remove("show");

        sidebarLabels.forEach(label => {
            label.style.display = "none";
        });
    }

    function toggleSidebar() {
        const isMobile = window.innerWidth <= 768;

        if (isMobile) {
            if (sidebar.classList.contains("mobile-open")) {
                closeMobileSidebar();
            } else {
                openMobileSidebar();
            }
        } else {
            // Mode Desktop
            sidebar.classList.toggle("collapsed");

            const isCollapsed = sidebar.classList.contains("collapsed");

            if (isCollapsed) {
                mainContent?.classList.remove("ml-64");
                mainContent?.classList.add("ml-16");
                topNav?.classList.remove("ml-64");
                topNav?.classList.add("shrink");

                sidebarLabels.forEach(label => {
                    label.style.display = "none";
                });
            } else {
                mainContent?.classList.remove("ml-16");
                mainContent?.classList.add("ml-64");
                topNav?.classList.remove("shrink");
                topNav?.classList.add("ml-64");

                sidebarLabels.forEach(label => {
                    label.style.display = "inline";
                    label.style.fontSize = "0.875rem";
                });
            }
        }
    }

    sidebarToggle?.addEventListener("click", toggleSidebar);
    mobileMenuBtn?.addEventListener("click", toggleSidebar);
    overlay?.addEventListener("click", closeMobileSidebar); // ✅ klik overlay = tutup sidebar

    // ✅ Klik luar sidebar (mode mobile) -> auto close
    document.addEventListener("click", function (event) {
        const isMobile = window.innerWidth <= 768;
        const isClickOutside = !sidebar.contains(event.target) &&
                               !mobileMenuBtn.contains(event.target) &&
                               !sidebarToggle.contains(event.target);

        if (isMobile && sidebar.classList.contains("mobile-open") && isClickOutside) {
            closeMobileSidebar();
        }
    });

    // ✅ Klik menu item (mode mobile) -> auto close
    document.addEventListener("click", function (event) {
        const isMobile = window.innerWidth <= 768;
        const isClickOutside = !sidebar.contains(event.target) &&
                            !mobileMenuBtn.contains(event.target) &&
                            !sidebarToggle.contains(event.target);

        if (isMobile && sidebar.classList.contains("mobile-open") && isClickOutside) {
            closeMobileSidebar();
        }
    });



    // ✅ Dropdown sidebar
    document.querySelectorAll('#sidebar .menu-parent').forEach(function (parent) {
        parent.addEventListener('click', function () {
            parent.classList.toggle('active');
        });
    });
});

// ✅ Logout confirmation
function confirmLogout() {
    if (confirm("Apakah Anda yakin ingin logout?")) {
        document.getElementById('logout-form').submit();
    }
}

// ✅ Alpine.js state init
document.addEventListener('alpine:init', () => {
    Alpine.store('sidebar', {
        collapsed: false
    });
});
