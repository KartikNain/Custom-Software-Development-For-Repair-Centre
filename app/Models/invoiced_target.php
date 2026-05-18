<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class invoiced_target extends Model
{
    //
    protected $table = 'invoiced_target';
    protected $fillable = [
            'target_value'
        ];
}
