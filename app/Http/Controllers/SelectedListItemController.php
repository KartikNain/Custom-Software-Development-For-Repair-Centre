<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SelectedListItem;
use App\Models\CustomerItemsList;
use App\Models\ItemList;
use Illuminate\Support\Facades\Auth;

class SelectedListItemController extends Controller
{
    //
    public function saveSelectedRows(Request $request)
    {
        
        $selectedData = $request->input('selectedData');

        if (!$selectedData || !is_array($selectedData)) {
            return response()->json(['status' => 'error', 'message' => 'No data received']);
        }

        // Insert all rows in one query (efficient)
        $insertedItems = [];
        foreach ($selectedData as $item) {
            
            $insertedItems[] = SelectedListItem::create([
                'item_code' => $item['code'],
                'description' => $item['description'],
                'price' => $item['price'],
                'user_id' => $item['user_id'],
                
            ]);
        }
            

        return response()->json(['status' => 'success', 'message' => 'Item added ✅', 'data' => $insertedItems]);
    }
    
   public function GetScrapItem()
    {
        $records = CustomerItemsList::all();
        $itemList = ItemList::all();
    
        $scrapItems = collect();
    
        foreach ($records as $record) {
            $items = $record->itemsData;
            if (is_string($items)) {
                $items = json_decode($items, true);
            }
    
            if (!is_array($items)) {
                continue; 
            }
    
            foreach ($items as $item) {
    
                if (
                    isset($item['tag_status']) &&
                    strtolower($item['tag_status']) === "scrap"
                ) {
                    $scrapItems->push([
                        'description' => $item['description'] ?? '-',
                        'code'        => $item['code'] ?? '-',
                        'price'       => $item['price'] ?? '-',
                        'quantity'    => $item['quantity'] ?? '0',
                        'customer_name'=>$record->client_name,
                        'customer_email' =>$record->client_email,
                        'customer_id'=>$record->id,
                    ]);
                }
            }
        }
    
        if (request()->ajax()) {
            return view('pages.scrapItem', compact('scrapItems', 'itemList'));
        }
    
        return view('layout.app', [
            'content' => view('pages.scrapItem', compact('scrapItems', 'itemList'))
        ]);
    }



}
