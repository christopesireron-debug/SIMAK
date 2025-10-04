<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Monitoring;
use App\Models\PenganggarandanRealisasi;
use App\Models\PerencanaanProgram;
use App\Models\Penganggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // hitung total
        $countPerencanaan = PerencanaanProgram::count();
        $countPenganggaran = Penganggaran::count();
        $countRealisasi = PenganggarandanRealisasi::count();

        // data bulanan perencanaan - pastikan menggunakan tahun berjalan
        $currentYear = date('Y');
        
        // Data perencanaan
        $planningData = PerencanaanProgram::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // monitoring (selesai, berlangsung, terencana)
        $completedData = Monitoring::where('status', 'selesai')
            ->whereYear('created_at', $currentYear)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $ongoingData = Monitoring::where('status', 'berlangsung')
            ->whereYear('created_at', $currentYear)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $plannedData = Monitoring::where('status', 'terencana')
            ->whereYear('created_at', $currentYear)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // data bulanan penganggaran
        $penganggaranData = Penganggaran::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // data bulanan realisasi
        $realisasiData = PenganggarandanRealisasi::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // array final
        $monthlyPlanning = [];
        $monthlyCompleted = [];
        $monthlyOngoing = [];
        $monthlyPlanned = [];
        $monthlyPenganggaran = [];
        $monthlyRealisasi = [];

        for ($i = 1; $i <= 12; $i++) {
            $monthlyPlanning[] = $planningData[$i] ?? 0;
            $monthlyCompleted[] = $completedData[$i] ?? 0;
            $monthlyOngoing[] = $ongoingData[$i] ?? 0;
            $monthlyPlanned[] = $plannedData[$i] ?? 0;
            $monthlyPenganggaran[] = $penganggaranData[$i] ?? 0;
            $monthlyRealisasi[] = $realisasiData[$i] ?? 0;
        }

        return view('admin.dashboard', compact(
            'countPerencanaan',
            'countPenganggaran',
            'countRealisasi',
            'monthlyPlanning',
            'monthlyCompleted',
            'monthlyOngoing',
            'monthlyPlanned',
            'monthlyPenganggaran',
            'monthlyRealisasi'
        ));
    }
}