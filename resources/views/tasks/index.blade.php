
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Saya - PLANORA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(130, 119, 255, .18), transparent 35%),
                radial-gradient(circle at bottom right, rgba(91, 141, 239, .16), transparent 35%),
                linear-gradient(135deg, #f4f5ff, #eef1fb, #f8f9ff);
            color: #20243a;
            padding: 40px 20px;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        h1 {
            margin: 0;
            font-size: 30px;
            font-weight: 750;
            color: #292b50;
        }

        .header p {
            color: #777b98;
            margin-top: 8px;
        }

        .back {
            background: linear-gradient(135deg, #6258d9, #8275ed);
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(98, 88, 217, .2);
            transition: .2s;
        }

        .back:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(98, 88, 217, .3);
        }

        .card {
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(12px);
            padding: 27px;
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 18px;
            margin-bottom: 25px;
            box-shadow: 0 8px 30px rgba(45, 48, 100, .07);
        }

        .card h2 {
            margin-top: 0;
            font-size: 20px;
            color: #34345e;
            margin-bottom: 22px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e1e3f0;
            background: #fafaff;
            color: #333650;
            border-radius: 10px;
            margin-top: 8px;
            margin-bottom: 17px;
            outline: none;
            transition: .2s;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #7668df;
            background: white;
            box-shadow: 0 0 0 3px rgba(118, 104, 223, .10);
        }

        label {
            font-size: 13px;
            font-weight: 650;
            color: #555875;
        }

        button {
            border: none;
            background: linear-gradient(135deg, #6258d9, #8878ef);
            color: white;
            padding: 13px 22px;
            border-radius: 10px;
            font-weight: 650;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 5px 14px rgba(98, 88, 217, .18);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(98, 88, 217, .28);
        }

        .success {
            background: #e8f8ef;
            color: #25834d;
            border: 1px solid #c8efd7;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc4545;
            font-size: 12px;
            margin-top: -10px;
            margin-bottom: 12px;
        }

        .task {
            background: linear-gradient(135deg, #ffffff, #fafaff);
            border: 1px solid #e9e8f5;
            border-left: 4px solid #7869e4;
            border-radius: 13px;
            padding: 20px;
            margin-top: 16px;
            transition: .2s;
        }

        .task:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(50, 48, 100, .07);
        }

        .task h3 {
            margin: 0 0 10px;
            color: #34345e;
            font-size: 17px;
        }

        .task p {
            color: #777c90;
            font-size: 14px;
            line-height: 1.6;
        }

        .meta {
            font-size: 12px;
            color: #7165cf;
            line-height: 1.9;
            background: #f4f2ff;
            padding: 10px 13px;
            border-radius: 8px;
        }

        .status-form {
            margin-top: 15px;
        }

        .status-form select {
            width: auto;
            min-width: 220px;
            margin-bottom: 0;
            display: block;
        }

        .task-actions {
            display: flex;
            gap: 10px;
            margin-top: 17px;
            align-items: center;
        }

        .edit-btn {
            background: linear-gradient(135deg, #6258d9, #8878ef);
            color: white;
            padding: 10px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .edit-btn:hover {
            opacity: .9;
        }

        .delete-btn {
            background: linear-gradient(135deg, #e65365, #f17b82);
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 13px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .filter-form input,
        .filter-form select {
            margin-bottom: 5px;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .reset-btn {
            background: #efeffa;
            color: #6258b9;
            padding: 13px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .reset-btn:hover {
            background: #e4e2f8;
        }

        .filter-info {
            color: #777c90;
            font-size: 13px;
            margin-bottom: 15px;
        }

        @media (max-width: 550px) {
            body {
                padding: 25px 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header h1 {
                font-size: 25px;
            }

            .card {
                padding: 20px;
            }

            .task-actions {
                flex-wrap: wrap;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .status-form select {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Tugas Saya</h1>
            <p>Kelola seluruh pekerjaan Anda di PLANORA.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <h2>Tambah Tugas Baru</h2>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <label for="title">Nama Tugas</label>
            <input type="text" id="title" name="title"
                value="{{ old('title') }}"
                placeholder="Contoh: Menyelesaikan laporan" required>

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3"
                placeholder="Tuliskan detail tugas...">{{ old('description') }}</textarea>

            <label for="due_date">Tanggal Tenggat</label>
            <input type="date" id="due_date" name="due_date"
                value="{{ old('due_date') }}">

            @error('due_date')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="priority">Prioritas</label>
            <select id="priority" name="priority" required>
                <option value="rendah" {{ old('priority') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                <option value="sedang" {{ old('priority', 'sedang') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="tinggi" {{ old('priority') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
            </select>

            @error('priority')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="project_id">Masukkan ke Proyek</label>
            <select name="project_id" id="project_id">
                <option value="">Tanpa Proyek</option>

                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                        {{ old('project_id') == $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>

            @error('project_id')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">+ Simpan Tugas</button>
        </form>
    </div>

    <div class="card">
        <h2>Cari, Filter, dan Urutkan Tugas</h2>

        <form action="{{ route('tasks.index') }}" method="GET">
            <div class="filter-form">

                <div>
                    <label for="search">Cari Nama Tugas</label>
                    <input type="text" id="search" name="search"
                        value="{{ request('search') }}"
                        placeholder="Masukkan nama tugas...">
                </div>

                <div>
                    <label for="status">Filter Status</label>
                    <select id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="belum_mulai" {{ request('status') == 'belum_mulai' ? 'selected' : '' }}>Belum Dimulai</option>
                        <option value="sedang_dikerjakan" {{ request('status') == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="priority_filter">Filter Prioritas</label>
                    <select id="priority_filter" name="priority">
                        <option value="">Semua Prioritas</option>
                        <option value="rendah" {{ request('priority') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang" {{ request('priority') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="tinggi" {{ request('priority') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>

                <div>
                    <label for="project_filter">Filter Proyek</label>
                    <select id="project_filter" name="project_id">
                        <option value="">Semua Proyek</option>
                        <option value="tanpa_proyek" {{ request('project_id') == 'tanpa_proyek' ? 'selected' : '' }}>
                            Tanpa Proyek
                        </option>

                        @foreach($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sort">Urutkan Tugas</label>
                    <select id="sort" name="sort">
                        <option value="terbaru" {{ request('sort', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="tenggat_terdekat" {{ request('sort') == 'tenggat_terdekat' ? 'selected' : '' }}>Tenggat Terdekat</option>
                        <option value="tenggat_terjauh" {{ request('sort') == 'tenggat_terjauh' ? 'selected' : '' }}>Tenggat Terjauh</option>
                        <option value="prioritas_tinggi" {{ request('sort') == 'prioritas_tinggi' ? 'selected' : '' }}>Prioritas Tertinggi</option>
                        <option value="prioritas_rendah" {{ request('sort') == 'prioritas_rendah' ? 'selected' : '' }}>Prioritas Terendah</option>
                    </select>
                </div>

            </div>

            <div class="filter-buttons">
                <button type="submit">Terapkan Filter</button>

                <a href="{{ route('tasks.index') }}" class="reset-btn">
                    Reset Filter
                </a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Daftar Tugas</h2>

        <div class="filter-info">
            Menampilkan {{ $tasks->count() }} tugas.
        </div>

        @forelse ($tasks as $task)
            <div class="task">

                <h3>{{ $task->title }}</h3>

                <p>
                    {{ $task->description ?: 'Tidak ada deskripsi.' }}
                </p>

                <div class="meta">
                    Prioritas: {{ ucfirst($task->priority) }}
                    |
                    Tenggat:
                    {{ $task->due_date ? $task->due_date->format('d-m-Y') : 'Belum ditentukan' }}
                    |
                    Proyek: {{ $task->project?->name ?? 'Tanpa Proyek' }}
                </div>

                <form action="{{ route('tasks.updateStatus', $task->id) }}"
                    method="POST" class="status-form">
                    @csrf
                    @method('PATCH')

                    <label>Status Tugas</label>

                    <select name="status" onchange="this.form.submit()">
                        <option value="belum_mulai" {{ $task->status == 'belum_mulai' ? 'selected' : '' }}>
                            Belum Dimulai
                        </option>

                        <option value="sedang_dikerjakan" {{ $task->status == 'sedang_dikerjakan' ? 'selected' : '' }}>
                            Sedang Dikerjakan
                        </option>

                        <option value="selesai" {{ $task->status == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                </form>

                <div class="task-actions">
                    <a href="{{ route('tasks.edit', $task->id) }}" class="edit-btn">
                        ✏ Edit
                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-btn">
                            🗑 Hapus
                        </button>
                    </form>
                </div>

            </div>
        @empty
            <p>Tidak ada tugas yang sesuai dengan pencarian atau filter.</p>
        @endforelse

    </div>

</div>

</body>
</html>
