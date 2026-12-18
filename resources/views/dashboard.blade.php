
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dasbor PLANORA
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Selamat datang kembali di ruang kerja Anda.
            </p>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Sambutan -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h1 class="text-2xl font-bold text-gray-800">
                    Halo, {{ Auth::user()->name }}!
                </h1>

                <p class="text-gray-500 mt-2">
                    Siap menyelesaikan pekerjaan hari ini?
                    Mari atur aktivitas Anda bersama PLANORA.
                </p>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">Total Tugas</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">24</h3>
                    <p class="text-xs text-gray-400 mt-2">Seluruh tugas Anda</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">Tugas Selesai</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">16</h3>
                    <p class="text-xs text-gray-400 mt-2">Berhasil diselesaikan</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">Sedang Dikerjakan</p>
                    <h3 class="text-3xl font-bold text-blue-600 mt-2">05</h3>
                    <p class="text-xs text-gray-400 mt-2">Dalam proses pengerjaan</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">Terlambat</p>
                    <h3 class="text-3xl font-bold text-red-600 mt-2">03</h3>
                    <p class="text-xs text-gray-400 mt-2">Melewati tanggal tenggat</p>
                </div>

            </div>

            <!-- Bagian Tugas -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="font-bold text-lg text-gray-800">
                            Tugas Terbaru
                        </h3>

                        <a href="{{ route('tasks.index') }}"
                           class="text-sm text-indigo-600 hover:text-indigo-800">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="border-b py-4">
                        <h4 class="font-semibold text-gray-800">
                            Menyelesaikan Laporan Proyek
                        </h4>
                        <p class="text-sm text-gray-500 mt-1">
                            Tenggat: 20 Desember 2026
                        </p>
                        <span class="text-xs text-blue-600">
                            Sedang Dikerjakan
                        </span>
                    </div>

                    <div class="border-b py-4">
                        <h4 class="font-semibold text-gray-800">
                            Rapat Tim Mingguan
                        </h4>
                        <p class="text-sm text-gray-500 mt-1">
                            Tenggat: 21 Desember 2026
                        </p>
                        <span class="text-xs text-yellow-600">
                            Belum Dimulai
                        </span>
                    </div>

                    <div class="py-4">
                        <h4 class="font-semibold text-gray-800">
                            Meninjau Hasil Pekerjaan
                        </h4>
                        <p class="text-sm text-gray-500 mt-1">
                            Tenggat: 22 Desember 2026
                        </p>
                        <span class="text-xs text-green-600">
                            Selesai
                        </span>
                    </div>

                </div>

                <!-- Progress -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-bold text-lg text-gray-800 mb-5">
                        Progres Tugas
                    </h3>

                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-500">Penyelesaian</span>
                        <span class="font-bold text-gray-800">67%</span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-indigo-600 h-3 rounded-full"
                             style="width: 67%">
                        </div>
                    </div>

                    <p class="text-sm text-gray-500 mt-5">
                        Anda telah menyelesaikan 16 dari 24 tugas.
                        Terus pertahankan produktivitas Anda!
                    </p>

                    <a href="{{ route('tasks.index') }}"
                       class="block text-center mt-6 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg text-sm font-semibold">
                        Kelola Tugas
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
