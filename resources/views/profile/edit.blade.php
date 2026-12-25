<x-app-layout>

    <style>
        .profile-page {
            min-height: 100vh;
            padding: 32px 38px 56px;
            background: transparent;
        }

        .profile-container {
            width: 100%;
            max-width: 1160px;
            margin: 0 auto;
        }

        .profile-header {
            margin-bottom: 24px;
        }

        .profile-header h1 {
            font-size: 26px;
            font-weight: 700;
            color: #1f243d;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }

        .profile-header p {
            font-size: 13px;
            color: #798099;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
            align-items: start;
        }

        .profile-card {
            background: #ffffff;
            border: 1px solid #ebedf5;
            border-radius: 14px;
            padding: 24px 26px;
            box-shadow: 0 2px 10px rgba(28, 32, 58, .025);
        }

        .profile-card header h2 {
            font-size: 16px;
            font-weight: 700;
            color: #1f243d;
        }

        .profile-card header p {
            font-size: 12.5px;
            color: #798099;
            margin-top: 4px;
            line-height: 1.5;
        }

        .profile-card label {
            font-size: 12px;
            font-weight: 600;
            color: #3a3f5c;
        }

        .profile-card input[type="text"],
        .profile-card input[type="email"],
        .profile-card input[type="password"] {
            border-radius: 10px;
            border-color: #e4e6f0;
            font-size: 13px;
            padding: 10px 13px;
            box-shadow: none;
        }

        .profile-card input[type="text"]:focus,
        .profile-card input[type="email"]:focus,
        .profile-card input[type="password"]:focus {
            border-color: #6658c9;
            --tw-ring-color: rgba(102, 88, 201, 0.15);
        }

        .profile-card button[type="submit"]:not(.bg-red-600) {
            background: linear-gradient(135deg, #6658c9, #5b72d6);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;
            padding: 10px 18px;
            text-transform: none;
            box-shadow: 0 4px 12px rgba(102, 88, 201, .20);
        }

        .profile-card button[type="submit"]:not(.bg-red-600):hover {
            background: linear-gradient(135deg, #5a4cb8, #4f64c4);
        }

        .profile-card-danger {
            border-color: #f3dce0;
            background: #ffffff;
        }

        .profile-card-danger button.bg-red-600 {
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.2px;
            padding: 10px 18px;
            text-transform: none;
        }

        @media (max-width: 900px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .profile-page {
                padding: 20px 16px 40px;
            }

            .profile-card {
                padding: 20px;
            }
        }
    </style>

    <div class="profile-page">
        <div class="profile-container">

            <div class="profile-header">
                <h1>Pengaturan Akun</h1>
                <p>Kelola informasi profil, kata sandi, dan keamanan akun Anda.</p>
            </div>

            <div class="profile-grid">
                <!-- INFORMASI PROFIL -->
                <div class="profile-card">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <!-- KEAMANAN AKUN -->
                <div class="profile-card">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- HAPUS AKUN -->
            <div class="profile-card profile-card-danger">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>

</x-app-layout>
