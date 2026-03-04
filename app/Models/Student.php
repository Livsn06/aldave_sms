<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $fillable = [
        'roll_no',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'contact',
        'permanent_address',
        'present_address',
    ];
}
