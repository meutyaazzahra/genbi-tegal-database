@extends('layouts.admin')

@section('title','Tambah Mahasiswa - Sistem Informasi Beasiswa GenBI')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Tambah Mahasiswa
        </h2>

        <p class="text-muted mb-0">
            Tambahkan data penerima Beasiswa GenBI.
        </p>

    </div>

    <a href="{{ route('mahasiswa.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-1"></i>

        Kembali

    </a>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <form
            action="{{ route('mahasiswa.store') }}"
            method="POST">

            @csrf

            @include('mahasiswa._form')

            <div class="d-flex justify-content-end gap-2 mt-4">

                <a href="{{ route('mahasiswa.index') }}"
                   class="btn btn-light border">

                    Batal

                </a>

                <button
                    type="submit"
                    class="btn btn-primary px-4">

                    <i class="bi bi-plus-circle me-1"></i>

                    Simpan Mahasiswa

                </button>

            </div>

        </form>

    </div>

</div>

@endsection