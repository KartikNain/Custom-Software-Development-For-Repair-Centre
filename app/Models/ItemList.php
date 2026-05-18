<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class ItemList extends Model
{
    use HasFactory;
    protected $table = 'ItemList';
    protected $fillable = [
                            'description',
                            'code',
                            'price',
                            'custom_price'
                          ];
    
    static function updateTagStatus($id, $value){
       $update = DB::table('ItemList')
        ->where('id', $id)
        ->update([
            'tag_status' =>$value,
        ]);
        return $update;
    }
}
