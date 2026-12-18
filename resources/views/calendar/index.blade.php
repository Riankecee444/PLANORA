
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender Tugas - PLANORA</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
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
            max-width: 1250px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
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

        .calendar {
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(15px);
            padding: 28px;
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 22px;
            box-shadow: 0 12px 35px rgba(74, 75, 130, .09);
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .calendar-header h2 {
            font-size: 23px;
            font-weight: 750;
            color: #35345f;
        }

        .nav-month {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .nav-month a {
            text-decoration: none;
            background: #f0efff;
            color: #655bd8;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .nav-month a:hover {
            background: linear-gradient(135deg, #7569e8, #6255d8);
            color: white;
            transform: translateY(-2px);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            overflow: hidden;
            border-radius: 13px;
            border: 1px solid #ecebfa;
        }

        .day-name {
            text-align: center;
            padding: 16px 5px;
            font-size: 12px;
            font-weight: 750;
            color: #77749e;
            background: linear-gradient(135deg, #f1f0ff, #f5f7ff);
            border-bottom: 1px solid #e8e7f5;
        }

        .day {
            min-height: 135px;
            padding: 12px;
            background: rgba(255, 255, 255, .75);
            border-right: 1px solid #eeedf6;
            border-bottom: 1px solid #eeedf6;
            transition: background .2s;
        }

        .day:hover {
            background: #f8f7ff;
        }

        .day:nth-child(7n) {
            border-right: none;
        }

        .date-number {
            font-size: 13px;
            font-weight: 750;
            color: #454464;
            margin-bottom: 12px;
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
        }

        .other-month {
            background: #f8f8fc;
        }

        .other-month .date-number {
            color: #c2c1d0;
        }

        .today {
            background: #f4f2ff;
        }

        .today .date-number {
            background: linear-gradient(135deg, #8175ed, #6255d8);
            color: white;
            box-shadow: 0 4px 10px rgba(99, 91, 219, .25);
        }

        .task-item {
            background: linear-gradient(135deg, #eeedff, #e9edff);
            color: #6257c9;
            padding: 7px 8px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
            border-left: 3px solid #8175ed;
        }

        .task-selesai {
            background: #e8f8ef;
            color: #24965a;
            border-left-color: #42bd7b;
        }

        .empty {
            color: #aaa;
            font-size: 11px;
        }

        @media (max-width: 800px) {
            body {
                padding: 18px;
            }

            .calendar {
                padding: 18px;
            }

            .day {
                min-height: 115px;
                padding: 8px;
            }

            .task-item {
                font-size: 10px;
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 13px;
            }

            .header h1 {
                font-size: 24px;
            }

            .back {
                width: 100%;
                text-align: center;
            }

            .calendar {
                padding: 12px;
                border-radius: 16px;
                overflow-x: auto;
            }

            .calendar-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .calendar-header h2 {
                font-size: 20px;
            }

            .nav-month {
                width: 100%;
            }

            .nav-month a {
                flex: 1;
                text-align: center;
                padding: 10px 8px;
            }

            .calendar-grid {
                min-width: 650px;
            }

            .day {
                min-height: 105px;
                padding: 7px;
            }

            .date-number {
                margin-bottom: 8px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Kalender Tugas</h1>
            <p>Atur dan pantau jadwal tugasmu di PLANORA.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </div>

    @php
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
    @endphp

    <div class="calendar">

        <div class="calendar-header">
            <h2>
                {{ $namaBulan[$tanggal->month] }} {{ $tanggal->year }}
            </h2>

            <div class="nav-month">
                <a href="{{ route('calendar.index', ['bulan' => $tanggal->copy()->subMonth()->format('Y-m')]) }}">
                    &lt;
                </a>

                <a href="{{ route('calendar.index', ['bulan' => now()->format('Y-m')]) }}">
                    Hari Ini
                </a>

                <a href="{{ route('calendar.index', ['bulan' => $tanggal->copy()->addMonth()->format('Y-m')]) }}">
                    &gt;
                </a>
            </div>
        </div>

        <div class="calendar-grid">

            @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $namaHari)
                <div class="day-name">{{ $namaHari }}</div>
            @endforeach

            @foreach ($daftarTanggal as $hari)
                @php
                    $tanggalKey = $hari->format('Y-m-d');
                    $tugasHariIni = $tasks->get($tanggalKey, collect());
                    $hariIni = $hari->isSameDay(now());
                    $bulanLain = $hari->month !== $tanggal->month;
                @endphp

                <div class="day
                    {{ $hariIni ? 'today' : '' }}
                    {{ $bulanLain ? 'other-month' : '' }}">

                    <div class="date-number">
                        {{ $hari->day }}
                    </div>

                    @foreach ($tugasHariIni as $task)
                        <div class="task-item {{ $task->status === 'selesai' ? 'task-selesai' : '' }}">
                            {{ $task->title }}
                        </div>
                    @endforeach

                </div>
            @endforeach

        </div>
    </div>
</div>
</body>
</html>
