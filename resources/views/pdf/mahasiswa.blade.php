<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<style>

@page{
    margin:20px;
}

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:9px;
    color:#222;
}

*{
    box-sizing:border-box;
}

.header-table{
    width:100%;
    border:none;
    margin-bottom:10px;
}

.header-table td{
    border:none;
}

.logo{
    width:80px;
}

.app-box{
    background:#005baa;
    color:white;
    padding:10px 18px;
    font-size:14px;
    font-weight:bold;
    display:inline-block;
    border-radius:4px;
}

.report-title{
    text-align:center;
    font-size:18px;
    font-weight:bold;
    color:#005baa;
    margin-top:8px;
    margin-bottom:3px;
}

.report-subtitle{
    text-align:center;
    font-size:11px;
    color:#555;
    margin-bottom:10px;
}

.line{
    border:0;
    border-top:2px solid #005baa;
    margin-bottom:15px;
}

.info-table{
    width:100%;
    border:none;
    margin-bottom:15px;
}

.info-table td{
    border:none;
    vertical-align:top;
    padding:4px;
    font-size:9px;
}

.summary-table{
    width:100%;
    border:none;
    margin-bottom:15px;
}

.summary-table td{
    border:none;
    width:25%;
    padding:4px;
}

.summary-box{

    border:1px solid #005baa;

    border-radius:4px;

    text-align:center;

    padding:10px;

}

.summary-title{

    font-size:9px;

    color:#666;

    margin-bottom:6px;

}

.summary-value{

    font-size:14px;

    color:#005baa;

    font-weight:bold;

}

.data-table{

    width:100%;

    border-collapse:collapse;

}

.data-table th{

    background:#005baa;

    color:white;

    border:1px solid #999;

    padding:6px;

    font-size:8px;

}

.data-table td{

    border:1px solid #bbb;

    padding:5px;

    font-size:7.8px;

    vertical-align:top;

}

.data-table tbody tr:nth-child(even){

    background:#f6f9fc;

}

.text-center{

    text-align:center;

}

.text-right{

    text-align:right;

}

.footer{

    margin-top:25px;

    width:100%;

    border:none;

}

.footer td{

    border:none;

    vertical-align:top;

}

.small{

    font-size:8px;

}

</style>

</head>

<body>

<table class="header-table">

<tr>

<td width="15%">

<img src="{{ public_path('images/bi.png') }}" class="logo">

</td>

<td width="85%" align="right">

<div class="app-box">

SISTEM INFORMASI BEASISWA GENBI

</div>

</td>

</tr>

</table>

<hr class="line">

<div class="report-title">

LAPORAN DATA MAHASISWA PENERIMA BEASISWA GENBI

</div>

<div class="report-subtitle">

Bank Indonesia • Digitalisasi Database GenBI

</div>

<table class="info-table">

<tr>

<td width="50%">

<b>Tanggal Cetak</b><br>

{{ $tanggalCetak }}

<br><br>

<b>Total Data</b><br>

{{ $totalData }}

<br><br>

<b>Pencarian</b><br>

{{ $search ?: '-' }}

</td>

<td width="50%">

<b>Tahun GenBI</b><br>

{{ $tahun ?: 'Semua' }}

<br><br>

<b>Perguruan Tinggi</b><br>

{{ $perguruan ?: 'Semua' }}

<br><br>

<b>Urutan Data</b><br>

{{ ucfirst($sort) }}

({{ strtoupper($direction) }})

</td>

</tr>

</table>

<table class="summary-table">

<tr>

<td>

<div class="summary-box">

<div class="summary-title">

TOTAL MAHASISWA

</div>

<div class="summary-value">

{{ $totalData }}

</div>

</div>

</td>

<td>

<div class="summary-box">

<div class="summary-title">

PERGURUAN TINGGI

</div>

<div class="summary-value">

{{ $mahasiswas->pluck('perguruan_tinggi')->unique()->count() }}

</div>

</div>

</td>

<td>

<div class="summary-box">

<div class="summary-title">

RATA-RATA IPK

</div>

