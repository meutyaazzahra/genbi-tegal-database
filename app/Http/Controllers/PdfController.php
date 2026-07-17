<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function export(Request $request)
    {
        $query = Mahasiswa::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('perguruan_tinggi', 'like', "%{$search}%")
                  ->orWhere('program_studi', 'like', "%{$search}%");
            });
        }

        // Filter Tahun
        if ($request->filled('tahun_genbi')) {
            $query->where('tahun_genbi', $request->tahun_genbi);
        }

        // Filter PT
        if ($request->filled('perguruan_tinggi')) {
            $query->where('perguruan_tinggi', $request->perguruan_tinggi);
        }

        // Sorting
        $sort = $request->get('sort', 'nama');
        $direction = $request->get('direction', 'asc');

        $mahasiswas = $query
            ->orderBy($sort, $direction)
            ->get();

        $pdf = Pdf::loadView('pdf.mahasiswa', [
    'mahasiswas'   => $mahasiswas,
    'tanggalCetak' => now()->translatedFormat('d F Y H:i'),
    'totalData'    => $mahasiswas->count(),
    'search'       => $request->search,
    'tahun'        => $request->tahun_genbi,
    'perguruan'    => $request->perguruan_tinggi,
    'sort'         => $sort,
    'direction'    => $direction,
]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_GenBI_'.date('Y-m-d').'.pdf');
    }
}