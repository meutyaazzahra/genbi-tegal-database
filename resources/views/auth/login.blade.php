<x-guest-layout>

<div class="container-fluid p-0">

    <div class="row g-0 min-vh-100">

        {{-- LEFT PANEL --}}
        <div class="col-lg-7 d-none d-lg-flex">

            @include('auth.partials.left-panel')

        </div>

        {{-- RIGHT PANEL --}}
        <div
            class="col-lg-5 col-12 d-flex align-items-center justify-content-center position-relative"
            style="
            background:linear-gradient(135deg,#163A7D,#0F2F69);
            overflow:hidden;
        ">

            {{-- Decoration --}}
            <div class="position-absolute rounded-circle"
                 style="
                    width:320px;
                    height:320px;
                    background:rgba(255,255,255,.06);
                    top:-120px;
                    right:-120px;
                 ">
            </div>

            <div class="position-absolute rounded-circle"
                 style="
                    width:220px;
                    height:220px;
                    background:rgba(255,255,255,.04);
                    bottom:-70px;
                    left:-70px;
                 ">
            </div>

            @include('auth.partials.login-form')

        </div>

    </div>

</div>

</x-guest-layout>