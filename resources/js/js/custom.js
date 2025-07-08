document.addEventListener("DOMContentLoaded", function () {
    const sidebarToggle = document.getElementById("sidebarToggle");
    const mobileMenuBtn = document.getElementById("mobileMenuBtn");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("mainContent");
    const topNav = document.getElementById("topNav");

    function toggleSidebar() {
        const isMobile = window.innerWidth <= 768;

        if (isMobile) {
            // Toggle class khusus untuk mode mobile
            sidebar.classList.toggle("mobile-open");
            sidebar.classList.remove("collapsed"); // Hindari tampilan collapsed di mobile
        } else {
            // Toggle collapsed untuk mode desktop
            sidebar.classList.toggle("collapsed");

            if (sidebar.classList.contains("collapsed")) {
                mainContent?.classList.remove("ml-64");
                mainContent?.classList.add("ml-16");

                topNav?.classList.remove("ml-64");
                topNav?.classList.add("shrink");
            } else {
                mainContent?.classList.remove("ml-16");
                mainContent?.classList.add("ml-64");

                topNav?.classList.remove("shrink");
                topNav?.classList.add("ml-64");
            }
        }
    }

    sidebarToggle?.addEventListener("click", toggleSidebar);
    mobileMenuBtn?.addEventListener("click", toggleSidebar);

    // Dropdown sidebar
    document.querySelectorAll('#sidebar .menu-parent').forEach(function (parent) {
        parent.addEventListener('click', function () {
            parent.classList.toggle('active');
        });
    });
});

// Logout confirmation
function confirmLogout() {
    if (confirm("Apakah Anda yakin ingin logout?")) {
        document.getElementById('logout-form').submit();
    }
}

// Alpine store init
document.addEventListener('alpine:init', () => {
    Alpine.store('sidebar', {
        collapsed: false
    });
});
