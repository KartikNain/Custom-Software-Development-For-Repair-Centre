<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class setTimeShedule extends Model
{
    //
    protected $table = 'setTimeShedule';
    protected $fillable = [
            'type',
            'minuts',
            'hours',
            'day',
            'month',
            'weekday'
        ];
}
