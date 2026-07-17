@php
    $mahasiswa ??= null;
@endphp

{{-- ===================== DATA PRIBADI ===================== --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-person-circle text-primary me-2"></i>
            Data Pribadi
        </h5>
    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-3">

                <label class="form-label fw-semibold">
                    Tahun GenBI
                </label>

                <input
                    type="number"
                    name="tahun_genbi"
                    class="form-control @error('tahun_genbi') is-invalid @enderror"
                    value="{{ old('tahun_genbi',$mahasiswa?->tahun_genbi) }}"
                    required>

                @error('tahun_genbi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-9">

                <label class="form-label fw-semibold">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama',$mahasiswa?->nama) }}"
                    required>

                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    NIM
                </label>

                <input
                    type="text"
                    name="nim"
                    class="form-control @error('nim') is-invalid @enderror"
                    value="{{ old('nim',$mahasiswa?->nim) }}"
                    required>

                @error('nim')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Tempat Lahir
                </label>

                <input
                    type="text"
                    name="tempat_lahir"
                    class="form-control @error('tempat_lahir') is-invalid @enderror"
                    value="{{ old('tempat_lahir',$mahasiswa?->tempat_lahir) }}"
                    required>

                @error('tempat_lahir')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Tanggal Lahir
                </label>

                <input
                    type="date"
                    name="tanggal_lahir"
                    class="form-control @error('tanggal_lahir') is-invalid @enderror"
                    value="{{ old('tanggal_lahir',$mahasiswa?->tanggal_lahir?->format('Y-m-d')) }}"
                    required>

                @error('tanggal_lahir')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Tempat Bekerja
                </label>

                <input
                    type="text"
                    name="tempat_bekerja"
                    class="form-control @error('tempat_bekerja') is-invalid @enderror"
                    value="{{ old('tempat_bekerja',$mahasiswa?->tempat_bekerja) }}"
                    placeholder="Contoh: Bank Indonesia">

                @error('tempat_bekerja')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

        </div>

    </div>

</div>
{{-- ===================== INFORMASI AKADEMIK ===================== --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-mortarboard-fill text-success me-2"></i>
            Informasi Akademik
        </h5>
    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Perguruan Tinggi
                </label>

                <input
                    type="text"
                    name="perguruan_tinggi"
                    class="form-control @error('perguruan_tinggi') is-invalid @enderror"
                    value="{{ old('perguruan_tinggi',$mahasiswa?->perguruan_tinggi) }}"
                    required>

                @error('perguruan_tinggi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Program Studi
                </label>

                <input
                    type="text"
                    name="program_studi"
                    class="form-control @error('program_studi') is-invalid @enderror"
                    value="{{ old('program_studi',$mahasiswa?->program_studi) }}"
                    required>

                @error('program_studi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-3">

                <label class="form-label fw-semibold">
                    Semester
                </label>

                <input
                    type="number"
                    min="1"
                    name="semester"
                    class="form-control @error('semester') is-invalid @enderror"
                    value="{{ old('semester',$mahasiswa?->semester) }}"
                    required>

                @error('semester')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-3">

                <label class="form-label fw-semibold">
                    Jumlah SKS
                </label>

                <input
                    type="number"
                    min="0"
                    name="jumlah_sks"
                    class="form-control @error('jumlah_sks') is-invalid @enderror"
                    value="{{ old('jumlah_sks',$mahasiswa?->jumlah_sks) }}"
                    required>

                @error('jumlah_sks')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-3">

                <label class="form-label fw-semibold">
                    IPK
                </label>

                <input
                    type="number"
                    step="0.01"
                    min="0"
                    max="4"
                    name="ipk"
                    class="form-control @error('ipk') is-invalid @enderror"
                    value="{{ old('ipk',$mahasiswa?->ipk) }}"
                    required>

                @error('ipk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-3">

                <label class="form-label fw-semibold">
                    TOEFL
                </label>

                <input
                    type="number"
                    min="0"
                    name="toefl"
                    class="form-control @error('toefl') is-invalid @enderror"
                    value="{{ old('toefl',$mahasiswa?->toefl) }}"
                    required>

                @error('toefl')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

        </div>

    </div>

</div>
{{-- ===================== INFORMASI BEASISWA ===================== --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-award-fill text-warning me-2"></i>
            Informasi Beasiswa
        </h5>
    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Pertama Kali Menerima
                </label>

                <input
                    type="text"
                    name="pertama_kali_menerima"
                    class="form-control @error('pertama_kali_menerima') is-invalid @enderror"
                    value="{{ old('pertama_kali_menerima',$mahasiswa?->pertama_kali_menerima) }}"
                    required>

                @error('pertama_kali_menerima')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Sudah Berapa Kali Menerima
                </label>

                <input
                    type="number"
                    min="0"
                    name="sudah_berapa_kali_menerima"
                    class="form-control @error('sudah_berapa_kali_menerima') is-invalid @enderror"
                    value="{{ old('sudah_berapa_kali_menerima',$mahasiswa?->sudah_berapa_kali_menerima) }}"
                    required>

                @error('sudah_berapa_kali_menerima')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-4">

                <label class="form-label fw-semibold">
                    Jenis Beasiswa
                </label>

                <input
                    type="text"
                    name="jenis_beasiswa"
                    class="form-control @error('jenis_beasiswa') is-invalid @enderror"
                    value="{{ old('jenis_beasiswa',$mahasiswa?->jenis_beasiswa) }}"
                    required>

                @error('jenis_beasiswa')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-4">

                <label class="form-label fw-semibold">
                    Nominal Per Bulan
                </label>

                <input
                    type="text"
                    id="nominal_per_bulan"
                    name="nominal_per_bulan"
                    class="form-control @error('nominal_per_bulan') is-invalid @enderror"
                    value="{{ old('nominal_per_bulan', number_format($mahasiswa?->nominal_per_bulan ?? 0,0,',','.')) }}"
                    required>

                @error('nominal_per_bulan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-4">

                <label class="form-label fw-semibold">
                    Nominal Per Semester
                </label>

                <input
                    type="text"
                    id="nominal_per_semester"
                    name="nominal_per_semester"
                    class="form-control @error('nominal_per_semester') is-invalid @enderror"
                    value="{{ old('nominal_per_semester', number_format($mahasiswa?->nominal_per_semester ?? 0,0,',','.')) }}"
                    required>

                @error('nominal_per_semester')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-12">

                <label class="form-label fw-semibold">
                    Keterangan
                </label>

                <textarea
                    name="keterangan"
                    rows="4"
                    class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan',$mahasiswa?->keterangan) }}</textarea>

                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

        </div>

    </div>

</div>
<script>

function formatRupiah(input){

    input.addEventListener('input',function(){

        let angka=this.value.replace(/\D/g,'');

        if(angka===''){
            this.value='';
            return;
        }

        this.value=new Intl.NumberFormat('id-ID').format(angka);

    });

}

formatRupiah(document.getElementById('nominal_per_bulan'));
formatRupiah(document.getElementById('nominal_per_semester'));

</script>