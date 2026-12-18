
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Proyek - PLANORA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(150, 140, 255, .20), transparent 35%),
                radial-gradient(circle at bottom right, rgba(125, 170, 255, .18), transparent 35%),
                linear-gradient(135deg, #f4f5ff, #eef1fb, #f8f9ff);
            color: #292b45;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
            color: #292b45;
        }

        h2 {
            color: #30324d;
        }

        .back {
            color: #7566d9;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 11px 17px;
            background: rgba(255,255,255,.75);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 12px;
            transition: .2s;
        }

        .back:hover {
            background: #fff;
            transform: translateY(-2px);
        }

        .card {
            background: rgba(255,255,255,.82);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 26px;
            border-radius: 20px;
            margin-bottom: 22px;
            border: 1px solid rgba(255,255,255,.9);
            box-shadow: 0 10px 30px rgba(65, 70, 130, .07);
        }

        .project-name {
            margin: 0 0 12px;
            font-size: 23px;
        }

        .description {
            color: #777b94;
            line-height: 1.7;
            margin: 0;
        }

        .meta {
            display: flex;
            gap: 35px;
            flex-wrap: wrap;
            margin-top: 22px;
            font-size: 13px;
        }

        .meta div {
            color: #8589a0;
        }

        .meta strong {
            display: block;
            color: #353752;
            margin-top: 7px;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            background: #eeecff;
            color: #7566d9;
            font-size: 12px;
            font-weight: 700;
            margin-top: 16px;
        }

        .card-title {
            margin: 0 0 22px;
            font-size: 19px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #555875;
        }

        .progress-bar {
            height: 13px;
            background: #e9eaf5;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #8274e8, #a18cf5);
            border-radius: 20px;
            transition: width .3s;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .stat {
            background: linear-gradient(135deg, #f7f6ff, #f0f2ff);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #eeedff;
        }

        .stat span {
            color: #8589a0;
            font-size: 13px;
        }

        .stat h2 {
            margin: 9px 0 0;
            font-size: 28px;
            color: #7566d9;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
            color: #555875;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e5e5f0;
            border-radius: 11px;
            font-size: 14px;
            outline: none;
            background: #fafaff;
            color: #353752;
            transition: .2s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus,
        .search-filter input:focus,
        .search-filter select:focus {
            border-color: #9486ed;
            box-shadow: 0 0 0 3px rgba(135, 119, 225, .10);
            background: #fff;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            border: none;
            background: linear-gradient(135deg, #8274e8, #a18cf5);
            color: white;
            padding: 12px 19px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: .2s;
        }

        .btn:hover {
            background: linear-gradient(135deg, #7162d5, #907ce8);
            transform: translateY(-2px);
            box-shadow: 0 5px 13px rgba(118, 104, 216, .2);
        }

        .task {
            background: rgba(250,250,255,.9);
            border: 1px solid #ececf6;
            padding: 19px;
            border-radius: 15px;
            margin-top: 14px;
            transition: .2s;
        }

        .task:hover {
            border-color: #dcd7ff;
            box-shadow: 0 5px 16px rgba(80, 75, 150, .06);
        }

        .task h3 {
            margin: 0 0 9px;
            font-size: 16px;
            color: #353752;
        }

        .task p {
            color: #8589a0;
            font-size: 13px;
            line-height: 1.6;
        }

        .task-meta {
            font-size: 12px;
            color: #8274d8;
            margin-top: 12px;
        }

        .task-status {
            display: inline-block;
            margin-top: 12px;
            padding: 7px 11px;
            background: #eeecff;
            color: #7566d9;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .task-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-top: 16px;
        }

        .btn-edit {
            background: #eeecff;
            color: #7566d9;
        }

        .btn-edit:hover {
            background: #dedaff;
            color: #6555c4;
        }

        .btn-delete {
            background: #fff0ef;
            color: #df5a50;
        }

        .btn-delete:hover {
            background: #ffdcda;
            color: #c7473e;
        }

        .status-form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .status-form select {
            padding: 11px;
            border: 1px solid #e5e5f0;
            border-radius: 10px;
            font-size: 12px;
            outline: none;
            background: #fafaff;
            color: #555875;
        }

        .btn-status {
            padding: 11px 14px;
            font-size: 12px;
        }

        .success {
            padding: 14px 17px;
            background: #e8f8ef;
            color: #24965a;
            border: 1px solid #d1f0df;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error {
            color: #df5a50;
            font-size: 12px;
            margin-top: 6px;
        }

        .empty {
            text-align: center;
            padding: 35px 20px;
            color: #9295a8;
            font-size: 14px;
        }

        .search-filter {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 12px;
            margin: 18px 0;
        }

        .search-filter input,
        .search-filter select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e5e5f0;
            border-radius: 11px;
            font-size: 14px;
            outline: none;
            background: #fafaff;
            color: #555875;
        }

        .filter-empty {
            display: none;
            text-align: center;
            padding: 25px;
            color: #9295a8;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 15px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header h1 {
                font-size: 24px;
            }

            .card {
                padding: 20px;
                border-radius: 17px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .meta {
                flex-direction: column;
                gap: 15px;
            }

            .search-filter {
                grid-template-columns: 1fr;
            }

            .status-form {
                width: 100%;
            }

            .status-form select {
                flex: 1;
                min-width: 0;
            }

            .task-actions {
                align-items: stretch;
            }

            .task-actions > * {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Detail Proyek</h1>

        <a href="{{ route('projects.index') }}" class="back">
            Kembali ke Proyek
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Informasi Proyek -->
    <div class="card">

        <h2 class="project-name">{{ $project->name }}</h2>

        <p class="description">
            {{ $project->description ?: 'Belum ada deskripsi proyek.' }}
        </p>

        <span class="status">
            @if($project->status == 'belum_mulai')
                Belum Dimulai
            @elseif($project->status == 'sedang_berjalan')
                Sedang Berjalan
            @else
                Selesai
            @endif
        </span>

        <div class="meta">
            <div>
                Tanggal Mulai
                <strong>
                    {{ $project->start_date ? $project->start_date->format('d-m-Y') : 'Belum ditentukan' }}
                </strong>
            </div>

            <div>
                Tenggat Proyek
                <strong>
                    {{ $project->due_date ? $project->due_date->format('d-m-Y') : 'Belum ditentukan' }}
                </strong>
            </div>
        </div>

    </div>

    <!-- Statistik Proyek -->
    <div class="card">

        <h2 class="card-title">Ringkasan Proyek</h2>

        <div class="stats">

            <div class="stat">
                <span>Total Tugas</span>
                <h2>{{ $totalTugas }}</h2>
            </div>

            <div class="stat">
                <span>Tugas Selesai</span>
                <h2>{{ $tugasSelesai }}</h2>
            </div>

            <div class="stat">
                <span>Belum Selesai</span>
                <h2>{{ $tugasBelumSelesai }}</h2>
            </div>

        </div>

    </div>

    <!-- Progress -->
    <div class="card">

        <h2 class="card-title">Progres Pengerjaan</h2>

        <div class="progress-info">
            <span>Progres Proyek</span>
            <span>{{ $persentase }}%</span>
        </div>

        <div class="progress-bar">
            <div class="progress-fill"
                 style="width: {{ $persentase }}%">
            </div>
        </div>

    </div>

    <!-- Form Tambah Tugas -->
    <div class="card">

        <h2 class="card-title">Tambah Tugas Proyek</h2>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <input type="hidden" name="project_id" value="{{ $project->id }}">

            <div class="form-group">
                <label>Nama Tugas</label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Masukkan nama tugas"
                    required
                >
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi Tugas</label>
                <textarea
                    name="description"
                    placeholder="Masukkan deskripsi tugas"
                >{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>Prioritas</label>
                <select name="priority" required>
                    <option value="rendah" {{ old('priority') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="sedang" {{ old('priority', 'sedang') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="tinggi" {{ old('priority') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tenggat Tugas</label>
                <input
                    type="date"
                    name="due_date"
                    value="{{ old('due_date') }}"
                >
            </div>

            <button type="submit" class="btn">
                Simpan Tugas
            </button>

        </form>

    </div>

    <!-- Daftar Tugas -->
    <div class="card">

        <h2 class="card-title">Daftar Tugas Proyek</h2>

        <!-- Pencarian dan Filter -->
        <div class="search-filter">

            <input
                type="text"
                id="searchTask"
                placeholder="Cari nama tugas..."
            >

            <select id="filterStatus">
                <option value="">Semua Status</option>
                <option value="belum_mulai">Belum Dimulai</option>
                <option value="sedang_dikerjakan">Sedang Dikerjakan</option>
                <option value="selesai">Selesai</option>
            </select>

        </div>

        <div id="taskList">

            @forelse($project->tasks as $task)

                <div class="task"
                     data-title="{{ strtolower($task->title) }}"
                     data-status="{{ $task->status }}">

                    <h3>{{ $task->title }}</h3>

                    <p>
                        {{ $task->description ?: 'Tidak ada deskripsi.' }}
                    </p>

                    <div class="task-meta">
                        Prioritas: {{ ucfirst($task->priority) }}
                        |
                        Tenggat:
                        {{ $task->due_date ? $task->due_date->format('d-m-Y') : 'Belum ditentukan' }}
                    </div>

                    <span class="task-status">
                        @if($task->status == 'belum_mulai')
                            Belum Dimulai
                        @elseif($task->status == 'sedang_dikerjakan')
                            Sedang Dikerjakan
                        @else
                            Selesai
                        @endif
                    </span>

                    <div class="task-actions">

                        <!-- Form Ubah Status -->
                        <form action="{{ route('tasks.updateStatus', $task->id) }}"
                              method="POST"
                              class="status-form">

                            @csrf
                            @method('PATCH')

                            <input type="hidden"
                                   name="return_project_id"
                                   value="{{ $project->id }}">

                            <select name="status" aria-label="Ubah status tugas">
                                <option value="belum_mulai"
                                    {{ $task->status == 'belum_mulai' ? 'selected' : '' }}>
                                    Belum Dimulai
                                </option>

                                <option value="sedang_dikerjakan"
                                    {{ $task->status == 'sedang_dikerjakan' ? 'selected' : '' }}>
                                    Sedang Dikerjakan
                                </option>

                                <option value="selesai"
                                    {{ $task->status == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                            </select>

                            <button type="submit" class="btn btn-status">
                                Simpan Status
                            </button>

                        </form>

                        <a href="{{ route('tasks.edit', [
                            'id' => $task->id,
                            'return_project_id' => $project->id
                        ]) }}" class="btn btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('tasks.destroy', $task->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">

                            @csrf
                            @method('DELETE')

                            <input type="hidden"
                                   name="return_project_id"
                                   value="{{ $project->id }}">

                            <button type="submit" class="btn btn-delete">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="empty" id="noTasks">
                    Belum ada tugas yang dimasukkan ke proyek ini.
                </div>

            @endforelse

        </div>

        <div class="filter-empty" id="filterEmpty">
            Tugas yang kamu cari tidak ditemukan.
        </div>

    </div>

</div>

<script>
    const searchTask = document.getElementById('searchTask');
    const filterStatus = document.getElementById('filterStatus');
    const taskList = document.getElementById('taskList');
    const filterEmpty = document.getElementById('filterEmpty');

    function filterTasks() {
        const keyword = searchTask.value.toLowerCase().trim();
        const selectedStatus = filterStatus.value;

        const tasks = taskList.querySelectorAll('.task');

        let visibleCount = 0;

        tasks.forEach(function(task) {
            const title = task.dataset.title;
            const status = task.dataset.status;

            const matchTitle = title.includes(keyword);
            const matchStatus = selectedStatus === '' || status === selectedStatus;

            if (matchTitle && matchStatus) {
                task.style.display = 'block';
                visibleCount++;
            } else {
                task.style.display = 'none';
            }
        });

        if (tasks.length > 0 && visibleCount === 0) {
            filterEmpty.style.display = 'block';
        } else {
            filterEmpty.style.display = 'none';
        }
    }

    searchTask.addEventListener('input', filterTasks);
    filterStatus.addEventListener('change', filterTasks);
</script>

</body>
</html>
