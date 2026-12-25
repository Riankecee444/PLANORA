<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aktivitas - PLANORA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            padding: 0;
            color: #20243a;
            background: #f8f9fc;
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

        .clear-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 9px;
            border: 1px solid #e4e6f0;
            background: #ffffff;
            color: #5a607a;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .15s;
        }

        .clear-btn:hover {
            border-color: #f0c2c8;
            background: #fef1f2;
            color: #c24b5a;
        }

        .clear-btn svg {
            width: 14px;
            height: 14px;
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

        /* TOOLBAR */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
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
            width: 180px;
            background: transparent;
        }

        /* GROUPED DATE CARDS */
        .date-groups {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .date-card {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
            overflow: hidden;
        }

        .date-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 20px;
            background: #fafbfe;
            border-bottom: 1px solid #eef0f6;
        }

        .date-card-header h2 {
            font-size: 14px;
            font-weight: 700;
            color: #1f243d;
        }

        .date-card-count {
            font-size: 12px;
            color: #7d839b;
        }

        .log-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            border-bottom: 1px solid #f0f2f7;
            transition: background-color .15s;
        }

        .log-row:last-child {
            border-bottom: none;
        }

        .log-row:hover {
            background: #fafaff;
        }

        .log-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
            background: #f1effd;
            color: #6658c9;
        }

        .log-icon.diselesaikan {
            background: #eaf7f0;
            color: #2f7d57;
        }

        .log-icon.diperbarui {
            background: #edf3ff;
            color: #466ec4;
        }

        .log-icon.dihapus {
            background: #fdeff1;
            color: #c24b5a;
        }

        .log-body {
            flex: 1;
            min-width: 0;
        }

        .log-title {
            font-size: 14px;
            font-weight: 600;
            color: #232845;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .log-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 11px;
            color: #7d839b;
        }

        .log-badge {
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #f1effd;
            color: #5d50c6;
        }

        .log-badge.diselesaikan {
            background: #eaf7f0;
            color: #2f7d57;
        }

        .log-badge.diperbarui {
            background: #edf3ff;
            color: #466ec4;
        }

        .log-badge.dihapus {
            background: #fdeff1;
            color: #c24b5a;
        }

        .delete-row-btn {
            border: none;
            background: transparent;
            color: #9ba1b6;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: .15s;
        }

        .delete-row-btn:hover {
            background: #fdeff1;
            color: #c24b5a;
        }

        .delete-row-btn svg {
            width: 15px;
            height: 15px;
        }

        .empty-state {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            padding: 46px 20px;
            text-align: center;
            color: #7d839b;
        }

        .empty-state h3 {
            font-size: 16px;
            color: #1f243d;
            margin-bottom: 6px;
        }

        .empty-state p {
            font-size: 13px;
        }

        @media (max-width: 640px) {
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

            <div class="page-header">
                <div>
                    <h1>Riwayat Aktivitas</h1>
                    <p>Arsip aktivitas dan tugas Anda, tersusun rapi berdasarkan tanggal.</p>
                </div>

                @if ($activities->isNotEmpty())
                    <form method="POST" action="{{ route('activity-logs.clear') }}"
                          data-confirm="Kosongkan seluruh riwayat aktivitas?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="clear-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Kosongkan arsip
                        </button>
                    </form>
                @endif
            </div>

            <div class="toolbar">
                <div class="filter-pills">
                    <button type="button" class="filter-pill active" data-type="semua">Semua</button>
                    <button type="button" class="filter-pill" data-type="dibuat">Dibuat</button>
                    <button type="button" class="filter-pill" data-type="diperbarui">Diperbarui</button>
                    <button type="button" class="filter-pill" data-type="diselesaikan">Diselesaikan</button>
                    <button type="button" class="filter-pill" data-type="dihapus">Dihapus</button>
                </div>

                <div class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-4-4"></path>
                    </svg>
                    <input type="text" id="logSearchInput" placeholder="Cari riwayat aktivitas...">
                </div>
            </div>

            @if ($groupedActivities->isNotEmpty())
                <div class="date-groups" id="dateGroups">
                    @foreach ($groupedActivities as $dateKey => $items)
                        <section class="date-card" data-group>
                            <div class="date-card-header">
                                <h2>{{ $items->first()->created_at->locale('id')->translatedFormat('l, d F Y') }}</h2>
                                <span class="date-card-count" data-group-count>{{ $items->count() }} aktivitas</span>
                            </div>

                            @foreach ($items as $activity)
                                <div class="log-row"
                                     data-type="{{ $activity->activity_type }}"
                                     data-text="{{ strtolower($activity->description) }}">

                                    <span class="log-icon {{ $activity->activity_type }}" aria-hidden="true">
                                        @switch($activity->activity_type)
                                            @case('dibuat') + @break
                                            @case('diperbarui') &#9998; @break
                                            @case('diselesaikan') &#10003; @break
                                            @case('dihapus') &times; @break
                                            @default &bull;
                                        @endswitch
                                    </span>

                                    <div class="log-body">
                                        <div class="log-title">{{ $activity->description }}</div>
                                        <div class="log-meta">
                                            <span class="log-badge {{ $activity->activity_type }}">
                                                {{ ucfirst($activity->activity_type) }}
                                            </span>
                                            <span>Pukul {{ $activity->created_at->format('H:i') }}</span>
                                        </div>
                                    </div>

                                    <form method="POST" action="{{ route('activity-logs.destroy', $activity->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-row-btn" title="Hapus riwayat" aria-label="Hapus riwayat">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </section>
                    @endforeach
                </div>

                <div class="empty-state" id="emptyFilteredLogs" style="display: none;">
                    <h3>Tidak Ada Riwayat Cocok</h3>
                    <p>Coba ubah filter jenis aktivitas atau kata kunci pencarian.</p>
                </div>
            @else
                <div class="empty-state">
                    <h3>Belum Ada Riwayat</h3>
                    <p>Aktivitas Anda di PLANORA akan tersusun di sini.</p>
                </div>
            @endif

        </div>
    </main>
</div>

<script>
    (function () {
        const filterButtons = Array.from(document.querySelectorAll('.filter-pill'));
        const searchInput = document.getElementById('logSearchInput');
        const dateCards = Array.from(document.querySelectorAll('[data-group]'));
        const emptyFiltered = document.getElementById('emptyFilteredLogs');

        let activeType = 'semua';

        function applyLogFilters() {
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let totalVisible = 0;

            dateCards.forEach(card => {
                const rows = Array.from(card.querySelectorAll('.log-row'));
                const countEl = card.querySelector('[data-group-count]');
                let groupVisible = 0;

                rows.forEach(row => {
                    const matchType = activeType === 'semua' || row.dataset.type === activeType;
                    const matchQuery = !query || (row.dataset.text || '').includes(query);
                    const show = matchType && matchQuery;

                    row.style.display = show ? 'flex' : 'none';
                    if (show) {
                        groupVisible++;
                        totalVisible++;
                    }
                });

                card.style.display = groupVisible > 0 ? 'block' : 'none';
                if (countEl) countEl.textContent = `${groupVisible} aktivitas`;
            });

            if (emptyFiltered) {
                emptyFiltered.style.display = (dateCards.length > 0 && totalVisible === 0) ? 'block' : 'none';
            }
        }

        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                filterButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeType = this.dataset.type;
                applyLogFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyLogFilters);
        }
    })();
</script>

</body>
</html>
