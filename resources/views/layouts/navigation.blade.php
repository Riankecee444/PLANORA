
<nav x-data="{ open: false }" class="planora-navbar">

    <style>
        .planora-navbar {
            position: relative;
            z-index: 50;
            background: linear-gradient(110deg, #ffffff 0%, #f4f3ff 55%, #edf2ff 100%);
            border-bottom: 1px solid rgba(110, 100, 210, 0.13);
            box-shadow: 0 5px 22px rgba(69, 61, 145, 0.08);
        }

        .planora-logo {
            font-size: 30px;
            font-weight: 850;
            letter-spacing: -1.5px;
            color: #292742;
            text-decoration: none;
            white-space: nowrap;
        }

        .planora-logo span {
            background: linear-gradient(110deg, #7665e8, #438be9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .planora-menu {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .planora-account {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 15px;
            border: 1px solid #e6e3fa;
            border-radius: 14px;
            background: linear-gradient(120deg, #ffffff, #f2f0ff);
            color: #514b80;
            font-weight: 600;
            transition: .2s;
        }

        .planora-account:hover {
            background: linear-gradient(120deg, #eeeaff, #e9f1ff);
            border-color: #c9c2f5;
            color: #6255ca;
        }

        .planora-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: linear-gradient(135deg, #7868e8, #5099ed);
            color: white;
            font-weight: 800;
            font-size: 14px;
        }

        .planora-mobile-button {
            padding: 9px;
            border-radius: 12px;
            color: #6255ca;
            background: #f0eeff;
        }

        .planora-mobile-menu {
            background: linear-gradient(120deg, #ffffff, #f2f3ff);
            border-top: 1px solid #e8e5fa;
        }

        @media (max-width: 640px) {
            .planora-logo {
                font-size: 26px;
            }
        }
    </style>

    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center" style="height: 86px;">

            <!-- LOGO DAN MENU -->
            <div class="flex items-center">

                <div class="shrink-0 flex items-center" style="margin-right: 80px;">
                    <a href="{{ route('dashboard') }}" class="planora-logo">
                        PLAN<span>ORA</span>
                    </a>
                </div>

                <!-- MENU DESKTOP -->
                <div class="hidden sm:flex items-center planora-menu">

                    <x-nav-link :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('tasks.index')"
                        :active="request()->routeIs('tasks.*')">
                        Tugas Saya
                    </x-nav-link>

                    <x-nav-link :href="route('activity-logs.index')"
                        :active="request()->routeIs('activity-logs.*')">
                        Riwayat Aktivitas
                    </x-nav-link>

                </div>
            </div>

            <!-- AKUN DESKTOP -->
            <div class="hidden sm:flex sm:items-center">

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="planora-account">

                            <span class="planora-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>

                            <span>{{ Auth::user()->name }}</span>

                            <svg class="fill-current h-4 w-4"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>

                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Pengaturan Akun
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

            </div>

            <!-- TOMBOL MOBILE -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="planora-mobile-button inline-flex items-center justify-center transition">

                    <svg class="h-7 w-7" stroke="currentColor"
                         fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open}"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': ! open, 'inline-flex': open}"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>
            </div>

        </div>
    </div>

    <!-- NAVIGASI MOBILE -->
    <div :class="{'block': open, 'hidden': ! open}"
         class="planora-mobile-menu hidden sm:hidden">

        <div class="pt-3 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')"
                :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('tasks.index')"
                :active="request()->routeIs('tasks.*')">
                Tugas Saya
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('activity-logs.index')"
                :active="request()->routeIs('activity-logs.*')">
                Riwayat Aktivitas
            </x-responsive-nav-link>

        </div>

        <!-- INFORMASI AKUN MOBILE -->
        <div class="pt-4 pb-3 border-t border-purple-100">

            <div class="px-4">
                <div class="font-semibold text-base text-gray-800">
                    {{ Auth::user()->name }}
                </div>

                <div class="font-medium text-sm text-gray-500">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Pengaturan Akun
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>

        </div>
    </div>

</nav>
