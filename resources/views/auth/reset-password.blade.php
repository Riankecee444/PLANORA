<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi - PLANORA</title>

    <!-- FONT LOGO PLANORA -->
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
                radial-gradient(circle at 10% 15%, rgba(118, 104, 216, 0.20), transparent 30%),
                radial-gradient(circle at 90% 85%, rgba(91, 145, 230, 0.18), transparent 30%),
                linear-gradient(135deg, #edf0ff, #f8f9ff, #e9edff);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            color: #20243a;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 1050px;
            width: 100%;
            min-height: 620px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(47, 53, 100, 0.15);
        }

        .brand-panel {
            background: linear-gradient(145deg, #171d35, #292c59, #514b91);
            color: white;
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            background: #a99eff;
            opacity: 0.15;
            border-radius: 50%;
            right: -140px;
            top: 150px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            background: #6d9bff;
            opacity: 0.10;
            border-radius: 50%;
            left: -100px;
            bottom: -80px;
        }

        /* LOGO PLANORA */
        .logo {
            font-family: 'Bodoni Moda', serif;
            font-size: 27px;
            font-weight: 800;
            font-style: italic;
            letter-spacing: -1.5px;
            position: relative;
            z-index: 1;
            color: #ffffff;
        }

        .logo span {
            font-family: 'Bodoni Moda', serif;
            font-style: italic;
            font-weight: 800;
            color: #ffffff;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .brand-content h1 {
            font-size: 40px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .brand-content h1 span {
            color: #a99eff;
        }

        .brand-content p {
            color: #c4c9df;
            line-height: 1.8;
            font-size: 15px;
            max-width: 350px;
        }

        .brand-footer {
            color: #aeb5d0;
            font-size: 12px;
            position: relative;
            z-index: 1;
        }

        .form-panel {
            padding: 50px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(145deg, #ffffff, #fbfaff);
        }

        .form-panel h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #9296a8;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .field input {
            width: 100%;
            padding: 14px;
            border: 1px solid #e2e4ed;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
            background: #fff;
        }

        .field input:focus {
            border-color: #7668d8;
            box-shadow: 0 0 0 3px rgba(118, 104, 216, 0.12);
        }

        .field input[type="password"]::-ms-reveal,
        .field input[type="password"]::-ms-clear {
            display: none;
        }

        .input-error {
            color: #dc4545;
            font-size: 12px;
            margin-top: 7px;
        }

        .show-password {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #777c90;
            font-size: 12px;
            cursor: pointer;
            margin: 2px 0 22px;
        }

        .show-password input {
            accent-color: #7668d8;
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .reset-button {
            width: 100%;
            border: none;
            padding: 16px;
            background: linear-gradient(135deg, #7668d8, #5b72d6);
            color: white;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 7px 18px rgba(118, 104, 216, 0.22);
        }

        .reset-button:hover {
            background: linear-gradient(135deg, #6254c5, #4e62c2);
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(118, 104, 216, 0.30);
        }

        .back-login {
            text-align: center;
            margin-top: 25px;
            color: #9296a8;
            font-size: 13px;
        }

        a {
            color: #7668d8;
            text-decoration: none;
            font-weight: 700;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 800px) {
            body {
                padding: 18px;
            }

            .container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

            .brand-panel {
                min-height: 230px;
                padding: 30px;
            }

            .brand-content {
                margin-top: 35px;
            }

            .brand-content h1 {
                font-size: 29px;
            }

            .brand-content p {
                font-size: 13px;
            }

            .brand-footer {
                display: none;
            }

            .form-panel {
                padding: 40px 30px;
            }
        }

        @media (max-width: 400px) {
            .form-panel {
                padding: 35px 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <section class="brand-panel">
        <div class="logo">PLAN<span>ORA</span></div>

        <div class="brand-content">
            <h1>Kata Sandi Baru<br><span>Lebih Aman</span></h1>

            <p>
                Perbarui kata sandi untuk melindungi akun PLANORA Anda.
            </p>
        </div>

        <div class="brand-footer">
            © {{ date('Y') }} PLANORA. Hak cipta dilindungi.
        </div>
    </section>

    <section class="form-panel">

        <h2>Atur Ulang Kata Sandi</h2>

        <p class="subtitle">
            Buat kata sandi baru untuk akun Anda.
        </p>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="field">
                <label for="email">Alamat Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    placeholder="Masukkan alamat email"
                    required
                    autofocus
                    autocomplete="username"
                >

                @if ($errors->get('email'))
                    <div class="input-error">
                        @foreach ($errors->get('email') as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="field">
                <label for="password">Kata Sandi Baru</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan kata sandi baru"
                    required
                    autocomplete="new-password"
                >

                @if ($errors->get('password'))
                    <div class="input-error">
                        @foreach ($errors->get('password') as $error)
                            <div>
                                @if ($error === 'The password field is required.')
                                    Kata sandi wajib diisi.
                                @elseif (str_contains($error, 'The password field must be at least'))
                                    Kata sandi minimal 8 karakter.
                                @elseif ($error === 'The password field confirmation does not match.')
                                    Konfirmasi kata sandi tidak cocok.
                                @else
                                    {{ $error }}
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi baru"
                    required
                    autocomplete="new-password"
                >

                @if ($errors->get('password_confirmation'))
                    <div class="input-error">
                        @foreach ($errors->get('password_confirmation') as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            <label class="show-password">
                <input type="checkbox" id="showPassword">
                Lihat Kata Sandi
            </label>

            <button type="submit" class="reset-button">
                Simpan Kata Sandi Baru
            </button>
        </form>

        <div class="back-login">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </div>

    </section>

</div>

<script>
    const showPassword = document.getElementById('showPassword');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password_confirmation');

    showPassword.addEventListener('change', function () {
        const inputType = this.checked ? 'text' : 'password';

        passwordInput.type = inputType;
        confirmPasswordInput.type = inputType;
    });
</script>

</body>
</html>
