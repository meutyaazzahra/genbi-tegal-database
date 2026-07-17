<?php

namespace App\Http\Controllers;

use App\Imports\MahasiswaImport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    /**
     * Show the Excel import form.
     */
    public function index(): View
    {
        return view('import');
    }

    /**
     * Handle the Excel import upload.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'mimes:xlsx,xls'],
        ]);

        try {

            Excel::import(new MahasiswaImport, $request->file('file'));

            return back()->with('success', 'Data mahasiswa berhasil diimport.');

        } catch (\Throwable $e) {

            return back()->with('error', 'Import gagal. Pastikan file Excel sesuai dengan template.');

        }
    }
}
