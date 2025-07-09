document.addEventListener("DOMContentLoaded", function () {
    const sidebarToggle = document.getElementById("sidebarToggle");
    const mobileMenuBtn = document.getElementById("mobileMenuBtn");
    const sidebar = document.getElementById("sidebar");
    const sidebarOverlay = document.getElementById("sidebar-mobile");
    const mainContent = document.getElementById("mainContent");
    const topNav = document.getElementById("topNav");
    const sidebarLabels = document.querySelectorAll("#sidebar .sidebar-label");

    function openMobileSidebar() {
        sidebar.classList.add("mobile-open");
        sidebarOverlay?.classList.add("show");

        sidebarLabels.forEach(label => {
            label.style.display = "inline";
            label.style.fontSize = "0.75rem";
            label.style.whiteSpace = "nowrap";
        });
    }

    function closeMobileSidebar() {
        sidebar.classList.remove("mobile-open");
        sidebarOverlay?.classList.remove("show");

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

    // Toggle via button
    sidebarToggle?.addEventListener("click", toggleSidebar);
    mobileMenuBtn?.addEventListener("click", toggleSidebar);

    // Klik overlay = tutup sidebar mobile
    sidebarOverlay?.addEventListener("click", closeMobileSidebar);

    // Klik link = tutup sidebar mobile
    document.querySelectorAll("#sidebar a, #sidebar button").forEach(link => {
        link.addEventListener("click", () => {
            if (window.innerWidth <= 768 && sidebar.classList.contains("mobile-open")) {
                closeMobileSidebar();
            }
        });
    });

    // Dropdown toggle
    document.querySelectorAll("#sidebar .menu-parent").forEach(parent => {
        parent.addEventListener("click", () => {
            parent.classList.toggle("active");
        });
    });
});

// Konfirmasi logout
function confirmLogout() {
    if (confirm("Apakah Anda yakin ingin logout?")) {
        document.getElementById("logout-form").submit();
    }
}

// Alpine init
document.addEventListener("alpine:init", () => {
    Alpine.store("sidebar", {
        collapsed: false,
    });
});
