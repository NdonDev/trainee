<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainee extends Model
{
    protected $fillable = [
        'firstname',
        'lastname',
        'nickname',
        'age',
        'tel',
        'email',
    ];
}
