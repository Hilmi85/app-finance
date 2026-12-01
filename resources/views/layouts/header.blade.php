@php($currentUser = auth()->user())

<header id="topNav" class="app-topbar">
    <div class="topbar-leading">
        <button
            type="button"
            id="sidebarToggle"
            class="topbar-toggle"
            aria-label="Buka atau tutup navigasi"
            aria-controls="sidebar"
            aria-expanded="false"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <div class="topbar-context">
            <span>Ruang kerja</span>
            <strong>Finance App</strong>
        </div>
    </div>

    <div class="topbar-meta">
        <div id="current-time" class="topbar-date" aria-live="off"></div>
        <div class="profile-chip">
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($currentUser?->name ?? 'U', 0, 1)) }}</span>
            <span class="profile-copy">
                <strong>{{ $currentUser?->name ?? 'Pengguna' }}</strong>
                <small>{{ ucfirst($currentUser?->role?->name ?? 'pengguna') }}</small>
            </span>
        </div>
    </div>
</header>
