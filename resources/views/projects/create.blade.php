
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Proyek - PLANORA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f6fa;
            color: #25283b;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #eeeeF3;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #9294a5;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #e3e3ed;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #635bdb;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .error {
            color: #df5a50;
            font-size: 12px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 13px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-save {
            background: #635bdb;
            color: white;
        }

        .btn-back {
            background: #f0efff;
            color: #635bdb;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 22px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Tambah Proyek</h1>
        <p class="subtitle">
            Buat proyek baru untuk mengatur tugas-tugasmu.
        </p>

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Proyek</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Proyek Kuliah"
                    required
                >

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi Proyek</label>

                <textarea
                    name="description"
                    placeholder="Tuliskan deskripsi proyek..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Mulai</label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ old('start_date') }}"
                >

                @error('start_date')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Tenggat Proyek</label>

                <input
                    type="date"
                    name="due_date"
                    value="{{ old('due_date') }}"
                >

                @error('due_date')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="actions">

                <button type="submit" class="btn btn-save">
                    Simpan Proyek
                </button>

                <a href="{{ route('projects.index') }}" class="btn btn-back">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
