<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        NotificationController::syncDeadlineReminders($user);

        $tasks = $user->tasks()->with('category')->latest()->get();

        // STATISTIK TUGAS
        $totalTugas = $tasks->count();
        $tugasSelesai = $tasks->where('status', 'selesai')->count();
        $sedangDikerjakan = $tasks->where('status', 'sedang_dikerjakan')->count();
        $belumMulai = $tasks->where('status', 'belum_mulai')->count();
        $belumSelesai = $totalTugas - $tugasSelesai;

        // TUGAS TERLAMBAT
        $daftarTerlambat = $tasks->filter(function ($task) {
            return $task->due_date
                && $task->due_date->isBefore(today())
                && $task->status !== 'selesai';
        });

        // TUGAS HARI INI
        $daftarHariIni = $tasks->filter(function ($task) {
            return $task->due_date
                && $task->due_date->isSameDay(today())
                && $task->status !== 'selesai';
        });

        // TUGAS BESOK
        $daftarBesok = $tasks->filter(function ($task) {
            return $task->due_date
                && $task->due_date->isSameDay(today()->addDay())
                && $task->status !== 'selesai';
        });

        $terlambat = $daftarTerlambat->count();
        $jumlahHariIni = $daftarHariIni->count();
        $jumlahBesok = $daftarBesok->count();

        // PERSENTASE PROGRES
        $persenSelesai = $totalTugas > 0
            ? round(($tugasSelesai / $totalTugas) * 100)
            : 0;

        $persenDikerjakan = $totalTugas > 0
            ? round(($sedangDikerjakan / $totalTugas) * 100)
            : 0;

        $persenBelumMulai = $totalTugas > 0
            ? round(($belumMulai / $totalTugas) * 100)
            : 0;

        $persenBelumSelesai = $totalTugas > 0
            ? round(($belumSelesai / $totalTugas) * 100)
            : 0;

        $tugasMendesak = $tasks->filter(function ($task) {
            if ($task->status === 'selesai') {
                return false;
            }

            $mendekati = $task->due_date && $task->due_date->lte(today()->addDays(3));
            $penting = $task->priority === 'tinggi';

            return $mendekati || $penting;
        })->sortBy(function ($task) {
            return $task->due_date ? $task->due_date->timestamp : PHP_INT_MAX;
        })->values();

        return view('planora', compact(
            'tasks',
            'tugasMendesak',
            'totalTugas',
            'tugasSelesai',
            'sedangDikerjakan',
            'belumMulai',
            'belumSelesai',
            'terlambat',
            'jumlahHariIni',
            'jumlahBesok',
            'daftarTerlambat',
            'daftarHariIni',
            'daftarBesok',
            'persenSelesai',
            'persenDikerjakan',
            'persenBelumMulai',
            'persenBelumSelesai'
        ));
    }
}
