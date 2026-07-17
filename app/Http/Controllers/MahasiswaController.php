<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Traits\ActivityLogger;

class MahasiswaController extends Controller
{
    use ActivityLogger;
    /**
     * Display a listing of mahasiswa data.
     */
    public function index(Request $request): View
{
    $query = Mahasiswa::query();

    // Sorting
    $allowedSort = [
        'nama',
        'nim',
        'semester',
        'ipk',
        'tahun_genbi',
        'perguruan_tinggi',
        'program_studi',
    ];

    $sort = $request->get('sort', 'nama');
    $direction = $request->get('direction', 'asc');

    if (! in_array($sort, $allowedSort)) {
        $sort = 'nama';
    }

    if (! in_array($direction, ['asc', 'desc'])) {
        $direction = 'asc';
    }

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

    // Filter Tahun GenBI
    if ($request->filled('tahun_genbi')) {
        $query->where('tahun_genbi', $request->tahun_genbi);
    }

    // Filter Perguruan Tinggi
    if ($request->filled('perguruan_tinggi')) {
        $query->where('perguruan_tinggi', $request->perguruan_tinggi);
    }

    $mahasiswas = $query
        ->orderBy($sort, $direction)
        ->paginate(10)
        ->withQueryString();

    $tahun = Mahasiswa::select('tahun_genbi')
        ->distinct()
        ->orderByDesc('tahun_genbi')
        ->pluck('tahun_genbi');

    $perguruan = Mahasiswa::select('perguruan_tinggi')
        ->distinct()
        ->orderBy('perguruan_tinggi')
        ->pluck('perguruan_tinggi');

    return view('mahasiswa.index', [
        'mahasiswas' => $mahasiswas,
        'search' => $request->search,
        'tahun' => $tahun,
        'perguruan' => $perguruan,
        'sort' => $sort,
        'direction' => $direction,
    ]);
}
    /**
     * Show the form for creating a new mahasiswa.
    */
    public function create(): View
    {
    return view('mahasiswa.create');
    }

    /**
     * Store a newly created mahasiswa in storage.
    */
public function store(Request $request): RedirectResponse
{
    $data = $this->validatedData($request);

    // Hilangkan titik dan koma dari nominal
    $data['nominal_per_bulan'] = str_replace(['.', ','], '', $data['nominal_per_bulan']);
    $data['nominal_per_semester'] = str_replace(['.', ','], '', $data['nominal_per_semester']);

    $mahasiswa = Mahasiswa::create($data);

$this->logActivity(
    'create',
    'mahasiswa',
    'Menambahkan mahasiswa: ' . $mahasiswa->nama
);

    return redirect()
        ->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil ditambahkan.');
}

    /**
     * Display the specified mahasiswa.
     */
    public function show(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified mahasiswa.
     */
    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified mahasiswa in storage.
    */
public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
{
    // kirim object mahasiswa ke validasi
    $data = $this->validatedData($request, $mahasiswa);

    $data['nominal_per_bulan'] = str_replace(['.', ','], '', $data['nominal_per_bulan']);
    $data['nominal_per_semester'] = str_replace(['.', ','], '', $data['nominal_per_semester']);

    $mahasiswa->update($data);
    $this->logActivity(
    'update',
    'mahasiswa',
    'Mengubah data mahasiswa: ' . $mahasiswa->nama
);

    return redirect()
        ->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil diperbarui.');
}

    /**
     * Remove the specified mahasiswa from storage.
     */
    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $this->logActivity(
        'delete',
        'mahasiswa',
        'Menghapus mahasiswa: ' . $mahasiswa->nama
    );
        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    /**
     * Validate mahasiswa form input.
     */
    private function validatedData(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        $request->merge([
    'nominal_per_bulan' => str_replace('.', '', $request->nominal_per_bulan),
    'nominal_per_semester' => str_replace('.', '', $request->nominal_per_semester),
]);
        return $request->validate([
            'tahun_genbi' => ['required', 'integer', 'digits:4'],
            'nama' => ['required', 'string', 'max:255'],
            'perguruan_tinggi' => ['required', 'string', 'max:255'],
            'nim' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa),
            ],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'program_studi' => ['required', 'string', 'max:255'],
            'ipk' => ['required', 'numeric', 'between:0,4.00'],
            'toefl' => ['required', 'integer', 'min:0'],
            'semester' => ['required', 'integer', 'min:1'],
            'jumlah_sks' => ['required', 'integer', 'min:0'],
            'pertama_kali_menerima' => ['required', 'string', 'max:255'],
            'sudah_berapa_kali_menerima' => ['required', 'integer', 'min:0'],
            'jenis_beasiswa' => ['required', 'string', 'max:100'],
            'nominal_per_bulan' => ['required', 'numeric', 'min:0'],
            'nominal_per_semester' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'tempat_bekerja' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
