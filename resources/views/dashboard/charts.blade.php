 {{-- ================= CHART ================= --}}
        <div class="row g-4 mb-4">

            {{-- BAR CHART --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4 h-100">

                    <div class="card-header bg-white border-0 pt-4 px-4">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <h5 class="fw-bold mb-1">
                                    Mahasiswa per Perguruan Tinggi
                                </h5>

                                <small class="text-muted">
                                    Distribusi penerima Beasiswa GenBI berdasarkan perguruan tinggi.
                                </small>

                            </div>

                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:48px;height:48px;background:#EAF1FF;">

                                <i class="bi bi-bar-chart-fill" style="color:#183A78;"></i>

                            </div>

                        </div>

                    </div>

                    <div class="card-body px-4 pb-4">

                        <div style="height:360px">

                            <canvas id="kampusChart"></canvas>

                        </div>

                    </div>

                </div>

            </div>



       {{-- PIE CHART --}}
<div class="col-lg-4">

    <div class="card border-0 shadow-sm rounded-4 h-100">

        <div class="card-header bg-white border-0 pt-4 px-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-1">
                        Jenis Beasiswa
                    </h5>

                    <small class="text-muted">
                        Komposisi berdasarkan jenis beasiswa.
                    </small>

                </div>

                <div class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width:48px;height:48px;background:#EAF1FF;">

                    <i class="bi bi-pie-chart-fill" style="color:#183A78;"></i>

                </div>

            </div>

        </div>

        <div class="card-body d-flex align-items-center justify-content-center px-4 pb-4">

            <div style="width:100%;max-width:320px;">

                <canvas id="beasiswaChart"></canvas>

            </div>

        </div>

    </div>

</div>

</div>


{{-- ================= LINE CHART ================= --}}
<div class="row mb-4">

    <div class="col-12">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white border-0 pt-4 px-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="fw-bold mb-1">
                            Tren Mahasiswa GenBI
                        </h5>

                        <small class="text-muted">
                            Jumlah mahasiswa penerima berdasarkan tahun GenBI.
                        </small>

                    </div>

                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;background:#EAF1FF;">

                        <i class="bi bi-graph-up-arrow" style="color:#183A78;"></i>

                    </div>

                </div>

            </div>

            <div class="card-body px-4 pb-4">

                <div style="height:320px;">

                    <canvas id="tahunChart"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>