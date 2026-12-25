@if (session('success') || session('status') || $errors->any())
    <style>
        .planora-toast-stack {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 370px;
            width: calc(100% - 32px);
            pointer-events: none;
        }

        .planora-toast {
            pointer-events: auto;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 13px 15px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(226, 224, 245, 0.9);
            box-shadow:
                0 14px 36px rgba(38, 35, 91, 0.12),
                0 2px 8px rgba(38, 35, 91, 0.05);
            color: #1f243d;
            animation: planoraToastSlide .32s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .planora-toast-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .planora-toast.success .planora-toast-icon {
            background: #eaf7f0;
            color: #27945c;
        }

        .planora-toast.error .planora-toast-icon {
            background: #fdeff1;
            color: #d14858;
        }

        .planora-toast-icon svg {
            width: 16px;
            height: 16px;
            stroke-width: 2.4;
        }

        .planora-toast-content {
            flex: 1;
            min-width: 0;
        }

        .planora-toast-title {
            font-size: 12px;
            font-weight: 700;
            color: #1f243d;
            margin-bottom: 2px;
            letter-spacing: 0.1px;
        }

        .planora-toast-msg {
            font-size: 12.5px;
            color: #5e647d;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .planora-toast-close {
            border: none;
            background: transparent;
            color: #9aa0b6;
            width: 24px;
            height: 24px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color .15s, color .15s;
        }

        .planora-toast-close:hover {
            background: #f2f3f9;
            color: #1f243d;
        }

        @keyframes planoraToastSlide {
            from {
                opacity: 0;
                transform: translateY(-8px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>

    <div class="planora-toast-stack" id="planoraToastStack">
        @if (session('success'))
            <div class="planora-toast success" role="status">
                <span class="planora-toast-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </span>
                <div class="planora-toast-content">
                    <div class="planora-toast-title">Berhasil</div>
                    <div class="planora-toast-msg">{{ session('success') }}</div>
                </div>
                <button type="button" class="planora-toast-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
            </div>
        @endif

        @if (session('status'))
            <div class="planora-toast success" role="status">
                <span class="planora-toast-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </span>
                <div class="planora-toast-content">
                    <div class="planora-toast-title">Informasi</div>
                    <div class="planora-toast-msg">{{ session('status') }}</div>
                </div>
                <button type="button" class="planora-toast-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="planora-toast error" role="alert">
                <span class="planora-toast-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                </span>
                <div class="planora-toast-content">
                    <div class="planora-toast-title">Perhatian</div>
                    <div class="planora-toast-msg">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
                <button type="button" class="planora-toast-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
            </div>
        @endif
    </div>

    <script>
        (function () {
            const stack = document.getElementById('planoraToastStack');
            if (!stack) return;
            setTimeout(function () {
                stack.querySelectorAll('.planora-toast').forEach(function (el) {
                    el.style.transition = 'opacity .25s ease, transform .25s ease';
                    el.style.opacity = '0';
                    el.style.transform = 'translateX(12px)';
                    setTimeout(function () { el.remove(); }, 260);
                });
            }, 4000);
        })();
    </script>
@endif
