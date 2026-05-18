<?php

namespace App\Imports;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CustomersImport implements ToModel, WithHeadingRow
{
    public function headingRow(): int
    {
        return 20; 
    }

    public function model(array $row)
    {
    
        return new CustomerItemsList([
            'code'           => $row['uts_code'] ?? null,
            'description'    => $row['description'] ?? null,
            'qty'            => $row['qty'] ?? null,
            'journal_number' => 123,
        ]);
    }
}

