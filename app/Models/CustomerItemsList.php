<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CustomerItemsList extends Model
{
    //
    protected $table = 'CustomerItemsList';
    protected $fillable = [
        'itemsData',
        'client_name',
        'client_email',
        'note',
        'aprovel_status',
        'journal_number',
        'purchase_order_number',
        'address',
        'invoice_status',
        'invoice',
        'tag_status',
    ];
    protected $casts = [
        'itemsData' => 'array',
    ];

    static function updateTagStatus($id, $code, $tag_status)
    {
        $record = DB::table('CustomerItemsList')->where('id', $id)->first();
        if (!$record) {
            return false;
        }
        $itemsData = json_decode($record->itemsData, true);

        if (!is_array($itemsData)) {
            return false;
        }
        foreach ($itemsData as &$item) {
            if (isset($item['code']) && $item['code'] === $code) {
                $item['tag_status'] = $tag_status;
            }
        }
        $updated = DB::table('CustomerItemsList')
            ->where('id', $id)
            ->update(['itemsData' => json_encode($itemsData)]);

        return $updated;
    }


    // update customer response 
    // static function updateAprovelStatus($customerEmail, $customerResponse){
    //     $update = DB::table('CustomerItemsList')
    //     ->where('client_email', $customerEmail)
    //     ->where('tag_status', 'Repair')
    //     ->update([
    //         'aprovel_status' => $customerResponse,
    //         ]);
    // }
    static function updateAprovelStatus($ids, $customerResponse, $note, $customerEmail, $itemsData)
    {
        // if (empty($ids)) {
        //     $update = DB::table('CustomerItemsList')
        //     ->where('client_email', $customerEmail)
        //     ->update([
        //         'aprovel_status' => $customerResponse,
        //         'note' => $note,
        //     ]);
        // }
        // else{
            
            $update = DB::table('CustomerItemsList')
            ->whereIn('id', $ids)
            ->update([
                'aprovel_status' => $customerResponse,
                'itemsData' => $itemsData,
                'note' => $note,
            ]);
        
            // $updateByEmail = DB::table('CustomerItemsList')
            // ->where('client_email', $customerEmail)
            // ->whereNotIn('id', $ids)
            // ->update([
            //     'aprovel_status' => 'Pending',
            //     'note' => $note,
            // ]);
            
        // }
    }
}
