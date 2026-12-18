
<section class="profile-section">

    <style>
        .profile-section {
            color: #292943;
        }

        .profile-header {
            margin-bottom: 25px;
        }

        .profile-header h2 {
            font-size: 21px;
            font-weight: 750;
            color: #35345f;
            margin-bottom: 8px;
        }

        .profile-header p {
            font-size: 13px;
            color: #85859c;
            line-height: 1.6;
        }

        .profile-form {
            margin-top: 25px;
        }

        .profile-field {
            margin-bottom: 22px;
        }

        .profile-field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #454464;
            margin-bottom: 9px;
        }

        .profile-field input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e5e4f2;
            border-radius: 12px;
            background: #fafaff;
            color: #35345f;
            font-size: 14px;
            transition: .2s;
        }

        .profile-field input:focus {
            outline: none;
            border-color: #8175ed;
            background: white;
            box-shadow: 0 0 0 4px rgba(129, 117, 237, .10);
        }

        .verification-box {
            margin-top: 15px;
            padding: 16px;
            border-radius: 13px;
            background: #fff9e9;
            border: 1px solid #f5e3ae;
        }

        .verification-box p {
            font-size: 13px;
            color: #946b16;
            line-height: 1.6;
        }

        .verification-box button {
            margin-top: 10px;
            border: none;
            background: none;
            color: #8b6411;
            font-weight: 700;
            text-decoration: underline;
            cursor: pointer;
            font-size: 13px;
        }

        .verification-success {
            margin-top: 10px;
            color: #24965a !important;
            font-weight: 600;
        }

        .profile-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 27px;
        }

        .profile-save {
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

        .profile-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(99, 91, 219, .28);
        }

        .profile-updated {
            color: #24965a;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-error {
            color: #dc5252;
            font-size: 12px;
            margin-top: 7px;
        }

        @media (max-width: 600px) {
            .profile-header h2 {
                font-size: 19px;
            }

            .profile-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .profile-save {
                width: 100%;
            }
        }
    </style>

    <header class="profile-header">
        <h2>Informasi Profil</h2>
        <p>Perbarui nama dan alamat email akun PLANORA kamu.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="profile-form">
        @csrf
        @method('patch')

        <div class="profile-field">
            <label for="name">Nama Lengkap</label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            >

            <x-input-error class="profile-error" :messages="$errors->get('name')" />
        </div>

        <div class="profile-field">
            <label for="email">Alamat Email</label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            >

            <x-input-error class="profile-error" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="verification-box">
                    <p>
                        Alamat email kamu belum diverifikasi.
                    </p>

                    <button form="send-verification">
                        Kirim ulang email verifikasi
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="verification-success">
                            Link verifikasi baru berhasil dikirim ke email kamu.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="profile-actions">
            <button type="submit" class="profile-save">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="profile-updated"
                >
                    ✓ Perubahan berhasil disimpan!
                </p>
            @endif
        </div>
    </form>

</section>
