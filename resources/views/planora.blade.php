
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLANORA - Dasbor</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e8edff 0%, #f5f3ff 50%, #eef6ff 100%);
            color: #25283b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #25245f 0%, #423b91 55%, #6255c8 100%);
            padding: 28px 20px;
            border-right: none;
            flex-shrink: 0;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 45px;
        }

        .logo span {
            color: #c9c5ff;
        }

        .menu-title {
            font-size: 11px;
            color: #c3c1e8;
            margin: 25px 0 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #e0def7;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 14px;
            background: transparent;
            transition: .25s;
        }

        /* MENU AKTIF TIDAK DIBERI WARNA PERMANEN */
        .menu a.active {
            background: transparent;
            color: #e0def7;
            font-weight: normal;
            box-shadow: none;
        }

        /* WARNA HANYA MUNCUL SAAT MOUSE DIARAHKAN */
        .menu a:hover {
            background: rgba(255,255,255,.18);
            color: #ffffff;
            transform: translateX(4px);
        }

        /* AREA KONTEN */
        .main {
            flex: 1;
            padding: 30px 40px;
            min-width: 0;
            background:
                radial-gradient(circle at 10% 0%, rgba(126, 117, 235, .13), transparent 28%),
                radial-gradient(circle at 95% 10%, rgba(102, 174, 235, .13), transparent 25%),
                linear-gradient(135deg, #eef2ff 0%, #f8f7ff 55%, #edf5ff 100%);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile {
            background: white;
            padding: 11px 16px;
            border-radius: 12px;
            font-size: 13px;
            box-shadow: 0 5px 18px rgba(65,60,130,.07);
            border: 1px solid rgba(220,220,245,.8);
        }

        .global-search {
            display: flex;
            align-items: center;
            background: white;
            border: 1px solid #e7e7f5;
            border-radius: 12px;
            padding: 0 12px;
            height: 43px;
            box-shadow: 0 5px 18px rgba(65,60,130,.05);
        }

        .global-search:focus-within {
            border-color: #635bdb;
            box-shadow: 0 0 0 3px rgba(99,91,219,.10);
        }

        .global-search input {
            width: 190px;
            border: none;
            outline: none;
            font-size: 12px;
            background: transparent;
        }

        .global-search button {
            border: none;
            background: none;
            cursor: pointer;
            font-size: 18px;
        }

        .notification-link {
            position: relative;
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid #e7e7f5;
            border-radius: 12px;
            text-decoration: none;
            font-size: 21px;
            flex-shrink: 0;
            box-shadow: 0 5px 18px rgba(65,60,130,.05);
        }

        .notification-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            background: #e74c3c;
            color: white;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #f5f6fa;
        }

        .welcome {
            margin-bottom: 28px;
            padding: 25px 27px;
            border-radius: 18px;
            background: linear-gradient(120deg, rgba(255,255,255,.94), rgba(239,239,255,.88), rgba(235,245,255,.9));
            border: 1px solid rgba(215,215,245,.85);
            box-shadow: 0 8px 25px rgba(65,60,130,.06);
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            right: -35px;
            top: -65px;
            border-radius: 50%;
            background: rgba(135,125,235,.10);
        }

        .welcome h1 {
            font-size: 27px;
            margin-bottom: 9px;
            position: relative;
            z-index: 1;
        }

        .welcome p {
            color: #9294a5;
            font-size: 14px;
            position: relative;
            z-index: 1;
        }

        /* KARTU STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: linear-gradient(145deg, #ffffff, #f5f6ff);
            padding: 22px;
            border-radius: 15px;
            border: 1px solid rgba(210,211,240,.8);
            box-shadow: 0 8px 24px rgba(76,77,130,.07);
            transition: .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 13px 28px rgba(76,77,130,.12);
        }

        .stat-card:nth-child(2) {
            background: linear-gradient(145deg, #ffffff, #effaf5);
        }

        .stat-card:nth-child(3) {
            background: linear-gradient(145deg, #ffffff, #eff6ff);
        }

        .stat-card:nth-child(4) {
            background: linear-gradient(145deg, #ffffff, #fff4f1);
        }

        .stat-card p {
            color: #9294a5;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .stat-card h2 {
            font-size: 28px;
        }

        .stat-card small {
            display: block;
            margin-top: 8px;
            color: #999bad;
        }

        .extra-stat {
            background: linear-gradient(135deg, #6255d9, #9182ed);
            color: white;
            border: none;
            box-shadow: 0 8px 22px rgba(98,85,217,.23);
        }

        .extra-stat p,
        .extra-stat small {
            color: #eeecff;
        }

        /* PANEL */
        .content-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
        }

        .panel {
            background: linear-gradient(145deg, rgba(255,255,255,.98), rgba(247,248,255,.96));
            border-radius: 16px;
            padding: 24px;
            border: 1px solid rgba(210,211,240,.8);
            box-shadow: 0 8px 25px rgba(76,77,130,.07);
            min-width: 0;
            transition: box-shadow .25s ease;
        }

        .panel:hover {
            box-shadow: 0 12px 30px rgba(76,77,130,.10);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 10px;
        }

        .panel-header h3 {
            font-size: 17px;
        }

        .panel-header a {
            color: #635bdb;
            text-decoration: none;
            font-size: 12px;
        }

        /* DAFTAR TUGAS */
        .task {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px 0;
            border-bottom: 1px solid #ececf5;
        }

        .task:last-child {
            border-bottom: none;
        }

        .task input {
            width: 17px;
            height: 17px;
            accent-color: #635bdb;
        }

        .task-info {
            flex: 1;
            min-width: 0;
        }

        .task-info h4 {
            font-size: 14px;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .task-info p {
            color: #a0a1b0;
            font-size: 12px;
        }

        .priority {
            font-size: 11px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff0e9;
            color: #e58b5d;
            white-space: nowrap;
        }

        .medium {
            background: #fff7df;
            color: #c99c32;
        }

        .low {
            background: #e8f8ef;
            color: #43a879;
        }

        /* PROGRES */
        .progress-item {
            margin-bottom: 25px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 11px;
        }

        .progress-info span:last-child {
            color: #999bad;
        }

        .progress-bar {
            height: 9px;
            background: #eeeeF5;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #958bf3, #635bdb);
            border-radius: 20px;
        }

        .progress-fill.green {
            background: linear-gradient(90deg, #83d8b2, #4bb88a);
        }

        .progress-fill.orange {
            background: linear-gradient(90deg, #ffd0a6, #f0a46d);
        }

        .empty {
            color: #999bad;
            font-size: 13px;
            padding: 15px 0;
        }

        .all-tasks {
            display: inline-block;
            margin-top: 15px;
            color: #635bdb;
            font-size: 13px;
            text-decoration: none;
        }

        /* PENGINGAT */
        .reminder-section {
            margin-bottom: 25px;
        }

        .reminder-section h3 {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .reminder-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .reminder-card {
            background: linear-gradient(145deg, #ffffff, #f7f8ff);
            border: 1px solid rgba(210,211,240,.8);
            border-radius: 14px;
            padding: 18px;
            min-width: 0;
            box-shadow: 0 7px 20px rgba(65,60,130,.06);
            transition: .25s ease;
        }

        .reminder-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 25px rgba(65,60,130,.10);
        }

        .reminder-card h4 {
            font-size: 14px;
            margin-bottom: 12px;
        }

        .count {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .overdue {
            border-left: 4px solid #e74c3c;
        }

        .today {
            border-left: 4px solid #e5a13c;
        }

        .tomorrow {
            border-left: 4px solid #635bdb;
        }

        .reminder-task {
            font-size: 12px;
            color: #77798c;
            padding: 8px 0;
            border-top: 1px solid #f0f0f4;
            overflow-wrap: anywhere;
        }

        .reminder-empty {
            font-size: 12px;
            color: #999bad;
        }

        .reminder-task a {
            color: #635bdb;
            text-decoration: none;
            font-weight: bold;
        }

        /* GRAFIK */
        .chart-panel {
            margin-bottom: 25px;
            background: linear-gradient(145deg, #ffffff, #f5f6ff);
        }

        .chart-subtitle {
            color: #999bad;
            font-size: 12px;
            margin-top: 6px;
        }

        .chart {
            height: 230px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 12px;
            padding: 20px 5px 0;
            border-bottom: 1px solid #eeeef3;
        }

        .chart-column {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .chart-value {
            font-size: 11px;
            color: #77798c;
            font-weight: bold;
        }

        .chart-bar {
            width: min(42px, 75%);
            min-height: 4px;
            background: linear-gradient(180deg, #958bf3, #635bdb);
            border-radius: 8px 8px 0 0;
            transition: height .3s;
        }

        .chart-day {
            font-size: 11px;
            color: #999bad;
            padding: 10px 0;
        }

        .chart-legend {
            font-size: 12px;
            color: #77798c;
            margin-top: 15px;
        }

        .completion-info {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 20px;
            padding: 16px;
            background: linear-gradient(135deg, #f0efff, #edf4ff);
            border: 1px solid #e5e3ff;
            border-radius: 13px;
        }

        .completion-info span {
            font-size: 12px;
            color: #77798c;
        }

        .completion-info strong {
            color: #635bdb;
            font-size: 18px;
        }

        /* SUBTUGAS */
        .subtask-panel {
            margin-bottom: 25px;
            background: linear-gradient(135deg, #ffffff, #f3f2ff 65%, #f0f6ff);
        }

        .subtask-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 23px;
        }

        .subtask-stat {
            padding: 17px;
            background: linear-gradient(135deg, #f0efff, #f8f7ff);
            border: 1px solid #e8e5ff;
            border-radius: 12px;
        }

        .subtask-stat:nth-child(2) {
            background: linear-gradient(135deg, #effaf5, #f7fffb);
            border-color: #dff3e9;
        }

        .subtask-stat:nth-child(3) {
            background: linear-gradient(135deg, #eef5ff, #f8faff);
            border-color: #e0eaff;
        }

        .subtask-stat span {
            display: block;
            color: #9294a5;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .subtask-stat strong {
            font-size: 23px;
            color: #635bdb;
        }

        .subtask-progress-title {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .subtask-progress-title span:last-child {
            color: #635bdb;
            font-weight: bold;
        }

        .subtask-bar {
            height: 12px;
            background: #eeeeF5;
            border-radius: 20px;
            overflow: hidden;
        }

        .subtask-fill {
            height: 100%;
            background: linear-gradient(90deg, #7668d8, #a094f5);
            border-radius: 20px;
        }

        .task-subtask-progress {
            margin-top: 10px;
            max-width: 250px;
        }

        .task-subtask-progress .subtask-bar {
            height: 6px;
        }

        .task-subtask-progress small {
            display: block;
            margin-top: 5px;
            color: #999bad;
            font-size: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .reminder-grid {
                grid-template-columns: 1fr;
            }

            .global-search input {
                width: 140px;
            }
        }

        @media (max-width: 700px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 17px 20px;
                border-right: none;
                border-bottom: 1px solid #eeeef3;
            }

            .logo {
                margin-bottom: 15px;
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
                padding: 24px 17px;
            }

            .topbar {
                margin-bottom: 25px;
                flex-wrap: wrap;
            }

            .topbar h2 {
                font-size: 19px;
            }

            .topbar-right {
                gap: 9px;
                flex-wrap: wrap;
            }

            .global-search {
                flex: 1;
                min-width: 150px;
            }

            .global-search input {
                width: 100%;
                min-width: 0;
            }

            .profile {
                padding: 11px;
            }

            .welcome {
                padding: 21px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .stats {
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-card h2 {
                font-size: 24px;
            }

            .panel {
                padding: 18px;
            }

            .priority {
                font-size: 10px;
            }

            .chart {
                height: 190px;
                gap: 5px;
            }

            .chart-day {
                font-size: 10px;
            }

            .completion-info {
                flex-wrap: wrap;
            }

            .subtask-stats {
                gap: 8px;
            }

            .subtask-stat {
                padding: 12px;
            }

            .subtask-stat strong {
                font-size: 20px;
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
                ⚙ Pengaturan Akun
            </a>

            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                ↪ Keluar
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
                    <button type="submit" title="Cari">🔎</button>
                </form>

                <a href="{{ route('notifications.index') }}" class="notification-link" title="Lihat Notifikasi">
                    🔔

                    @php
                        $jumlahNotifikasiBelumDibaca = auth()->user()->unreadNotifications()->count();
                    @endphp

                    @if($jumlahNotifikasiBelumDibaca > 0)
                        <span class="notification-badge">
                            {{ $jumlahNotifikasiBelumDibaca > 99 ? '99+' : $jumlahNotifikasiBelumDibaca }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('profile.edit') }}" class="profile" style="text-decoration: none; color: inherit; cursor: pointer;">
                    👤 Akun Saya
                </a>

            </div>
        </div>

        <section class="welcome">
            <h1>Selamat Datang! 👋</h1>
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
                <span style="font-size:12px;color:#999bad;">Keseluruhan</span>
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

        <section class="panel chart-panel">

            <div class="panel-header">
                <div>
                    <h3>Produktivitas 7 Hari Terakhir</h3>
                    <p class="chart-subtitle">
                        Jumlah tugas yang terakhir diperbarui sebagai selesai per hari.
                    </p>
                </div>
            </div>

            @php
                $maksimumGrafik = max(1, $grafikProduktivitas->max('jumlah'));
            @endphp

            <div class="chart">

                @foreach ($grafikProduktivitas as $data)

                    <div class="chart-column">
                        <span class="chart-value">{{ $data['jumlah'] }}</span>

                        <div class="chart-bar"
                             style="height: {{ max(4, ($data['jumlah'] / $maksimumGrafik) * 150) }}px;">
                        </div>

                        <span class="chart-day">{{ $data['tanggal'] }}</span>
                    </div>

                @endforeach

            </div>

            <div class="chart-legend">Tugas selesai</div>

            <div class="completion-info">

                <div>
                    <span>Tingkat penyelesaian tugas</span><br>
                    <strong>{{ $persenSelesai }}%</strong>
                </div>

                <div>
                    <span>Total tugas selesai</span><br>
                    <strong>{{ $tugasSelesai }}</strong>
                </div>

            </div>

        </section>

        <section class="reminder-section">

            <h3>🔔 Pengingat Tenggat Tugas</h3>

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

            <h3>📁 Pengingat Tenggat Proyek</h3>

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
                    <span style="font-size:12px;color:#999bad;">Keseluruhan</span>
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
