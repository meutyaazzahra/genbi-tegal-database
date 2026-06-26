@extends('layouts.admin')

@section('title', 'Dashboard - Sistem Informasi Beasiswa GenBI')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Selamat datang di Sistem Informasi Beasiswa GenBI.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small mb-1">Total Mahasiswa</div>
                        <div class="h3 mb-0">0</div>
                    </div>
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small mb-1">Perguruan Tinggi</div>
                        <div class="h3 mb-0">0</div>
                    </div>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-building fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small mb-1">Rata-rata IPK</div>
                        <div class="h3 mb-0">0.00</div>
                    </div>
                    <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-award fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small mb-1">Rata-rata TOEFL</div>
                        <div class="h3 mb-0">0</div>
                    </div>
                    <div class="rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-graph-up fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            Grafik Mahasiswa per Perguruan Tinggi
        </div>
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-center bg-light border rounded text-muted" style="min-height: 350px;">
                Grafik akan ditampilkan di sini.
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">
            Mahasiswa Terbaru
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Perguruan Tinggi</th>
                            <th>Semester</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Andi Pratama</td>
                            <td>Universitas Indonesia</td>
                            <td>5</td>
                        </tr>
                        <tr>
                            <td>Siti Rahma</td>
                            <td>Institut Teknologi Bandung</td>
                            <td>6</td>
                        </tr>
                        <tr>
                            <td>Budi Santoso</td>
                            <td>Universitas Gadjah Mada</td>
                            <td>4</td>
                        </tr>
                        <tr>
                            <td>Dewi Lestari</td>
                            <td>Universitas Airlangga</td>
                            <td>7</td>
                        </tr>
                        <tr>
                            <td>Rizky Maulana</td>
                            <td>Universitas Padjadjaran</td>
                            <td>5</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
