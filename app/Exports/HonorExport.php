<?php

namespace App\Exports;

use App\Models\RekapHonor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HonorExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return RekapHonor::with('user')->get()->map(function ($r) {
            return [
                'Asprak' => $r->user->name,
                'Bulan' => $r->bulan,
                'Jam (BAP)' => $r->total_jam,
                'Status BAP' => $r->status_bap,
                'Status Rekap' => $r->status_rekap,
                'Tarif/Jam' => $r->tarif_per_jam,
                'Total Honor' => $r->total_honor,
            ];
        });
    }

    public function headings(): array
    {
        return ['Asprak', 'Bulan', 'Jam (BAP)', 'Status BAP', 'Status Rekap', 'Tarif/Jam', 'Total Honor'];
    }
}
