{{-- ================= HERO ================= --}}
<div class="row mb-4">

    <div class="col-12">

        <div class="card border-0 shadow-lg overflow-hidden"
            style="
                border-radius:24px;
                background: linear-gradient(
                135deg,
                #0F2F6F,
                #173F8A
            );
            ">

            <div class="card-body p-5">

                <div class="row align-items-center">

                    <div class="col-lg-8">

                        <div class="d-flex flex-wrap gap-2 mb-3">

                            <span class="badge rounded-pill bg-white text-primary px-3 py-2">
                                Dashboard Administrator
                            </span>

                            <span class="badge rounded-pill bg-white bg-opacity-25 text-white px-3 py-2">
                                <i class="bi bi-clock me-1"></i>
                                <span id="currentTime"></span>
                            </span>

                        </div>

                        <h2 class="fw-bold text-white mb-2">
                            Halo, {{ Auth::user()->name }} 👋
                        </h2>

                        <p class="text-white-50 mb-4">
                            Kelola data penerima Beasiswa GenBI, pantau statistik,
                            serta lakukan proses import dan export data melalui dashboard ini.
                        </p>

                        <div class="mt-4">

                            <span class="badge rounded-pill bg-white bg-opacity-25 text-white px-3 py-2">

                                <i class="bi bi-check-circle-fill text-success me-2"></i>

                                Status Sistem :
                                <strong>Online</strong>

                            </span>

                        </div>

                    </div>

                    <div class="col-lg-4 text-center d-none d-lg-block">

                        <div
                            class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                            style="
                                width:180px;
                                height:180px;
                                background:rgba(255,255,255,.10);
                                backdrop-filter:blur(10px);
                            ">

                            <i class="bi bi-bar-chart-line-fill text-white"
                               style="font-size:70px;"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>