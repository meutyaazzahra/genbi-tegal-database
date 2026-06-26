@extends('layouts.admin')

@section('title', 'Data Mahasiswa - Sistem Informasi Beasiswa GenBI')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Data Mahasiswa</h1>
            <p class="text-muted mb-0">Daftar penerima Beasiswa GenBI.</p>
        </div>

        <a href="#" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Data
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form class="row g-2 mb-3" action="{{ route('mahasiswa.index') }}" method="GET">
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="search" class="visually-hidden">Search</label>
                    <input type="search" class="form-control" id="search" name="search" placeholder="Cari nama atau NIM">
                </div>
                <div class="col-12 col-md-auto">
                    <button type="button" class="btn btn-outline-secondary">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tahun GenBI</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Perguruan Tinggi</th>
                            <th>Program Studi</th>
                            <th>Semester</th>
                            <th>IPK</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswas as $mahasiswa)
                            <tr>
                                <td>{{ $mahasiswa->tahun_genbi }}</td>
                                <td>{{ $mahasiswa->nama }}</td>
                                <td>{{ $mahasiswa->nim }}</td>
                                <td>{{ $mahasiswa->perguruan_tinggi }}</td>
                                <td>{{ $mahasiswa->program_studi }}</td>
                                <td>{{ $mahasiswa->semester }}</td>
                                <td>{{ $mahasiswa->ipk }}</td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Aksi data mahasiswa">
                                        <a href="#" class="btn btn-outline-info">Detail</a>
                                        <a href="#" class="btn btn-outline-warning">Edit</a>
                                        <button type="button" class="btn btn-outline-danger">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $mahasiswas->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
