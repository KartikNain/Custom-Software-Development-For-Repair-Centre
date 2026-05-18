<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class erpag_emails extends Model
{
    protected $table = 'erpag_emails';
    protected $fillable = [
            'id',
            'email_ids',
        ];
    protected $casts = [
        'email_ids' => 'array',
    ];
}
