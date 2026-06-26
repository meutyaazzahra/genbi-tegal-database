<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'tahun_genbi',
        'nama',
        'nim',
        'perguruan_tinggi',
        'tempat_lahir',
        'tanggal_lahir',
        'program_studi',
        'ipk',
        'toefl',
        'semester',
        'jumlah_sks',
        'pertama_kali_menerima',
        'sudah_berapa_kali_menerima',
        'jenis_beasiswa',
        'nominal_per_bulan',
        'nominal_per_semester',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'ipk' => 'decimal:2',
        'nominal_per_bulan' => 'decimal:2',
        'nominal_per_semester' => 'decimal:2',
    ];
}