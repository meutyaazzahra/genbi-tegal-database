@extends('layouts.admin')

@section('title', 'Data Mahasiswa - Sistem Informasi Beasiswa GenBI')
@push('styles')

<style>

.action-btn{
    width:40px;
    height:40px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:.25s;
    border:1px solid transparent;
}

.action-btn i{
    font-size:16px;
}

.action-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(0,0,0,.12);
}

.btn-detail{
    background:#EFF6FF;
    color:#2563EB;
}

.btn-detail:hover{
    background:#2563EB;
    color:white;
}

.btn-edit{
    background:#FEF3C7;
    color:#D97706;
}

.btn-edit:hover{
    background:#F59E0B;
    color:white;
}

.btn-delete{
    background:#FEE2E2;
    color:#DC2626;
}

.btn-delete:hover{
    background:#DC2626;
    color:white;
}

<div class="card-header bg-white border-0 py-3">

    <div class="d-flex justify-content-between align-items-center">

        <div>

            <h5 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>
                Daftar Mahasiswa
            </h5>

            <small class="text-muted">
                Kelola seluruh data penerima Beasiswa GenBI
            </small>

        </div>

        <span class="badge bg-primary-subtle text-primary fs-6">
            {{ $mahasiswas->total() }} Data
        </span>

    </div>

</div>
.table{
    margin-bottom:0;
}

.table thead th{
    background:#F8FAFC !important;
    color:#374151;
    font-weight:700;
    font-size:.93rem;
    border-bottom:2px solid #E5E7EB;
    padding:16px;
    white-space:nowrap;
}

.table tbody td{
    padding:16px;
    vertical-align:middle;
    border-color:#F1F5F9;
}

.table tbody tr{
    transition:.2s;
}

.table tbody tr:hover{
    background:#EFF6FF;
}

.table tbody tr:last-child td{
    border-bottom:none;
}

</style>

@endpush
@section('content')

@php
    function nextDirection($column, $sort, $direction)
    {
        return ($sort == $column && $direction == 'asc') ? 'desc' : 'asc';
    }

    function sortIcon($column, $sort, $direction)
    {
        if ($sort != $column) {
            return '↕';
        }

        return $direction == 'asc' ? '↑' : '↓';
    }
@endphp

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Data Mahasiswa</h1>
        <p class="text-muted mb-0">Daftar penerima Beasiswa GenBI.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">

    <a href="{{ route('export', request()->query()) }}"
       class="btn btn-success">
        <i class="bi bi-file-earmark-excel me-1"></i>
        Export Excel
    </a>

    <a href="{{ route('mahasiswa.pdf', request()->query()) }}"
       class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf me-1"></i>
        Export PDF
    </a>

    <a href="{{ route('mahasiswa.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Mahasiswa
    </a>

</div>
</div>

