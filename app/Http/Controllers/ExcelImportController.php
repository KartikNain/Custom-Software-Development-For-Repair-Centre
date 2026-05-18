<?php

namespace App\Http\Controllers;
use App\Imports\CustomersImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Xlsb;
use App\Models\CustomerItemsList;


class ExcelImportController extends Controller
{
   

    public function importExelFile(Request $request)
    {
        
        $request->validate([
            'whereHouses' => 'required|string',
            'Customers_list' => 'required|mimes:xlsx,xls,xlsb,csv',
            'purchase_order_number' => 'required|string',
        ]);
        
        
        $file = $request->file('Customers_list');
        $depotName = $request->input('whereHouses');
        $purchaseOnumber = $request->input('purchase_order_number');
        
        
        if (CustomerItemsList::where('purchase_order_number', $purchaseOnumber)->exists()) {
            return response()->json([
                'message' => 'This Purchase Order number already exists. Please use a different one.'
            ], 422);
        }
    
        
        $path = $file->getRealPath();
        $extension = strtolower($file->getClientOriginalExtension());
    
        try {
            if ($extension === 'xlsb') {
                $reader = new Xlsb();
            } else {
                $reader = IOFactory::createReaderForFile($path);
            }
    
            $spreadsheet = $reader->load($path);
            $sheet = $spreadsheet->getActiveSheet();
    
            $JournalNumber = $sheet->getCell('B17')->getValue();
            // return response()->json([
            //     'success' => true,
            //     'B17_value' => $valueB17,
            // ]);
            
            $headerRow = 20;
            $headers = [];
            $highestColumn = $sheet->getHighestColumn();
            $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
    
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                 $headers[] = $sheet->getCellByColumnAndRow($col, $headerRow)->getValue();
            }
    
            // Fetch all data starting from row 21
            $data = [];
            $highestRow = $sheet->getHighestRow();
            for ($row = $headerRow + 1; $row <= $highestRow; $row++) {
                $rowData = [];
                for ($col = 1; $col <= $highestColumnIndex; $col++) {
                    $header = $headers[$col - 1] ?? 'Column' . $col;
                    $rowData[$header] = $sheet->getCellByColumnAndRow($col, $row)->getValue();
                }
                $rowData['Journal Number'] =$JournalNumber;
                $data[] = $rowData;
            }
            $sheetData = [];
            foreach ($data as $item) {
                
                $description = isset($item['DESCRIPTION']) ? trim($item['DESCRIPTION']) : null;

                // Skip this row if description is empty
                if (empty($description)) {
                    continue;
                }

                // Prepare the itemsData JSON cleanly (filter out nulls)
                $itemsData = array_filter([
                    'code'        => isset($item['UTS CODE']) ? $item['UTS CODE'] : null,
                    'description' => $description,
                    'price'       => isset($item['PRICE']) ? $item['PRICE'] : null,
                    'qty'         => is_numeric($item['QTY']) ? $item['QTY'] : null,
                    'tag_status'  => 'Repair',
                ], function ($v) {
                    return $v !== null && $v !== '';
                });
               
                 $sheetData[] = $itemsData;
            }
            // dd($sheetData);
            CustomerItemsList::create([
                'itemsData'      => $sheetData,
                'journal_number' => $JournalNumber ?? null,
                'purchase_order_number' => $purchaseOnumber,
                'client_name'    => 'Speedy'." ". $depotName,
                'client_email'   => 'phill.warren@utssalesandrepair.co.uk',
            ]);
            
            
            //Excel::import(new CustomersImport, collect($data));
            
           return response()->json([
                'success' => true,
                'message' => 'Data imported successfully',
                'count'   => count($data),
            ]);
            
            
    
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'File could not be read: ' . $e->getMessage(),
            ], 500);
        }
    }



}
