@extends('layouts.admin')

@section('title', 'Detail Mahasiswa - Sistem Informasi Beasiswa GenBI')

@push('styles')

<style>

.profile-card{
    border:none;
    border-radius:22px;
    overflow:hidden;
}

.profile-header{
    background:linear-gradient(135deg,#2563EB,#1D4ED8);
    color:white;
    padding:40px;
}

.profile-avatar{
    width:90px;
    height:90px;
    border-radius:50%;
    background:rgba(255,255,255,.18);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:42px;
    flex-shrink:0;
}

.info-card{
    border:none;
    border-radius:18px;
    box-shadow:0 8px 24px rgba(0,0,0,.05);
    height:100%;
    transition:.25s;
}

.info-card:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 28px rgba(0,0,0,.08);
}

.section-title{
    font-weight:700;
    font-size:1rem;
    margin-bottom:20px;
}

.info-title{
    color:#6B7280;
    font-size:.82rem;
    margin-bottom:5px;
}

.info-value{
    font-weight:600;
    color:#111827;
    font-size:1rem;
}

</style>

@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Detail Mahasiswa
        </h2>

        <p class="text-muted mb-0">
            Informasi lengkap penerima Beasiswa GenBI
        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('mahasiswa.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali

        </a>

        <a href="{{ route('mahasiswa.edit',$mahasiswa) }}"
           class="btn btn-warning">

            <i class="bi bi-pencil-square me-1"></i>
            Edit Mahasiswa

        </a>

    </div>

</div>

<div class="card profile-card shadow-sm mb-4">

    <div class="profile-header">

        <div class="d-flex align-items-center">

            <div class="profile-avatar">

                <i class="bi bi-person-fill"></i>

            </div>

            <div class="ms-4">

                <h2 class="fw-bold mb-1">

                    {{ $mahasiswa->nama }}

                </h2>

                <div class="opacity-75 mb-3">

                    {{ $mahasiswa->nim }}

                </div>

                <div class="d-flex flex-wrap gap-2">

                    <span class="badge bg-light text-primary px-3 py-2">

                        {{ $mahasiswa->program_studi }}

                    </span>

                    <span class="badge bg-light text-success px-3 py-2">

                        Semester {{ $mahasiswa->semester }}

                    </span>

                    <span class="badge bg-light text-dark px-3 py-2">

                        IPK {{ $mahasiswa->ipk }}

                    </span>

                </div>

            </div>

        </div>

    </div>

    <div class="card-body">
<div class="row g-4">

    {{-- DATA PRIBADI --}}
    <div class="col-lg-6">

        <div class="card info-card">

            <div class="card-header bg-white">

                <i class="bi bi-person-vcard me-2 text-primary"></i>

                Data Pribadi

            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="info-title">
                            Tahun GenBI
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa->tahun_genbi }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-title">
                            NIM
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa->nim }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-title">
                            Tempat Lahir
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa->tempat_lahir }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-title">
                            Tanggal Lahir
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa->tanggal_lahir?->format('d F Y') }}
                        </div>

                    </div>

                    <div class="col-12">

                        <div class="info-title">
                            Tempat Bekerja
                        </div>

                        <div class="info-value">

                            {{ $mahasiswa->tempat_bekerja ?: 'Belum Bekerja' }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- AKADEMIK --}}
    <div class="col-lg-6">

        <div class="card info-card">

            <div class="card-header bg-white">

                <i class="bi bi-mortarboard-fill me-2 text-success"></i>

                Informasi Akademik

            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="info-title">
                            Perguruan Tinggi
                        </div>

                        <div class="info-value">

                            {{ $mahasiswa->perguruan_tinggi }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-title">
                            Program Studi
                        </div>

                        <div class="info-value">

                            {{ $mahasiswa->program_studi }}

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="info-title">
                            Semester
                        </div>

                        <div class="info-value">

                            {{ $mahasiswa->semester }}

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="info-title">
                            Jumlah SKS
                        </div>

                        <div class="info-value">

                            {{ $mahasiswa->jumlah_sks }}

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="info-title">
                            TOEFL
                        </div>

                        <div class="info-value">

                            {{ $mahasiswa->toefl }}

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="info-title">
                            IPK
                        </div>

                        <div class="info-value">

                            <span class="badge bg-success fs-6">

                                {{ $mahasiswa->ipk }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="mt-4">
    <div class="card info-card mb-4">

    <div class="card-header bg-white">

        <i class="bi bi-cash-stack me-2 text-warning"></i>

        Informasi Beasiswa

    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-4">

                <div class="info-title">
                    Jenis Beasiswa
                </div>

                <div class="info-value">

                    <span class="badge bg-primary">

                        {{ $mahasiswa->jenis_beasiswa }}

                    </span>

                </div>

            </div>

            <div class="col-md-4">

                <div class="info-title">
                    Pertama Kali Menerima
                </div>

                <div class="info-value">

                    {{ $mahasiswa->pertama_kali_menerima }}

                </div>

            </div>

            <div class="col-md-4">

                <div class="info-title">
                    Sudah Berapa Kali
                </div>

                <div class="info-value">

                    {{ $mahasiswa->sudah_berapa_kali_menerima }}

                </div>

            </div>

            <div class="col-md-6">

                <div class="info-title">
                    Nominal Per Bulan
                </div>

                <div class="info-value text-success">

                    Rp {{ number_format((float)$mahasiswa->nominal_per_bulan,0,',','.') }}

                </div>

            </div>

            <div class="col-md-6">

                <div class="info-title">
                    Nominal Per Semester
                </div>

                <div class="info-value text-success">

                    Rp {{ number_format((float)$mahasiswa->nominal_per_semester,0,',','.') }}

                </div>

            </div>

        </div>

    </div>

</div>

@if($mahasiswa->keterangan)

<div class="card info-card">

    <div class="card-header bg-white">

        <i class="bi bi-chat-left-text me-2 text-secondary"></i>

        Keterangan

    </div>

    <div class="card-body">

        <p class="mb-0">

            {{ $mahasiswa->keterangan }}

        </p>

    </div>

</div>

@endif

</div>

</div>

@endsection