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

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 9px;
            border: 1px solid #e4e6f0;
            background: #ffffff;
            color: #4b516e;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .15s;
        }

        .btn-outline:hover {
            border-color: #c5bef0;
            color: #5d50c6;
            background: #faf9ff;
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

        .notif-card {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
            overflow: hidden;
        }

        .notif-card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 20px;
            background: #fafbfe;
            border-bottom: 1px solid #eef0f6;
        }

        .notif-card-head h2 {
            font-size: 14px;
            font-weight: 700;
            color: #1f243d;
        }

        .notif-card-head span {
            font-size: 12px;
            color: #7d839b;
        }

        .notif-row {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 20px;
            border-bottom: 1px solid #f0f2f7;
            transition: background-color .15s;
        }

        .notif-row:last-child {
            border-bottom: none;
        }

        .notif-row.clickable {
            cursor: pointer;
        }

        .notif-row:hover {
            background: #fafaff;
        }

        .notif-row.unread {
            background: #f9f8ff;
        }

        .notif-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-top: 6px;
            flex-shrink: 0;
            background: #d8dbe8;
        }

        .notif-row.unread .notif-dot {
            background: #6658c9;
        }

        .notif-body {
            flex: 1;
            min-width: 0;
        }

        .notif-title-line {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .notif-title-line h3 {
            font-size: 14px;
            font-weight: 600;
            color: #1f243d;
        }

        .badge-new {
            padding: 2px 8px;
            border-radius: 999px;
            background: #eeebff;
            color: #5d50c6;
            font-size: 10px;
            font-weight: 700;
        }

        .notif-body p {
            font-size: 13px;
            color: #5a607a;
            line-height: 1.5;
            margin-bottom: 6px;
        }

        .notif-meta {
            font-size: 11px;
            color: #8f95ab;
        }

        .notif-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .detail-btn {
            padding: 7px 12px;
            border-radius: 8px;
            background: #f1effd;
            color: #5d50c6;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: .15s;
        }

        .detail-btn:hover {
            background: #6658c9;
            color: #ffffff;
        }

        .read-btn {
            padding: 7px 11px;
            border-radius: 8px;
            border: 1px solid #e4e6f0;
            background: #ffffff;
            color: #5a607a;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .read-btn:hover {
            border-color: #c5bef0;
            color: #5d50c6;
        }

        .empty-state {
            padding: 44px 20px;
            text-align: center;
            color: #7d839b;
        }

        .empty-state h3 {
            font-size: 15px;
            color: #1f243d;
            margin-bottom: 6px;
        }

        .empty-state p {
            font-size: 13px;
        }

        @media (max-width: 640px) {
            .notif-row {
                flex-wrap: wrap;
            }

            .notif-actions {
                width: 100%;
                justify-content: flex-end;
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
                    <h1>Notifikasi</h1>
                    <p>Pengingat tenggat dan pembaruan tugas Anda. Klik notifikasi untuk membuka rincian tugas.</p>
                </div>

                <div class="header-actions">
                    @if ($unreadCount > 0)
                        <form action="{{ route('notifications.readAll') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-outline">&#10003; Tandai Semua Dibaca</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="notif-card">
                <div class="notif-card-head">
                    <h2>Semua Notifikasi</h2>
                    <span>{{ $unreadCount > 0 ? $unreadCount . ' belum dibaca' : 'Semua sudah dibaca' }}</span>
                </div>

                @forelse ($notifications as $notification)
                    <div class="notif-row {{ $notification->read_at ? '' : 'unread' }} {{ !empty($notification->data['url']) ? 'clickable' : '' }}"
                         @if (!empty($notification->data['url']))
                             onclick="if (!event.target.closest('button, a, form')) { document.getElementById('open-notif-{{ $notification->id }}').submit(); }"
                         @endif>

                        <span class="notif-dot" aria-hidden="true"></span>

                        <div class="notif-body">
                            <div class="notif-title-line">
                                <h3>{{ $notification->data['title'] ?? 'Notifikasi PLANORA' }}</h3>
                                @if (!$notification->read_at)
                                    <span class="badge-new">Baru</span>
                                @endif
                            </div>

                            <p>{{ $notification->data['message'] ?? 'Ada pembaruan untuk Anda.' }}</p>

                            <div class="notif-meta">
                                {{ $notification->created_at->diffForHumans() }}
                                · {{ $notification->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}
                            </div>
                        </div>

                        <div class="notif-actions">
                            @if (!empty($notification->data['url']))
                                <a href="{{ $notification->data['url'] }}"
                                   class="detail-btn"
                                   onclick="event.preventDefault(); document.getElementById('open-notif-{{ $notification->id }}').submit();">
                                    Buka Tugas
                                </a>

                                <form id="open-notif-{{ $notification->id }}"
                                      action="{{ route('notifications.read', $notification->id) }}"
                                      method="POST"
                                      style="display:none;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="redirect_to" value="{{ $notification->data['url'] }}">
                                </form>
                            @endif

                            @if (!$notification->read_at)
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="read-btn">Tandai Dibaca</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <h3>Belum Ada Notifikasi</h3>
                        <p>Pengingat tugas baru, pembaruan, dan tenggat akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </main>
</div>
</body>
</html>
