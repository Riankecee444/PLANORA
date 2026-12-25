<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Saya - PLANORA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f8f9fc;
            color: #20243a;
            padding: 0;
        }

        .page-wrap {
            max-width: 1180px;
            margin: 0 auto;
        }

        .page-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 700;
            color: #1f243d;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }

        .page-header p {
            font-size: 13px;
            color: #798099;
        }

        /* TABS */
        .tabs {
            display: inline-flex;
            gap: 6px;
            padding: 5px;
            background: #ffffff;
            border: 1px solid #e7e9f2;
            border-radius: 12px;
        }

        .tab-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #5a607a;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .18s ease;
        }

        .tab-btn:hover {
            color: #4f43b5;
        }

        .tab-btn.active {
            background: #6658c9;
            color: #ffffff;
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
        }

        .alert-success {
            background: #eefaf3;
            border: 1px solid #ccebd9;
            color: #237449;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: #fef1f2;
            border: 1px solid #f6cfd4;
            color: #b83746;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* TAB 1: DAFTAR TUGAS */
        .list-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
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

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cat-select {
            height: 36px;
            padding: 0 12px;
            border: 1px solid #e4e6f0;
            border-radius: 999px;
            background: #ffffff;
            color: #3a3f5c;
            font-size: 12px;
            outline: none;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 13px;
            background: #ffffff;
            border: 1px solid #e4e6f0;
            border-radius: 999px;
        }

        .search-box:focus-within {
            border-color: #6658c9;
        }

        .search-box svg {
            width: 15px;
            height: 15px;
            color: #8f95ab;
            flex-shrink: 0;
        }

        .search-box input {
            border: none;
            outline: none;
            font-size: 12px;
            color: #232845;
            width: 170px;
            background: transparent;
        }

        .task-list-card {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
            overflow: hidden;
        }

        .task-list-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #fafbfe;
            border-bottom: 1px solid #eef0f6;
        }

        .task-list-head h2 {
            font-size: 14px;
            font-weight: 700;
            color: #1f243d;
        }

        .task-list-head span {
            font-size: 12px;
            color: #7d839b;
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

        .task-check-btn {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            border: 2px solid #c9cce0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #ffffff;
            cursor: pointer;
            transition: .15s;
        }

        .task-check-btn:hover {
            border-color: #6658c9;
        }

        .task-check-btn.done {
            background: #6658c9;
            border-color: #6658c9;
            color: #ffffff;
        }

        .task-check-btn.done svg {
            width: 12px;
            height: 12px;
            stroke-width: 3;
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

        .meta-pill {
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #f3f4f8;
            color: #4b516e;
        }

        .meta-pill.focus {
            background: #f1effd;
            color: #5d50c6;
        }

        .meta-pill.overdue {
            background: #fdeff1;
            color: #c24b5a;
        }

        .meta-pill.done {
            background: #eaf7f0;
            color: #2f7d57;
        }

        .meta-pill.progress {
            background: #edf3ff;
            color: #466ec4;
        }

        .task-row-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 32px;
            padding: 0 11px;
            border-radius: 8px;
            border: 1px solid #e4e6f0;
            background: #ffffff;
            color: #4b516e;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .15s;
        }

        .action-btn:hover {
            border-color: #c5bef0;
            color: #5d50c6;
            background: #faf9ff;
        }

        .action-btn.delete:hover {
            border-color: #f0c2c8;
            background: #fef1f2;
            color: #c24b5a;
        }

        .empty-state {
            padding: 42px 20px;
            text-align: center;
            color: #7d839b;
            font-size: 13px;
        }

        /* TAB 2: TAMBAH TUGAS & KATEGORI */
        .grid-two {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) 360px;
            gap: 22px;
            align-items: start;
        }

        .card {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            padding: 24px 26px;
            box-shadow: 0 2px 12px rgba(28, 32, 58, .03);
        }

        .card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 14px;
            margin-bottom: 18px;
            border-bottom: 1px solid #f0f2f7;
        }

        .card-head h2 {
            font-size: 16px;
            font-weight: 700;
            color: #1f243d;
        }

        .card-head span {
            font-size: 12px;
            color: #8b91a8;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #3a3f5c;
            margin-bottom: 8px;
        }

        .field input[type="text"],
        .field input[type="date"],
        .field input[type="time"],
        .field textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #e4e6f0;
            border-radius: 10px;
            font-size: 13px;
            color: #232845;
            background: #ffffff;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .field textarea {
            min-height: 92px;
            resize: vertical;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: #6658c9;
            box-shadow: 0 0 0 3px rgba(102, 88, 201, .10);
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .cat-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .cat-pill-label {
            position: relative;
            cursor: pointer;
        }

        .cat-pill-label input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .cat-pill-chip {
            display: inline-flex;
            align-items: center;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid #e4e6f0;
            background: #ffffff;
            color: #4b516e;
            font-size: 12px;
            font-weight: 600;
            transition: .18s ease;
        }

        .cat-pill-chip:hover {
            border-color: #c5bef0;
        }

        .cat-pill-label input:checked + .cat-pill-chip {
            background: #6658c9;
            border-color: #6658c9;
            color: #ffffff;
        }

        .focus-check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #3a3f5c;
            cursor: pointer;
            margin-top: 2px;
        }

        .focus-check input {
            width: 16px;
            height: 16px;
            accent-color: #6658c9;
            cursor: pointer;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 18px;
            margin-top: 20px;
            border-top: 1px solid #f0f2f7;
        }

        .btn-reset {
            padding: 10px 18px;
            border-radius: 10px;
            border: 1px solid #e2e4ef;
            background: #ffffff;
            color: #4b516e;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .15s;
        }

        .btn-reset:hover {
            background: #f5f6fb;
        }

        .btn-primary {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #6658c9, #5b72d6);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .18s;
            box-shadow: 0 5px 14px rgba(102, 88, 201, .22);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a4cb8, #4f64c4);
            transform: translateY(-1px);
        }

        .cat-desc {
            font-size: 12px;
            color: #798099;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .cat-add-row {
            display: flex;
            gap: 8px;
            margin-bottom: 18px;
        }

        .cat-add-row input {
            flex: 1;
            min-width: 0;
            padding: 10px 13px;
            border: 1px solid #e4e6f0;
            border-radius: 10px;
            font-size: 13px;
            outline: none;
        }

        .cat-add-row input:focus {
            border-color: #6658c9;
        }

        .btn-add-cat {
            padding: 10px 16px;
            border-radius: 10px;
            border: none;
            background: #6658c9;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-add-cat:hover {
            background: #5749b8;
        }

        .cat-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .cat-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            background: #f9faff;
            border: 1px solid #eceef6;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #232845;
        }

        .cat-delete-btn {
            border: none;
            background: transparent;
            color: #8f95ab;
            font-size: 16px;
            line-height: 1;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 6px;
        }

        .cat-delete-btn:hover {
            background: #fdeff1;
            color: #c24b5a;
        }

        @media (max-width: 960px) {
            .grid-two {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .task-row {
                flex-wrap: wrap;
            }

            .task-row-actions {
                width: 100%;
                justify-content: flex-end;
            }
        }

        @media (max-width: 560px) {
            .field-row {
                grid-template-columns: 1fr;
            }

            .search-box,
            .search-box input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="planora-layout">
    @include('layouts.sidebar')

    <main class="planora-main">
        <div class="page-wrap">

            @php
                $openTambahTab = request('tab') === 'tambah' || $errors->any();
            @endphp

            <div class="page-top">
                <div class="page-header">
                    <h1>Tugas Saya</h1>
                    <p>Kelola seluruh daftar tugas, perbarui status, atau tambahkan tugas dan kategori baru.</p>
                </div>

                <div class="tabs" role="tablist">
                    <button type="button" class="tab-btn {{ !$openTambahTab ? 'active' : '' }}" data-tab="daftar">
                        Daftar Tugas ({{ $tasks->count() }})
                    </button>
                    <button type="button" class="tab-btn {{ $openTambahTab ? 'active' : '' }}" data-tab="tambah">
                        + Tambah Tugas &amp; Kategori
                    </button>
                </div>
            </div>

            <!-- TAB 1: DAFTAR TUGAS LENGKAP -->
            <div class="tab-panel {{ !$openTambahTab ? 'active' : '' }}" id="tab-daftar">
                <div class="list-toolbar">
                    <div class="filter-pills">
                        <button type="button" class="filter-pill active" data-status="semua">Semua</button>
                        <button type="button" class="filter-pill" data-status="belum_mulai">Belum Dimulai</button>
                        <button type="button" class="filter-pill" data-status="sedang_dikerjakan">Sedang Dikerjakan</button>
                        <button type="button" class="filter-pill" data-status="selesai">Selesai</button>
                    </div>

                    <div class="toolbar-right">
                        @if ($categories->isNotEmpty())
                            <select id="categoryFilter" class="cat-select" aria-label="Filter kategori">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        @endif

                        <div class="search-box">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>
                            <input type="text" id="taskListSearch" placeholder="Cari tugas...">
                        </div>
                    </div>
                </div>

                <div class="task-list-card">
                    <div class="task-list-head">
                        <h2>Semua Tugas</h2>
                        <span id="taskVisibleCount">{{ $tasks->count() }} tugas</span>
                    </div>

                    <div id="allTasksList">
                        @forelse ($tasks as $task)
                            @php
                                $isDone = $task->status === 'selesai';
                                $isOverdue = $task->due_date && $task->due_date->isBefore(today()) && !$isDone;
                                $subTotal = $task->subtasks->count();
                                $subDone = $task->subtasks->where('is_completed', true)->count();
                            @endphp

                            <div class="task-row"
                                 data-status="{{ $task->status }}"
                                 data-category="{{ $task->category_id ?? '' }}"
                                 data-catname="{{ strtolower($task->category->name ?? '') }}"
                                 data-title="{{ strtolower($task->title) }}">

                                <div class="task-row-body">
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="task-row-title {{ $isDone ? 'done' : '' }}">
                                        {{ $task->title }}
                                    </a>

                                    <div class="task-row-meta">
                                        @if ($isOverdue)
                                            <span class="meta-pill overdue">Terlambat</span>
                                        @elseif ($task->status === 'selesai')
                                            <span class="meta-pill done">Selesai</span>
                                        @elseif ($task->status === 'sedang_dikerjakan')
                                            <span class="meta-pill progress">Sedang Dikerjakan</span>
                                        @else
                                            <span class="meta-pill">Belum Dimulai</span>
                                        @endif

                                        @if ($task->priority === 'tinggi')
                                            <span class="meta-pill focus">Fokus Utama</span>
                                        @endif

                                        @if ($task->category)
                                            <span class="meta-pill">{{ $task->category->name }}</span>
                                        @endif

                                        @if ($subTotal > 0)
                                            <span>{{ $subDone }}/{{ $subTotal }} subtugas</span>
                                        @endif

                                        <span>
                                            {{ $task->due_date ? $task->due_date->format('d M Y') : 'Tanpa tenggat' }}
                                            @if ($task->due_time)
                                                · {{ $task->due_time }}
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <div class="task-row-actions">
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="action-btn">Edit</a>

                                    <form method="POST" action="{{ route('tasks.destroy', $task->id) }}"
                                          data-confirm="Hapus tugas &quot;{{ $task->title }}&quot;?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                Belum ada tugas. Klik tab <strong>+ Tambah Tugas &amp; Kategori</strong> untuk membuat tugas pertama Anda.
                            </div>
                        @endforelse
                    </div>

                    <div class="empty-state" id="emptyFilteredTasks" style="display: none;">
                        Tidak ada tugas yang cocok dengan filter atau pencarian Anda.
                    </div>
                </div>
            </div>

            <!-- TAB 2: TAMBAH TUGAS & KATEGORI -->
            <div class="tab-panel {{ $openTambahTab ? 'active' : '' }}" id="tab-tambah">
                <div class="grid-two">

                    <!-- KOLOM KIRI: DETAIL TUGAS BARU -->
                    <section class="card">
                        <div class="card-head">
                            <h2>Detail Tugas Baru</h2>
                            <span>Wajib diisi *</span>
                        </div>

                        <form method="POST" action="{{ route('tasks.store') }}">
                            @csrf

                            <div class="field">
                                <label for="title">Nama tugas *</label>
                                <input
                                    id="title"
                                    type="text"
                                    name="title"
                                    value="{{ old('title') }}"
                                    placeholder="Contoh: Finalisasi draf tinjauan pustaka bab 2"
                                    required
                                >
                            </div>

                            <div class="field">
                                <label for="description">Catatan (opsional)</label>
                                <textarea
                                    id="description"
                                    name="description"
                                    placeholder="Tambahkan poin penting, tautan referensi, atau langkah ringkas..."
                                >{{ old('description') }}</textarea>
                            </div>

                            <div class="field-row">
                                <div class="field">
                                    <label for="due_date">Tanggal jadwal</label>
                                    <input
                                        id="due_date"
                                        type="date"
                                        name="due_date"
                                        value="{{ old('due_date', date('Y-m-d')) }}"
                                    >
                                </div>

                                <div class="field">
                                    <label for="due_time">Waktu</label>
                                    <input
                                        id="due_time"
                                        type="time"
                                        name="due_time"
                                        value="{{ old('due_time', '10:00') }}"
                                    >
                                </div>
                            </div>

                            <div class="field">
                                <label>Kategori tugas</label>
                                <div class="cat-pills">
                                    @forelse ($categories as $index => $category)
                                        <label class="cat-pill-label">
                                            <input
                                                type="radio"
                                                name="category_id"
                                                value="{{ $category->id }}"
                                                @checked(old('category_id', $index === 0 ? $category->id : null) == $category->id)
                                            >
                                            <span class="cat-pill-chip">
                                                {{ $category->name }}
                                            </span>
                                        </label>
                                    @empty
                                        <span style="font-size:12px;color:#8f95ab;">Belum ada kategori. Tambahkan di sebelah kanan.</span>
                                    @endforelse
                                </div>
                            </div>

                            <label class="focus-check">
                                <input type="checkbox" name="is_focus" value="1" @checked(old('is_focus'))>
                                Sematkan ke Fokus Utama hari ini
                            </label>

                            <div class="form-actions">
                                <button type="reset" class="btn-reset">Reset</button>
                                <button type="submit" class="btn-primary">&#10003; Simpan tugas</button>
                            </div>
                        </form>
                    </section>

                    <!-- KOLOM KANAN: KATEGORI TUGAS -->
                    <section class="card">
                        <div class="card-head">
                            <h2>Kategori Tugas</h2>
                            <span>{{ $categories->count() }} kategori</span>
                        </div>

                        <p class="cat-desc">
                            Buat kategori baru agar tugas terkelompok rapi sesuai area kerja atau rutinitas Anda.
                        </p>

                        <form method="POST" action="{{ route('categories.store') }}">
                            @csrf

                            <div class="cat-add-row">
                                <input
                                    type="text"
                                    name="name"
                                    placeholder="Nama kategori baru..."
                                    required
                                    maxlength="50"
                                >
                                <button type="submit" class="btn-add-cat">Tambah</button>
                            </div>
                        </form>

                        <div class="cat-list">
                            @forelse ($categories as $category)
                                <div class="cat-item">
                                    <span>{{ $category->name }}</span>

                                    <form method="POST" action="{{ route('categories.destroy', $category->id) }}"
                                          data-confirm="Hapus kategori &quot;{{ $category->name }}&quot;?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cat-delete-btn" title="Hapus kategori">&times;</button>
                                    </form>
                                </div>
                            @empty
                                <p style="font-size:12px;color:#8f95ab;">Belum ada kategori.</p>
                            @endforelse
                        </div>
                    </section>

                </div>
            </div>

        </div>
    </main>
</div>

<script>
    (function () {
        // Tab switcher
        const tabBtns = Array.from(document.querySelectorAll('.tab-btn'));
        const tabPanels = Array.from(document.querySelectorAll('.tab-panel'));

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const target = this.dataset.tab;
                tabBtns.forEach(b => b.classList.remove('active'));
                tabPanels.forEach(p => p.classList.remove('active'));

                this.classList.add('active');
                const panel = document.getElementById('tab-' + target);
                if (panel) panel.classList.add('active');
            });
        });

        // Filter daftar tugas
        const rows = Array.from(document.querySelectorAll('#allTasksList .task-row'));
        const statusBtns = Array.from(document.querySelectorAll('.filter-pill'));
        const categorySelect = document.getElementById('categoryFilter');
        const searchInput = document.getElementById('taskListSearch');
        const visibleCountEl = document.getElementById('taskVisibleCount');
        const emptyFilteredEl = document.getElementById('emptyFilteredTasks');

        let activeStatus = 'semua';

        function applyListFilters() {
            const cat = categorySelect ? categorySelect.value : '';
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visible = 0;

            rows.forEach(row => {
                const matchStatus = activeStatus === 'semua' || row.dataset.status === activeStatus;
                const matchCat = !cat || row.dataset.category === cat;
                const matchQuery = !query
                    || (row.dataset.title || '').includes(query)
                    || (row.dataset.catname || '').includes(query);

                const show = matchStatus && matchCat && matchQuery;
                row.style.display = show ? 'flex' : 'none';
                if (show) visible++;
            });

            if (visibleCountEl) visibleCountEl.textContent = `${visible} tugas`;
            if (emptyFilteredEl) {
                emptyFilteredEl.style.display = (rows.length > 0 && visible === 0) ? 'block' : 'none';
            }
        }

        statusBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                statusBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeStatus = this.dataset.status;
                applyListFilters();
            });
        });

        if (categorySelect) categorySelect.addEventListener('change', applyListFilters);
        if (searchInput) searchInput.addEventListener('input', applyListFilters);
    })();
</script>

</body>
</html>
