
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Proyek - PLANORA</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f6fb;
            padding: 35px 20px;
            color: #292943;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,.05);
        }

        h2 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 17px 0 8px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .back {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #635bdb;
            color: white;
        }

        .back {
            background: #eee;
            color: #444;
        }

        @media (max-width: 500px) {
            .container {
                padding: 22px;
            }

            .buttons {
                flex-direction: column;
            }

            button, .back {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Proyek</h2>
    <p class="subtitle">Perbarui informasi proyek kamu.</p>

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Proyek</label>
        <input type="text" name="name"
               value="{{ old('name', $project->name) }}" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Deskripsi</label>
        <textarea name="description">{{ old('description', $project->description) }}</textarea>

        <label>Tanggal Mulai</label>
        <input type="date" name="start_date"
               value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">

        <label>Tenggat Proyek</label>
        <input type="date" name="due_date"
               value="{{ old('due_date', $project->due_date?->format('Y-m-d')) }}">
        @error('due_date')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Status Proyek</label>
        <select name="status" required>
            <option value="belum_mulai"
                {{ old('status', $project->status) == 'belum_mulai' ? 'selected' : '' }}>
                Belum Dimulai
            </option>

            <option value="sedang_berjalan"
                {{ old('status', $project->status) == 'sedang_berjalan' ? 'selected' : '' }}>
                Sedang Berjalan
            </option>

            <option value="selesai"
                {{ old('status', $project->status) == 'selesai' ? 'selected' : '' }}>
                Selesai
            </option>
        </select>

        <div class="buttons">
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('projects.index') }}" class="back">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>
