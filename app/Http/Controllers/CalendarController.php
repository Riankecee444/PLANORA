<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Task;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->query('bulan', now()->format('Y-m'));

        try {
            $tanggal = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        } catch (\Exception $e) {
            $tanggal = now()->startOfMonth();
        }

        $awalBulan = $tanggal->copy()->startOfMonth();
        $akhirBulan = $tanggal->copy()->endOfMonth();

        $awalKalender = $awalBulan->copy()->startOfWeek(Carbon::SUNDAY);
        $akhirKalender = $akhirBulan->copy()->endOfWeek(Carbon::SATURDAY);

        $daftarTanggal = [];

        for (
            $hari = $awalKalender->copy();
            $hari->lte($akhirKalender);
            $hari->addDay()
        ) {
            $daftarTanggal[] = $hari->copy();
        }

        $tasks = auth()->user()->tasks()
            ->whereBetween('due_date', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->get()
            ->groupBy(function ($task) {
                return $task->due_date->format('Y-m-d');
            });

        return view('calendar.index', compact(
            'tanggal',
            'daftarTanggal',
            'tasks'
        ));
    }
}
