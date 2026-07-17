<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================
        // CARD STATISTIK
        // ==========================

        $totalMahasiswa = Mahasiswa::count();

        $totalPerguruan = Mahasiswa::distinct('perguruan_tinggi')
            ->count('perguruan_tinggi');

        $rataIpk = round(Mahasiswa::avg('ipk') ?? 0, 2);

        $rataToefl = round(Mahasiswa::avg('toefl') ?? 0);

        $rataSemester = round(Mahasiswa::avg('semester') ?? 0, 1);

        $totalNominal = Mahasiswa::sum('nominal_per_bulan');

        $tahunAktif = Mahasiswa::max('tahun_genbi');


        // ==========================
        // BAR CHART
        // Mahasiswa per Perguruan Tinggi
        // ==========================

        $chartPerguruan = Mahasiswa::select(
                'perguruan_tinggi',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('perguruan_tinggi')
            ->orderByDesc('total')
            ->get();


        // ==========================
        // PIE CHART
        // Jenis Beasiswa
        // ==========================

        $chartBeasiswa = Mahasiswa::select(
                'jenis_beasiswa',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('jenis_beasiswa')
            ->get();


        // ==========================
        // LINE CHART
        // Tahun GenBI
        // ==========================

        $chartTahun = Mahasiswa::select(
                'tahun_genbi',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tahun_genbi')
            ->orderBy('tahun_genbi')
            ->get();


        // ==========================
        // MAHASISWA TERBARU
        // ==========================

        $mahasiswaTerbaru = Mahasiswa::latest()
            ->take(5)
            ->get();
        // ==========================
        // AKTIVITAS TERBARU
        // ==========================

            $activities = ActivityLog::latest()
                ->take(3)
                ->get();

        return view('dashboard', compact(
            'totalMahasiswa',
            'totalPerguruan',
            'rataIpk',
            'rataToefl',
            'rataSemester',
            'totalNominal',
            'tahunAktif',
            'chartPerguruan',
            'chartBeasiswa',
            'chartTahun',
            'mahasiswaTerbaru',
            'activities'
        ));
    }
}