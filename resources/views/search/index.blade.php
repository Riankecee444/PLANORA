<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian - PLANORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@1,6..96,800&display=swap" rel="stylesheet">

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
                radial-gradient(circle at 10% 5%, rgba(126, 105, 235, .13), transparent 30%),
                radial-gradient(circle at 90% 15%, rgba(75, 145, 235, .12), transparent 28%),
                linear-gradient(135deg, #f4f5ff, #eef1fb, #f8f9ff);
            color: #292742;
        }

        .container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 40px 25px 60px;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 45px;
            gap: 15px;
        }

        /* LOGO PLANORA - SAMA SEPERTI DASHBOARD */
        .logo {
            font-family: 'Bodoni Moda', serif;
            font-size: 30px;
            font-weight: 800;
            font-style: italic;
            letter-spacing: -1.5px;
            line-height: 1.2;
            color: #292742;
        }

        .logo span {
            font-family: 'Bodoni Moda', serif;
            font-style: italic;
            font-weight: 800;
            color: #292742;
        }

        .back {
            color: #655bc8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            padding: 11px 17px;
            border-radius: 12px;
            background: rgba(255,255,255,.8);
            border: 1px solid #e6e3fa;
            transition: .2s;
        }

        .back:hover {
            background: #eeeaff;
            transform: translateY(-2px);
        }

        /* INTRO */
        .intro {
            margin-bottom: 28px;
        }

        .intro-label {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #eeebff;
            color: #6b5bd2;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            margin-bottom: 15px;
        }

.intro h1 {
    font-family: 'Segoe UI', Arial, sans-serif;
    font-size: 25px;
    font-weight: 700;
    letter-spacing: normal;
    color: #263247;
    margin-bottom: 10px;
}

        .intro p {
            color: #85869d;
            font-size: 14px;
            line-height: 1.7;
        }

        /* SEARCH */
        .search-box {
            display: flex;
            gap: 12px;
            background: rgba(255,255,255,.88);
            padding: 13px;
            border: 1px solid rgba(220,218,245,.9);
            border-radius: 18px;
            margin-bottom: 28px;
            box-shadow: 0 12px 35px rgba(74,67,145,.08);
            backdrop-filter: blur(12px);
            transition: .2s;
        }

        .search-box:focus-within {
            border-color: #9a8df0;
            box-shadow: 0 12px 35px rgba(105,91,210,.15);
        }

        .search-icon {
            display: flex;
            align-items: center;
            padding-left: 12px;
            color: #8175d9;
            font-size: 21px;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            padding: 12px 5px;
            font-size: 14px;
            color: #292742;
        }

        .search-box input::placeholder {
            color: #a2a2b4;
        }

        .search-box button {
            background: linear-gradient(120deg, #7865e8, #518de9);
            color: white;
            border: none;
            padding: 13px 27px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13px;
            box-shadow: 0 5px 13px rgba(100,87,210,.22);
            transition: .2s;
        }

        .search-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(100,87,210,.3);
        }

        /* TOTAL */
        .total {
            color: #777991;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .total strong {
            color: #6255c5;
        }

        /* SECTION */
        .section {
            background: rgba(255,255,255,.82);
            border: 1px solid rgba(224,222,245,.9);
            border-radius: 20px;
            padding: 27px;
            margin-bottom: 22px;
            box-shadow: 0 10px 30px rgba(64,58,130,.055);
            backdrop-filter: blur(10px);
        }

