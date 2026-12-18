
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
                radial-gradient(circle at 10% 5%, rgba(126,105,235,.13), transparent 30%),
                radial-gradient(circle at 90% 15%, rgba(75,145,235,.12), transparent 28%),
                linear-gradient(135deg, #f4f5ff, #eef1fb, #f8f9ff);
            color: #292742;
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

        .header-label {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #eeebff;
            color: #6b5bd2;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin-bottom: 8px;
        }

        .header p {
            color: #85859b;
            font-size: 13px;
            line-height: 1.6;
        }

        .back {
            text-decoration: none;
            color: #655bc8;
            font-weight: 700;
            font-size: 13px;
            padding: 12px 17px;
            border-radius: 12px;
            background: rgba(255,255,255,.85);
            border: 1px solid #e6e3fa;
            transition: .2s;
        }

        .back:hover {
            background: #eeeaff;
            transform: translateY(-2px);
        }

        /* SUMMARY */
        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card {
            position: relative;
            overflow: hidden;
            background: rgba(255,255,255,.85);
            padding: 25px;
            border-radius: 19px;
            border: 1px solid rgba(224,222,245,.9);
            box-shadow: 0 10px 30px rgba(64,58,130,.06);
            backdrop-filter: blur(10px);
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
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eeeaff, #e8f1ff);
            font-size: 20px;
        }

        .summary-card h2 {
            background: linear-gradient(110deg, #7865e8, #438be9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 33px;
            font-weight: 800;
            margin-top: 12px;
        }

        /* NOTIFICATION BOX */
        .notification-box {
            background: rgba(255,255,255,.85);
            border: 1px solid rgba(224,222,245,.9);
            border-radius: 20px;
            padding: 27px;
            box-shadow: 0 10px 30px rgba(64,58,130,.055);
            backdrop-filter: blur(10px);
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
            background: linear-gradient(120deg, #7865e8, #518de9);
            color: white;
            border: none;
            border-radius: 11px;
            padding: 12px 17px;
            cursor: pointer;
            font-weight: 700;
            font-size: 12px;
            box-shadow: 0 5px 13px rgba(100,87,210,.2);
            transition: .2s;
        }

        .read-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(100,87,210,.28);
        }

        /* NOTIFICATION ITEM */
        .notification {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 21px 15px;
            border-bottom: 1px solid #efedf8;
            border-radius: 13px;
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
            background: linear-gradient(135deg, #7865e8, #518de9);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
            box-shadow: 0 5px 12px rgba(100,87,210,.17);
        }

        .notification:not(.unread) .notif-icon {
            background: linear-gradient(135deg, #eeeaff, #e8f1ff);
            color: #7163d2;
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
            color: #85859b;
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
            border-radius: 22px;
            background: linear-gradient(135deg, #eeeaff, #e8f1ff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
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
            color: #a0a0b1;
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

            .header h1 {
                font-size: 25px;
            }

            .header p {
                font-size: 12px;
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
                font-size: 18px;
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
        <div>
            <h1>Notifikasi 🔔</h1>
            <p>Semua informasi dan pengingat aktivitas PLANORA.</p>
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
                <div class="summary-icon">🔔</div>
            </div>

            <h2>{{ $notifications->count() }}</h2>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span>Belum Dibaca</span>
                <div class="summary-icon">📩</div>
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
                </form>
            @endif
        </div>

        @forelse($notifications as $notification)

            <div class="notification {{ $notification->read_at ? '' : 'unread' }}">

                <div class="notif-icon">
                    🔔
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
                <div class="empty-icon">🔔</div>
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
