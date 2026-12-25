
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
            padding: 0;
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
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 4px;
            color: #1f243d;
        }

        .subtask-description {
            font-size: 12px;
            color: #7d839b;
            margin: 0 0 14px;
            line-height: 1.5;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #7d839b;
            margin: 10px 0 6px;
        }

        .progress-info strong {
            color: #6658c9;
        }

        .progress-bar {
            height: 6px;
            background: #eeedf8;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 16px;
        }

        .progress-fill {
            height: 100%;
            background: #6658c9;
            border-radius: 999px;
            transition: width .25s ease;
        }

        .subtask-form {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 14px;
        }

        .subtask-form input {
            flex: 1;
            min-width: 0;
            margin-bottom: 0;
            padding: 10px 13px;
            font-size: 13px;
        }

        .subtask-form button {
            white-space: nowrap;
            padding: 10px 16px;
            font-size: 13px;
        }

        .subtask-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            background: #fafbfe;
            border: 1px solid #eceef6;
            border-radius: 9px;
            margin-bottom: 8px;
            transition: background-color .15s, border-color .15s;
        }

        .subtask-item:hover {
            background: #f4f3fd;
            border-color: #dcd6f8;
        }

        .subtask-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .subtask-left form {
            display: flex;
            align-items: center;
        }

        .subtask-left input[type="checkbox"] {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: #6658c9;
            cursor: pointer;
        }

        .subtask-title {
            font-size: 13px;
            overflow-wrap: anywhere;
            color: #2c314d;
        }

        .completed {
            text-decoration: line-through;
            color: #9ba1b6;
        }

        .delete-button {
            background: transparent;
            color: #9ba1b6;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            box-shadow: none;
        }

        .delete-button:hover {
            background: #fdeff1;
            color: #c24b5a;
            box-shadow: none;
        }

        .empty {
            color: #8f95ab;
            font-size: 12px;
            padding: 14px;
            text-align: center;
            background: #fafbfe;
            border: 1px dashed #e2e4f0;
            border-radius: 9px;
        }

        .main-submit {
            width: 100%;
            margin-top: 5px;
        }

        @media (max-width: 600px) {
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
<div class="planora-layout">
    @include('layouts.sidebar')
    <main class="planora-main">

<div class="container">

    <div class="page-header">
        <h1>Edit Tugas</h1>
        <p>Kelola informasi tugas dan pantau progres pekerjaan Anda.</p>
    </div>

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

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div>
                <label>Tanggal Tenggat</label>
                <input type="date"
                       name="due_date"
                       value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">

                @error('due_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Jam Tenggat</label>
                <input type="time"
                       name="due_time"
                       value="{{ old('due_time', $task->due_time) }}">

                @error('due_time')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <label>Prioritas</label>
        <select name="priority" required>
            <option value="rendah" {{ old('priority', $task->priority) == 'rendah' ? 'selected' : '' }}>Rendah</option>
            <option value="sedang" {{ old('priority', $task->priority) == 'sedang' ? 'selected' : '' }}>Sedang</option>
            <option value="tinggi" {{ old('priority', $task->priority) == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
        </select>

        <label>Kategori Tugas</label>
        <select name="category_id">
            <option value="">Tanpa Kategori</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $task->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('category_id')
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
            <strong id="subtaskProgressText">{{ $subtaskProgress }}%</strong>
        </div>

        <div class="progress-bar">
            <div class="progress-fill" id="subtaskProgressBar" style="width: {{ $subtaskProgress }}%"></div>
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

        @if($task->subtasks->isNotEmpty())
            <form action="{{ route('subtasks.sync', $task->id) }}" method="POST" id="subtaskSyncForm">
                @csrf
                @method('PATCH')

                @foreach($task->subtasks as $subtask)
                    <div class="subtask-item">
                        <div class="subtask-left">
                            <input type="checkbox"
                                   class="subtask-checkbox"
                                   name="completed_subtasks[]"
                                   value="{{ $subtask->id }}"
                                   {{ $subtask->is_completed ? 'checked' : '' }}>

                            <span class="subtask-title {{ $subtask->is_completed ? 'completed' : '' }}">
                                {{ $subtask->title }}
                            </span>
                        </div>

                        <button type="submit"
                                form="delete-subtask-{{ $subtask->id }}"
                                class="delete-button">
                            Hapus
                        </button>
                    </div>
                @endforeach

                <div style="display:flex; justify-content:flex-end; margin-top:12px;">
                    <button type="submit" style="padding:10px 18px; font-size:13px;">Simpan Subtugas</button>
                </div>
            </form>

            @foreach($task->subtasks as $subtask)
                <form id="delete-subtask-{{ $subtask->id }}"
                      action="{{ route('subtasks.destroy', $subtask->id) }}"
                      method="POST"
                      data-confirm="Yakin ingin menghapus subtugas ini?"
                      style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @else
            <div class="empty">
                Belum ada subtugas. Tambahkan subtugas pertamamu!
            </div>
        @endif

    </div>

</div>

    </main>
</div>

<script>
    (function () {
        const storageKey = 'planora_edit_scroll_y';
        const savedY = sessionStorage.getItem(storageKey);

        if (savedY !== null) {
            sessionStorage.removeItem(storageKey);
            window.scrollTo(0, parseInt(savedY, 10));
        }

        const subtaskSection = document.querySelector('.subtask-section');
        if (subtaskSection) {
            subtaskSection.querySelectorAll('form').forEach(function (form) {
                form.addEventListener('submit', function () {
                    sessionStorage.setItem(storageKey, String(window.scrollY));
                });
            });

            const checkboxes = Array.from(subtaskSection.querySelectorAll('.subtask-checkbox'));
            const progressText = document.getElementById('subtaskProgressText');
            const progressBar = document.getElementById('subtaskProgressBar');

            checkboxes.forEach(function (cb) {
                cb.addEventListener('change', function () {
                    const row = this.closest('.subtask-item');
                    const title = row ? row.querySelector('.subtask-title') : null;
                    if (title) {
                        title.classList.toggle('completed', this.checked);
                    }

                    const total = checkboxes.length;
                    const done = checkboxes.filter(c => c.checked).length;
                    const pct = total > 0 ? Math.round((done / total) * 100) : 0;

                    if (progressText) progressText.textContent = pct + '%';
                    if (progressBar) progressBar.style.width = pct + '%';
                });
            });
        }
    })();
</script>
</body>
</html>
