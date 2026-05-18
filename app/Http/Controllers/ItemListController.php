<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ItemListImport;
use App\Models\ItemList;
use App\Models\User;

class ItemListController extends Controller
{
    //
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new ItemListImport, $request->file('file'));

        return back()->with('success', 'Excel data imported successfully!');
    }
    
    public function get_ItemList(){
        $ItemList = ItemList::all();
        
        $CustomersList = User::where('role', 'customer')->get();
        
        return view('pages.ItemList', ['items'=>$ItemList, 'customers'=>$CustomersList]);
    }
    
    public function UpdateTagStatus(Request $request){
       
        $validated = $request->validate([
            'id' => 'required|integer',
            'tag_status' => 'required|string',
        ]);
        
        $updated=ItemList::updateTagStatus($request->id,$request->tag_status);
        return $updated;
    }
    
    // add item by admin
    public function AddItemInList(request $request){
         $request->validate([
            'description' => 'required',
            'code' => 'required',
            'price' => 'required|numeric',
            'tag_status' => 'required',
        ]);
        
        // Check duplicate
        $exists = ItemList::where('code', $request->code)
                    ->where('description', $request->description)
                    ->exists();
    
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Item with same Code and Description already exists!'
            ], 422);
        }
    
        ItemList::create($request->all());
    
        return response()->json([
            'success' => true,
            'message' => 'Item added successfully!'
        ]);
        //  ItemList::create($request->all());
        //  return response()->json(['success' => true, 'message' => 'Item added successfully!']);
        
    }
    
    
    public function updateItem(Request $request)
    {
        // dd($request->all());
        // Validate input
        $validated = $request->validate([
            // 'id'      => 'required|exists:item_lists,id',
            'description'    => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'itemCode' => 'required|string|max:255',
        ]);
    
        // Update record
        $customer = ItemList::findOrFail($request->id);
        $validated['code'] = $validated['itemCode'];
        unset($validated['itemCode']);
        
        $customer->update($validated);
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Item updated successfully!',
        ]);
    }
    
    // Delete Items 
    public function deleteItem(Request $request)
    {           
        // Update record
        $customer = ItemList::findOrFail($request->id);
        $customer->delete();
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Item Delete successfully!',
        ]);
    }
    
    
    
}
