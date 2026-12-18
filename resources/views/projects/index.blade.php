
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyek - PLANORA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(130,119,255,.18), transparent 35%),
                radial-gradient(circle at bottom right, rgba(91,141,239,.16), transparent 35%),
                linear-gradient(135deg, #f4f5ff, #eef1fb, #f8f9ff);
            color: #20243a;
            padding: 40px 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 30px;
            font-weight: 750;
            color: #292b50;
            margin-bottom: 8px;
        }

        .header p {
            color: #777b98;
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            background: linear-gradient(135deg, #6258d9, #8878ef);
            color: white;
            padding: 12px 19px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 650;
            transition: .2s;
            box-shadow: 0 5px 14px rgba(98,88,217,.18);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(98,88,217,.28);
        }

        .btn-back {
            background: rgba(255,255,255,.85);
            color: #6258c5;
            border: 1px solid #e5e4f5;
            box-shadow: none;
        }

        .btn-back:hover {
            background: white;
        }

        .success {
            background: #e8f8ef;
            color: #25834d;
            border: 1px solid #c8efd7;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .project-card {
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 8px 30px rgba(45,48,100,.07);
            transition: .2s;
        }

        .project-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(45,48,100,.11);
        }

        .project-card h3 {
            font-size: 19px;
            color: #34345e;
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .description {
            color: #777c90;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
            min-height: 42px;
        }

        .project-info {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            padding: 15px 0;
            border-top: 1px solid #eeeef5;
            border-bottom: 1px solid #eeeef5;
            font-size: 12px;
            color: #7165cf;
        }

        .status {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 650;
            margin-top: 17px;
            background: #f0efff;
            color: #6258c5;
        }

        .status.selesai {
            background: #e5f8ed;
            color: #24965a;
        }

        .status.berjalan {
            background: #fff3df;
            color: #c58a27;
        }

        .card-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
            align-items: center;
        }

        .btn-detail {
            background: linear-gradient(135deg, #6258d9, #8878ef);
        }

        .btn-edit {
            background: #efefff;
            color: #6258c5;
            box-shadow: none;
        }

        .btn-edit:hover {
            background: #e5e2ff;
            box-shadow: none;
        }

        .btn-delete {
            background: #fff0ef;
            color: #df5a50;
            box-shadow: none;
        }

        .btn-delete:hover {
            background: #ffe2e0;
            box-shadow: none;
        }

        .empty {
            background: rgba(255,255,255,.9);
            padding: 55px 20px;
            text-align: center;
            border-radius: 18px;
            color: #777c90;
            grid-column: 1 / -1;
            box-shadow: 0 8px 30px rgba(45,48,100,.07);
        }

        .empty h3 {
            color: #34345e;
            font-size: 20px;
        }

        .empty p {
            font-size: 14px;
        }

        @media (max-width: 700px) {
            body {
                padding: 25px 15px;
            }

            .project-grid {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header h1 {
                font-size: 25px;
            }

            .project-card {
                padding: 21px;
            }

            .actions {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Proyek Saya</h1>
            <p>Kelola dan pantau semua proyek Anda di PLANORA.</p>
        </div>

        <div class="actions">
            <a href="{{ route('dashboard') }}" class="btn btn-back">
                Kembali
            </a>

            <a href="{{ route('projects.create') }}" class="btn">
                Tambah Proyek
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="project-grid">

        @forelse ($projects as $project)

            <div class="project-card">

                <h3>{{ $project->name }}</h3>

                <p class="description">
                    {{ $project->description ?: 'Belum ada deskripsi proyek.' }}
                </p>

                <div class="project-info">
                    <span>
                        📋 {{ $project->tasks_count }} Tugas
                    </span>

                    <span>
                        📅
                        {{ $project->due_date
                            ? $project->due_date->format('d M Y')
                            : 'Tanpa tenggat' }}
                    </span>
                </div>

                @if ($project->status === 'selesai')
                    <span class="status selesai">Selesai</span>
                @elseif ($project->status === 'sedang_berjalan')
                    <span class="status berjalan">Sedang Berjalan</span>
                @else
                    <span class="status">Belum Dimulai</span>
                @endif

                <div class="card-actions">

                    <a href="{{ route('projects.show', $project->id) }}"
                       class="btn btn-detail">
                        Detail
                    </a>

                    <a href="{{ route('projects.edit', $project->id) }}"
                       class="btn btn-edit">
                        Edit
                    </a>

                    <form action="{{ route('projects.destroy', $project->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-delete">
                            Hapus
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="empty">
                <h3>Belum Ada Proyek</h3>
                <p style="margin-top:10px;">
                    Yuk, buat proyek pertamamu di PLANORA!
                </p>
            </div>

        @endforelse

    </div>

</div>

</body>
</html>
