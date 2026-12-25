<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLANORA - Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,600;0,6..96,700;1,6..96,700;1,6..96,800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f8f9fc;
            color: #29294b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1d1d3f 0%, #312f68 58%, #4c4594 100%);
            padding: 28px 18px 22px;
            flex-shrink: 0;
            box-shadow: 5px 0 25px rgba(38, 35, 91, .10);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* LOGO PLANORA */
        .logo {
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

        .logo span {
            font-family: inherit;
            font-style: inherit;
            font-weight: inherit;
            color: #ffffff;
        }

        .menu-title {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.72);
            margin: 22px 0 10px;
            padding: 0 8px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        .menu a {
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

        .menu a svg {
            width: 17px;
            height: 17px;
            stroke-width: 1.9;
            opacity: 0.9;
            flex-shrink: 0;
        }

        .menu a:hover {
            background: rgba(255,255,255,.15);
            color: #ffffff;
            transform: translateX(2px);
        }

        .menu a.active {
            background: rgba(255,255,255,.18);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.10);
        }

        .menu a.active:hover {
            background: rgba(255,255,255,.22);
            color: #ffffff;
            transform: translateX(2px);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            margin-top: 20px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .sidebar-avatar {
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

        .sidebar-user-info { min-width: 0; }

        .sidebar-user-name {
            font-size: 12.5px;
            font-weight: 600;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-email {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.72);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
            padding: 28px 36px;
            background:
                radial-gradient(circle at 0% 0%, rgba(102, 88, 201, 0.065), transparent 34%),
                radial-gradient(circle at 100% 0%, rgba(79, 140, 235, 0.055), transparent 32%),
                #f6f7fb;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-bottom: 20px;
            margin-bottom: 24px;
            border-bottom: 1px solid #eaecf4;
        }

        .topbar-left {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .topbar-left h2 {
            font-size: 22px;
            color: #1f243d;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .topbar-left span {
            font-size: 12px;
            color: #7d839b;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .realtime-date {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 14px;
            background: #ffffff;
            border: 1px solid #e7e9f2;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #3a3f5c;
            white-space: nowrap;
        }

        .realtime-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #6658c9;
            flex-shrink: 0;
        }

        .completion-pill {
            display: inline-flex;
            align-items: center;
            height: 40px;
            padding: 0 14px;
            background: #f1effd;
            border: 1px solid #e1dcfb;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            color: #5b4ec4;
            white-space: nowrap;
        }

        .global-search {
            display: flex;
            align-items: center;
            height: 40px;
            padding: 0 13px;
            background: #ffffff;
            border: 1px solid #e7e9f2;
            border-radius: 10px;
            transition: border-color .2s, box-shadow .2s;
        }

        .global-search:focus-within {
            border-color: #7c6fe0;
            box-shadow: 0 0 0 3px rgba(112, 99, 204, .10);
        }

        .global-search input {
            width: 185px;
            border: none;
            outline: none;
            font-size: 13px;
            color: #2c344b;
            background: transparent;
        }

        .global-search input::placeholder {
            color: #969cb2;
        }

        .global-search button {
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: #6659bb;
            cursor: pointer;
            padding: 2px;
        }

        .global-search svg,
        .notification-link svg {
            width: 18px;
            height: 18px;
            stroke-width: 1.8;
            flex-shrink: 0;
        }

        .notification-link {
            position: relative;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5d51b8;
            background: #ffffff;
            border: 1px solid #e7e9f2;
            border-radius: 10px;
            text-decoration: none;
            transition: border-color .2s, background-color .2s;
        }

        .notification-link:hover {
            border-color: #c5bef0;
            background: #faf9ff;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #d95f6b;
            color: #ffffff;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            border: 2px solid #f8f9fc;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            padding: 18px 20px;
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
            transition: border-color .2s, box-shadow .2s;
        }

        .stat-card:hover {
            border-color: #d6d1f3;
            box-shadow: 0 6px 18px rgba(42, 46, 82, .05);
        }

        .stat-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .stat-card p {
            color: #7d839b;
            font-size: 12px;
            font-weight: 600;
            margin: 0;
        }

        .stat-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 16px;
            height: 16px;
            stroke-width: 2;
        }

        .stat-icon.indigo { background: #f1effd; color: #6658c9; }
        .stat-icon.mint   { background: #eaf7f0; color: #27945c; }
        .stat-icon.sky    { background: #edf4ff; color: #3b82f6; }
        .stat-icon.rose   { background: #fdeff1; color: #d64556; }
        .stat-icon.violet { background: #e8e4fc; color: #5b4ec4; }

        .stat-card h2 {
            font-size: 26px;
            font-weight: 700;
            color: #232845;
            letter-spacing: -0.5px;
        }

        .stat-card small {
            display: block;
            margin-top: 6px;
            color: #8f95ab;
            font-size: 11px;
        }

        .extra-stat {
            background: linear-gradient(145deg, #ffffff 0%, #f4f2ff 100%);
            border: 1px solid #e1dcfb;
        }

        .extra-stat h2 {
            color: #5b4ec4;
        }

        /* WORKSPACE 2-COLUMN GRID */
        .workspace-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) 330px;
            gap: 22px;
            align-items: start;
        }

        /* LEFT: TASK LIST SECTION */
        .section-intro {
            margin-bottom: 16px;
        }

        .section-intro h1 {
            font-size: 24px;
            font-weight: 700;
            color: #1f243d;
            letter-spacing: -0.3px;
            margin-bottom: 5px;
        }

        .section-intro p {
            font-size: 13px;
            color: #798099;
        }

        .task-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .filter-pills {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filter-pill {
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid #e4e6f0;
            background: #ffffff;
            color: #5a607a;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .18s ease;
        }

        .filter-pill:hover {
            border-color: #c5bef0;
            color: #4f43b5;
        }

        .filter-pill.active {
            background: #6658c9;
            border-color: #6658c9;
            color: #ffffff;
        }

        .date-filter-banner {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 14px;
            margin-bottom: 14px;
            background: #f1effd;
            border: 1px solid #dfd9fa;
            border-radius: 10px;
            font-size: 12px;
            color: #4b3fb5;
        }

        .date-filter-banner.show {
            display: flex;
        }

        .date-filter-banner button {
            border: none;
            background: #6658c9;
            color: #ffffff;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .task-card {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
            overflow: hidden;
        }

        .task-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #fafbfe;
            border-bottom: 1px solid #eef0f6;
        }

        .task-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .task-card-title h3 {
            font-size: 14px;
            font-weight: 700;
            color: #232845;
        }

        .task-count {
            font-size: 12px;
            color: #7d839b;
        }

        .manage-link {
            font-size: 12px;
            font-weight: 600;
            color: #6658c9;
            text-decoration: none;
        }

        .manage-link:hover {
            text-decoration: underline;
        }

        .task-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f2f7;
            transition: background-color .15s;
        }

        .task-row:last-child {
            border-bottom: none;
        }

        .task-row:hover {
            background: #fafaff;
        }

        .task-row-body {
            flex: 1;
            min-width: 0;
        }

        .task-row-title {
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            color: #232845;
            text-decoration: none;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .task-row-title:hover {
            color: #6658c9;
        }

        .task-row-title.done {
            text-decoration: line-through;
            color: #8f95ab;
            font-weight: 500;
        }

        .task-row-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 11px;
            color: #7d839b;
        }

        .status-chip {
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #f1effd;
            color: #5d50c6;
        }

        .status-chip.done {
            background: #eaf7f0;
            color: #2f7d57;
        }

        .status-chip.progress {
            background: #edf3ff;
            color: #466ec4;
        }

        .status-chip.overdue {
            background: #fdeff1;
            color: #c24b5a;
        }

        .priority-badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #f1effd;
            color: #6658c9;
            white-space: nowrap;
        }

        .priority-badge.medium {
            background: #edf3ff;
            color: #4b70c7;
        }

        .priority-badge.low {
            background: #eef7f2;
            color: #428162;
        }

        .empty-tasks {
            padding: 34px 20px;
            text-align: center;
            color: #858ba2;
            font-size: 13px;
        }

        /* RIGHT COLUMN: CALENDAR & PRIORITY */
        .side-column {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .side-card {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
        }

        .cal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .cal-header h3 {
            font-size: 15px;
            font-weight: 700;
            color: #1f243d;
        }

        .cal-nav {
            display: flex;
            gap: 6px;
        }

        .cal-nav button {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: 1px solid #e7e9f2;
            background: #ffffff;
            color: #4b516e;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .15s;
        }

        .cal-nav button:hover {
            background: #f3f1fd;
            border-color: #c8c0f2;
            color: #5d50c6;
        }

        .cal-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #8c92a8;
            margin-bottom: 8px;
        }

        .cal-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .cal-day {
            position: relative;
            height: 34px;
            border-radius: 9px;
            border: none;
            background: transparent;
            color: #2e3452;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .15s;
        }

        .cal-day:hover:not(.empty-day) {
            background: #f1effd;
            color: #5d50c6;
        }

        .cal-day.today {
            background: #6658c9;
            color: #ffffff;
            font-weight: 700;
        }

        .cal-day.selected:not(.today) {
            background: #e9e5fc;
            color: #4b3fb5;
            font-weight: 700;
        }

        .cal-day.has-task::after {
            content: "";
            position: absolute;
            bottom: 4px;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: #6658c9;
        }

        .cal-day.today.has-task::after {
            background: #ffffff;
        }

        .cal-day.empty-day {
            cursor: default;
        }

        .cal-hint {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #f0f2f7;
            font-size: 12px;
            color: #7d839b;
            line-height: 1.5;
        }

        .side-card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .side-card-head h3 {
            font-size: 15px;
            font-weight: 700;
            color: #1f243d;
        }

        .side-card-head span {
            font-size: 12px;
            color: #7d839b;
        }

        .side-card-desc {
            font-size: 12px;
            color: #7d839b;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .focus-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: #f8f9fd;
            border: 1px solid #eceef6;
            border-radius: 10px;
            margin-bottom: 8px;
            text-decoration: none;
            transition: border-color .15s;
        }

        .focus-item:last-child {
            margin-bottom: 0;
        }

        .focus-item:hover {
            border-color: #cfc9f4;
        }

        .focus-item-title {
            font-size: 12px;
            font-weight: 600;
            color: #232845;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .focus-item-date {
            font-size: 11px;
            color: #7d839b;
            white-space: nowrap;
        }

        /* RESPONSIVE */
        @media (max-width: 1150px) {
            .stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .workspace-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 18px;
                background: linear-gradient(110deg, #202044, #514a9c);
            }

            .logo {
                margin-bottom: 16px;
                font-size: 27px;
            }

            .menu-title,
            .sidebar-user {
                display: none;
            }

            .menu {
                display: flex;
                gap: 5px;
                overflow-x: auto;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                padding: 10px 12px;
            }

            .main {
                padding: 20px 16px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar-right {
                width: 100%;
            }

            .global-search {
                flex: 1;
                min-width: 140px;
            }

            .global-search input {
                width: 100%;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h2 {
                font-size: 22px;
            }
        }

        /* SIDEBAR FIXED DAN KONTEN KANAN SCROLL */
        @media (min-width: 701px) {
            html,
            body {
                width: 100%;
                height: 100%;
                margin: 0;
                overflow: hidden !important;
            }

            .layout {
                display: block;
                width: 100%;
                height: 100vh;
                min-height: 0;
                overflow: hidden;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 250px;
                height: 100vh;
                overflow-y: auto;
                z-index: 1000;
            }

            .main {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                left: 250px;
                height: 100vh;
                overflow-y: auto;
                overflow-x: hidden;
                min-width: 0;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div>
            <div class="logo">PLAN<span>ORA</span></div>

            <div class="menu-title">MENU UTAMA</div>

            <nav class="menu">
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

            <div class="menu-title">PENGATURAN</div>

            <nav class="menu">
                <a href="{{ route('profile.edit') }}"
                   class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M5 21a7 7 0 0 1 14 0"></path>
                    </svg>
                    Pengaturan Akun
                </a>

                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Keluar
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            </nav>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-email">{{ auth()->user()->email }}</div>
            </div>
        </div>
    </aside>

    @include('layouts.toast')

    <main class="main">

        <div class="topbar">
            <div class="topbar-left">
                <h2>Dashboard</h2>
                <span>Selamat datang kembali, {{ auth()->user()->name }}</span>
            </div>

            <div class="topbar-right">
                <div class="realtime-date" title="Tanggal hari ini">
                    <span class="realtime-dot"></span>
                    <span id="realtimeDateText">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                </div>

                <div class="completion-pill">
                    {{ $tugasSelesai }}/{{ $totalTugas }} selesai
                </div>

                <form action="{{ route('search.index') }}" method="GET" class="global-search">
                    <input type="text" name="q" placeholder="Cari tugas..." aria-label="Cari tugas">
                    <button type="submit" title="Cari" aria-label="Cari">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                    </button>
                </form>

                <a href="{{ route('notifications.index') }}"
                   class="notification-link"
                   title="Lihat Notifikasi"
                   aria-label="Lihat Notifikasi">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>

                    @php
                        $jumlahNotifikasiBelumDibaca = auth()->user()->unreadNotifications()->count();
                    @endphp

                    @if($jumlahNotifikasiBelumDibaca > 0)
                        <span class="notification-badge">
                            {{ $jumlahNotifikasiBelumDibaca > 99 ? '99+' : $jumlahNotifikasiBelumDibaca }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-card-top">
                    <p>Total Tugas</p>
                    <span class="stat-icon indigo" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </span>
                </div>
                <h2>{{ $totalTugas }}</h2>
                <small>Semua tugas Anda</small>
            </div>

            <div class="stat-card">
                <div class="stat-card-top">
                    <p>Tugas Selesai</p>
                    <span class="stat-icon mint" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                    </span>
                </div>
                <h2>{{ $tugasSelesai }}</h2>
                <small>Tugas telah diselesaikan</small>
            </div>

            <div class="stat-card">
                <div class="stat-card-top">
                    <p>Sedang Dikerjakan</p>
                    <span class="stat-icon sky" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <polyline points="12 7 12 12 15 14"></polyline>
                        </svg>
                    </span>
                </div>
                <h2>{{ $sedangDikerjakan }}</h2>
                <small>Tugas dalam proses</small>
            </div>

            <div class="stat-card">
                <div class="stat-card-top">
                    <p>Terlambat</p>
                    <span class="stat-icon rose" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </span>
                </div>
                <h2>{{ $terlambat }}</h2>
                <small>Perlu segera diselesaikan</small>
            </div>

            <div class="stat-card extra-stat">
                <div class="stat-card-top">
                    <p>Tugas Belum Selesai</p>
                    <span class="stat-icon violet" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v4"></path>
                            <path d="M12 18v4"></path>
                            <path d="M4.93 4.93l2.83 2.83"></path>
                            <path d="M16.24 16.24l2.83 2.83"></path>
                        </svg>
                    </span>
                </div>
                <h2>{{ $belumSelesai }}</h2>
                <small>{{ $persenBelumSelesai }}% dari seluruh tugas</small>
            </div>
        </section>

        <section class="workspace-grid">

            <!-- KOLOM KIRI: DAFTAR TUGAS -->
            <div>
                <div class="section-intro">
                    <h1>Daftar Tugas</h1>
                    <p>Pantau seluruh tugas Anda, atau saring berdasarkan tenggat mendekat dan fokus utama.</p>
                </div>

                <div class="task-toolbar">
                    <div class="filter-pills">
                        <button type="button" class="filter-pill active" data-filter="semua">Semua</button>
                        <button type="button" class="filter-pill" data-filter="mendekat">Mendekati Tenggat</button>
                        <button type="button" class="filter-pill" data-filter="penting">Fokus Utama</button>
                        <button type="button" class="filter-pill" data-filter="terlambat">Terlambat</button>
                    </div>
                </div>

                <div class="date-filter-banner" id="dateFilterBanner">
                    <span id="dateFilterText">Menampilkan tugas untuk tanggal terpilih</span>
                    <button type="button" id="clearDateFilter">Tampilkan Semua Tanggal</button>
                </div>

                <div class="task-card">
                    <div class="task-card-header">
                        <div class="task-card-title">
                            <h3>Daftar Tugas</h3>
                            <span class="task-count" id="visibleTaskCount">{{ $tasks->count() }} tugas</span>
                        </div>
                        <a href="{{ route('tasks.index') }}" class="manage-link">Kelola Semua Tugas</a>
                    </div>

                    <div id="dashboardTaskList">
                        @forelse ($tasks as $task)
                            @php
                                $isDone = $task->status === 'selesai';
                                $isOverdue = $task->due_date && $task->due_date->isBefore(today()) && !$isDone;
                                $isApproaching = !$isDone && $task->due_date && $task->due_date->gte(today()) && $task->due_date->lte(today()->addDays(3));
                                $isImportant = !$isDone && $task->priority === 'tinggi';
                                $dueDateIso = $task->due_date ? $task->due_date->format('Y-m-d') : '';
                            @endphp

                            <div class="task-row"
                                 data-status="{{ $task->status }}"
                                 data-overdue="{{ $isOverdue ? '1' : '0' }}"
                                 data-approaching="{{ ($isApproaching || $isOverdue) ? '1' : '0' }}"
                                 data-important="{{ $isImportant ? '1' : '0' }}"
                                 data-date="{{ $dueDateIso }}"
                                 data-title="{{ strtolower($task->title) }}">

                                <div class="task-row-body">
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="task-row-title {{ $isDone ? 'done' : '' }}">
                                        {{ $task->title }}
                                    </a>

                                    <div class="task-row-meta">
                                        @if ($isOverdue)
                                            <span class="status-chip overdue">Terlambat</span>
                                        @elseif ($isDone)
                                            <span class="status-chip done">Selesai</span>
                                        @elseif ($task->status === 'sedang_dikerjakan')
                                            <span class="status-chip progress">Sedang Dikerjakan</span>
                                        @else
                                            <span class="status-chip">Belum Dimulai</span>
                                        @endif

                                        @if ($task->category)
                                            <span class="status-chip" style="background:#f3f4f8;color:#4b516e;">{{ $task->category->name }}</span>
                                        @endif

                                        <span>
                                            {{ $task->due_date ? $task->due_date->format('d M Y') : 'Tanpa tenggat' }}
                                            @if ($task->due_time)
                                                · {{ $task->due_time }}
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                @if ($task->priority === 'tinggi')
                                    <span class="priority-badge">Fokus Utama</span>
                                @elseif ($task->priority === 'sedang')
                                    <span class="priority-badge medium">Sedang</span>
                                @else
                                    <span class="priority-badge low">Rendah</span>
                                @endif
                            </div>
                        @empty
                            <div class="empty-tasks">
                                Belum ada tugas. Tambahkan tugas melalui <a href="{{ route('tasks.index', ['tab' => 'tambah']) }}" class="manage-link">Tugas Saya</a>.
                            </div>
                        @endforelse
                    </div>

                    <div class="empty-tasks" id="emptyFilteredTasks" style="display: none;">
                        Tidak ada tugas yang cocok dengan filter atau tanggal yang dipilih.
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: KALENDER & PRIORITAS -->
            <aside class="side-column">

                <div class="side-card">
                    <div class="cal-header">
                        <h3 id="calMonthYear"></h3>
                        <div class="cal-nav">
                            <button type="button" id="calPrev" aria-label="Bulan sebelumnya">&lsaquo;</button>
                            <button type="button" id="calNext" aria-label="Bulan berikutnya">&rsaquo;</button>
                        </div>
                    </div>

                    <div class="cal-weekdays">
                        <span>Sen</span>
                        <span>Sel</span>
                        <span>Rab</span>
                        <span>Kam</span>
                        <span>Jum</span>
                        <span>Sab</span>
                        <span>Min</span>
                    </div>

                    <div class="cal-days" id="calDays"></div>

                    <p class="cal-hint" id="calHint">
                        Pilih tanggal pada kalender untuk memfilter daftar tugas berdasarkan tenggat.
                    </p>
                </div>

                @php
                    $prioritasTugas = $tasks->filter(function ($task) {
                        return $task->status !== 'selesai';
                    })->take(4);
                @endphp

                <div class="side-card">
                    <div class="side-card-head">
                        <h3>Prioritas Aktif</h3>
                        <span>{{ $belumSelesai }} aktif</span>
                    </div>
                    <p class="side-card-desc">
                        Progres penyelesaian {{ $persenSelesai }}% · Tugas yang perlu segera diselesaikan.
                    </p>
                    <div style="height:6px;background:#eeedf8;border-radius:999px;overflow:hidden;margin-bottom:14px;">
                        <div style="height:100%;width:{{ $persenSelesai }}%;background:linear-gradient(90deg,#6658c9,#4f8ceb);border-radius:999px;"></div>
                    </div>

                    @forelse ($prioritasTugas as $item)
                        <a href="{{ route('tasks.edit', $item->id) }}" class="focus-item">
                            <span class="focus-item-title">{{ $item->title }}</span>
                            <span class="focus-item-date">{{ $item->due_date ? $item->due_date->format('d M') : '-' }}</span>
                        </a>
                    @empty
                        <p class="cal-hint" style="margin-top:0;padding-top:0;border-top:none;">
                            Semua tugas sudah selesai!
                        </p>
                    @endforelse
                </div>

            </aside>

        </section>

    </main>
</div>

<script>
    (function () {
        const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const namaBulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        // 1. Tanggal real-time di topbar
        const realtimeEl = document.getElementById('realtimeDateText');
        function updateRealtimeDate() {
            const now = new Date();
            const teks = `${namaHari[now.getDay()]}, ${now.getDate()} ${namaBulan[now.getMonth()]} ${now.getFullYear()}`;
            if (realtimeEl) realtimeEl.textContent = teks;
        }
        updateRealtimeDate();
        setInterval(updateRealtimeDate, 30000);

        // 2. Filter daftar tugas (tab, tanggal kalender)
        const taskRows = Array.from(document.querySelectorAll('#dashboardTaskList .task-row'));
        const filterButtons = Array.from(document.querySelectorAll('.filter-pill'));
        const visibleCountEl = document.getElementById('visibleTaskCount');
        const emptyFilteredEl = document.getElementById('emptyFilteredTasks');
        const dateBannerEl = document.getElementById('dateFilterBanner');
        const dateBannerTextEl = document.getElementById('dateFilterText');
        const clearDateBtn = document.getElementById('clearDateFilter');

        let activeFilter = 'semua';
        let selectedDate = '';

        const taskDatesSet = new Set(
            @json($tasks->pluck('due_date')->filter()->map(fn($d) => $d->format('Y-m-d'))->values())
        );

        function applyFilters() {
            let visible = 0;

            taskRows.forEach(row => {
                const isOverdue = row.dataset.overdue === '1';
                const isApproaching = row.dataset.approaching === '1';
                const isImportant = row.dataset.important === '1';
                const date = row.dataset.date;

                let matchStatus = true;
                if (activeFilter === 'mendekat') matchStatus = isApproaching;
                else if (activeFilter === 'penting') matchStatus = isImportant;
                else if (activeFilter === 'terlambat') matchStatus = isOverdue;

                const matchDate = !selectedDate || date === selectedDate;

                const show = matchStatus && matchDate;
                row.style.display = show ? 'flex' : 'none';
                if (show) visible++;
            });

            if (visibleCountEl) visibleCountEl.textContent = `${visible} tugas`;
            if (emptyFilteredEl) {
                emptyFilteredEl.style.display = (taskRows.length > 0 && visible === 0) ? 'block' : 'none';
            }

            if (dateBannerEl && dateBannerTextEl) {
                if (selectedDate) {
                    const [y, m, d] = selectedDate.split('-');
                    dateBannerTextEl.textContent = `Menampilkan tugas tenggat ${parseInt(d, 10)} ${namaBulan[parseInt(m, 10) - 1]} ${y}`;
                    dateBannerEl.classList.add('show');
                } else {
                    dateBannerEl.classList.remove('show');
                }
            }
        }

        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                filterButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeFilter = this.dataset.filter;
                applyFilters();
            });
        });

        if (clearDateBtn) {
            clearDateBtn.addEventListener('click', function () {
                selectedDate = '';
                renderCalendar();
                applyFilters();
            });
        }

        // 3. Kalender mini di samping
        const today = new Date();
        let viewYear = today.getFullYear();
        let viewMonth = today.getMonth();

        const calMonthYearEl = document.getElementById('calMonthYear');
        const calDaysEl = document.getElementById('calDays');
        const calPrevBtn = document.getElementById('calPrev');
        const calNextBtn = document.getElementById('calNext');

        function pad2(n) {
            return String(n).padStart(2, '0');
        }

        function renderCalendar() {
            if (!calMonthYearEl || !calDaysEl) return;

            calMonthYearEl.textContent = `${namaBulan[viewMonth]} ${viewYear}`;
            calDaysEl.innerHTML = '';

            const firstDay = new Date(viewYear, viewMonth, 1).getDay(); // 0=Min .. 6=Sab
            const startOffset = (firstDay + 6) % 7; // Senin = 0
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

            for (let i = 0; i < startOffset; i++) {
                const empty = document.createElement('span');
                empty.className = 'cal-day empty-day';
                calDaysEl.appendChild(empty);
            }

            const todayStr = `${today.getFullYear()}-${pad2(today.getMonth() + 1)}-${pad2(today.getDate())}`;

            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${viewYear}-${pad2(viewMonth + 1)}-${pad2(day)}`;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'cal-day';
                btn.textContent = day;

                if (dateStr === todayStr) btn.classList.add('today');
                if (dateStr === selectedDate) btn.classList.add('selected');
                if (taskDatesSet.has(dateStr)) btn.classList.add('has-task');

                btn.addEventListener('click', function () {
                    selectedDate = (selectedDate === dateStr) ? '' : dateStr;
                    renderCalendar();
                    applyFilters();
                });

                calDaysEl.appendChild(btn);
            }
        }

        if (calPrevBtn) {
            calPrevBtn.addEventListener('click', function () {
                viewMonth--;
                if (viewMonth < 0) {
                    viewMonth = 11;
                    viewYear--;
                }
                renderCalendar();
            });
        }

        if (calNextBtn) {
            calNextBtn.addEventListener('click', function () {
                viewMonth++;
                if (viewMonth > 11) {
                    viewMonth = 0;
                    viewYear++;
                }
                renderCalendar();
            });
        }

        renderCalendar();
    })();
</script>

</body>
</html>
