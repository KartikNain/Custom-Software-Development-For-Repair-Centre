<?php

namespace App\Http\Controllers;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\depotImport;

use App\Models\depot;
use App\Models\CustomerItemsList;
use App\Models\ItemList;


use Illuminate\Http\Request;

class depotController extends Controller
{
    public function uploadedepotList(Request $request){
         
        // dd($request->all());
        $request->validate([
        'depotList' => 'required|mimes:xlsx,xls,xlsb'
    ]);

    try {
        $import = new depotImport();
        Excel::import($import, $request->file('depotList'));

        return response()->json([
            'success' => true,
            'message' => 'Depot list uploaded successfully!',
            'duplicate_count' => count($import->duplicateDepots)
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong during upload.'
        ], 500);
    }
    }
    
    public function fetchAllData()
    {
        $depotItems = depot::all();
    
        if (request()->ajax()) {
            return view('pages.addDepots', compact('depotItems'));
        }
    
        return view('layout.app', [
            'content' => view('pages.addDepots', compact('depotItems'))
        ]);
    }
    
    
    // Update Depots 
        
    public function updateDepot(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'depot_name' => 'required|string|min:1',
            'post_code'   => 'required|string|max:255',
            'address'    => 'required|string|min:1',
        ]);
    
        // Update record
        $depot = depot::findOrFail($request->id);
        $depot->update($validated);
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Depot updated successfully!',
        ]);
    }
    
    
    // Delete Depots
    
    public function deleteDepots(Request $request)
    {           
        $customer = depot::findOrFail($request->id);
        $customer->delete();
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Depot Delete successfully!',
        ]);
    }
    
    
    // Get all depot name for speedy selected option
    
        public function speedyUploadJobs()
        {
            // Depot names
            $depotName = Depot::pluck('depot_name');
        
            // Items
            $items = CustomerItemsList::orderBy('id', 'DESC')->paginate(10);
            $allItems = CustomerItemsList::orderBy('id', 'DESC')->get();
            $ItemList_price = ItemList::all();
            $depots = Depot::all();
        
            if (request()->ajax()) {
                return view('pages.Customer.UploadeJobs', compact(
                    'depotName',
                    'items',
                    'allItems',
                    'ItemList_price',
                    'depots'
                ));
            }
        
            return view('layout.app', [
                'content' => view('pages.Customer.UploadeJobs', compact(
                    'depotName',
                    'items',
                    'allItems',
                    'ItemList_price',
                    'depots'
                ))
            ]);
        }
    

    
    
}
