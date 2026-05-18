<?php

namespace App\Imports;
use App\Models\depot;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;

class depotImport implements ToModel
{
    /**
    * @param Collection $collection
    */
        
    private $rowNumber = 0;

    public $duplicateDepots = [];

    public function model(array $row)
    {
        $this->rowNumber++;

        // Skip header
        if ($this->rowNumber === 1) {
            return null;
        }

        if (empty($row[0]) || empty($row[1])) {
            return null;
        }

        $depotName = trim($row[0]);
        $postCode  = trim($row[2]);

        $exists = depot::where('depot_name', $depotName)
            ->where('post_code', $postCode)
            ->exists();

        if ($exists) {
            // Store duplicate info
            $this->duplicateDepots[] = $depotName . ' (' . $postCode . ')';
            return null;
        }

        return new depot([
            'depot_name' => $depotName,
            'address'   => trim($row[1]),
            'post_code' => $postCode,
        ]);
    }
}
