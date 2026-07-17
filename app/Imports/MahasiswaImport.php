<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class MahasiswaImport implements ToCollection
{
    public function collection(Collection $rows): void
    {
        foreach ($rows->skip(1) as $row) {

            if (empty($row[2]) || empty($row[4])) {
                continue;
            }
            if (empty($row[5])) {
                continue;
            }
            [$tempat, $tanggal] = $this->parseTempatTanggalLahir($row[5]);

            if ($tanggal === null) {
                continue;
            }
            Mahasiswa::updateOrCreate(
                [
                    'nim' => (string) $row[4],
                ],
                [
                    'tahun_genbi' => (int) $row[1],
                    'nama' => trim((string) $row[2]),
                    'perguruan_tinggi' => trim((string) $row[3]),
                    'tempat_lahir' => $tempat,
                    'tanggal_lahir' => $tanggal,
                    'program_studi' => trim((string) $row[6]),
                    'ipk' => $this->decimal($row[7]),
                    'toefl' => $this->integer($row[8]),
                    'semester' => $this->integer($row[9]),
                    'jumlah_sks' => $this->integer($row[10]),
                    'pertama_kali_menerima' => trim((string) $row[11]),
                    'sudah_berapa_kali_menerima' => $this->integer($row[12]),
                    'jenis_beasiswa' => trim((string) $row[13]),
                    'nominal_per_bulan' => $this->nominal($row[14]),
                    'nominal_per_semester' => $this->nominal($row[15]),
                    'keterangan' => trim((string) $row[16]),
                ]
            );
        }
    }

    private function parseTempatTanggalLahir($value): array
{
    $value = trim((string)$value);

    // Jika format: Jakarta, 12 Juli 2003
    if (str_contains($value, ',')) {
        [$tempat, $tanggal] = explode(',', $value, 2);

        return [
            trim($tempat),
            $this->parseTanggalIndonesia(trim($tanggal))
        ];
    }

    // Jika format: Pekalongan 6 Desember 2002
    if (preg_match('/^(.*?)(\d{1,2}\s+\w+\s+\d{4})$/u', $value, $m)) {
        return [
            trim($m[1]),
            $this->parseTanggalIndonesia(trim($m[2]))
        ];
    }

    return [$value, null];
}

    private function parseTanggalIndonesia(string $value): ?string
{
    $value = trim($value);

    if ($value == '') {
        return null;
    }

    // hilangkan spasi ganda
    $value = preg_replace('/\s+/', ' ', $value);

    // tambahkan spasi jika bulan dan tahun menempel
    // Februari2003 -> Februari 2003
    $value = preg_replace('/([A-Za-z]+)(\d{4})/u', '$1 $2', $value);

    // jika format sudah angka
    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $value)) {
        return Carbon::createFromFormat('d-m-Y', $value)->format('Y-m-d');
    }

    $bulan = [
        'januari'=>'January',
        'februari'=>'February',
        'maret'=>'March',
        'april'=>'April',
        'mei'=>'May',
        'juni'=>'June',
        'juli'=>'July',
        'agustus'=>'August',
        'september'=>'September',
        'oktober'=>'October',
        'november'=>'November',
        'desember'=>'December',
    ];

    $tanggal = strtolower($value);

    foreach ($bulan as $id=>$en){
        $tanggal = str_replace($id,$en,$tanggal);
    }

    try{
        return Carbon::parse($tanggal)->format('Y-m-d');
    }catch(\Exception $e){
        return null;
    }
}

    private function integer($value): int
    {
        preg_match('/\d+/', (string)$value, $m);

        return (int)($m[0] ?? 0);
    }

    private function decimal($value): float
    {
        return (float)str_replace(',', '.', (string)$value);
    }

    private function nominal($value): float
    {
        return (float)$value;
    }
}