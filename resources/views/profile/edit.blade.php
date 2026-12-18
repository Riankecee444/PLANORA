
<x-app-layout>

    <x-slot name="header">
        <div class="settings-header">
            <div>
                <div class="settings-breadcrumb">
                    <span>PLANORA</span>
                    <span class="separator">/</span>
                    <span>Pengaturan</span>
                </div>

                <h2>Pengaturan Akun</h2>

                <p>
                    Kelola profil dan keamanan akunmu dalam satu tempat.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="back-button">
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <style>
        .settings-header {
            background:
                radial-gradient(circle at top right, rgba(160, 151, 255, .20), transparent 40%),
                linear-gradient(120deg, #f0efff, #ffffff 85%);
            border: 1px solid #e9e7fb;
            border-radius: 18px;
            padding: 27px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 5px 18px rgba(74, 75, 130, .04);
        }

        .settings-breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 10px;
            color: #8179d9;
            font-size: 12px;
            font-weight: 750;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .settings-breadcrumb .separator {
            color: #c4c0e9;
        }

        .settings-header h2 {
            font-size: 27px;
            font-weight: 800;
            color: #292943;
            line-height: 1.3;
        }

        .settings-header p {
            font-size: 14px;
            color: #85859c;
            margin-top: 7px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 19px;
            border-radius: 11px;
            background: rgba(255, 255, 255, .9);
            border: 1px solid #e7e3fb;
            color: #635bdb;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(99, 91, 219, .07);
            transition: .2s;
        }

        .back-button:hover {
            transform: translateY(-2px);
            background: #f4f2ff;
            box-shadow: 0 7px 16px rgba(99, 91, 219, .13);
        }

        .profile-page {
            min-height: 100vh;
            padding: 35px 20px 60px;
            background:
                radial-gradient(circle at top left, rgba(155, 145, 255, .20), transparent 35%),
                radial-gradient(circle at bottom right, rgba(115, 175, 255, .17), transparent 35%),
                linear-gradient(135deg, #f4f5ff, #eef1fb, #f8f9ff);
        }

        .profile-container {
            width: 100%;
            max-width: 920px;
            margin: 0 auto;
        }

        .profile-card {
            background: rgba(255, 255, 255, .86);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, .95);
            border-radius: 19px;
            padding: 30px;
            margin-bottom: 23px;
            box-shadow: 0 10px 30px rgba(74, 75, 130, .075);
            transition: .2s;
        }

        .profile-card-danger {
            border: 1px solid #f5dddd;
            background: rgba(255, 255, 255, .9);
        }

        @media (max-width: 640px) {
            .settings-header {
                padding: 21px 18px;
                align-items: flex-start;
                flex-direction: column;
            }

            .settings-header h2 {
                font-size: 23px;
            }

            .back-button {
                width: 100%;
                justify-content: center;
            }

            .profile-page {
                padding: 22px 14px 40px;
            }

            .profile-card {
                padding: 21px 17px;
                border-radius: 16px;
            }
        }
    </style>

    <div class="profile-page">
        <div class="profile-container">

            <!-- INFORMASI PROFIL -->
            <div class="profile-card">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- KEAMANAN AKUN -->
            <div class="profile-card">
                @include('profile.partials.update-password-form')
            </div>

            <!-- HAPUS AKUN -->
            <div class="profile-card profile-card-danger">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>

</x-app-layout>
