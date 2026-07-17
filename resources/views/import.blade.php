@extends('layouts.admin')

@section('title','Import Data Mahasiswa')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Import Data Mahasiswa
        </h2>

        <p class="text-muted mb-0">
            Upload file Excel untuk menambahkan data mahasiswa GenBI.
        </p>

    </div>

</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    {{ session('error') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    {{ $errors->first() }}
</div>
@endif

<div class="card border-0 shadow-sm">

    <div class="card-body p-5">

        <form
            id="importForm"
            action="{{ route('import.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div
                id="drop-area"
                class="border border-2 border-primary rounded-4 text-center p-5 bg-light">

                <i class="bi bi-file-earmark-excel-fill text-success"
                   style="font-size:70px;"></i>

                <h4 class="fw-bold mt-3">

                    Drag & Drop File Excel

                </h4>

                <p class="text-muted mb-4">

                    atau klik tombol di bawah

                </p>

                <input
                    type="file"
                    name="file"
                    id="file"
                    accept=".xlsx,.xls"
                    class="d-none">

                <button
                    type="button"
                    id="chooseFile"
                    class="btn btn-outline-primary">

                    <i class="bi bi-folder2-open me-1"></i>

                    Pilih File

                </button>

                <div
                    id="file-name"
                    class="mt-4 fw-semibold text-success">

                    Belum ada file dipilih

                </div>

            </div>

            <div class="row mt-4">

                <div class="col-md-6">

                    <div class="card border-success">

                        <div class="card-body">

                            <h6 class="fw-bold text-success">

                                <i class="bi bi-info-circle me-2"></i>

                                Ketentuan File

                            </h6>

                            <ul class="mb-0">

                                <li>Format .xlsx atau .xls</li>

                                <li>Gunakan template resmi</li>

                                <li>Maksimal 5 MB</li>

                            </ul>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card border-primary">

                        <div class="card-body">

                            <h6 class="fw-bold text-primary">

                                <i class="bi bi-download me-2"></i>

                                Template Excel

                            </h6>

                            <p class="text-muted mb-3">

                                Gunakan template agar format sesuai.

                            </p>

                            <a href="{{ asset('template/template_import.xlsx') }}"
                               class="btn btn-outline-primary">

                                Download Template

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <div class="text-end mt-4">

                <button
                    id="submitBtn"
                    class="btn btn-primary px-5">

                    <i class="bi bi-upload me-1"></i>

                    Import Data

                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')

<script>

const dropArea = document.getElementById('drop-area');
const fileInput = document.getElementById('file');
const chooseBtn = document.getElementById('chooseFile');
const fileName = document.getElementById('file-name');
const form = document.getElementById('importForm');

chooseBtn.onclick = () => fileInput.click();

fileInput.onchange = function () {
    showFile(this.files);
};

function showFile(files){
    if(files.length){
        fileName.innerHTML = "📄 " + files[0].name;
    }else{
        fileName.innerHTML = "Belum ada file dipilih";
    }
}

['dragenter','dragover'].forEach(eventName=>{
    dropArea.addEventListener(eventName,function(e){
        e.preventDefault();
        e.stopPropagation();

        dropArea.classList.add('border-primary');
        dropArea.style.background="#EEF5FF";
    });
});

['dragleave','drop'].forEach(eventName=>{
    dropArea.addEventListener(eventName,function(e){
        e.preventDefault();
        e.stopPropagation();

        dropArea.style.background="";
    });
});

dropArea.addEventListener('drop',function(e){

    const files=e.dataTransfer.files;

    fileInput.files=files;

    showFile(files);

});

form.addEventListener('submit',function(){

    const btn=document.getElementById('submitBtn');

    btn.innerHTML=
    '<span class="spinner-border spinner-border-sm me-2"></span>Mengimpor...';

    btn.disabled=true;

});

</script>

@endpush