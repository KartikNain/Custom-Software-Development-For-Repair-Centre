<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class xeroLocationTargetEmails extends Model
{
    protected $table ="xeroLocationTargetEmails";
    protected $fillable = [
            'email_ids',
        ]; 
}
