<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddRepairItems extends Model
{
    //
    protected $table = 'AddRepairItems';
    protected $fillable = [
            'description',
            'user_id',
        ];
}
