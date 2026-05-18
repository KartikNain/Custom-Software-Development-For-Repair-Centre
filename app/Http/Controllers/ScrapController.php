<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerItemsList;

class ScrapController extends Controller
{
    //
    
    public function scrapUpdate(Request $request)
    {
        $request->validate([
            'id'            => 'required',
            'original_code' => 'required',
            'code'          => 'required',
            'description'   => 'required',
            'quantity'      => 'required',
        ]);
    
        $customer = CustomerItemsList::findOrFail($request->id);
    
        $items = json_decode(json_encode($customer->itemsData), true);
    
        foreach ($items as $index => $item) {
    
            if ($item['code'] == $request->original_code) {
    
                $items[$index]['code']        = $request->code; // new code
                $items[$index]['description'] = $request->description;
                $items[$index]['quantity']    = $request->quantity;
                $items[$index]['price']       = $request->price;
    
                $customer->itemsData = $items;
                $customer->save();
    
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Updated!'
                ]);
            }
        }
    
        return response()->json([
            'status'  => 'error',
            'message' => 'Original code not found!'
        ]);
    }


    // Delete Scrap
    
    public function deleteScrap(Request $request)
    {
        $customer = CustomerItemsList::findOrFail($request->id);
    
        $items = json_decode(json_encode($customer->itemsData), true);
    
        $items = array_filter($items, function($item) use ($request){
            return (isset($item['code']) && $item['code'] != $request->code);
        });
    
        $customer->itemsData = array_values($items);
        $customer->save();
    
        return response()->json(['message'=>'deleted']);
    }






}
