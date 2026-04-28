<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    protected $table = 'repairs';

    protected $fillable = [
        'correlatice',
        'client_name',
        'phone',
        'phone_model',
        'to_do',
        'observations',
        'technician',
        'price',
        'state'
    ];
}
