<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fileable =[
        'name','address','phone','email'
    ];
}
