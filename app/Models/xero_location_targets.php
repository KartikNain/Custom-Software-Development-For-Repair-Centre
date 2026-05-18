<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class xero_location_targets extends Model
{
    protected $table = "xero_location_targets";
    protected $fillable = [
                            'location',
                            'target',
                            'account_code',
                          ];
}
