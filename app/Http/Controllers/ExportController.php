<?php

namespace App\Http\Controllers;

use App\Exports\MahasiswaExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function export(Request $request)
    {
        return Excel::download(
            new MahasiswaExport($request),
            'Data_Mahasiswa_GenBI_' . date('Y-m-d') . '.xlsx'
        );
    }
}