.section h2 {
    font-family: 'Segoe UI', Arial, sans-serif;
    font-size: 25px;
    font-weight: 700;
    letter-spacing: normal;
    color: #263247;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

        .section-count {
            background: #efedff;
            color: #695bd0;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 11px;
        }

        /* RESULT */
        .result {
            padding: 19px 17px;
            border: 1px solid #efedf9;
            border-radius: 14px;
            margin-bottom: 12px;
            background: linear-gradient(120deg, #ffffff, #fafaff);
            transition: .2s;
        }

        .result:hover {
            border-color: #d5d0fa;
            transform: translateX(4px);
            box-shadow: 0 5px 17px rgba(91,80,170,.07);
        }

        .result:last-child {
            margin-bottom: 0;
        }

        .result h3 {
            font-size: 15px;
            font-weight: 750;
            margin-bottom: 9px;
            color: #34314f;
        }

        .result p {
            font-size: 12px;
            color: #85869b;
            margin-bottom: 12px;
            line-height: 1.7;
        }

        .result a {
            display: inline-block;
            color: #685bd0;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .result a:hover {
            color: #438be9;
        }

        /* EMPTY */
        .empty {
            color: #9697aa;
            font-size: 13px;
            padding: 14px 0;
            line-height: 1.7;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eeeaff, #e8f1ff);
            border-radius: 20px;
            font-size: 27px;
        }

        .empty-state h3 {
            font-size: 16px;
            margin-bottom: 8px;
            color: #45415f;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 35px;
            color: #a0a0b1;
            font-size: 11px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 16px 40px;
            }

            .header {
                margin-bottom: 35px;
            }

            .logo {
                font-size: 25px;
            }

            .back {
                font-size: 11px;
                padding: 10px 12px;
            }

            .intro h1 {
                font-size: 25px;
            }

            .search-box {
                gap: 5px;
                padding: 9px;
            }

            .search-box input {
                font-size: 12px;
            }

            .search-box button {
                padding: 11px 16px;
            }

            .section {
                padding: 19px;
            }

            .result {
                padding: 16px 13px;
            }
        }
        .heading-search-icon {
    color: #8175d9;
    font-size: 32px;
    font-weight: 400;
    margin-left: 5px;
}
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <header class="header">
        <div class="logo">PLAN<span>ORA</span></div>

        <a href="{{ route('dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </header>

    <!-- INTRO -->
    <section class="intro">
    <h1>Pencarian Global <span class="heading-search-icon">⌕</span></h1>
        <p>Temukan tugas dan proyek kamu dengan lebih cepat dan mudah.</p>
    </section>

    <!-- SEARCH FORM -->
    <form action="{{ route('search.index') }}" method="GET" class="search-box">

        <div class="search-icon">⌕</div>

        <input
            type="text"
            name="q"
            placeholder="Cari tugas atau proyek..."
            value="{{ $query }}"
            autofocus
        >

        <button type="submit">Cari Sekarang</button>

    </form>

    @if($query !== '')

        <p class="total">
            Ditemukan <strong>{{ $tasks->count() + $projects->count() }} hasil</strong>
            untuk "{{ $query }}"
        </p>

        <!-- HASIL TUGAS -->
        <section class="section">

            <h2>
                Hasil Tugas
                <span class="section-count">{{ $tasks->count() }} hasil</span>
            </h2>

            @forelse($tasks as $task)

                <div class="result">
                    <h3>{{ $task->title }}</h3>

                    <p>
                        Status:
                        @if($task->status === 'selesai')
                            Selesai
                        @elseif($task->status === 'sedang_dikerjakan')
                            Sedang Dikerjakan
                        @else
                            Belum Dimulai
                        @endif

                        · Prioritas: {{ ucfirst($task->priority) }}
                    </p>

                    <a href="{{ route('tasks.edit', $task->id) }}">
                        Lihat Detail
                    </a>
                </div>

            @empty

                <p class="empty">Tidak ada tugas yang cocok dengan kata kunci tersebut.</p>

            @endforelse

        </section>

        <!-- HASIL PROYEK -->
        <section class="section">

            <h2>
                Hasil Proyek
                <span class="section-count">{{ $projects->count() }} hasil</span>
            </h2>

            @forelse($projects as $project)

                <div class="result">
                    <h3>{{ $project->name }}</h3>

                    <p>
                        Status:
                        {{ str_replace('_', ' ', ucfirst($project->status)) }}
                    </p>

                    <a href="{{ route('projects.show', $project->id) }}">
                        Lihat Detail
                    </a>
                </div>

            @empty

                <p class="empty">Tidak ada proyek yang cocok dengan kata kunci tersebut.</p>

            @endforelse

        </section>

    @else

        <section class="section empty-state">

            <div class="empty-icon">🔍</div>

            <h3>Mulai Pencarian Kamu</h3>

            <p class="empty">
                Masukkan kata kunci untuk menemukan tugas atau proyek di PLANORA.
            </p>

        </section>

    @endif

    <footer class="footer">
        PLANORA · Plan better. Achieve more.
    </footer>

</div>

</body>
</html>