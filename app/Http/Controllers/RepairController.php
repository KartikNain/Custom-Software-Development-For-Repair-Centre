<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerItemsList;
use App\Models\depot;
class RepairController extends Controller
{
    public function showRepairDetails(Request $request)
    {
        $encodedData = $request->query('data');
        $CustomerEmail = $request->query('email');
        $customerName = $request->query('name');
        // $CustomerName = $request->query('client_name');
        // dd($customerName);

        if (!$encodedData) {
            return "No repair data found.";
        }
        $data = json_decode(base64_decode($encodedData), true);
        

        if (!$data) {
            return "Invalid or corrupted data.";
        }
        
        
        // get depots data
        // $depots = depot::all();
        
        
        // $items = CustomerItemsList::where('client_email', $CustomerEmail)->get();
        return view('emails.customer', compact('data', 'CustomerEmail', 'customerName'));
    } 
    
    public function getRowId(Request $request){
        $rowId = $request->query('rowId');
        $items = CustomerItemsList::where('id', $rowId)->get();
        // dd($items);
        return response()->json(['items' => $items]);
    }
    
    
    // public function get_depots(Request $request){
        
    //     return view('email.customer', compact('depots'));
    // }
    
}
