<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class depot extends Model
{
    use HasFactory;
    protected $table = 'depots';
    protected $fillable = [
            'depot_name',
            'address',
            'post_code',
            'email',
        ];
}
