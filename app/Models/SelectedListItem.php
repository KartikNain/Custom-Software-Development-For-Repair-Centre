<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelectedListItem extends Model
{
    //
    protected $table = 'scrap_item_list';
    protected $fillable = [
                            'description',
                            'item_code',
                            'price',
                            'user_id',
                          ];
}