<form method="GET"
      action="{{ route('mahasiswa.index') }}"
      class="row g-3 align-items-end mb-4">

    <div class="col-lg-4 col-md-12">
        <input
            type="text"
            name="search"
            class="form-control shadow-sm"
            placeholder="Cari nama, NIM, PT, atau Prodi..."
            value="{{ request('search') }}">
    </div>

    <div class="col-lg-2 col-md-4">
        <select name="tahun_genbi" class="form-select shadow-sm">
            <option value="">Semua Tahun GenBI</option>

            @foreach($tahun as $item)
                <option value="{{ $item }}"
                    {{ request('tahun_genbi') == $item ? 'selected' : '' }}>
                    {{ $item }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-lg-3 col-md-4">
        <select name="perguruan_tinggi" class="form-select">
            <option value="">Semua Perguruan Tinggi</option>

            @foreach($perguruan as $item)
                <option value="{{ $item }}"
                    {{ request('perguruan_tinggi') == $item ? 'selected' : '' }}>
                    {{ $item }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-lg-1 col-md-2 d-grid">
        <button class="btn btn-primary">
            <i class="bi bi-search"></i>
        </button>
    </div>

    <div class="col-lg-1 col-md-2 d-grid">
    <a href="{{ route('mahasiswa.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-clockwise me-1"></i>
        Reset
    </a>
</div>

</form>

<div class="card border-0 shadow-lg overflow-hidden"
     style="border-radius:18px;">

    <div class="card-header bg-white border-0 py-3">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h5 class="fw-bold mb-1">
                    <i class="bi bi-people-fill text-primary me-2"></i>
                    Daftar Mahasiswa
                </h5>

                <small class="text-muted">
                    Kelola seluruh data penerima Beasiswa GenBI
                </small>

            </div>

            <span class="badge bg-primary-subtle text-primary fs-6">
                {{ $mahasiswas->total() }} Data
            </span>

        </div>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table id="mahasiswaTable"
             class="table table-striped table-hover align-middle">

                <thead style="
                background:#F8FAFC;
                border-bottom:2px solid #E5E7EB;
                ">

                <tr>

                    <th>No</th>

                    <th>
                        <a class="text-decoration-none text-dark"
                           href="{{ route('mahasiswa.index', array_merge(request()->all(),[
                                'sort'=>'nim',
                                'direction'=>nextDirection('nim',$sort,$direction)
                           ])) }}">
                            NIM {!! sortIcon('nim',$sort,$direction) !!}
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-dark"
                           href="{{ route('mahasiswa.index', array_merge(request()->all(),[
                                'sort'=>'nama',
                                'direction'=>nextDirection('nama',$sort,$direction)
                           ])) }}">
                            Nama {!! sortIcon('nama',$sort,$direction) !!}
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-dark"
                           href="{{ route('mahasiswa.index', array_merge(request()->all(),[
                                'sort'=>'perguruan_tinggi',
                                'direction'=>nextDirection('perguruan_tinggi',$sort,$direction)
                           ])) }}">
                            Perguruan Tinggi {!! sortIcon('perguruan_tinggi',$sort,$direction) !!}
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-dark"
                           href="{{ route('mahasiswa.index', array_merge(request()->all(),[
                                'sort'=>'program_studi',
                                'direction'=>nextDirection('program_studi',$sort,$direction)
                           ])) }}">
                            Program Studi {!! sortIcon('program_studi',$sort,$direction) !!}
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-dark"
                           href="{{ route('mahasiswa.index', array_merge(request()->all(),[
                                'sort'=>'semester',
                                'direction'=>nextDirection('semester',$sort,$direction)
                           ])) }}">
                            Semester {!! sortIcon('semester',$sort,$direction) !!}
                        </a>
                    </th>

                    <th>
                        <a class="text-decoration-none text-dark"
                           href="{{ route('mahasiswa.index', array_merge(request()->all(),[
                                'sort'=>'ipk',
                                'direction'=>nextDirection('ipk',$sort,$direction)
                           ])) }}">
                            IPK {!! sortIcon('ipk',$sort,$direction) !!}
                        </a>
                    </th>

                    <th class="text-end">Aksi</th>

                </tr>

                </thead>

                <tbody>

                @forelse($mahasiswas as $mahasiswa)

                    <tr>

                        <td>{{ $mahasiswas->firstItem() + $loop->index }}</td>

                        <td>{{ $mahasiswa->nim }}</td>

                        <td>{{ $mahasiswa->nama }}</td>

                        <td>{{ $mahasiswa->perguruan_tinggi }}</td>

                        <td>{{ $mahasiswa->program_studi }}</td>

                        <td>
                            @if($mahasiswa->tahun_genbi <= 2022)
                                <span class="badge bg-success">
                                    Sudah Lulus
                                </span>
                            @else
                                Semester {{ $mahasiswa->semester }}
                            @endif
                        </td>

                        <td>{{ $mahasiswa->ipk }}</td>

                        <td class="text-end">

    <div class="d-flex justify-content-end gap-2">

        <a href="{{ route('mahasiswa.show',$mahasiswa) }}"
           class="action-btn btn-detail"
           title="Detail">

            <i class="bi bi-eye"></i>

        </a>

        <a href="{{ route('mahasiswa.edit',$mahasiswa) }}"
           class="action-btn btn-edit"
           title="Edit">

            <i class="bi bi-pencil"></i>

        </a>

        <form action="{{ route('mahasiswa.destroy',$mahasiswa) }}"
            method="POST"
            class="delete-form">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="action-btn btn-delete"
                    title="Hapus">

                <i class="bi bi-trash"></i>

            </button>

        </form>

    </div>

</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center py-4">
                            Belum ada data mahasiswa.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $mahasiswas->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>
@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.delete-form').forEach(function(form){

        form.addEventListener('submit', function(e){

            e.preventDefault();

            Swal.fire({

                title: 'Hapus Mahasiswa?',

                text: 'Data yang dihapus tidak dapat dikembalikan.',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: 'Ya, Hapus',

                cancelButtonText: 'Batal',

                confirmButtonColor: '#DC2626',

                cancelButtonColor: '#6B7280',

                reverseButtons: true

            }).then((result) => {

                if(result.isConfirmed){

                    form.submit();

                }

            });

        });

    });

});

</script>
@endpush
@endsection
