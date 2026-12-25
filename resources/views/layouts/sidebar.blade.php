<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,600;0,6..96,700;1,6..96,700;1,6..96,800&display=swap" rel="stylesheet">

<style>
    .planora-layout {
        display: flex;
        min-height: 100vh;
        width: 100%;
    }

    .planora-sidebar {
        width: 250px;
        min-height: 100vh;
        background: linear-gradient(180deg, #1d1d3f 0%, #312f68 58%, #4c4594 100%);
        padding: 28px 18px 22px;
        flex-shrink: 0;
        box-shadow: 5px 0 25px rgba(38, 35, 91, .10);
        color: #ffffff;
        font-family: 'Segoe UI', Arial, sans-serif;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .planora-sidebar-logo {
        font-family: 'Bodoni Moda', serif;
        font-size: 30px;
        font-weight: 800;
        font-style: italic;
        color: #ffffff;
        margin-bottom: 36px;
        padding: 0 6px;
        letter-spacing: -1.5px;
        line-height: 1.2;
    }

    .planora-sidebar-logo span {
        font-family: inherit;
        font-style: inherit;
        font-weight: inherit;
        color: #ffffff;
    }

    .planora-sidebar-title {
        font-size: 10px;
        color: rgba(255, 255, 255, 0.72);
        margin: 22px 0 10px;
        padding: 0 8px;
        font-weight: 700;
        letter-spacing: 1.2px;
    }

    .planora-sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 11px;
        text-decoration: none;
        color: #ffffff;
        padding: 11px 13px;
        border-radius: 10px;
        margin-bottom: 5px;
        font-size: 13px;
        transition: .18s ease;
    }

    .planora-sidebar-menu a svg {
        width: 17px;
        height: 17px;
        stroke-width: 1.9;
        opacity: 0.9;
        flex-shrink: 0;
    }

    .planora-sidebar-menu a:hover {
        background: rgba(255,255,255,.15);
        color: #ffffff;
        transform: translateX(2px);
    }

    .planora-sidebar-menu a.active {
        background: rgba(255,255,255,.18);
        color: #ffffff;
        font-weight: 600;
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.10);
    }

    .planora-sidebar-menu a.active:hover {
        background: rgba(255,255,255,.22);
        color: #ffffff;
        transform: translateX(2px);
    }

    .planora-sidebar-user {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 11px 12px;
        margin-top: 20px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .planora-sidebar-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #8b7ef0, #5b8ef0);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .planora-sidebar-user-info {
        min-width: 0;
    }

    .planora-sidebar-user-name {
        font-size: 12.5px;
        font-weight: 600;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .planora-sidebar-user-email {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.72);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .planora-main {
        flex: 1;
        min-width: 0;
        padding: 30px 38px;
        background:
            radial-gradient(circle at 0% 0%, rgba(102, 88, 201, 0.065), transparent 34%),
            radial-gradient(circle at 100% 0%, rgba(79, 140, 235, 0.055), transparent 32%),
            #f6f7fb;
    }

    @media (min-width: 721px) {
        .planora-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        .planora-main {
            margin-left: 250px;
            min-height: 100vh;
        }
    }

    @media (max-width: 720px) {
        .planora-layout {
            flex-direction: column;
        }

        .planora-sidebar {
            width: 100%;
            min-height: auto;
            padding: 18px;
        }

        .planora-sidebar-user {
            display: none;
        }

        .planora-main {
            padding: 20px 16px;
        }
    }
</style>

<aside class="planora-sidebar">
    <div>
        <div class="planora-sidebar-logo">PLAN<span>ORA</span></div>

        <div class="planora-sidebar-title">MENU UTAMA</div>

        <nav class="planora-sidebar-menu">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('tasks.index') }}"
               class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 11l3 3L22 4"></path>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
                Tugas Saya
            </a>

            <a href="{{ route('activity-logs.index') }}"
               class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <polyline points="12 7 12 12 15 15"></polyline>
                </svg>
                Riwayat Aktivitas
            </a>
        </nav>

        <div class="planora-sidebar-title">PENGATURAN</div>

        <nav class="planora-sidebar-menu">
            <a href="{{ route('profile.edit') }}"
               class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M5 21a7 7 0 0 1 14 0"></path>
                </svg>
                Pengaturan Akun
            </a>

            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                Keluar
            </a>

            <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </nav>
    </div>

    <div class="planora-sidebar-user">
        <div class="planora-sidebar-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="planora-sidebar-user-info">
            <div class="planora-sidebar-user-name">{{ auth()->user()->name }}</div>
            <div class="planora-sidebar-user-email">{{ auth()->user()->email }}</div>
        </div>
    </div>
</aside>

@include('layouts.toast')
@include('layouts.confirm-modal')
