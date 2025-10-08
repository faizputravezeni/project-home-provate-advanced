<?php

namespace App\Export;

use App\Models\Barangs;
use Maatwebsite\Excel\Concerns\FromCollection;

class BarangsExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Barangs::all();
    }
}