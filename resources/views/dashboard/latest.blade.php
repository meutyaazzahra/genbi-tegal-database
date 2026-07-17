{{-- ================= MAHASISWA TERBARU ================= --}}

<div class="card border-0 shadow-sm rounded-4 h-100">

    <div class="card-header bg-white border-0 pt-4 px-4">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h5 class="fw-bold mb-1">
                    Mahasiswa Terbaru
                </h5>

                <small class="text-muted">
                    Data mahasiswa yang terakhir ditambahkan.
                </small>

            </div>

            <a href="{{ route('mahasiswa.index') }}"
               class="btn btn-primary rounded-pill px-3">

                <i class="bi bi-arrow-right-circle me-1"></i>
                Lihat Semua

            </a>

        </div>

    </div>

    <div class="card-body p-0">

        @forelse($mahasiswaTerbaru as $m)

        <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">

            <div class="d-flex align-items-center">

                <div class="rounded-circle bg-primary bg-gradient text-white fw-bold
                            d-flex align-items-center justify-content-center me-3"
                     style="width:52px;height:52px;font-size:18px;">

                    {{ strtoupper(substr($m->nama,0,1)) }}

                </div>

                <div>

                    <div class="fw-bold">
                        {{ $m->nama }}
                    </div>

                    <small class="text-muted">
                        {{ $m->perguruan_tinggi }}
                    </small>

                    <div class="small text-secondary mt-1">
                        Semester {{ $m->semester }}
                        •
                        IPK {{ number_format($m->ipk,2) }}
                    </div>

                </div>

            </div>

            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                GenBI {{ $m->tahun_genbi }}
            </span>

        </div>

        @empty

        <div class="text-center py-5">

            <i class="bi bi-inbox fs-1 text-secondary"></i>

            <p class="text-muted mt-3 mb-0">
                Belum ada data mahasiswa.
            </p>

        </div>

        @endforelse

    </div>

</div>