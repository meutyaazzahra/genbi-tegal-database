{{-- ================= KPI ================= --}}
<div class="row g-4 mb-4">

    {{-- Total Mahasiswa --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center p-4">

                <div>
                    <small class="text-muted text-uppercase fw-semibold">
                        Total Mahasiswa
                    </small>

                    <h2 class="fw-bold mb-0 mt-2">
                        {{ $totalMahasiswa }}
                    </h2>
                </div>

                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                    style="width:65px;height:65px;">
                    <i class="bi bi-people-fill text-primary fs-3"></i>
                </div>

            </div>
        </div>
    </div>

   {{-- Perguruan Tinggi --}} 
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center p-4">

                <div>
                    <small class="text-muted text-uppercase fw-semibold">
                        Perguruan Tinggi
                    </small>

                    <h2 class="fw-bold mb-0 mt-2">
                        {{ $totalPerguruan }}
                    </h2>
                </div>

                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                    style="width:65px;height:65px;">
                    <i class="bi bi-building text-success fs-3"></i>
                </div>

            </div>
        </div>
    </div>

    {{-- IPK --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center p-4">

                <div>
                    <small class="text-muted text-uppercase fw-semibold">
                        Rata-rata IPK
                    </small>

                    <h2 class="fw-bold mb-0 mt-2">
                        {{ number_format($rataIpk,2) }}
                    </h2>
                </div>

                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center"
                    style="width:65px;height:65px;">
                    <i class="bi bi-award-fill text-warning fs-3"></i>
                </div>

            </div>
        </div>
    </div>

    {{-- TOEFL --}}
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center p-4">

                        <div>
                            <small class="text-muted text-uppercase fw-semibold">
                                Rata-rata TOEFL
                            </small>

                            <h2 class="fw-bold mb-0 mt-2">
                                {{ round($rataToefl) }}
                            </h2>
                        </div>

                        <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center"
                            style="width:65px;height:65px;">
                            <i class="bi bi-translate text-info fs-3"></i>
                        </div>

                    </div>
                </div>
            </div>

        </div>
