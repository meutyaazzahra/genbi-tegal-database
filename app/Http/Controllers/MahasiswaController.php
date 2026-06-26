<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of mahasiswa data.
     */
    public function index(): View
    {
        $mahasiswas = Mahasiswa::latest()->paginate(10);

        return view('mahasiswa.index', compact('mahasiswas'));
    }
}
