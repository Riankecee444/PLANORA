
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
            background: #f2f2ff;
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
            background: linear-gradient(180deg, #202044 0%, #35336f 55%, #514a9c 100%);
            padding: 30px 20px;
            flex-shrink: 0;
            box-shadow: 5px 0 25px rgba(38, 35, 91, .10);
        }

        /* LOGO PLANORA */
.logo {
    font-family: 'Bodoni Moda', serif;
    font-size: 30px;
    font-weight: 800;
    font-style: italic;
    color: #ffffff;
    margin-bottom: 48px;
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
            color: #aaa8d5;
            margin: 25px 0 13px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        .menu a {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #e3e1fa;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: .2s ease;
        }

        .menu a:hover {
            background: rgba(255,255,255,.19);
            color: #ffffff;
            transform: translateX(3px);
        }

        .menu a.active {
            background: transparent;
            color: #e3e1fa;
            font-weight: 400;
        }

        .menu a.active:hover {
            background: rgba(255,255,255,.19);
            color: #ffffff;
            transform: translateX(3px);
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
            padding: 30px 38px;
            background:
                radial-gradient(circle at 5% 0%, rgba(130, 113, 224, .13), transparent 30%),
                radial-gradient(circle at 95% 5%, rgba(91, 143, 226, .13), transparent 28%),
                linear-gradient(135deg, #f0efff 0%, #f7f7ff 52%, #edf3ff 100%);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 23px;
            color: #29294b;
            font-weight: 650;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* SEARCH */
        .global-search {
            display: flex;
            align-items: center;
            height: 43px;
            padding: 0 13px;
            background: rgba(255,255,255,.96);
            border: 1px solid #e4e2f5;
            border-radius: 9px;
            box-shadow: 0 4px 15px rgba(65, 57, 130, .055);
        }

        .global-search:focus-within {
            border-color: #8276d9;
            box-shadow: 0 0 0 3px rgba(112, 99, 204, .11);
        }

        .global-search input {
            width: 190px;
            border: none;
            outline: none;
            font-size: 12px;
            color: #344156;
            background: transparent;
        }

        .global-search input::placeholder {
            color: #929bad;
        }

        .global-search button {
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: #6659bb;
            cursor: pointer;
            padding: 3px;
        }

        .global-search svg,
        .notification-link svg,
        .profile svg {
            width: 19px;
            height: 19px;
            stroke-width: 1.8;
            flex-shrink: 0;
        }

        /* NOTIFICATION */
        .notification-link {
            position: relative;
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6659bb;
            background: rgba(255,255,255,.96);
            border: 1px solid #e4e2f5;
            border-radius: 9px;
            text-decoration: none;
            transition: .2s;
            box-shadow: 0 4px 15px rgba(65, 57, 130, .055);
        }

        .notification-link:hover,
        .profile:hover {
            border-color: #b9b0ec;
            box-shadow: 0 4px 12px rgba(31,45,67,.08);
            transform: translateY(-2px);
        }

        .notification-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #c96f6f;
            color: #ffffff;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            border: 2px solid #f4f6fa;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 9px;
            height: 43px;
            padding: 0 15px;
            color: #39375f;
            background: rgba(255,255,255,.96);
            border: 1px solid #e4e2f5;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: .2s;
            box-shadow: 0 4px 15px rgba(65, 57, 130, .055);
        }

        /* WELCOME */
        .welcome {
            margin-bottom: 25px;
            padding: 27px;
            border-radius: 13px;
            background: linear-gradient(115deg, #ffffff 0%, #f3f0ff 55%, #edf3ff 100%);
            border: 1px solid #e3e0f6;
            box-shadow: 0 8px 25px rgba(65, 57, 130, .065);
        }

        .welcome h1 {
            font-size: 25px;
            color: #263247;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #777995;
            font-size: 13px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            padding: 21px;
            background: #ffffff;
            border: 1px solid #e5e2f5;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(65, 57, 130, .055);
            transition: .2s;
        }

        .stat-card:hover,
        .panel:hover,
        .reminder-card:hover {
            box-shadow: 0 12px 28px rgba(65, 57, 130, .09);
            transform: translateY(-2px);
        }

        .stat-card p {
            color: #85839f;
            font-size: 12px;
            margin-bottom: 13px;
        }

        .stat-card h2 {
            font-size: 28px;
            color: #34315f;
        }

        .stat-card small {
            display: block;
            margin-top: 8px;
            color: #85839f;
            font-size: 11px;
        }

        .extra-stat {
            background: linear-gradient(135deg, #6658c9, #526fd0);
            border: none;
            box-shadow: 0 8px 22px rgba(91, 82, 190, .20);
        }

        .extra-stat p,
        .extra-stat h2,
        .extra-stat small {
            color: #ffffff;
        }

        /* PANELS */
        .panel {
            background: rgba(255,255,255,.96);
            border: 1px solid #e5e2f5;
            border-radius: 13px;
            padding: 23px;
            box-shadow: 0 7px 23px rgba(65, 57, 130, .055);
            min-width: 0;
            transition: .2s;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .panel-header h3 {
            font-size: 16px;
            color: #29294b;
        }

        .panel-header a,
        .all-tasks {
            color: #6659bb;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
        }

        /* TASK */
        .task {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .task:last-child {
            border-bottom: none;
        }

        .task input {
            width: 19px;
            height: 19px;
            accent-color: #6658c9;
            border: 2px solid #6658c9;
            outline: 1px solid rgba(102, 88, 201, 0.35);
            outline-offset: 1px;
            cursor: default;
        }

        .task-info {
            flex: 1;
            min-width: 0;
        }

        .task-info h4 {
            color: #303c50;
            font-size: 13px;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .task-info p {
            color: #8590a2;
            font-size: 11px;
        }

        .priority {
            padding: 6px 10px;
            border-radius: 20px;
            background: #f0edff;
            color: #6659bb;
            font-size: 10px;
            white-space: nowrap;
        }

        .medium {
            background: #edf3ff;
            color: #5272bd;
        }

        .low {
            background: #edf5f1;
            color: #52866b;
        }

        .empty {
            color: #8792a4;
            font-size: 12px;
            padding: 15px 0;
        }

        .all-tasks {
            display: inline-block;
            margin-top: 15px;
        }

        /* PROGRESS */
        .progress-item {
            margin-bottom: 25px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .progress-info span:last-child {
            color: #8792a4;
        }

        .progress-bar,
        .subtask-bar {
            height: 9px;
            background: #eeedf7;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill,
        .subtask-fill {
            height: 100%;
            background: linear-gradient(90deg, #9184e8, #6256c5);
            border-radius: 20px;
        }

        .progress-fill.green {
            background: linear-gradient(90deg, #8eb9d9, #628bc4);
        }

        .progress-fill.orange {
            background: linear-gradient(90deg, #b9a7e8, #8975d1);
        }

        /* SUBTASK */
        .subtask-panel {
            margin-bottom: 24px;
            background: linear-gradient(120deg, #ffffff, #f5f2ff 60%, #eff4ff);
        }

        .subtask-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 13px;
            margin-bottom: 22px;
        }

        .subtask-stat {
            padding: 16px;
            background: #f4f1ff;
            border: 1px solid #e6e1fa;
            border-radius: 10px;
        }

        .subtask-stat:nth-child(2) {
            background: #f0f3ff;
        }

        .subtask-stat:nth-child(3) {
            background: #edf3ff;
        }

        .subtask-stat span {
            display: block;
            color: #7d899d;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .subtask-stat strong {
            font-size: 22px;
            color: #6659bb;
        }

        .subtask-progress-title {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .subtask-progress-title span:last-child {
            color: #6659bb;
            font-weight: 700;
        }

        .task-subtask-progress {
            margin-top: 9px;
            max-width: 250px;
        }

        .task-subtask-progress .subtask-bar {
            height: 6px;
        }

        .task-subtask-progress small {
            display: block;
            margin-top: 5px;
            color: #929bad;
            font-size: 10px;
        }

        .subtask-fill {
            background: linear-gradient(90deg, #6658c9, #7d91df);
        }

        /* REMINDERS */
        .reminder-section {
            margin-bottom: 24px;
        }

        .reminder-section h3 {
            font-size: 16px;
            color: #29294b;
            margin-bottom: 14px;
        }

        .reminder-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .reminder-card {
            background: #ffffff;
            border: 1px solid #e5e2f5;
            border-left: 4px solid #7568cb;
            border-radius: 11px;
            padding: 17px;
            box-shadow: 0 5px 18px rgba(65, 57, 130, .05);
            min-width: 0;
            transition: .2s;
        }

        .reminder-card.overdue {
            border-left-color: #c97883;
        }

        .reminder-card.today {
            border-left-color: #7896d5;
        }

        .reminder-card.tomorrow {
            border-left-color: #7568cb;
        }

        .reminder-card h4 {
            font-size: 13px;
            color: #344156;
            margin-bottom: 11px;
        }

        .count {
            font-size: 25px;
            font-weight: 700;
            color: #303c50;
            margin-bottom: 10px;
        }

        .reminder-task {
            font-size: 11px;
            color: #68758a;
            padding: 8px 0;
            border-top: 1px solid #edf0f4;
            overflow-wrap: anywhere;
        }

        .reminder-task a {
            color: #6659bb;
            text-decoration: none;
            font-weight: 600;
        }

        .reminder-empty {
            color: #8792a4;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .reminder-grid {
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

            .menu-title {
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
                padding: 22px 16px;
            }

            .topbar {
                flex-wrap: wrap;
                margin-bottom: 23px;
            }

            .topbar h2 {
                font-size: 20px;
            }

            .topbar-right {
                width: 100%;
                gap: 8px;
                flex-wrap: wrap;
            }

            .global-search {
                flex: 1;
                min-width: 120px;
            }

            .global-search input {
                width: 100%;
                min-width: 0;
            }

            .profile {
                padding: 0 10px;
                white-space: nowrap;
            }

            .welcome {
                padding: 21px;
            }

            .welcome h1 {
                font-size: 22px;
            }

            .stats {
                gap: 11px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h2 {
                font-size: 23px;
            }

            .panel {
                padding: 17px;
            }

            .subtask-stats {
                gap: 8px;
            }

            .subtask-stat {
                padding: 11px;
            }

            .subtask-stat strong {
                font-size: 19px;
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
        <div class="logo">PLAN<span>ORA</span></div>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('tasks.index') }}"
               class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                Tugas Saya
            </a>

            <a href="{{ route('projects.index') }}"
               class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                Proyek
            </a>

            <a href="{{ route('calendar.index') }}"
               class="{{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                Kalender
            </a>

            <a href="{{ route('activity-logs.index') }}"
               class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                Riwayat Aktivitas
            </a>
        </nav>

        <div class="menu-title">PENGATURAN</div>

        <nav class="menu">
            <a href="{{ route('profile.edit') }}"
               class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                Pengaturan Akun
            </a>

            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Keluar
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </nav>
    </aside>

    <main class="main">

        <div class="topbar">
            <h2>Dashboard</h2>

            <div class="topbar-right">

                <form action="{{ route('search.index') }}" method="GET" class="global-search">
                    <input type="text" name="q" placeholder="Cari tugas atau proyek..." aria-label="Cari tugas atau proyek">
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

                <a href="{{ route('profile.edit') }}" class="profile">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M5 21a7 7 0 0 1 14 0"></path>
                    </svg>
                    Akun Saya
                </a>

            </div>
        </div>

        <section class="welcome">
            <h1>Selamat Datang</h1>
            <p>Selamat datang kembali! Berikut ringkasan produktivitas Anda.</p>
        </section>

        @php
            $tasks->load('subtasks');

            $totalSubtasks = $tasks->sum(function ($task) {
                return $task->subtasks->count();
            });

            $completedSubtasks = $tasks->sum(function ($task) {
                return $task->subtasks->where('is_completed', true)->count();
            });

            $incompleteSubtasks = $totalSubtasks - $completedSubtasks;

            $subtaskPercentage = $totalSubtasks > 0
                ? round(($completedSubtasks / $totalSubtasks) * 100)
                : 0;
        @endphp

        <section class="stats">

            <div class="stat-card">
                <p>Total Tugas</p>
                <h2>{{ $totalTugas }}</h2>
                <small>Semua tugas Anda</small>
            </div>

            <div class="stat-card">
                <p>Tugas Selesai</p>
                <h2>{{ $tugasSelesai }}</h2>
                <small>Tugas telah diselesaikan</small>
            </div>

            <div class="stat-card">
                <p>Sedang Dikerjakan</p>
                <h2>{{ $sedangDikerjakan }}</h2>
                <small>Tugas yang sedang dikerjakan</small>
            </div>

            <div class="stat-card">
                <p>Terlambat</p>
                <h2>{{ $terlambat }}</h2>
                <small>Perlu segera diselesaikan</small>
            </div>

            <div class="stat-card extra-stat">
                <p>Tugas Belum Selesai</p>
                <h2>{{ $belumSelesai }}</h2>
                <small>{{ $persenBelumSelesai }}% dari seluruh tugas</small>
            </div>

        </section>

        <section class="panel subtask-panel">

            <div class="panel-header">
                <h3>Progres Subtugas</h3>
                <span style="font-size:12px;color:#8792a4;">Keseluruhan</span>
            </div>

            <div class="subtask-stats">

                <div class="subtask-stat">
                    <span>Total Subtugas</span>
                    <strong>{{ $totalSubtasks }}</strong>
                </div>

                <div class="subtask-stat">
                    <span>Sudah Selesai</span>
                    <strong>{{ $completedSubtasks }}</strong>
                </div>

                <div class="subtask-stat">
                    <span>Belum Selesai</span>
                    <strong>{{ $incompleteSubtasks }}</strong>
                </div>

            </div>

            <div class="subtask-progress-title">
                <span>Penyelesaian Subtugas</span>
                <span>{{ $subtaskPercentage }}%</span>
            </div>

            <div class="subtask-bar">
                <div class="subtask-fill" style="width: {{ $subtaskPercentage }}%"></div>
            </div>

            @if($totalSubtasks == 0)
                <p class="empty">
                    Belum ada subtugas. Tambahkan subtugas melalui halaman Edit Tugas.
                </p>
            @endif

        </section>

        {{-- BAGIAN PRODUKTIVITAS 7 HARI SUDAH DIHAPUS --}}

        <section class="reminder-section">

            <h3>Pengingat Tenggat Tugas</h3>

            <div class="reminder-grid">

                <div class="reminder-card overdue">
                    <h4>Tugas Terlambat</h4>
                    <div class="count">{{ $terlambat }}</div>

                    @forelse ($daftarTerlambat as $task)
                        <div class="reminder-task">
                            <strong>{{ $task->title }}</strong><br>
                            Tenggat: {{ $task->due_date->format('d M Y') }}
                        </div>
                    @empty
                        <p class="reminder-empty">Tidak ada tugas terlambat.</p>
                    @endforelse
                </div>

                <div class="reminder-card today">
                    <h4>Tenggat Hari Ini</h4>
                    <div class="count">{{ $jumlahHariIni }}</div>

                    @forelse ($daftarHariIni as $task)
                        <div class="reminder-task">
                            <strong>{{ $task->title }}</strong><br>
                            Tenggat: {{ $task->due_date->format('d M Y') }}
                        </div>
                    @empty
                        <p class="reminder-empty">Tidak ada tugas untuk hari ini.</p>
                    @endforelse
                </div>

                <div class="reminder-card tomorrow">
                    <h4>Tenggat Besok</h4>
                    <div class="count">{{ $jumlahBesok }}</div>

                    @forelse ($daftarBesok as $task)
                        <div class="reminder-task">
                            <strong>{{ $task->title }}</strong><br>
                            Tenggat: {{ $task->due_date->format('d M Y') }}
                        </div>
                    @empty
                        <p class="reminder-empty">Tidak ada tugas untuk besok.</p>
                    @endforelse
                </div>

            </div>
        </section>

        <section class="reminder-section">

            <h3>Pengingat Tenggat Proyek</h3>

            <div class="reminder-grid">

                <div class="reminder-card overdue">
                    <h4>Proyek Terlambat</h4>
                    <div class="count">{{ $jumlahProyekTerlambat }}</div>

                    @forelse ($daftarProyekTerlambat as $project)
                        <div class="reminder-task">
                            <a href="{{ route('projects.show', $project->id) }}">{{ $project->name }}</a><br>
                            Tenggat: {{ $project->due_date->format('d M Y') }}
                        </div>
                    @empty
                        <p class="reminder-empty">Tidak ada proyek terlambat.</p>
                    @endforelse
                </div>

                <div class="reminder-card today">
                    <h4>Proyek Tenggat Hari Ini</h4>
                    <div class="count">{{ $jumlahProyekHariIni }}</div>

                    @forelse ($daftarProyekHariIni as $project)
                        <div class="reminder-task">
                            <a href="{{ route('projects.show', $project->id) }}">{{ $project->name }}</a><br>
                            Tenggat: {{ $project->due_date->format('d M Y') }}
                        </div>
                    @empty
                        <p class="reminder-empty">Tidak ada proyek dengan tenggat hari ini.</p>
                    @endforelse
                </div>

                <div class="reminder-card tomorrow">
                    <h4>Proyek Tenggat Besok</h4>
                    <div class="count">{{ $jumlahProyekBesok }}</div>

                    @forelse ($daftarProyekBesok as $project)
                        <div class="reminder-task">
                            <a href="{{ route('projects.show', $project->id) }}">{{ $project->name }}</a><br>
                            Tenggat: {{ $project->due_date->format('d M Y') }}
                        </div>
                    @empty
                        <p class="reminder-empty">Tidak ada proyek dengan tenggat besok.</p>
                    @endforelse
                </div>

            </div>
        </section>

        <section class="content-grid">

            <div class="panel">

                <div class="panel-header">
                    <h3>Tugas Terbaru</h3>
                    <a href="{{ route('tasks.index') }}">Lihat Semua</a>
                </div>

                @forelse ($tasks->take(4) as $task)

                    @php
                        $taskTotalSubtasks = $task->subtasks->count();

                        $taskCompletedSubtasks = $task->subtasks
                            ->where('is_completed', true)
                            ->count();

                        $taskSubtaskPercentage = $taskTotalSubtasks > 0
                            ? round(($taskCompletedSubtasks / $taskTotalSubtasks) * 100)
                            : 0;
                    @endphp

                    <div class="task">

                        <input type="checkbox" disabled @checked($task->status === 'selesai')>

                        <div class="task-info">

                            <h4>{{ $task->title }}</h4>

                            <p>
                                @if ($task->status === 'selesai')
                                    Selesai
                                @elseif ($task->status === 'sedang_dikerjakan')
                                    Sedang Dikerjakan
                                @else
                                    Belum Dimulai
                                @endif

                                ·

                                {{ $task->due_date ? $task->due_date->format('d M Y') : 'Tanpa tenggat' }}
                            </p>

                            @if($taskTotalSubtasks > 0)
                                <div class="task-subtask-progress">
                                    <div class="subtask-bar">
                                        <div class="subtask-fill"
                                             style="width: {{ $taskSubtaskPercentage }}%">
                                        </div>
                                    </div>

                                    <small>
                                        Subtugas: {{ $taskCompletedSubtasks }}/{{ $taskTotalSubtasks }} selesai
                                        ({{ $taskSubtaskPercentage }}%)
                                    </small>
                                </div>
                            @endif

                        </div>

                        @if ($task->priority === 'tinggi')
                            <span class="priority">Tinggi</span>
                        @elseif ($task->priority === 'sedang')
                            <span class="priority medium">Sedang</span>
                        @else
                            <span class="priority low">Rendah</span>
                        @endif

                    </div>

                @empty
                    <p class="empty">
                        Belum ada tugas. Yuk, tambahkan tugas pertamamu!
                    </p>
                @endforelse

                <a href="{{ route('tasks.index') }}" class="all-tasks">
                    Kelola Semua Tugas
                </a>

            </div>

            <div class="panel">

                <div class="panel-header">
                    <h3>Progres Tugas</h3>
                    <span style="font-size:12px;color:#8792a4;">Keseluruhan</span>
                </div>

                <div class="progress-item">
                    <div class="progress-info">
                        <span>Tugas Selesai</span>
                        <span>{{ $persenSelesai }}%</span>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $persenSelesai }}%"></div>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-info">
                        <span>Sedang Dikerjakan</span>
                        <span>{{ $persenDikerjakan }}%</span>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill green" style="width: {{ $persenDikerjakan }}%"></div>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-info">
                        <span>Belum Dimulai</span>
                        <span>{{ $persenBelumMulai }}%</span>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill orange" style="width: {{ $persenBelumMulai }}%"></div>
                    </div>
                </div>

            </div>

        </section>

    </main>
</div>

</body>
</html>
