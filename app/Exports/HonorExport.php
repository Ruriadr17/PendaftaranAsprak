<?php

namespace App\Exports;

use App\Models\RekapHonor;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class HonorExport implements FromCollection
{
    public function collection(): Collection
    {
        return RekapHonor::all();
    }
}
