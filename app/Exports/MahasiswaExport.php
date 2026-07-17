<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;

class MahasiswaExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithTitle,
    WithEvents
{
    protected $request;
    private $no = 1;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Mahasiswa::query();

        // SEARCH
        if ($this->request->filled('search')) {
            $search = $this->request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhere('perguruan_tinggi', 'like', "%{$search}%")
                    ->orWhere('program_studi', 'like', "%{$search}%");
            });
        }

        // FILTER TAHUN
        if ($this->request->filled('tahun_genbi')) {
            $query->where('tahun_genbi', $this->request->tahun_genbi);
        }

        // FILTER PT
        if ($this->request->filled('perguruan_tinggi')) {
            $query->where('perguruan_tinggi', $this->request->perguruan_tinggi);
        }

        // SORTING
        $sort = $this->request->get('sort', 'nama');
        $direction = $this->request->get('direction', 'asc');

        $allowedSort = [
            'nama',
            'nim',
            'perguruan_tinggi',
            'program_studi',
            'semester',
            'ipk',
            'tahun_genbi'
        ];

        if (!in_array($sort, $allowedSort)) {
            $sort = 'nama';
        }

        return $query->orderBy($sort, $direction)->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tahun',
            'Nama',
            'NIM',
            'Perguruan Tinggi',
            'Program Studi',
            'Semester',
            'IPK',
            'TOEFL',
            'Nominal/Bulan',
            'Nominal/Semester',
        ];
    }

    public function map($row): array
    {
        return [
            $this->no++,
            $row->tahun_genbi,
            $row->nama,
            $row->nim,
            $row->perguruan_tinggi,
            $row->program_studi,
            $row->semester,
            $row->ipk,
            $row->toefl,
            $row->nominal_per_bulan,
            $row->nominal_per_semester,
        ];
    }

    public function title(): string
    {
        return 'Mahasiswa';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12
                ]
            ]
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function ($event) {

                $sheet = $event->sheet;

                $highestRow = $sheet->getHighestRow();

                $sheet->freezePane('A2');

                $sheet->getStyle("A1:K1")->applyFromArray([
                    'font'=>[
                        'bold'=>true,
                        'color'=>['rgb'=>'FFFFFF']
                    ],
                    'fill'=>[
                        'fillType'=>'solid',
                        'startColor'=>[
                            'rgb'=>'0D6EFD'
                        ]
                    ]
                ]);

                $sheet->getStyle("A1:K{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("J2:K{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');
            }
        ];
    }
}