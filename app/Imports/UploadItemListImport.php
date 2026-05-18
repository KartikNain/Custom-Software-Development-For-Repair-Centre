<?php

namespace App\Imports;

use App\Models\ItemList;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class UploadItemListImport implements ToModel, WithStartRow, WithMultipleSheets
{
    public int $inserted = 0;
    public int $duplicates = 0;

    public function sheets(): array
    {
        return [
            2 => $this,
        ];
    }

    public function startRow(): int
    {
        return 12;
    }

    public function model(array $row)
    {
        $code        = trim($row[0] ?? '');
        $description = trim($row[2] ?? '');
        $priceRaw    = $row[7] ?? null;

        // Skip invalid rows
        if ($code === '' || $description === '' || $priceRaw === null) {
            return null;
        }

        // Skip headers
        if (
            strtoupper($code) === 'REPAIR CODE' ||
            strtoupper($description) === 'REPAIR DESCRIPTION'
        ) {
            return null;
        }

        // Skip section titles
        if (in_array(strtoupper($description), ['FRAMES', 'BRACES', 'PLATFORMS'])) {
            return null;
        }

        if ($priceRaw <= 0) {
            return null;
        }

        // DUPLICATE CHECK (IMPORTANT)
        if (ItemList::where('code', $code)->exists()) {
            $this->duplicates++;
            return null;
        }

        $this->inserted++;

        return new ItemList([
            'code'        => $code,
            'description' => $description,
            'price'       => $priceRaw,
        ]);
    }
}

// class UploadItemListImport implements ToModel
// {

//     private $rowNumber = 0;

//     public function model(array $row)
//     {
//         $this->rowNumber++;

//         // ⭐ Skip the first row
//         if ($this->rowNumber == 1) {
//             return null;
//         }
//         if (
//             empty($row[0]) && empty($row[1]) 
//         ) {
//             return null;
//         }

//         return new ItemList([
//             'description' => $row[1],
//             'code'        => $row[0],
//             'price'       => $row[2]
//         ]);
//     }
    
// }
