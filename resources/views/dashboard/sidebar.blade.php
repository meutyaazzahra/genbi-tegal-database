{{-- Sidebar --}}

{{-- Quick Action --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">

    <div class="card-header bg-white border-0 pt-4 px-4">

        <h5 class="fw-bold mb-1">
            Quick Action
        </h5>

        <small class="text-muted">
            Akses cepat ke fitur utama.
        </small>

    </div>

    <div class="card-body p-4">

        <div class="d-grid gap-3">

            <a href="{{ route('mahasiswa.create') }}"
               class="btn btn-primary d-flex align-items-center justify-content-between rounded-4 py-3">

                <span>
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Mahasiswa
                </span>

                <i class="bi bi-arrow-right"></i>

            </a>

            <a href="{{ route('import.index') }}"
               class="btn btn-success d-flex align-items-center justify-content-between rounded-4 py-3">

                <span>
                    <i class="bi bi-file-earmark-excel me-2"></i>
                    Import Excel
                </span>

                <i class="bi bi-arrow-right"></i>

            </a>

            <a href="{{ route('export') }}"
               class="btn btn-warning d-flex align-items-center justify-content-between rounded-4 py-3">

                <span>
                    <i class="bi bi-download me-2"></i>
                    Export Excel
                </span>

                <i class="bi bi-arrow-right"></i>

            </a>

            <a href="{{ route('mahasiswa.pdf') }}"
               class="btn btn-danger d-flex align-items-center justify-content-between rounded-4 py-3">

                <span>
                    <i class="bi bi-file-earmark-pdf me-2"></i>
                    Export PDF
                </span>

                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </div>

</div>


{{-- Aktivitas Terbaru --}}
<div class="card border-0 shadow-sm rounded-4">

    <div class="card-header bg-white border-0 pt-4 px-4">

        <h5 class="fw-bold mb-1">
            Aktivitas Terbaru
        </h5>

        <small class="text-muted">
            Riwayat aktivitas administrator.
        </small>

    </div>

    <div class="card-body px-4 pb-4">

        @forelse($activities as $activity)

            @php

                switch($activity->action){

                    case 'create':
                        $bg = 'success';
                        $icon = 'bi-person-plus-fill';
                        break;

                    case 'update':
                        $bg = 'warning';
                        $icon = 'bi-pencil-square';
                        break;

                    case 'delete':
                        $bg = 'danger';
                        $icon = 'bi-trash-fill';
                        break;

                    case 'import':
                        $bg = 'success';
                        $icon = 'bi-file-earmark-excel-fill';
                        break;

                    case 'export':
                        $bg = 'primary';
                        $icon = 'bi-download';
                        break;

                    default:
                        $bg = 'secondary';
                        $icon = 'bi-clock-history';

                }

            @endphp

            <div class="d-flex {{ !$loop->last ? 'mb-4' : '' }}">

                <div class="me-3">

                    <div class="rounded-circle bg-{{ $bg }} bg-opacity-10
                                d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;">

                        <i class="bi {{ $icon }} text-{{ $bg }}"></i>

                    </div>

                </div>

                <div class="flex-grow-1">

                    <div class="fw-semibold text-capitalize">

                        {{ $activity->action }}

                    </div>

                    <small class="text-muted d-block">

                        {{ $activity->description }}

                    </small>

                    <small class="text-secondary">

                        {{ $activity->created_at->diffForHumans() }}

                    </small>

                </div>

            </div>

        @empty

            <div class="text-center py-4">

                <i class="bi bi-clock-history fs-1 text-muted"></i>

                <p class="text-muted mt-2 mb-0">
                    Belum ada aktivitas.
                </p>

            </div>

        @endforelse

    </div>

</div>