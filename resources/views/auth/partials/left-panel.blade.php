<div class="h-100 d-flex align-items-center position-relative overflow-hidden bg-white">

    {{-- Background Decoration --}}
    <div class="position-absolute rounded-circle"
         style="
            width:380px;
            height:380px;
            background:#EEF3FF;
            top:-120px;
            left:-120px;
         ">
    </div>

    <div class="position-absolute rounded-circle"
         style="
            width:260px;
            height:260px;
            background:#F4F7FD;
            bottom:-80px;
            right:-80px;
         ">
    </div>

    <div class="container px-5 position-relative">

        {{-- Logo BI --}}
        <div class="mb-5">

            <img src="{{ asset('images/bi.png') }}"
                 alt="Bank Indonesia"
                 class="bi-logo">

        </div>

        {{-- Judul --}}
        <h1 class="display-4 fw-bold text-dark mb-4">

            Sistem Informasi
            <br>
            Digitalisasi Database
            <br>
            Penerima Beasiswa GenBI

        </h1>

        {{-- Deskripsi --}}
        <p class="fs-5 text-secondary mb-5">

            Platform digital untuk mengelola data penerima
            Beasiswa Bank Indonesia secara cepat,
            aman, dan terintegrasi.

        </p>

        {{-- Feature --}}
        <div class="mb-5">

            <div class="d-flex align-items-center mb-3">

                <i class="bi bi-check-circle-fill text-primary fs-5 me-3"></i>

                <span class="fs-5">

                    Manajemen Data Mahasiswa

                </span>

            </div>

            <div class="d-flex align-items-center mb-3">

                <i class="bi bi-check-circle-fill text-primary fs-5 me-3"></i>

                <span class="fs-5">

                    Import & Export Excel

                </span>

            </div>

            <div class="d-flex align-items-center">

                <i class="bi bi-check-circle-fill text-primary fs-5 me-3"></i>

                <span class="fs-5">

                    Dashboard Statistik Interaktif

                </span>

            </div>

        </div>

        {{-- Icon --}}
        <div class="text-center mt-5">

            <div
                class="d-inline-flex align-items-center justify-content-center rounded-circle shadow-lg"
                style="
                    width:170px;
                    height:170px;
                    background:linear-gradient(135deg,#2563EB,#1E40AF);
                ">

                <i class="bi bi-database-fill-gear text-white"
                   style="font-size:72px;"></i>

            </div>

        </div>

        {{-- Footer --}}
        <div class="mt-5">

            <small class="text-muted">

                © {{ date('Y') }}

                <br>

                Kantor Perwakilan Bank Indonesia Tegal

            </small>

        </div>

    </div>

</div>

<style>

.bi-logo{

    width:340px;
    max-width:100%;
    height:auto;

}

</style>