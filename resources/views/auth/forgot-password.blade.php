
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - PLANORA</title>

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
            max-width: 1000px;
            width: 100%;
            min-height: 550px;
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

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
        }

        .logo span {
            color: #a99eff;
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
        }

        .form-panel {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(145deg, #ffffff, #fbfaff);
        }

        .icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0edff;
            color: #7668d8;
            border-radius: 15px;
            font-size: 25px;
            margin-bottom: 25px;
        }

        .form-panel h2 {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #9296a8;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .field {
            margin-bottom: 22px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .field input {
            width: 100%;
            padding: 15px;
            border: 1px solid #e2e4ed;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
            background: white;
        }

        .field input:focus {
            border-color: #7668d8;
            box-shadow: 0 0 0 3px rgba(118, 104, 216, 0.12);
        }

        .input-error {
            color: #dc4545;
            font-size: 12px;
            margin-top: 7px;
        }

        .session-status {
            background: #eefaf2;
            color: #25834d;
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.6;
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
            <h1>Jangan Khawatir<br><span>Akun Anda Aman</span></h1>

            <p>
                Lupa kata sandi bukan masalah
                Ikuti langkah pemulihan untuk mendapatkan
                kembali akses ke ruang kerja PLANORA Anda
            </p>
        </div>

        <div class="brand-footer">
            © {{ date('Y') }} PLANORA. Hak cipta dilindungi.
        </div>
    </section>

    <section class="form-panel">

        <h2>Lupa Kata Sandi?</h2>

        <p class="subtitle">
            Masukkan alamat email yang terdaftar.
            Kami akan mengirimkan tautan untuk membuat
            kata sandi baru.
        </p>

        <x-auth-session-status class="session-status"
            :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="field">
                <label for="email">Alamat Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email terdaftar"
                    required
                    autofocus
                    autocomplete="username"
                >

                @if ($errors->get('email'))
                    <div class="input-error">
                        @foreach ($errors->get('email') as $error)
                            <div>
                                @if ($error === 'We can\'t find a user with that email address.')
                                    Email tersebut tidak terdaftar.
                                @else
                                    {{ $error }}
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <button type="submit" class="reset-button">
                Kirim Tautan Reset Kata Sandi
            </button>
        </form>

        <div class="back-login">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </div>

    </section>

</div>

</body>
</html>
