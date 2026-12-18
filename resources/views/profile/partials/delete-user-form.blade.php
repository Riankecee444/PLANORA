
<section class="delete-account-section">

    <style>
        .delete-account-section {
            color: #292943;
        }

        .delete-header {
            margin-bottom: 23px;
        }

        .delete-header h2 {
            font-size: 21px;
            font-weight: 800;
            color: #dc5252;
            margin-bottom: 9px;
        }

        .delete-header p {
            font-size: 13px;
            color: #85859c;
            line-height: 1.8;
        }

        .delete-warning {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 18px;
            margin-bottom: 23px;
            border: 1px solid #f5dada;
            border-radius: 14px;
            background: linear-gradient(135deg, #fff3f3, #fffafa);
        }

        .warning-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #ffe1e1;
            color: #dc5252;
            font-size: 20px;
            font-weight: 800;
        }

        .warning-content strong {
            display: block;
            color: #bd3838;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .warning-content p {
            color: #ca5555;
            font-size: 12px;
            line-height: 1.7;
        }

        .delete-trigger {
            border: none;
            border-radius: 12px;
            padding: 13px 22px;
            background: linear-gradient(135deg, #e96b6b, #d94343);
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(217, 67, 67, .17);
            transition: .2s;
        }

        .delete-trigger:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(217, 67, 67, .25);
        }

        .delete-modal-title {
            font-size: 19px;
            font-weight: 800;
            color: #35345f;
        }

        .delete-modal-description {
            font-size: 13px;
            line-height: 1.8;
            color: #77768e;
        }

        .delete-password-label {
            font-size: 13px;
            font-weight: 700;
            color: #454464;
        }

        .delete-password-input {
            width: 100%;
            padding: 13px 15px;
            margin-top: 9px;
            border: 1px solid #e5e4f2;
            border-radius: 12px;
            background: #fafaff;
            font-size: 14px;
        }

        .delete-password-input:focus {
            outline: none;
            border-color: #e77b7b;
            box-shadow: 0 0 0 4px rgba(231, 123, 123, .10);
        }

        .delete-error {
            color: #dc5252;
            font-size: 12px;
            margin-top: 7px;
        }

        @media (max-width: 600px) {
            .delete-header h2 {
                font-size: 19px;
            }

            .delete-trigger {
                width: 100%;
            }
        }
    </style>

    <header class="delete-header">
        <h2>Hapus Akun</h2>

        <p>
            Jika akun PLANORA dihapus, seluruh data tugas, proyek, dan informasi akunmu akan ikut terhapus secara permanen. Pastikan kamu sudah mempertimbangkannya sebelum melanjutkan.
        </p>
    </header>

    <div class="delete-warning">
        <div class="warning-icon">!</div>

        <div class="warning-content">
            <strong>Perhatian!</strong>

            <p>
                Tindakan ini tidak dapat dibatalkan setelah akun berhasil dihapus.
            </p>
        </div>
    </div>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="delete-trigger"
    >
        Hapus Akun Saya
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>

        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="mb-5">

                <div class="flex items-center gap-3 mb-4">
                    <div
                        class="flex items-center justify-center rounded-full bg-red-100 text-red-600"
                        style="width: 46px; height: 46px; font-size: 22px; flex-shrink: 0;"
                    >
                        !
                    </div>

                    <h2 class="delete-modal-title">
                        Konfirmasi Penghapusan Akun
                    </h2>
                </div>

                <p class="delete-modal-description">
                    Apakah kamu yakin ingin menghapus akun PLANORA? Semua data akun, tugas, dan proyek akan dihapus secara permanen.
                </p>

            </div>

            <div class="mt-6">
                <label for="password" class="delete-password-label">
                    Masukkan Password untuk Konfirmasi
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    class="delete-password-input"
                    placeholder="Masukkan password akun kamu"
                    autocomplete="current-password"
                >

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="delete-error"
                />
            </div>

            <div class="mt-7 flex flex-wrap justify-end gap-3">

                <x-secondary-button x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <x-danger-button class="rounded-xl px-5 py-3">
                    Ya, Hapus Akun
                </x-danger-button>

            </div>
        </form>

    </x-modal>

</section>
