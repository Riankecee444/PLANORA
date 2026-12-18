
<section class="password-section">

    <style>
        .password-section {
            color: #292943;
        }

        .password-header {
            margin-bottom: 25px;
        }

        .password-header h2 {
            font-size: 21px;
            font-weight: 750;
            color: #35345f;
            margin-bottom: 8px;
        }

        .password-header p {
            font-size: 13px;
            color: #85859c;
            line-height: 1.6;
        }

        .password-field {
            margin-bottom: 22px;
        }

        .password-field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #454464;
            margin-bottom: 9px;
        }

        .password-field input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e5e4f2;
            border-radius: 12px;
            background: #fafaff;
            color: #35345f;
            font-size: 14px;
            transition: .2s;
        }

        .password-field input:focus {
            outline: none;
            border-color: #8175ed;
            background: white;
            box-shadow: 0 0 0 4px rgba(129, 117, 237, .10);
        }

        .password-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 27px;
        }

        .password-save {
            border: none;
            border-radius: 12px;
            padding: 13px 23px;
            color: white;
            font-size: 13px;
            font-weight: 700;
            background: linear-gradient(135deg, #8175ed, #6255d8);
            box-shadow: 0 6px 15px rgba(99, 91, 219, .20);
            cursor: pointer;
            transition: .2s;
        }

        .password-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(99, 91, 219, .28);
        }

        .password-success {
            color: #24965a;
            font-size: 13px;
            font-weight: 600;
        }

        .password-error {
            color: #dc5252;
            font-size: 12px;
            margin-top: 7px;
        }

        @media (max-width: 600px) {
            .password-header h2 {
                font-size: 19px;
            }

            .password-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .password-save {
                width: 100%;
            }
        }
    </style>

    <header class="password-header">
        <h2>Keamanan Akun</h2>
        <p>
            Perbarui password secara berkala untuk menjaga keamanan akun PLANORA kamu.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <!-- PASSWORD LAMA -->
        <div class="password-field">
            <label for="update_password_current_password">
                Password Saat Ini
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="password-error"
            />
        </div>

        <!-- PASSWORD BARU -->
        <div class="password-field">
            <label for="update_password_password">
                Password Baru
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="password-error"
            />
        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div class="password-field">
            <label for="update_password_password_confirmation">
                Konfirmasi Password Baru
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="password-error"
            />
        </div>

        <!-- TOMBOL SIMPAN -->
        <div class="password-actions">
            <button type="submit" class="password-save">
                Perbarui Password
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="password-success"
                >
                    ✓ Password berhasil diperbarui!
                </p>
            @endif
        </div>

    </form>

</section>
