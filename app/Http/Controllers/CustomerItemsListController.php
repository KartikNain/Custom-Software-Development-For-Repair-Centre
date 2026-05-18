<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UploadItemListImport;
use App\Models\CustomerItemsList;
use App\Models\ItemList;
use App\Models\depot;
use Illuminate\Http\Request;
use App\Models\Invoices;
use App\Models\User;

class CustomerItemsListController extends Controller
{
    
    public function uploade_item_list(Request $request)
    {
        $request->validate([
            'itemList' => 'required|mimes:xlsx,xls,xlsb'
        ]);

        $import = new UploadItemListImport();

        Excel::import($import, $request->file('itemList'));

        return response()->json([
            'success'    => true,
            'inserted'   => $import->inserted,
            'duplicates' => $import->duplicates,
            'message'    => 'Item list processed successfully!'
        ]);
    }
    
    // public function customer_items(){
    //     $items = CustomerItemsList::all();
    //     $ItemList_price = ItemList::all();
    //     // dd($ItemList_price);
    //     if (request()->ajax()) {
    //         return view('pages.CustomerItemList', compact('items', 'ItemList_price'));
    //     }
    //     return view('layout.app', [
    //         'content' => view('pages.CustomerItemList', compact('items', 'ItemList_price'))
    //     ]);

    //     // return view('pages.CustomerItemList', ['items'=>$items]);
        
    // }
        public function customer_items(){
            $items = CustomerItemsList::orderBy('id', 'DESC')->paginate(50);
            $allItems = CustomerItemsList::orderBy('id', 'DESC')->get();  
            $ItemList_price = ItemList::all();
            
            // get depots table
            $depots = Depot::all();
            
            if (request()->ajax()) {
                return view('pages.Jobs', compact('items', 'allItems', 'ItemList_price', 'depots'));
            }
            return view('layout.app', [
                'content' => view('pages.Jobs', compact('items', 'allItems', 'ItemList_price', 'depots'))
            ]);
        }
    
    public function UpdateTagStatus(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'code' => 'required|string',
            'tag_status' => 'required|string',
        ]);

        $updated = CustomerItemsList::updateTagStatus($request->id, $request->code, $request->tag_status);
        return response()->json(['success' => $updated]);
    }
    
    //update aprovel status
    public function update_aprovel_status(request $request){
        // dd($request->all());
        try {
            if (empty($request->customerResponse)) {
                throw new \Exception("Please select either 'Approve' or 'Reject'.");
            }

            //dd($request->ids);
            $ids = !empty($request->ids) ? array_map('intval', (array) $request->ids) : [];
           
            $updated = CustomerItemsList::updateAprovelStatus($ids, $request->customerResponse, $request->note, $request->customerEmail, $request->items);
            
                return response()->json([
                    "success" => true,
                    "message" => "Items have been marked as {$request->customerResponse}."
                ]);
            
        } catch (\Exception $e) {
            return response()->json([
                "success" => false,
                "message" => null,
                "error" => $e->getMessage()
            ]);
        }
    }
    
    
    // Add customer item list by admin

    public function addCustomersItem(request $request){
        
        // dd($request->all());
        
        if (CustomerItemsList::where('purchase_order_number', $request->pu_number)->exists()) {
            return response()->json([
                'message' => 'This Purchase Order number already exists. Please use a different one.'
            ], 422);
        }
        
        $itemsData = collect($request->items)->map(function ($item) {
            return [
                "description" => $item["description"],
                "code"    => $item["itemCode"],
                "quantity"    => $item["quantity"],
                "price"       => $item["price"],
                "tag_status"   => $item["tag_status"],
            ];
        });
        
        // dd($itemsData);
        $newRecord = CustomerItemsList::create([
            'client_name'    => $request->name,
            'client_email'   => $request->email,
            'journal_number' => $request->journal_number,
            'purchase_order_number' => $request->pu_number,
            'address'  => $request->address,
            'itemsData' => $itemsData
        ]);

        return response()->json([
            "status" => "success",
            "message" => "Customer items saved successfully",
            "data" => $newRecord
        ]);
    }
    
    // display the speedy uploaded items list on speedy dashboard
    
    public function speedyListItem(){
        $items = CustomerItemsList::orderBy('id', 'DESC')->paginate(50);
        $allItems = CustomerItemsList::orderBy('id', 'DESC')->get();  
        $ItemList_price = ItemList::all();
        
        // get depots table
        $depots = Depot::all();
        
        if (request()->ajax()) {
            return view('pages.Customer.UploadeJobs', compact('items', 'allItems', 'ItemList_price', 'depots'));
        }
        return view('layout.app', [
            'content' => view('pages.Customer.UploadeJobs', compact('items', 'allItems', 'ItemList_price', 'depots'))
        ]);
    }
    
    
    
}
