
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - PLANORA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 40px 20px;
            color: #292b45;
            background:
                radial-gradient(circle at top left, rgba(177,164,255,.28), transparent 35%),
                radial-gradient(circle at bottom right, rgba(153,190,255,.25), transparent 35%),
                linear-gradient(135deg, #f4f5ff, #eef1fb, #f8f9ff);
        }

        .container {
            max-width: 760px;
            margin: auto;
            padding: 35px;
            background: rgba(255,255,255,.86);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(76,65,150,.09);
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-label {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #eeeaff;
            color: #7668d8;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        h1 {
            margin: 0 0 9px;
            font-size: 29px;
            color: #343452;
        }

        .page-header p {
            margin: 0;
            color: #85869e;
            font-size: 14px;
            line-height: 1.6;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 22px;
            color: #444363;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            color: #555571;
            margin-bottom: 8px;
        }

        input:not([type="checkbox"]),
        textarea,
        select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e4e3f3;
            border-radius: 11px;
            margin-bottom: 19px;
            background: #fafaff;
            color: #383852;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #9586ec;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(143,126,226,.12);
        }

        textarea {
            resize: vertical;
            line-height: 1.6;
        }

        button {
            border: none;
            background: linear-gradient(135deg, #8878e8, #6c61cf);
            color: white;
            padding: 13px 21px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 5px 13px rgba(118,104,216,.2);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(118,104,216,.28);
        }

        .back {
            display: inline-flex;
            margin-top: 25px;
            color: #7668d8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .back:hover {
            color: #5547bd;
        }

        .error {
            color: #dc4545;
            font-size: 12px;
            margin: -12px 0 15px;
        }

        .success {
            background: #e9f9ef;
            color: #23834a;
            padding: 13px 15px;
            border-radius: 11px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .subtask-section {
            margin-top: 35px;
            padding-top: 28px;
            border-top: 1px solid #e9e8f5;
        }

        .subtask-section h2 {
            font-size: 19px;
            margin: 0 0 8px;
            color: #41415f;
        }

        .subtask-description {
            font-size: 13px;
            color: #8989a0;
            margin: 0 0 20px;
            line-height: 1.6;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #77778f;
            margin: 15px 0 9px;
        }

        .progress-info strong {
            color: #7668d8;
        }

        .progress-bar {
            height: 10px;
            background: #eeedf8;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #a18df3, #7165d8);
            border-radius: 20px;
            transition: width .3s;
        }

        .subtask-form {
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .subtask-form input {
            flex: 1;
            min-width: 0;
        }

        .subtask-form button {
            white-space: nowrap;
        }

        .subtask-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px;
            background: rgba(248,248,255,.9);
            border: 1px solid #ecebfa;
            border-radius: 13px;
            margin-bottom: 11px;
            transition: .2s;
        }

        .subtask-item:hover {
            background: #f3f1ff;
            border-color: #ded9fa;
        }

        .subtask-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .subtask-left form {
            display: flex;
            align-items: center;
        }

        .subtask-left input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: #7668d8;
            cursor: pointer;
        }

        .subtask-title {
            font-size: 13px;
            overflow-wrap: anywhere;
            color: #555570;
        }

        .completed {
            text-decoration: line-through;
            color: #aaa;
        }

        .delete-button {
            background: #fff0f1;
            color: #dc555e;
            padding: 8px 13px;
            font-size: 11px;
            box-shadow: none;
        }

        .delete-button:hover {
            background: #ffe0e3;
            box-shadow: none;
        }

        .empty {
            color: #9999ad;
            font-size: 13px;
            padding: 20px;
            text-align: center;
            background: #fafaff;
            border: 1px dashed #deddf0;
            border-radius: 12px;
        }

        .main-submit {
            width: 100%;
            margin-top: 5px;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .container {
                padding: 23px 18px;
                border-radius: 17px;
            }

            h1 {
                font-size: 24px;
            }

            .subtask-form {
                flex-direction: column;
                align-items: stretch;
                gap: 0;
            }

            .subtask-form button {
                margin-bottom: 18px;
            }

            .subtask-item {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="page-header">
        <h1>Edit Tugas</h1>
        <p>Kelola informasi tugas dan pantau progres pekerjaan Anda.</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <h2 class="section-title">Informasi Tugas</h2>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">

        @csrf
        @method('PUT')

        <input type="hidden"
               name="return_project_id"
               value="{{ old('return_project_id', request('return_project_id')) }}">

        <label>Nama Tugas</label>
        <input type="text"
               name="title"
               value="{{ old('title', $task->title) }}"
               required>

        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Deskripsi</label>
        <textarea name="description" rows="4">{{ old('description', $task->description) }}</textarea>

        <label>Tanggal Tenggat</label>
        <input type="date"
               name="due_date"
               value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">

        @error('due_date')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Prioritas</label>
        <select name="priority" required>
            <option value="rendah" {{ old('priority', $task->priority) == 'rendah' ? 'selected' : '' }}>Rendah</option>
            <option value="sedang" {{ old('priority', $task->priority) == 'sedang' ? 'selected' : '' }}>Sedang</option>
            <option value="tinggi" {{ old('priority', $task->priority) == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
        </select>

        <label>Masukkan ke Proyek</label>
        <select name="project_id">
            <option value="">Tanpa Proyek</option>

            @foreach($projects as $project)
                <option value="{{ $project->id }}"
                    {{ old('project_id', $task->project_id) == $project->id ? 'selected' : '' }}>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>

        @error('project_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Status Tugas</label>
        <select name="status" required>
            <option value="belum_mulai" {{ old('status', $task->status) == 'belum_mulai' ? 'selected' : '' }}>Belum Dimulai</option>
            <option value="sedang_dikerjakan" {{ old('status', $task->status) == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
            <option value="selesai" {{ old('status', $task->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>

        <button type="submit" class="main-submit">Simpan Perubahan</button>

    </form>

    <div class="subtask-section">

        <h2>Subtugas</h2>
        <p class="subtask-description">
            Bagilah tugas utama menjadi beberapa pekerjaan kecil.
        </p>

        @php
            $totalSubtasks = $task->subtasks->count();
            $completedSubtasks = $task->subtasks->where('is_completed', true)->count();

            $subtaskProgress = $totalSubtasks > 0
                ? round(($completedSubtasks / $totalSubtasks) * 100)
                : 0;
        @endphp

        <div class="progress-info">
            <span>Progres Subtugas</span>
            <strong>{{ $subtaskProgress }}%</strong>
        </div>

        <div class="progress-bar">
            <div class="progress-fill" style="width: {{ $subtaskProgress }}%"></div>
        </div>

        <form action="{{ route('subtasks.store', $task->id) }}"
              method="POST"
              class="subtask-form">

            @csrf

            <input type="text"
                   name="title"
                   placeholder="Masukkan subtugas baru..."
                   required>

            <button type="submit">Tambah</button>
        </form>

        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        @forelse($task->subtasks as $subtask)

            <div class="subtask-item">

                <div class="subtask-left">

                    <form action="{{ route('subtasks.update', $subtask->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <input type="checkbox"
                               {{ $subtask->is_completed ? 'checked' : '' }}
                               onchange="this.form.submit()">

                    </form>

                    <span class="subtask-title {{ $subtask->is_completed ? 'completed' : '' }}">
                        {{ $subtask->title }}
                    </span>

                </div>

                <form action="{{ route('subtasks.destroy', $subtask->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus subtugas ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete-button">
                        Hapus
                    </button>

                </form>

            </div>

        @empty

            <div class="empty">
                Belum ada subtugas. Tambahkan subtugas pertamamu!
            </div>

        @endforelse

    </div>

    @if(request('return_project_id'))
        <a href="{{ route('projects.show', request('return_project_id')) }}" class="back">
            Kembali ke Detail Proyek
        </a>
    @else
        <a href="{{ route('tasks.index') }}" class="back">
            Kembali ke Tugas Saya
        </a>
    @endif

</div>

</body>
</html>
