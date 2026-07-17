@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Profil Administrator</h2>
        <p class="text-muted mb-0">
            Kelola informasi akun administrator.
        </p>
    </div>

    <a href="{{ route('dashboard') }}"
       class="btn btn-outline-secondary rounded-pill">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>

</div>

<div class="row g-4">

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center p-5">

                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:110px;height:110px;font-size:40px;font-weight:700;">

                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                </div>

                <h4 class="fw-bold mb-1">
                    {{ Auth::user()->name }}
                </h4>

                <p class="text-muted mb-4">
                    Administrator
                </p>

                <div class="text-start">

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Email
                        </small>

                        <strong>
                            {{ Auth::user()->email }}
                        </strong>

                    </div>

                    <div>

                        <small class="text-muted d-block">
                            Bergabung
                        </small>

                        <strong>
                            {{ Auth::user()->created_at->format('d F Y') }}
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                @include('profile.partials.update-profile-information-form')

            </div>

        </div>

    </div>

</div>

@endsection