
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
            padding: 30px;
            color: #292943;
            background:
                radial-gradient(circle at top left, rgba(155, 145, 255, .22), transparent 35%),
                radial-gradient(circle at bottom right, rgba(115, 175, 255, .20), transparent 35%),
                linear-gradient(135deg, #f4f5ff, #eef1fb, #f8f9ff);
        }

        .container {
            max-width: 1100px;
            margin: 15px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .header h1 {
            font-size: 30px;
            font-weight: 750;
            color: #292943;
            margin-bottom: 7px;
        }

        .header p {
            color: #85859c;
            font-size: 14px;
        }

        .back {
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #7569e8, #6255d8);
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 6px 15px rgba(99, 91, 219, .22);
            transition: .2s;
        }

        .back:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(99, 91, 219, .3);
        }

        .card {
            background: rgba(255, 255, 255, .84);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 12px 35px rgba(74, 75, 130, .09);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .card h2 {
            font-size: 20px;
            font-weight: 750;
            color: #35345f;
        }

        .subtitle {
            font-size: 12px;
            color: #9998ad;
        }

        .activity {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            padding: 20px 5px;
            border-bottom: 1px solid #eeedf6;
            transition: .2s;
        }

        .activity:last-child {
            border-bottom: none;
        }

        .activity:hover {
            background: rgba(244, 243, 255, .55);
            border-radius: 12px;
            padding-left: 12px;
            padding-right: 12px;
        }

        .activity-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: linear-gradient(135deg, #eeedff, #e5e9ff);
            color: #655bd8;
            font-size: 21px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(99, 91, 219, .08);
        }

        .activity-content {
            flex: 1;
            min-width: 0;
        }

        .activity-content p {
            font-size: 14px;
            line-height: 1.7;
            color: #45445f;
            margin-bottom: 8px;
        }

        .activity-content small {
            color: #9291a7;
            font-size: 12px;
        }

        .badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 6px 11px;
            border-radius: 20px;
            margin-bottom: 8px;
            background: #eeeaff;
            color: #6558d3;
        }

        .empty {
            text-align: center;
            padding: 65px 15px;
            color: #88879a;
        }

        .empty .icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 22px;
            background: linear-gradient(135deg, #eeedff, #e5e9ff);
            font-size: 35px;
        }

        .empty h3 {
            color: #35345f;
            margin-bottom: 9px;
            font-size: 18px;
        }

        .empty p {
            font-size: 13px;
            color: #9291a7;
        }

        .pagination {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #eeedf6;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination svg {
            width: 18px;
        }

        .pagination a,
        .pagination span {
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            body {
                padding: 16px;
            }

            .container {
                margin: 10px auto;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header h1 {
                font-size: 24px;
            }

            .back {
                width: 100%;
                text-align: center;
            }

            .card {
                padding: 18px;
                border-radius: 17px;
            }

            .card h2 {
                font-size: 18px;
            }

            .activity {
                gap: 12px;
                padding: 17px 0;
            }

            .activity-icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
                border-radius: 12px;
            }

            .activity-content p {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Riwayat Aktivitas</h1>
            <p>Lihat catatan aktivitas yang dilakukan di PLANORA.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="card">

        <div class="card-header">
            <h2>Aktivitas Terbaru</h2>
            <span class="subtitle">Catatan aktivitas akunmu</span>
        </div>

        @forelse ($activities as $activity)
            <div class="activity">

                <div class="activity-icon">
                    @switch($activity->activity_type)
                        @case('dibuat')
                            +
                            @break
                        @case('diperbarui')
                            ✎
                            @break
                        @case('diselesaikan')
                            ✓
                            @break
                        @case('dihapus')
                            ×
                            @break
                        @default
                            •
                    @endswitch
                </div>

                <div class="activity-content">

                    <span class="badge">
                        {{ ucfirst($activity->activity_type) }}
                    </span>

                    <p>{{ $activity->description }}</p>

                    <small>
                        🕒 {{ $activity->created_at->format('d M Y, H:i') }}
                    </small>

                </div>
            </div>

        @empty
            <div class="empty">
                <div class="icon">📋</div>
                <h3>Belum Ada Aktivitas</h3>
                <p>Aktivitas kamu akan muncul di halaman ini.</p>
            </div>
        @endforelse

        <div class="pagination">
            {{ $activities->links() }}
        </div>

    </div>

</div>

</body>
</html>
