<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PasienExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithColumnFormatting
{
    public function collection()
    {
        return User::where('role', 'pasien')->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'No. RM'];
    }

    public function map($pasien): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $pasien->nama,
            $pasien->email,
            $pasien->no_ktp,
            $pasien->no_hp,
            $pasien->alamat,
            $pasien->no_rm,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_TEXT,
        ];
    }
}