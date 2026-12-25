<style>
    .planora-confirm-backdrop {
        position: fixed;
        inset: 0;
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(24, 24, 48, 0.36);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .planora-confirm-backdrop.show {
        display: flex;
        animation: planoraModalFade .18s ease forwards;
    }

    .planora-confirm-box {
        width: 100%;
        max-width: 390px;
        background: #ffffff;
        border: 1px solid #ebedf5;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 20px 50px rgba(28, 32, 58, .18);
        animation: planoraModalPop .2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .planora-confirm-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: #fdeff1;
        color: #d14858;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .planora-confirm-icon svg {
        width: 20px;
        height: 20px;
        stroke-width: 2;
    }

    .planora-confirm-title {
        font-size: 16px;
        font-weight: 700;
        color: #1f243d;
        margin-bottom: 6px;
    }

    .planora-confirm-msg {
        font-size: 13px;
        color: #666c85;
        line-height: 1.55;
        margin-bottom: 20px;
        overflow-wrap: anywhere;
    }

    .planora-confirm-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .planora-confirm-cancel {
        padding: 9px 16px;
        border-radius: 10px;
        border: 1px solid #e4e6f0;
        background: #ffffff;
        color: #4b516e;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .15s;
    }

    .planora-confirm-cancel:hover {
        background: #f5f6fb;
    }

    .planora-confirm-ok {
        padding: 9px 18px;
        border-radius: 10px;
        border: none;
        background: #d64556;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .15s;
    }

    .planora-confirm-ok:hover {
        background: #be3747;
    }

    @keyframes planoraModalFade {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes planoraModalPop {
        from {
            opacity: 0;
            transform: scale(0.96) translateY(6px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
</style>

<div class="planora-confirm-backdrop" id="planoraConfirmModal" role="dialog" aria-modal="true" aria-labelledby="planoraConfirmTitle">
    <div class="planora-confirm-box">
        <div class="planora-confirm-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                <path d="M10 11v6"></path>
                <path d="M14 11v6"></path>
            </svg>
        </div>
        <div class="planora-confirm-title" id="planoraConfirmTitle">Konfirmasi Hapus</div>
        <div class="planora-confirm-msg" id="planoraConfirmMsg">Yakin ingin menghapus item ini?</div>
        <div class="planora-confirm-actions">
            <button type="button" class="planora-confirm-cancel" id="planoraConfirmCancel">Batal</button>
            <button type="button" class="planora-confirm-ok" id="planoraConfirmOk">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('planoraConfirmModal');
        const msgEl = document.getElementById('planoraConfirmMsg');
        const cancelBtn = document.getElementById('planoraConfirmCancel');
        const okBtn = document.getElementById('planoraConfirmOk');
        let pendingForm = null;

        function closeModal() {
            if (modal) modal.classList.remove('show');
            pendingForm = null;
        }

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || !form.dataset || !form.dataset.confirm) return;
            if (form.dataset.confirmed === 'true') return;

            e.preventDefault();
            pendingForm = form;
            if (msgEl) msgEl.textContent = form.dataset.confirm;
            if (modal) modal.classList.add('show');
        });

        if (okBtn) {
            okBtn.addEventListener('click', function () {
                if (!pendingForm) return;
                const formToSubmit = pendingForm;
                formToSubmit.dataset.confirmed = 'true';
                closeModal();
                formToSubmit.submit();
            });
        }

        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && modal.classList.contains('show')) {
                closeModal();
            }
        });
    })();
</script>
