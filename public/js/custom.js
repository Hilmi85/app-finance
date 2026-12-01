document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("sidebar");
    const toggle = document.getElementById("sidebarToggle");
    const mainContent = document.getElementById("mainContent");
    const topbar = document.getElementById("topNav");
    const overlay = document.getElementById("sidebarOverlay");
    const mobileQuery = window.matchMedia("(max-width: 768px)");

    const updateDate = () => {
        const date = document.getElementById("current-time");
        if (!date) return;

        date.textContent = new Intl.DateTimeFormat("id-ID", {
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric",
        }).format(new Date());
    };

    updateDate();
    window.setInterval(updateDate, 60_000);

    if (!sidebar || !toggle) return;

    const closeMobileSidebar = () => {
        sidebar.classList.remove("mobile-open");
        overlay?.classList.remove("show");
        document.body.classList.remove("sidebar-open");
        toggle.setAttribute("aria-expanded", "false");
    };

    toggle.addEventListener("click", () => {
        if (mobileQuery.matches) {
            const isOpen = sidebar.classList.toggle("mobile-open");
            overlay?.classList.toggle("show", isOpen);
            document.body.classList.toggle("sidebar-open", isOpen);
            toggle.setAttribute("aria-expanded", String(isOpen));
            return;
        }

        const isCollapsed = sidebar.classList.toggle("collapsed");
        mainContent?.classList.toggle("sidebar-collapsed", isCollapsed);
        topbar?.classList.toggle("shrink", isCollapsed);
        toggle.setAttribute("aria-expanded", String(!isCollapsed));
    });

    overlay?.addEventListener("click", closeMobileSidebar);

    document.addEventListener("click", (event) => {
        if (
            mobileQuery.matches &&
            sidebar.classList.contains("mobile-open") &&
            !sidebar.contains(event.target) &&
            !toggle.contains(event.target)
        ) {
            closeMobileSidebar();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && sidebar.classList.contains("mobile-open")) {
            closeMobileSidebar();
            toggle.focus();
        }
    });

    sidebar.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
            if (mobileQuery.matches) closeMobileSidebar();
        });
    });

    mobileQuery.addEventListener("change", (event) => {
        if (!event.matches) closeMobileSidebar();
    });
});

window.confirmLogout = () => {
    if (window.confirm("Apakah Anda yakin ingin keluar?")) {
        document.getElementById("logout-form")?.submit();
    }
};
