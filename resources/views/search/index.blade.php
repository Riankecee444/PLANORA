<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Tugas - PLANORA</title>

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
            max-width: 1160px;
            margin: 0 auto;
        }

        .page-header {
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

        .back-link {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 9px;
            border: 1px solid #e4e6f0;
            background: #ffffff;
            color: #4b516e;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .15s;
        }

        .back-link:hover {
            border-color: #c5bef0;
            color: #5d50c6;
            background: #faf9ff;
        }

        .search-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 8px 8px 16px;
            background: #ffffff;
            border: 1px solid #e4e6f0;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
            margin-bottom: 18px;
        }

        .search-bar:focus-within {
            border-color: #6658c9;
            box-shadow: 0 0 0 3px rgba(102, 88, 201, .10);
        }

        .search-bar svg {
            width: 18px;
            height: 18px;
            color: #8f95ab;
            flex-shrink: 0;
        }

        .search-bar input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            font-size: 14px;
            color: #232845;
            background: transparent;
        }

        .search-bar button {
            padding: 10px 18px;
            border: none;
            border-radius: 9px;
            background: #6658c9;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .15s;
        }

        .search-bar button:hover {
            background: #5749b8;
        }

        .result-card {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
            overflow: hidden;
        }

        .result-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 20px;
            background: #fafbfe;
            border-bottom: 1px solid #eef0f6;
        }

        .result-head h2 {
            font-size: 14px;
            font-weight: 700;
            color: #1f243d;
        }

        .result-head span {
            font-size: 12px;
            color: #7d839b;
        }

        .result-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f2f7;
            transition: background-color .15s;
        }

        .result-row:last-child {
            border-bottom: none;
        }

        .result-row:hover {
            background: #fafaff;
        }

        .result-body {
            flex: 1;
            min-width: 0;
        }

        .result-title {
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            color: #232845;
            text-decoration: none;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .result-title:hover {
            color: #6658c9;
        }

        .result-title.done {
            text-decoration: line-through;
            color: #8f95ab;
        }

        .result-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 11px;
            color: #7d839b;
        }

        .chip {
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #f1effd;
            color: #5d50c6;
        }

        .chip.done {
            background: #eaf7f0;
            color: #2f7d57;
        }

        .chip.progress {
            background: #edf3ff;
            color: #466ec4;
        }

        .chip.cat {
            background: #f3f4f8;
            color: #4b516e;
        }

        .detail-btn {
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid #e4e6f0;
            background: #ffffff;
            color: #4b516e;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: .15s;
        }

        .detail-btn:hover {
            border-color: #c5bef0;
            color: #5d50c6;
            background: #faf9ff;
        }

        .empty-state {
            padding: 42px 20px;
            text-align: center;
            color: #7d839b;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="planora-layout">
    @include('layouts.sidebar')

    <main class="planora-main">
        <div class="page-wrap">

            <div class="page-header">
                <div>
                    <h1>Pencarian Tugas</h1>
                    <p>Temukan tugas Anda dengan cepat berdasarkan judul.</p>
                </div>
            </div>

            <form action="{{ route('search.index') }}" method="GET" class="search-bar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
                <input
                    type="text"
                    name="q"
                    placeholder="Ketik nama tugas..."
                    value="{{ $query }}"
                    autofocus
                >
                <button type="submit">Cari</button>
            </form>

            @if ($query !== '')
                <div class="result-card">
                    <div class="result-head">
                        <h2>Hasil untuk "{{ $query }}"</h2>
                        <span>{{ $tasks->count() }} tugas ditemukan</span>
                    </div>

                    @forelse ($tasks as $task)
                        <div class="result-row">
                            <div class="result-body">
                                <a href="{{ route('tasks.edit', $task->id) }}"
                                   class="result-title {{ $task->status === 'selesai' ? 'done' : '' }}">
                                    {{ $task->title }}
                                </a>

                                <div class="result-meta">
                                    @if ($task->status === 'selesai')
                                        <span class="chip done">Selesai</span>
                                    @elseif ($task->status === 'sedang_dikerjakan')
                                        <span class="chip progress">Sedang Dikerjakan</span>
                                    @else
                                        <span class="chip">Belum Dimulai</span>
                                    @endif

                                    @if ($task->category)
                                        <span class="chip cat">{{ $task->category->name }}</span>
                                    @endif

                                    <span>{{ $task->due_date ? $task->due_date->format('d M Y') : 'Tanpa tenggat' }}</span>
                                    <span>· Prioritas {{ ucfirst($task->priority) }}</span>
                                </div>
                            </div>

                            <a href="{{ route('tasks.edit', $task->id) }}" class="detail-btn">Buka Tugas</a>
                        </div>
                    @empty
                        <div class="empty-state">
                            Tidak ada tugas yang cocok dengan kata kunci <strong>"{{ $query }}"</strong>.
                        </div>
                    @endforelse
                </div>
            @else
                <div class="result-card">
                    <div class="empty-state">
                        Masukkan kata kunci di atas untuk mencari tugas Anda.
                    </div>
                </div>
            @endif

        </div>
    </main>
</div>
</body>
</html>
