<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class salesOrder_emails extends Model
{
    //
    protected $table = 'salesOrder_emails';
    protected $fillable = [
            'id',
            'email_ids',
        ];
    protected $casts = [
        'email_ids' => 'array',
    ];
}
