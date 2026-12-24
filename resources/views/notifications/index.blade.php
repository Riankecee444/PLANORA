
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - PLANORA</title>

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
                radial-gradient(circle at 5% 0%, rgba(130,113,224,.14), transparent 30%),
                radial-gradient(circle at 95% 5%, rgba(91,143,226,.13), transparent 28%),
                linear-gradient(135deg, #f0efff, #f7f7ff 52%, #edf3ff);
            color: #292747;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 40px 25px 60px;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
            flex-wrap: wrap;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: linear-gradient(135deg, #6658c9, #526fd0);
            color: white;
            box-shadow: 0 7px 18px rgba(91,82,190,.20);
            flex-shrink: 0;
        }

        .header-icon svg {
            width: 27px;
            height: 27px;
        }

        .header-label {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #eeebff;
            color: #6b5bd2;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            margin-bottom: 7px;
        }

        .header h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin-bottom: 5px;
            color: #302b61;
        }

        .header p {
            color: #85859b;
            font-size: 13px;
            line-height: 1.6;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #655bc8;
            font-weight: 700;
            font-size: 12px;
            padding: 12px 17px;
            border-radius: 11px;
            background: rgba(255,255,255,.9);
            border: 1px solid #e6e3fa;
            transition: .2s;
        }

        .back:hover {
            background: #eeeaff;
            transform: translateY(-2px);
        }

        .back svg {
            width: 16px;
            height: 16px;
        }

        /* SUMMARY */
        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: rgba(255,255,255,.92);
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #e5e2f5;
            box-shadow: 0 8px 25px rgba(65,57,130,.055);
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(65,57,130,.09);
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .summary-card span {
            color: #85859b;
            font-size: 13px;
            font-weight: 600;
        }

        .summary-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eeeaff, #e8f1ff);
            color: #6659bb;
        }

        .summary-icon svg {
            width: 22px;
            height: 22px;
        }

        .summary-card h2 {
            background: linear-gradient(110deg, #6658c9, #526fd0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 33px;
            font-weight: 800;
            margin-top: 12px;
        }

        /* NOTIFICATION BOX */
        .notification-box {
            background: rgba(255,255,255,.94);
            border: 1px solid #e5e2f5;
            border-radius: 17px;
            padding: 27px;
            box-shadow: 0 8px 25px rgba(65,57,130,.055);
        }

        .box-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .box-header h2 {
            font-size: 18px;
            font-weight: 800;
            color: #34314f;
        }

        .read-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(120deg, #6658c9, #526fd0);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 15px;
            cursor: pointer;
            font-weight: 700;
            font-size: 11px;
            box-shadow: 0 5px 13px rgba(100,87,210,.2);
            transition: .2s;
        }

        .read-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(100,87,210,.25);
        }

        .read-all svg {
            width: 15px;
            height: 15px;
        }

        /* NOTIFICATION ITEM */
        .notification {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 21px 15px;
            border-bottom: 1px solid #efedf8;
            border-radius: 12px;
            transition: .2s;
        }

        .notification:last-child {
            border-bottom: none;
        }

        .notification:hover {
            background: #fafaff;
        }

        .notification.unread {
            background: linear-gradient(110deg, #f3f0ff, #f0f5ff);
            border: 1px solid #e8e3ff;
            padding: 20px 15px;
            margin-bottom: 10px;
        }

        .notif-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #6658c9, #526fd0);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 5px 12px rgba(100,87,210,.17);
        }

        .notif-icon svg {
            width: 23px;
            height: 23px;
            stroke-width: 1.8;
        }

        .notification:not(.unread) .notif-icon {
            background: linear-gradient(135deg, #eeeaff, #e8f1ff);
            color: #6659bb;
            box-shadow: none;
        }

        .notif-content {
            flex: 1;
            min-width: 0;
        }

        .notif-title-row {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            margin-bottom: 7px;
        }

        .notif-content h3 {
            font-size: 14px;
            font-weight: 800;
            color: #34314f;
        }

        .unread-label {
            background: #e9e4ff;
            color: #6857ca;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
        }

        .notif-content p {
            color: #777995;
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .notif-content small {
            display: block;
            color: #a0a0b1;
            margin-top: 9px;
            font-size: 11px;
        }

        .notif-actions {
            display: flex;
            gap: 17px;
            flex-wrap: wrap;
            margin-top: 13px;
        }

        .notif-actions button,
        .detail-link {
            border: none;
            background: transparent;
            color: #685bd0;
            cursor: pointer;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
        }

        .detail-link:hover,
        .notif-actions button:hover {
            color: #438be9;
            text-decoration: underline;
        }

        /* EMPTY */
        .empty {
            text-align: center;
            padding: 60px 15px;
            color: #9999ad;
        }

        .empty-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 17px;
            border-radius: 21px;
            background: linear-gradient(135deg, #eeeaff, #e8f1ff);
            color: #6659bb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-icon svg {
            width: 34px;
            height: 34px;
        }

        .empty h3 {
            color: #44445c;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .empty p {
            font-size: 13px;
            line-height: 1.7;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #9290aa;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media(max-width: 600px) {
            .container {
                padding: 25px 15px 40px;
            }

            .header {
                margin-bottom: 27px;
            }

            .header-left {
                gap: 11px;
            }

            .header-icon {
                width: 46px;
                height: 46px;
            }

            .header h1 {
                font-size: 23px;
            }

            .header p {
                font-size: 11px;
            }

            .summary {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .summary-card {
                padding: 20px;
            }

            .notification-box {
                padding: 17px;
            }

            .box-header h2 {
                font-size: 16px;
            }

            .notification {
                gap: 11px;
                padding: 17px 7px;
            }

            .notification.unread {
                padding: 16px 10px;
            }

            .notif-icon {
                width: 39px;
                height: 39px;
            }

            .notif-icon svg {
                width: 20px;
                height: 20px;
            }

            .notif-content h3 {
                font-size: 13px;
            }

            .notif-content p {
                font-size: 12px;
            }

            .read-all {
                padding: 10px 13px;
                font-size: 11px;
            }

            .back {
                font-size: 11px;
                padding: 10px 13px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <div class="header-left">

            <div class="header-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                    <path d="M10 21h4"></path>
                </svg>
            </div>

            <div>
                <h1>Notifikasi</h1>
                <p>Semua informasi dan pengingat aktivitas PLANORA.</p>
            </div>

        </div>

<a href="{{ route('dashboard') }}" class="back">
    Kembali ke Dashboard
</a>

    </div>

    <!-- SUMMARY -->
    <div class="summary">

        <div class="summary-card">
            <div class="summary-top">

                <span>Total Notifikasi</span>

                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>
                </div>

            </div>

            <h2>{{ $notifications->count() }}</h2>
        </div>

        <div class="summary-card">
            <div class="summary-top">

                <span>Belum Dibaca</span>

                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="3"></rect>
                        <path d="m3 7 9 6 9-6"></path>
                    </svg>
                </div>

            </div>

            <h2>{{ $unreadCount }}</h2>
        </div>

    </div>

    <!-- NOTIFICATION LIST -->
    <div class="notification-box">

        <div class="box-header">

            <h2>Semua Notifikasi</h2>

            @if($unreadCount > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="read-all">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m5 12 4 4L19 6"></path>
                        </svg>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif

        </div>

        @forelse($notifications as $notification)

            <div class="notification {{ $notification->read_at ? '' : 'unread' }}">

                <div class="notif-icon">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>

                </div>

                <div class="notif-content">

                    <div class="notif-title-row">

                        <h3>
                            {{ $notification->data['title'] ?? 'Notifikasi PLANORA' }}
                        </h3>

                        @if(!$notification->read_at)
                            <span class="unread-label">BARU</span>
                        @endif

                    </div>

                    <p>
                        {{ $notification->data['message'] ?? 'Ada informasi baru untuk kamu.' }}
                    </p>

                    <small>
                        {{ $notification->created_at->diffForHumans() }}
                        ·
                        {{ $notification->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}
                    </small>

                    <div class="notif-actions">

                        @if(!empty($notification->data['url']))

                            <a
                                href="{{ $notification->data['url'] }}"
                                class="detail-link"
                                onclick="event.preventDefault(); document.getElementById('open-notif-{{ $notification->id }}').submit();"
                            >
                                Lihat Detail
                            </a>

                            <form
                                id="open-notif-{{ $notification->id }}"
                                action="{{ route('notifications.read', $notification->id) }}"
                                method="POST"
                                style="display:none;"
                            >
                                @csrf
                                @method('PATCH')

                                <input
                                    type="hidden"
                                    name="redirect_to"
                                    value="{{ $notification->data['url'] }}"
                                >
                            </form>

                        @endif

                        @if(!$notification->read_at)

                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit">
                                    ✓ Tandai sudah dibaca
                                </button>
                            </form>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="empty">

                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>
                </div>

                <h3>Belum Ada Notifikasi</h3>

                <p>Notifikasi aktivitas kamu akan muncul di sini.</p>

            </div>

        @endforelse

    </div>

    <footer class="footer">
        PLANORA · Plan better. Achieve more.
    </footer>

</div>

</body>
</html>