<div class="summary-value">

{{ number_format($mahasiswas->avg('ipk'),2) }}

</div>

</div>

</td>

<td>

<div class="summary-box">

<div class="summary-title">

RATA-RATA TOEFL

</div>

<div class="summary-value">

{{ round($mahasiswas->avg('toefl')) }}

</div>

</div>

</td>

</tr>

</table>

<table class="data-table">

<thead>

<tr>

<th>No</th>
<th>Tahun</th>
<th>Nama</th>
<th>NIM</th>
<th>Perguruan Tinggi</th>
<th>Program Studi</th>
<th>Tempat Lahir</th>
<th>Tanggal Lahir</th>
<th>Semester</th>
<th>SKS</th>
<th>IPK</th>
<th>TOEFL</th>
<th>Pertama Kali</th>
<th>Sudah Berapa Kali</th>
<th>Jenis Beasiswa</th>
<th>Nominal/Bulan</th>
<th>Nominal/Semester</th>
<th>Tempat Bekerja</th>
<th>Keterangan</th>

</tr>

</thead>

<tbody>

@foreach($mahasiswas as $m)

<tr>

<td class="text-center">
{{ $loop->iteration }}
</td>

<td class="text-center">
{{ $m->tahun_genbi }}
</td>

<td>
{{ $m->nama }}
</td>

<td>
{{ $m->nim }}
</td>

<td>
{{ $m->perguruan_tinggi }}
</td>

<td>
{{ $m->program_studi }}
</td>

<td>
{{ $m->tempat_lahir }}
</td>

<td class="text-center">
{{ \Carbon\Carbon::parse($m->tanggal_lahir)->format('d-m-Y') }}
</td>

<td class="text-center">
{{ $m->semester }}
</td>

<td class="text-center">
{{ $m->jumlah_sks }}
</td>

<td class="text-center">
{{ number_format($m->ipk,2) }}
</td>

<td class="text-center">
{{ $m->toefl }}
</td>

<td>
{{ $m->pertama_kali_menerima }}
</td>

<td class="text-center">
{{ $m->sudah_berapa_kali_menerima }}
</td>

<td>
{{ $m->jenis_beasiswa }}
</td>

<td class="text-right">
Rp {{ number_format($m->nominal_per_bulan,0,',','.') }}
</td>

<td class="text-right">
Rp {{ number_format($m->nominal_per_semester,0,',','.') }}
</td>

<td>
{{ $m->tempat_bekerja ?: '-' }}
</td>

<td>
{{ $m->keterangan ?: '-' }}
</td>

</tr>

@endforeach

</tbody>

</table>
<br>

<table style="width:100%; border:none; margin-top:15px;">

<tr>

<td style="border:none; width:60%;">

<b>Ringkasan</b>

<br><br>

Total Mahasiswa :
<b>{{ $totalData }}</b>

<br>

Rata-rata IPK :
<b>{{ number_format($mahasiswas->avg('ipk'),2) }}</b>

<br>

Rata-rata TOEFL :
<b>{{ round($mahasiswas->avg('toefl')) }}</b>

</td>

<td style="border:none; width:40%; text-align:right;">

<b>Dicetak pada</b>

<br>

{{ $tanggalCetak }}

</td>

</tr>

</table>

<br><br><br>

<table class="footer">

<tr>

<td width="60%">

<div class="small">

Dokumen ini dihasilkan secara otomatis oleh

<br>

<b>Sistem Informasi Beasiswa GenBI</b>

<br>

Bank Indonesia

</div>

</td>

<td width="40%" align="center">

Tegal,

{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}

<br><br><br><br><br>

_____________________________

<br>

<b>Administrator</b>

<br>

Sistem Informasi GenBI

</td>

</tr>

</table>

<script type="text/php">

if (isset($pdf)) {

    $font = $fontMetrics->getFont("Helvetica");

    $pdf->page_text(
        720,
        575,
        "Halaman {PAGE_NUM} dari {PAGE_COUNT}",
        $font,
        9,
        array(0,0,0)
    );

}

</script>

</body>

</html>